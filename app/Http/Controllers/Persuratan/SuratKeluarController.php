<?php

namespace App\Http\Controllers\Persuratan;

use App\Exports\SuratKeluarExport;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\KodeArsip;
use App\Models\SuratKeluar;
use App\Models\User;
use App\Services\PenomoranService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SuratKeluarController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', SuratKeluar::class);

        $query = SuratKeluar::with('penyusun')->latest('id');

        if ($request->filled('tahun')) {
            $query->where('tahun', (int) $request->input('tahun'));
        }
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal_surat', (int) $request->input('bulan'));
        }
        if ($request->filled('jenis')) {
            $query->where('jenis', $request->string('jenis'));
        }
        if ($request->filled('kode_arsip')) {
            $query->where('kode_arsip', 'like', '%' . $request->string('kode_arsip') . '%');
        }
        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }
        if ($request->boolean('belum_scan')) {
            $query->where('penyusun_id', Auth::id())
                ->whereNull('file_scan')
                ->where('status', '!=', SuratKeluar::STATUS_VOID)
                ->where('jenis', '!=', 'Surat Tugas');
        }
        if ($request->filled('search')) {
            $s = $request->string('search');
            $query->where(function ($q) use ($s) {
                $q->where('nomor_lengkap', 'like', "%{$s}%")
                    ->orWhere('perihal', 'like', "%{$s}%")
                    ->orWhere('alamat_tujuan', 'like', "%{$s}%")
                    ->orWhere('penyusun_nama', 'like', "%{$s}%");
            });
        }

        $suratKeluars = $query->paginate(15)->withQueryString();
        $jenisList = collect(SuratKeluar::JENIS_LIST)->except('Surat Tugas')->all();
        $pendingScanCount = SuratKeluar::where('penyusun_id', Auth::id())
            ->whereNull('file_scan')
            ->where('status', '!=', SuratKeluar::STATUS_VOID)
            ->where('jenis', '!=', 'Surat Tugas')
            ->count();

        return view('persuratan.surat-keluar.index', compact('suratKeluars', 'jenisList', 'pendingScanCount'));
    }

    public function export(Request $request): BinaryFileResponse
    {
        $this->authorize('viewAny', SuratKeluar::class);

        return Excel::download(new SuratKeluarExport(
            tahun: $request->filled('tahun') ? (int) $request->input('tahun') : null,
            bulan: $request->filled('bulan') ? (int) $request->input('bulan') : null,
            jenis: $request->filled('jenis') ? $request->string('jenis')->toString() : null,
            kodeArsip: $request->filled('kode_arsip') ? $request->string('kode_arsip')->toString() : null,
            status: $request->filled('status') ? $request->string('status')->toString() : null,
            search: $request->filled('search') ? $request->string('search')->toString() : null,
        ), 'surat-keluar-' . date('Y-m-d') . '.xlsx');
    }

    public function create(Request $request, PenomoranService $penomoran): View
    {
        $this->authorize('create', SuratKeluar::class);

        $kodeArsips = KodeArsip::where('aktif', true)->orderBy('kode')->get();
        $users = User::where('aktif', true)->orderBy('name')->get();
        $jenisList = collect(SuratKeluar::JENIS_LIST)->except('Surat Tugas')->all();
        $defaultIsi = SuratKeluar::defaultIsiUntukJenis('Surat Undangan');
        $pratinjauNomor = $penomoran->pratinjauFormat('Surat Undangan', 'KODE', (int) now()->year);
        $voidOptions = SuratKeluar::where('status', SuratKeluar::STATUS_VOID)
            ->where('jenis', '!=', 'Surat Tugas')
            ->orderByDesc('tahun')
            ->orderByDesc('nomor_urut')
            ->get();
        $selectedVoid = $request->filled('pakai_ulang')
            ? $voidOptions->firstWhere('id', $request->integer('pakai_ulang'))
            : null;

        return view('persuratan.surat-keluar.create', compact(
            'kodeArsips',
            'users',
            'jenisList',
            'defaultIsi',
            'pratinjauNomor',
            'voidOptions',
            'selectedVoid'
        ));
    }

    public function store(Request $request, PenomoranService $penomoran): RedirectResponse
    {
        $this->authorize('create', SuratKeluar::class);

        $buatDokumen = $request->boolean('buat_dokumen');

        $validated = $request->validate([
            'jenis' => ['required', 'string', 'max:60'],
            'tanggal_surat' => ['required', 'date'],
            'kode_arsip' => ['required', 'string', 'max:30'],
            'penyusun_nama' => ['required', 'string', 'max:120'],
            'perihal' => ['required', 'string'],
            'sifat' => ['nullable', 'string', 'max:30'],
            'lampiran' => ['nullable', 'string', 'max:100'],
            'alamat_tujuan' => [$buatDokumen ? 'required' : 'nullable', 'string', 'max:500'],
            'tempat_tujuan' => ['nullable', 'string', 'max:120'],
            'isi_surat' => ['nullable', 'string'],
            'penandatangan_jabatan' => ['nullable', 'string', 'max:120'],
            'penandatangan_nama' => ['nullable', 'string', 'max:150'],
            'tembusan' => ['nullable', 'string'],
            'mode_nomor' => ['nullable', 'in:otomatis,sisipan,pakai_ulang'],
            'sisipan_nomor' => ['nullable', 'integer', 'min:1', 'required_if:mode_nomor,sisipan'],
            'pakai_ulang_id' => ['nullable', 'integer', 'exists:surat_keluar,id', 'required_if:mode_nomor,pakai_ulang'],
        ]);

        $mode = $validated['mode_nomor'] ?? 'otomatis';
        if ($mode !== 'sisipan') {
            unset($validated['sisipan_nomor']);
        }
        if ($mode !== 'pakai_ulang') {
            unset($validated['pakai_ulang_id']);
        }

        if (! $buatDokumen) {
            unset(
                $validated['sifat'],
                $validated['lampiran'],
                $validated['tempat_tujuan'],
                $validated['isi_surat'],
                $validated['penandatangan_jabatan'],
                $validated['penandatangan_nama'],
                $validated['tembusan']
            );
        }

        try {
            $surat = $penomoran->terbitkanSuratKeluar($validated, Auth::id(), $request->ip());
        } catch (\InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['mode_nomor' => $e->getMessage()]);
        }

        return redirect()
            ->route('persuratan.surat-keluar.show', $surat)
            ->with('success', "Nomor Surat berhasil diterbitkan: {$surat->nomor_lengkap}");
    }

    public function show(SuratKeluar $suratKeluar): View
    {
        $this->authorize('view', $suratKeluar);

        $suratKeluar->load('penyusun');

        return view('persuratan.surat-keluar.show', compact('suratKeluar'));
    }

    public function edit(SuratKeluar $suratKeluar): View
    {
        $this->authorize('update', $suratKeluar);

        $kodeArsips = KodeArsip::where('aktif', true)->orderBy('kode')->get();
        $users = User::where('aktif', true)->orderBy('name')->get();

        return view('persuratan.surat-keluar.edit', compact('suratKeluar', 'kodeArsips', 'users'));
    }

    public function update(Request $request, SuratKeluar $suratKeluar): RedirectResponse
    {
        $this->authorize('update', $suratKeluar);

        $validated = $request->validate([
            'tanggal_surat' => ['required', 'date'],
            'kode_arsip' => ['required', 'string', 'max:30'],
            'penyusun_nama' => ['required', 'string', 'max:120'],
            'perihal' => ['required', 'string'],
            'sifat' => ['nullable', 'string', 'max:30'],
            'lampiran' => ['nullable', 'string', 'max:100'],
            'alamat_tujuan' => ['nullable', 'string', 'max:500'],
            'tempat_tujuan' => ['nullable', 'string', 'max:120'],
            'isi_surat' => ['nullable', 'string'],
            'penandatangan_jabatan' => ['nullable', 'string', 'max:120'],
            'penandatangan_nama' => ['nullable', 'string', 'max:150'],
            'tembusan' => ['nullable', 'string'],
            'file_scan' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        if ($request->hasFile('file_scan')) {
            if ($suratKeluar->file_scan && Storage::disk('uploads')->exists($suratKeluar->file_scan)) {
                Storage::disk('uploads')->delete($suratKeluar->file_scan);
            }
            $validated['file_scan'] = $request->file('file_scan')->store('surat-keluar', 'uploads');
            if ($suratKeluar->status === SuratKeluar::STATUS_DRAF_NOMOR) {
                $validated['status'] = SuratKeluar::STATUS_TERKIRIM;
            }
        }

        $suratKeluar->update($validated);
        AuditLog::record('UBAH_SURAT_KELUAR', 'surat_keluar', $suratKeluar->id, $validated);

        return redirect()
            ->route('persuratan.surat-keluar.show', $suratKeluar)
            ->with('success', "Surat keluar {$suratKeluar->nomor_lengkap} berhasil diperbarui.");
    }

    public function uploadScan(Request $request, SuratKeluar $suratKeluar): RedirectResponse
    {
        if (! Auth::user()?->isAdmin() && $suratKeluar->penyusun_id !== Auth::id()) {
            $this->authorize('update', $suratKeluar);
        }

        $request->validate([
            'file_scan' => ['required', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        if ($suratKeluar->file_scan && Storage::disk('uploads')->exists($suratKeluar->file_scan)) {
            Storage::disk('uploads')->delete($suratKeluar->file_scan);
        }

        $path = $request->file('file_scan')->store('surat-keluar', 'uploads');
        $payload = ['file_scan' => $path];
        if ($suratKeluar->status !== SuratKeluar::STATUS_VOID) {
            $payload['status'] = SuratKeluar::STATUS_TERKIRIM;
        }

        $suratKeluar->update($payload);
        AuditLog::record('UPLOAD_SCAN_SURAT_KELUAR', 'surat_keluar', $suratKeluar->id, ['file_scan' => $path]);

        return back()->with('success', "Scan PDF untuk {$suratKeluar->nomor_lengkap} berhasil diunggah ke arsip.");
    }

    public function void(Request $request, SuratKeluar $suratKeluar, PenomoranService $penomoran): RedirectResponse
    {
        $this->authorize('void', $suratKeluar);

        $validated = $request->validate([
            'alasan_void' => ['required', 'string', 'max:500'],
        ]);

        $penomoran->voidSuratKeluar($suratKeluar, $validated['alasan_void'], Auth::id(), $request->ip());

        return back()->with('success', "Nomor surat {$suratKeluar->nomor_lengkap} berhasil di-VOID.");
    }

    public function destroy(SuratKeluar $suratKeluar): RedirectResponse
    {
        $this->authorize('delete', $suratKeluar);

        $nomor = $suratKeluar->nomor_lengkap;
        $id = $suratKeluar->id;
        $suratKeluar->delete();
        AuditLog::record('HAPUS_SURAT_KELUAR', 'surat_keluar', $id, ['nomor_lengkap' => $nomor]);

        return redirect()
            ->route('persuratan.surat-keluar.index')
            ->with('success', "Surat keluar {$nomor} berhasil dihapus.");
    }

    public function pratinjauNomor(Request $request, PenomoranService $penomoran): JsonResponse
    {
        $jenis = (string) $request->input('jenis', 'Surat Undangan');
        $kode = (string) ($request->input('kode_arsip') ?: 'KODE');
        $tgl = $request->input('tanggal_surat');
        $tahun = $tgl ? Carbon::parse($tgl)->year : (int) now()->year;
        $mode = (string) $request->input('mode_nomor', 'otomatis');

        if ($mode === 'sisipan' && $request->filled('sisipan_nomor')) {
            $nomor = $penomoran->pratinjauSisipan($jenis, max(1, $request->integer('sisipan_nomor')), $kode, $tahun);
        } elseif ($mode === 'pakai_ulang' && $request->filled('pakai_ulang_id')) {
            $voidSurat = SuratKeluar::where('status', SuratKeluar::STATUS_VOID)->find($request->integer('pakai_ulang_id'));
            if ($voidSurat) {
                $urut = (int) $voidSurat->nomor_urut;
                $suffix = null;
                if (preg_match('/(?:^|[-\\/])0*' . $urut . '([A-Z]+)\\//', (string) $voidSurat->nomor_lengkap, $m)) {
                    $suffix = $m[1];
                }
                $nomor = $penomoran->formatNomor($jenis, $urut, $kode, (int) $voidSurat->tahun, $suffix);
            } else {
                $nomor = $penomoran->pratinjauFormat($jenis, $kode, $tahun);
            }
        } else {
            $nomor = $penomoran->pratinjauFormat($jenis, $kode, $tahun);
        }

        return response()->json([
            'nomor' => $nomor,
            'has_template' => SuratKeluar::hasDokumenTemplate($jenis),
            'default_isi' => SuratKeluar::defaultIsiUntukJenis($jenis),
        ]);
    }

    public function previewDraf(Request $request): JsonResponse
    {
        $surat = new SuratKeluar([
            'nomor_lengkap' => '(Pratinjau Nomor Otomatis)',
            'jenis' => $request->input('jenis', 'Surat Undangan'),
            'tanggal_surat' => $request->input('tanggal_surat') ? Carbon::parse($request->input('tanggal_surat')) : now(),
            'kode_arsip' => $request->input('kode_arsip', 'KODE'),
            'perihal' => $request->input('perihal', ''),
            'sifat' => $request->input('sifat', 'Biasa'),
            'lampiran' => $request->input('lampiran', '-'),
            'alamat_tujuan' => $request->input('alamat_tujuan', ''),
            'tempat_tujuan' => $request->input('tempat_tujuan', 'di tempat'),
            'isi_surat' => $request->input('isi_surat', ''),
            'penandatangan_jabatan' => $request->input('penandatangan_jabatan', 'Kepala BPS Kota Lubuk Linggau'),
            'penandatangan_nama' => $request->input('penandatangan_nama', 'Uray Naviandi'),
            'tembusan' => $request->input('tembusan', ''),
        ]);

        $html = view('surat-keluar.cetak', ['surat' => $surat, 'isPreview' => true])->render();
        $key = 'sk_' . (Auth::id() ?? 'guest');
        Cache::put("sipada_preview_{$key}", $html, now()->addMinutes(15));

        return response()->json(['url' => route('preview.draf', ['key' => $key])]);
    }
}
