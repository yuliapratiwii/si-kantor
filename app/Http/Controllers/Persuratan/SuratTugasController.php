<?php

namespace App\Http\Controllers\Persuratan;

use App\Exports\SuratTugasExport;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\KodeArsip;
use App\Models\SuratKeluar;
use App\Models\SuratTugas;
use App\Models\SuratTugasPeserta;
use App\Models\UrutanNomor;
use App\Models\User;
use App\Services\PenomoranService;
use App\Services\SpdDocxService;
use App\Services\SuratTugasDocxService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SuratTugasController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', SuratTugasPeserta::class);

        $query = SuratTugasPeserta::with(['suratTugas.suratKeluar', 'user'])->latest('id');

        if ($request->filled('tipe_peserta')) {
            $tipe = $request->string('tipe_peserta')->toString();
            if ($tipe === 'PEGAWAI') {
                $query->where(fn ($q) => $q->whereNotNull('user_id')->orWhere(fn ($sq) => $sq->whereNotNull('nomor_spd')->where('nomor_spd', '!=', '')));
            } elseif ($tipe === 'MITRA') {
                $query->whereNull('user_id')->where(fn ($q) => $q->whereNull('nomor_spd')->orWhere('nomor_spd', ''));
            }
        }
        if ($request->filled('tahun')) {
            $tahun = (int) $request->input('tahun');
            $query->whereHas('suratTugas', fn ($q) => $q->where('tahun', $tahun));
        }
        if ($request->filled('bulan')) {
            $bulan = (int) $request->input('bulan');
            $query->whereHas('suratTugas', fn ($q) => $q->whereMonth('tanggal_surat', $bulan));
        }
        if ($request->filled('sumber_anggaran')) {
            $sumber = $request->string('sumber_anggaran')->toString();
            $query->whereHas('suratTugas', fn ($q) => $q->where('sumber_anggaran', $sumber));
        }
        if ($request->filled('search')) {
            $s = $request->string('search');
            $query->where(function ($q) use ($s) {
                $q->where('nomor_spd', 'like', "%{$s}%")
                    ->orWhere('nama_mitra', 'like', "%{$s}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$s}%"))
                    ->orWhereHas('suratTugas', fn ($stq) => $stq->where('tugas', 'like', "%{$s}%")
                        ->orWhere('tujuan', 'like', "%{$s}%")
                        ->orWhereHas('suratKeluar', fn ($skq) => $skq->where('nomor_lengkap', 'like', "%{$s}%")));
            });
        }

        $pesertaList = $query->paginate(15)->withQueryString();

        return view('persuratan.surat-tugas.index', compact('pesertaList'));
    }

    public function export(Request $request): BinaryFileResponse
    {
        $this->authorize('viewAny', SuratTugasPeserta::class);

        $statusSpd = match ($request->string('tipe_peserta')->toString()) {
            'PEGAWAI' => 'ADA',
            'MITRA' => 'TANPA',
            default => null,
        };

        return Excel::download(new SuratTugasExport(
            tahun: $request->filled('tahun') ? (int) $request->input('tahun') : null,
            search: $request->filled('search') ? $request->string('search')->toString() : null,
            bulan: $request->filled('bulan') ? (int) $request->input('bulan') : null,
            sumberAnggaran: $request->filled('sumber_anggaran') ? $request->string('sumber_anggaran')->toString() : null,
            statusSpd: $statusSpd,
        ), 'surat-tugas-spd-' . date('Y-m-d') . '.xlsx');
    }

    public function create(PenomoranService $penomoran): View
    {
        $this->authorize('create', SuratTugasPeserta::class);

        $users = User::where('aktif', true)->orderBy('name')->get(['id', 'name', 'nip', 'jabatan', 'golongan']);
        $kodeArsips = KodeArsip::where('aktif', true)->orderBy('kode')->get();
        $tahun = (int) now()->year;
        $nextUrut = ((int) (UrutanNomor::where('jenis_urutan', 'SURAT_TUGAS')->where('tahun', $tahun)->value('nomor_terakhir') ?? 0)) + 1;
        $previewSt = $penomoran->pratinjauFormat('Surat Tugas', 'KP.650', $tahun);
        $previewSpd = $penomoran->pratinjauSpd('KP.650', $tahun);

        return view('persuratan.surat-tugas.create', compact(
            'users',
            'kodeArsips',
            'nextUrut',
            'previewSt',
            'previewSpd'
        ));
    }

    public function store(Request $request, PenomoranService $penomoran): RedirectResponse
    {
        $this->authorize('create', SuratTugasPeserta::class);

        $pesertaInput = $request->input('peserta', []);
        $hasPegawai = collect($pesertaInput)->contains(fn ($p) => ($p['tipe_peserta'] ?? 'PEGAWAI') === 'PEGAWAI');

        $validated = $request->validate([
            'tanggal_surat' => ['required', 'date'],
            'kode_arsip' => ['required', 'string', 'max:30'],
            'penandatangan_nama' => ['required', 'string', 'max:150'],
            'penandatangan_jabatan' => ['required', 'string', 'max:150'],
            'menimbang' => ['nullable', 'string'],
            'tugas' => ['nullable', 'string'],
            'sumber_anggaran' => [$hasPegawai ? 'required' : 'nullable', 'string', 'max:50'],
            'mak' => ['nullable', 'string', 'max:120'],
            'tanggal_mulai' => [$hasPegawai ? 'required' : 'nullable', 'date'],
            'tanggal_selesai' => [$hasPegawai ? 'required' : 'nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'tujuan' => [$hasPegawai ? 'required' : 'nullable', 'string', 'max:500'],
            'tempat_berangkat' => [$hasPegawai ? 'required' : 'nullable', 'string', 'max:150'],
            'tempat_kembali' => [$hasPegawai ? 'required' : 'nullable', 'string', 'max:150'],
            'angkutan' => ['nullable', 'string', 'max:100'],
            'lembar_visum' => ['nullable', 'string', 'max:100'],
            'peserta' => ['required', 'array', 'min:1'],
            'peserta.*.tipe_peserta' => ['required', 'in:PEGAWAI,MITRA'],
            'peserta.*.user_id' => ['nullable', 'exists:users,id'],
            'peserta.*.nama_mitra' => ['nullable', 'string', 'max:150'],
            'peserta.*.nip' => ['nullable', 'string', 'max:50'],
            'peserta.*.jabatan' => ['nullable', 'string', 'max:150'],
            'peserta.*.tugas' => ['nullable', 'string'],
            'peserta.*.menimbang' => ['nullable', 'string'],
            'peserta.*.tanggal_surat' => ['nullable', 'date'],
        ]);

        $tglSurat = $validated['tanggal_surat'];
        $data = collect($validated)->except('peserta')->all();
        $data['jenis'] ??= 'Lainnya';
        $data['tanggal_mulai'] ??= $tglSurat;
        $data['tanggal_selesai'] ??= $tglSurat;

        $suratTugas = $penomoran->terbitkanSuratTugas($data, $validated['peserta'], Auth::id(), $request->ip());
        $batchIds = $suratTugas->getAttribute('batch_surat_tugas_ids') ?? [];
        $firstPeserta = $suratTugas->peserta()->firstOrFail();

        if (count($batchIds) > 1) {
            session()->put('batch_surat_tugas_ids', $batchIds);

            return redirect()
                ->route('persuratan.surat-tugas.show', $firstPeserta)
                ->with('success', 'Sebanyak ' . count($batchIds) . ' Surat Tugas berhasil diterbitkan dengan nomor masing-masing.');
        }

        session()->forget('batch_surat_tugas_ids');

        return redirect()
            ->route('persuratan.surat-tugas.show', $firstPeserta)
            ->with('success', 'Surat Tugas & SPD berhasil diterbitkan.');
    }

    public function show(SuratTugasPeserta $peserta): View
    {
        $this->authorize('view', $peserta);

        $peserta->load(['suratTugas.suratKeluar', 'suratTugas.peserta.user', 'user', 'laporanPerjalananDinas']);

        $batchIds = collect(session('batch_surat_tugas_ids', []))
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->values();

        $batchCount = ($batchIds->count() > 1 && $batchIds->contains((int) $peserta->surat_tugas_id))
            ? $batchIds->count()
            : 0;

        return view('persuratan.surat-tugas.show', compact('peserta', 'batchCount'));
    }

    public function edit(SuratTugasPeserta $peserta): View
    {
        $this->authorize('update', $peserta);

        $peserta->load(['suratTugas.suratKeluar', 'user']);
        $kodeArsips = KodeArsip::where('aktif', true)->orderBy('kode')->get();

        return view('persuratan.surat-tugas.edit', compact('peserta', 'kodeArsips'));
    }

    public function update(Request $request, SuratTugasPeserta $peserta): RedirectResponse
    {
        $this->authorize('update', $peserta);

        $st = $peserta->suratTugas;
        $validated = $request->validate([
            'tanggal_surat' => ['required', 'date'],
            'penandatangan_nama' => ['required', 'string', 'max:150'],
            'penandatangan_jabatan' => ['required', 'string', 'max:150'],
            'menimbang' => ['nullable', 'string'],
            'tugas' => ['required', 'string'],
            'sumber_anggaran' => ['nullable', 'string', 'max:50'],
            'mak' => ['nullable', 'string', 'max:120'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'tujuan' => ['nullable', 'string', 'max:500'],
            'tempat_berangkat' => ['nullable', 'string', 'max:150'],
            'tempat_kembali' => ['nullable', 'string', 'max:150'],
            'angkutan' => ['nullable', 'string', 'max:100'],
            'lembar_visum' => ['nullable', 'string', 'max:100'],
        ]);

        $st->update(collect($validated)->except(['tanggal_surat'])->all());

        if ($st->suratKeluar) {
            $st->suratKeluar->update([
                'tanggal_surat' => $validated['tanggal_surat'],
                'perihal' => $validated['tugas'],
                'penandatangan_nama' => $validated['penandatangan_nama'],
                'penandatangan_jabatan' => $validated['penandatangan_jabatan'],
            ]);
        }

        AuditLog::record('UBAH_SURAT_TUGAS', 'surat_tugas', $st->id, $validated);

        return redirect()
            ->route('persuratan.surat-tugas.show', $peserta)
            ->with('success', 'Data Surat Tugas & SPD berhasil diperbarui.');
    }

    public function destroy(SuratTugasPeserta $peserta): RedirectResponse
    {
        $this->authorize('delete', $peserta);

        $st = $peserta->suratTugas;
        $nama = $peserta->nama_lengkap;
        $id = $peserta->id;

        $peserta->delete();

        if ($st && $st->peserta()->count() === 0) {
            $sk = $st->suratKeluar;
            $st->delete();
            $sk?->delete();
        }

        AuditLog::record('HAPUS_SURAT_TUGAS_PESERTA', 'surat_tugas_peserta', $id, ['nama' => $nama]);

        return redirect()
            ->route('persuratan.surat-tugas.index')
            ->with('success', "Data Surat Tugas ({$nama}) berhasil dihapus.");
    }

    public function templateMitra(): BinaryFileResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Daftar Mitra');
        $headers = ['nama_lengkap', 'uraian_tugas', 'menimbang', 'tanggal_surat'];
        foreach ($headers as $colIdx => $h) {
            $cell = Coordinate::stringFromColumnIndex($colIdx + 1) . '1';
            $sheet->setCellValue($cell, $h);
        }
        $sheet->fromArray([
            ['Budi Santoso', 'Melakukan Pencacahan Lapangan Susenas Wilayah A', '', date('Y-m-d')],
            ['Siti Aminah', '', '', ''],
        ], null, 'A2');
        $sheet->getStyle('A1:D1')->getFont()->setBold(true);
        $sheet->getColumnDimension('A')->setWidth(28);
        $sheet->getColumnDimension('B')->setWidth(46);
        $sheet->getColumnDimension('C')->setWidth(32);
        $sheet->getColumnDimension('D')->setWidth(16);

        $tmp = tempnam(sys_get_temp_dir(), 'mitra_tpl_') . '.xlsx';
        (new Xlsx($spreadsheet))->save($tmp);

        return response()->download($tmp, 'Template_Import_Mitra_SIPADA.xlsx')->deleteFileAfterSend(true);
    }

    public function importMitra(Request $request): JsonResponse
    {
        $request->validate([
            'file_excel' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ]);

        $spreadsheet = IOFactory::load($request->file('file_excel')->getRealPath());
        $rows = $spreadsheet->getActiveSheet()->toArray(null, true, true, false);
        $imported = [];

        $colMap = ['nama' => 0, 'tugas' => 1, 'menimbang' => 2, 'tanggal' => 3];
        $startRow = 0;

        if (! empty($rows[0])) {
            $firstRowLower = array_map(fn ($v) => strtolower(trim((string) $v)), $rows[0]);
            $hasHeader = false;
            foreach ($firstRowLower as $idx => $h) {
                if (in_array($h, ['nama', 'nama_lengkap', 'nama lengkap', 'nama mitra'], true)) {
                    $colMap['nama'] = $idx;
                    $hasHeader = true;
                } elseif (in_array($h, ['uraian_tugas', 'uraian tugas', 'tugas', 'untuk'], true)) {
                    $colMap['tugas'] = $idx;
                    $hasHeader = true;
                } elseif (str_contains($h, 'menimbang')) {
                    $colMap['menimbang'] = $idx;
                    $hasHeader = true;
                } elseif (in_array($h, ['tanggal_surat', 'tanggal surat', 'tanggal'], true)) {
                    $colMap['tanggal'] = $idx;
                    $hasHeader = true;
                }
            }
            if ($hasHeader) {
                $startRow = 1;
            }
        }

        foreach (array_slice($rows, $startRow) as $row) {
            $nama = trim((string) ($row[$colMap['nama']] ?? ''));
            if ($nama === '') {
                continue;
            }

            $tglRaw = $row[$colMap['tanggal']] ?? null;
            $tglKhusus = null;
            if (is_numeric($tglRaw) && (float) $tglRaw > 25000) {
                $tglKhusus = ExcelDate::excelToDateTimeObject((float) $tglRaw)->format('Y-m-d');
            } elseif (filled($tglRaw)) {
                try {
                    $tglKhusus = Carbon::parse((string) $tglRaw)->format('Y-m-d');
                } catch (\Throwable) {
                    $tglKhusus = null;
                }
            }

            $imported[] = [
                'tipe_peserta' => 'MITRA',
                'nama_mitra' => $nama,
                'jabatan' => 'Mitra Statistik',
                'tugas' => trim((string) ($row[$colMap['tugas']] ?? '')),
                'menimbang' => trim((string) ($row[$colMap['menimbang']] ?? '')),
                'tanggal_surat' => $tglKhusus,
            ];
        }

        return response()->json(['items' => $imported]);
    }

    public function previewSuratTugas(Request $request, PenomoranService $penomoran): JsonResponse
    {
        $entries = $this->buildPreviewEntries($request, $penomoran);

        $items = collect($entries)->map(function (array $entry) {
            $data = SuratTugasDocxService::prepareData($entry['st']);
            $data['isPreview'] = true;

            return [
                'label' => $entry['label'],
                'html' => view('surat-tugas.cetak', $data)->render(),
            ];
        })->all();

        $key = 'st_' . (Auth::id() ?? 'guest');
        Cache::put("sipada_preview_{$key}", [
            'label' => 'Pilih Surat Tugas yang Ingin Dilihat',
            'items' => $items,
        ], now()->addMinutes(15));

        return response()->json(['url' => route('preview.draf', ['key' => $key])]);
    }

    public function previewSpd(Request $request, PenomoranService $penomoran): JsonResponse
    {
        $entries = $this->buildPreviewEntries($request, $penomoran);
        $pegawaiEntry = collect($entries)->first(fn ($e) => $e['isPegawai']);

        $pegawaiList = $pegawaiEntry
            ? $pegawaiEntry['st']->peserta->filter(fn ($p) => filled($p->nomor_spd))->values()
            : collect();

        if ($pegawaiList->isEmpty()) {
            $st = $entries[0]['st'];
            $dummy = new SuratTugasPeserta(['nama_mitra' => 'Pegawai', 'nomor_spd' => '-']);
            $dummy->setRelation('suratTugas', $st);
            $pegawaiList = collect([$dummy]);
        }

        $items = $pegawaiList->map(function ($peserta, $idx) {
            $data = SpdDocxService::prepareData($peserta);
            $data['isPreview'] = true;

            return [
                'label' => ($idx + 1) . '. ' . $peserta->nama_lengkap . ' (' . ($peserta->nomor_spd ?: '-') . ')',
                'html' => view('spd.cetak', $data)->render(),
            ];
        })->all();

        $key = 'spd_' . (Auth::id() ?? 'guest');
        Cache::put("sipada_preview_{$key}", [
            'label' => 'Pilih Lembar SPD Pegawai',
            'items' => $items,
        ], now()->addMinutes(15));

        return response()->json(['url' => route('preview.draf', ['key' => $key])]);
    }

    public function batchDownload(Request $request, SuratTugasDocxService $docxService): BinaryFileResponse|RedirectResponse
    {
        $this->authorize('viewAny', SuratTugasPeserta::class);

        $format = strtolower((string) $request->input('format', 'pdf')) === 'docx' ? 'docx' : 'pdf';
        $stIds = collect($request->input('st_ids', []))->filter()->map(fn ($id) => (int) $id)->unique()->values();

        if ($stIds->isEmpty() && $request->filled('peserta_ids')) {
            $pesertaIds = collect($request->input('peserta_ids', []))->filter()->map(fn ($id) => (int) $id)->all();
            $stIds = SuratTugasPeserta::whereIn('id', $pesertaIds)->pluck('surat_tugas_id')->unique()->values();
        }

        if ($stIds->isEmpty()) {
            $stIds = collect(session('batch_surat_tugas_ids', []))->filter()->map(fn ($id) => (int) $id)->unique()->values();
        }

        if ($stIds->isEmpty()) {
            return back()->withErrors(['batch' => 'Pilih minimal satu Surat Tugas untuk diunduh.']);
        }

        $suratTugasList = SuratTugas::with(['suratKeluar', 'peserta.user'])
            ->whereIn('id', $stIds)
            ->orderBy('id')
            ->get();

        if ($suratTugasList->isEmpty()) {
            return back()->withErrors(['batch' => 'Data Surat Tugas tidak ditemukan.']);
        }

        $zipPath = tempnam(sys_get_temp_dir(), 'st_batch_') . '.zip';
        $zip = new \ZipArchive();
        $zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);

        $tempFiles = [];
        foreach ($suratTugasList as $idx => $st) {
            $nomor = $st->suratKeluar?->nomor_lengkap ?: ('ST-' . $st->id);
            $pesertaNama = $st->peserta->first()?->nama_lengkap ?: ('Peserta-' . ($idx + 1));
            $safeName = preg_replace('/[^A-Za-z0-9\-_]+/', '_', $nomor . '_' . $pesertaNama);
            $safeName = trim((string) $safeName, '_');

            if ($format === 'docx') {
                $docxPath = $docxService->generate($st);
                $tempFiles[] = $docxPath;
                $zip->addFile($docxPath, "{$safeName}.docx");
            } else {
                $data = SuratTugasDocxService::prepareData($st);
                $pdfBinary = Pdf::loadView('surat-tugas.pdf', $data)->setPaper('a4')->output();
                $zip->addFromString("{$safeName}.pdf", $pdfBinary);
            }
        }

        $zip->close();
        foreach ($tempFiles as $tmp) {
            @unlink($tmp);
        }

        $label = $format === 'docx' ? 'Word' : 'PDF';

        return response()
            ->download($zipPath, "Surat_Tugas_Batch_{$label}_" . date('Y-m-d_His') . '.zip')
            ->deleteFileAfterSend(true);
    }

    private function buildPreviewEntries(Request $request, PenomoranService $penomoran): array
    {
        $tglSurat = $request->input('tanggal_surat') ? Carbon::parse($request->input('tanggal_surat')) : now();
        $tahun = (int) $tglSurat->year;
        $kode = trim((string) ($request->input('kode_arsip') ?: 'KP.650'));
        $pesertaInput = $request->input('peserta', []);

        $pegawaiRows = collect($pesertaInput)->filter(fn ($p) => ($p['tipe_peserta'] ?? 'PEGAWAI') === 'PEGAWAI')->values();
        $mitraRows = collect($pesertaInput)->filter(fn ($p) => ($p['tipe_peserta'] ?? '') === 'MITRA')->values();

        $entries = [];
        $yearOffsets = [];
        $nextOffset = function (int $y) use (&$yearOffsets): int {
            $yearOffsets[$y] = ($yearOffsets[$y] ?? 0) + 1;

            return $yearOffsets[$y];
        };

        if ($pegawaiRows->isNotEmpty() || $mitraRows->isEmpty()) {
            $st = $this->makePreviewSt($request, $penomoran->pratinjauFormat('Surat Tugas', $kode, $tahun, $nextOffset($tahun)), $tglSurat, $kode);
            $pesertaCollection = $pegawaiRows->map(function ($row) use ($st, $penomoran, $kode, $tahun) {
                $user = ! empty($row['user_id']) ? User::find($row['user_id']) : null;
                $peserta = new SuratTugasPeserta([
                    'user_id' => $user?->id,
                    'nama_mitra' => $user ? null : ($row['nama_mitra'] ?? 'Pegawai'),
                    'nip' => $user?->nip ?? ($row['nip'] ?? null),
                    'golongan' => $user?->golongan ?? null,
                    'jabatan' => $user?->jabatan ?? ($row['jabatan'] ?? null),
                    'nomor_spd' => $penomoran->pratinjauSpd($kode, $tahun),
                ]);
                if ($user) {
                    $peserta->setRelation('user', $user);
                }
                $peserta->setRelation('suratTugas', $st);

                return $peserta;
            });

            $st->setRelation('peserta', $pesertaCollection);
            $entries[] = [
                'label' => 'Surat Tugas Pegawai (' . $pesertaCollection->count() . ' orang)',
                'st' => $st,
                'isPegawai' => true,
            ];
        }

        foreach ($mitraRows as $idx => $m) {
            $tglM = ! empty($m['tanggal_surat']) ? Carbon::parse($m['tanggal_surat']) : $tglSurat;
            $tahunM = (int) $tglM->year;
            $stM = $this->makePreviewSt(
                $request,
                $penomoran->pratinjauFormat('Surat Tugas', $kode, $tahunM, $nextOffset($tahunM)),
                $tglM,
                $kode,
                filled($m['tugas'] ?? null) ? $m['tugas'] : null,
                filled($m['menimbang'] ?? null) ? $m['menimbang'] : null
            );
            $pesertaM = new SuratTugasPeserta([
                'nama_mitra' => $m['nama_mitra'] ?? 'Mitra Statistik',
                'jabatan' => $m['jabatan'] ?? 'Mitra Statistik',
            ]);
            $pesertaM->setRelation('suratTugas', $stM);
            $stM->setRelation('peserta', collect([$pesertaM]));

            $entries[] = [
                'label' => 'Mitra ' . ($idx + 1) . ': ' . ($m['nama_mitra'] ?? 'Mitra Statistik'),
                'st' => $stM,
                'isPegawai' => false,
            ];
        }

        return $entries;
    }

    private function makePreviewSt(
        Request $request,
        string $nomorLengkap,
        Carbon $tglSurat,
        string $kode,
        ?string $overrideTugas = null,
        ?string $overrideMenimbang = null
    ): SuratTugas {
        $sk = new SuratKeluar([
            'nomor_lengkap' => $nomorLengkap,
            'tanggal_surat' => $tglSurat,
            'kode_arsip' => $kode,
            'penandatangan_nama' => $request->input('penandatangan_nama') ?: 'Uray Naviandi',
            'penandatangan_jabatan' => $request->input('penandatangan_jabatan') ?: 'Kepala BPS Kota Lubuk Linggau',
        ]);

        $st = new SuratTugas([
            'tanggal_surat' => $tglSurat,
            'jenis' => 'Lainnya',
            'sumber_anggaran' => $request->input('sumber_anggaran') ?: 'DIPA',
            'mak' => $request->input('mak'),
            'menimbang' => $overrideMenimbang ?? $request->input('menimbang'),
            'tugas' => $overrideTugas ?? ($request->input('tugas') ?: '-'),
            'tujuan' => $request->input('tujuan'),
            'tempat_berangkat' => $request->input('tempat_berangkat') ?: 'BPS Kota Lubuklinggau',
            'tempat_kembali' => $request->input('tempat_kembali') ?: 'BPS Kota Lubuklinggau',
            'angkutan' => $request->input('angkutan') ?: 'Kendaraan Umum',
            'tanggal_mulai' => $request->input('tanggal_mulai') ? Carbon::parse($request->input('tanggal_mulai')) : $tglSurat,
            'tanggal_selesai' => $request->input('tanggal_selesai') ? Carbon::parse($request->input('tanggal_selesai')) : $tglSurat,
            'lembar_visum' => $request->input('lembar_visum'),
        ]);
        $st->setRelation('suratKeluar', $sk);

        return $st;
    }
}
