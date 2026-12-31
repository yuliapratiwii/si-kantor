<?php

namespace App\Http\Controllers\Persuratan;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\LaporanPerjalananDinas;
use App\Models\SuratTugasPeserta;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LpdController extends Controller
{
    private function authorizeAccess(SuratTugasPeserta $peserta): void
    {
        $user = Auth::user();
        $allowed = $user->isAdmin()
            || (int) $peserta->user_id === (int) $user->id
            || (int) ($peserta->suratTugas?->suratKeluar?->penyusun_id) === (int) $user->id;

        abort_unless($allowed, 403);
    }

    public function save(Request $request, SuratTugasPeserta $peserta): RedirectResponse
    {
        $peserta->load('suratTugas.suratKeluar', 'laporanPerjalananDinas');
        $this->authorizeAccess($peserta);

        $validated = $request->validate([
            'tanggal_pelaksanaan' => ['nullable', 'date'],
            'rincian' => ['required', 'array', 'min:1'],
            'rincian.*.jam' => ['required', 'string', 'max:50'],
            'rincian.*.uraian' => ['required', 'string'],
            'rincian.*.keterangan' => ['nullable', 'string', 'max:255'],
            'foto_dokumentasi' => ['nullable', 'array', 'max:10'],
            'foto_dokumentasi.*' => ['image', 'max:5120'],
        ]);

        $rincian = collect($validated['rincian'])
            ->map(fn ($row) => [
                'jam' => trim((string) ($row['jam'] ?? '')),
                'uraian' => trim((string) ($row['uraian'] ?? '')),
                'keterangan' => filled($row['keterangan'] ?? null) ? trim((string) $row['keterangan']) : '-',
            ])
            ->filter(fn ($row) => $row['jam'] !== '' || $row['uraian'] !== '')
            ->values()
            ->all();

        $ringkasan = collect($rincian)
            ->map(fn ($r) => trim($r['jam'] . ' ' . $r['uraian']))
            ->implode("\n");

        $existing = $peserta->laporanPerjalananDinas;
        $fotos = $existing?->dokumentasi ?? [];

        if ($request->hasFile('foto_dokumentasi')) {
            foreach ($request->file('foto_dokumentasi') as $file) {
                $fotos[] = $file->store("lpd/{$peserta->id}", 'uploads');
            }
        }

        $lpd = LaporanPerjalananDinas::updateOrCreate(
            ['surat_tugas_peserta_id' => $peserta->id],
            [
                'user_id' => Auth::id(),
                'tanggal_pelaksanaan' => $validated['tanggal_pelaksanaan'] ?? $peserta->suratTugas?->tanggal_mulai,
                'rincian_kegiatan' => $rincian,
                'hasil_perjalanan' => $ringkasan,
                'tindak_lanjut' => null,
                'dokumentasi' => array_values($fotos),
            ]
        );

        AuditLog::record('SIMPAN_LPD', 'laporan_perjalanan_dinas', $lpd->id, [
            'surat_tugas_peserta_id' => $peserta->id,
            'jumlah_foto' => count($fotos),
        ]);

        return back()->with('success', 'Laporan Perjalanan Dinas (LPD) & dokumentasi berhasil disimpan.');
    }

    public function deleteFoto(SuratTugasPeserta $peserta, int $index): RedirectResponse
    {
        $peserta->load('suratTugas.suratKeluar', 'laporanPerjalananDinas');
        $this->authorizeAccess($peserta);

        $lpd = $peserta->laporanPerjalananDinas;
        if (! $lpd) {
            return back();
        }

        $fotos = $lpd->dokumentasi ?? [];
        if (isset($fotos[$index])) {
            Storage::disk('uploads')->delete($fotos[$index]);
            unset($fotos[$index]);
            $lpd->update(['dokumentasi' => array_values($fotos)]);
        }

        return back()->with('success', 'Foto dokumentasi berhasil dihapus.');
    }

    public function preview(Request $request, SuratTugasPeserta $peserta): JsonResponse
    {
        $peserta->load('suratTugas.suratKeluar', 'user', 'laporanPerjalananDinas');
        $this->authorizeAccess($peserta);

        $rincianInput = $request->input('rincian', []);
        $rincian = collect(is_array($rincianInput) ? $rincianInput : [])
            ->map(fn ($row) => [
                'jam' => trim((string) ($row['jam'] ?? '')),
                'uraian' => trim((string) ($row['uraian'] ?? '')),
                'keterangan' => filled($row['keterangan'] ?? null) ? trim((string) $row['keterangan']) : '-',
            ])
            ->filter(fn ($row) => $row['jam'] !== '' || $row['uraian'] !== '')
            ->values()
            ->all();

        $tglInput = $request->input('tanggal_pelaksanaan');
        $lpd = new LaporanPerjalananDinas([
            'tanggal_pelaksanaan' => $tglInput ? Carbon::parse($tglInput) : $peserta->suratTugas?->tanggal_mulai,
            'rincian_kegiatan' => $rincian,
            'dokumentasi' => $peserta->laporanPerjalananDinas?->dokumentasi ?? [],
        ]);
        $lpd->updated_at = now();

        $html = view('lpd.cetak', ['peserta' => $peserta, 'lpd' => $lpd, 'isPreview' => true])->render();
        $key = 'lpd_' . $peserta->id . '_' . (Auth::id() ?? 'guest');
        Cache::put("sipada_preview_{$key}", $html, now()->addMinutes(15));

        return response()->json(['url' => route('preview.draf', ['key' => $key])]);
    }

    public function cetak(SuratTugasPeserta $peserta): View
    {
        $peserta->load('suratTugas.suratKeluar', 'user', 'laporanPerjalananDinas');
        abort_unless($peserta->laporanPerjalananDinas !== null, 404, 'LPD belum diisi.');

        return view('lpd.cetak', ['peserta' => $peserta, 'lpd' => $peserta->laporanPerjalananDinas]);
    }

    public function pdf(SuratTugasPeserta $peserta)
    {
        $peserta->load('suratTugas.suratKeluar', 'user', 'laporanPerjalananDinas');
        abort_unless($peserta->laporanPerjalananDinas !== null, 404, 'LPD belum diisi.');

        $lpd = $peserta->laporanPerjalananDinas;
        $fotoDataUris = [];
        foreach ($lpd->dokumentasi ?? [] as $path) {
            if (Storage::disk('uploads')->exists($path)) {
                $mime = Storage::disk('uploads')->mimeType($path) ?: 'image/jpeg';
                $fotoDataUris[] = 'data:' . $mime . ';base64,' . base64_encode(Storage::disk('uploads')->get($path));
            }
        }

        $pdf = Pdf::loadView('lpd.cetak', [
            'peserta' => $peserta,
            'lpd' => $lpd,
            'fotoDataUris' => $fotoDataUris,
            'isPdf' => true,
        ])->setPaper('a4', 'portrait');

        $slug = preg_replace('/[^A-Za-z0-9\-_]+/', '_', $peserta->nama_lengkap);

        return $pdf->download("LPD_{$slug}.pdf");
    }
}
