<?php

namespace App\Http\Controllers\Persuratan;

use App\Exports\SuratMasukExport;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Disposisi;
use App\Models\KodeArsip;
use App\Models\SuratMasuk;
use App\Models\User;
use App\Services\PenomoranService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SuratMasukController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', SuratMasuk::class);

        $query = SuratMasuk::with(['pencatat'])->latest('id');

        if ($request->filled('tahun')) {
            $query->where('tahun', (int) $request->input('tahun'));
        }
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal_diterima', (int) $request->input('bulan'));
        }
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->string('kategori'));
        }
        if ($request->filled('kode_arsip')) {
            $query->where('kode_arsip', 'like', '%' . $request->string('kode_arsip') . '%');
        }
        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }
        if ($request->filled('search')) {
            $s = $request->string('search');
            $query->where(function ($q) use ($s) {
                $q->where('nomor_surat_pengirim', 'like', "%{$s}%")
                    ->orWhere('pengirim', 'like', "%{$s}%")
                    ->orWhere('perihal', 'like', "%{$s}%")
                    ->orWhere('no_agenda', 'like', "%{$s}%");
            });
        }

        $suratMasuks = $query->paginate(15)->withQueryString();

        return view('persuratan.surat-masuk.index', compact('suratMasuks'));
    }

    public function export(Request $request): BinaryFileResponse
    {
        $this->authorize('viewAny', SuratMasuk::class);

        return Excel::download(new SuratMasukExport(
            tahun: $request->filled('tahun') ? (int) $request->input('tahun') : null,
            bulan: $request->filled('bulan') ? (int) $request->input('bulan') : null,
            kategori: $request->filled('kategori') ? $request->string('kategori')->toString() : null,
            kodeArsip: $request->filled('kode_arsip') ? $request->string('kode_arsip')->toString() : null,
            status: $request->filled('status') ? $request->string('status')->toString() : null,
            search: $request->filled('search') ? $request->string('search')->toString() : null,
        ), 'surat-masuk-' . date('Y-m-d') . '.xlsx');
    }

    public function create(): View
    {
        $this->authorize('create', SuratMasuk::class);

        $kodeArsips = KodeArsip::where('aktif', true)->orderBy('kode')->get();

        return view('persuratan.surat-masuk.create', compact('kodeArsips'));
    }

    public function store(Request $request, PenomoranService $penomoran): RedirectResponse
    {
        $this->authorize('create', SuratMasuk::class);

        $validated = $this->validateSuratMasuk($request);

        if ($request->hasFile('file_scan')) {
            $validated['file_scan'] = $request->file('file_scan')->store('surat-masuk', 'uploads');
        }

        $surat = $penomoran->catatSuratMasuk($validated, Auth::id(), $request->ip());

        return redirect()
            ->route('persuratan.surat-masuk.show', $surat)
            ->with('success', "Surat masuk dicatat dengan Nomor Agenda #{$surat->no_agenda}/{$surat->tahun}.");
    }

    public function show(SuratMasuk $suratMasuk): View
    {
        $this->authorize('view', $suratMasuk);

        $suratMasuk->load(['pencatat', 'disposisi.dari', 'disposisi.kepada']);
        $users = User::where('aktif', true)->orderBy('name')->get();

        return view('persuratan.surat-masuk.show', compact('suratMasuk', 'users'));
    }

    public function edit(SuratMasuk $suratMasuk): View
    {
        $this->authorize('update', $suratMasuk);

        $kodeArsips = KodeArsip::where('aktif', true)->orderBy('kode')->get();

        return view('persuratan.surat-masuk.edit', compact('suratMasuk', 'kodeArsips'));
    }

    public function update(Request $request, SuratMasuk $suratMasuk): RedirectResponse
    {
        $this->authorize('update', $suratMasuk);

        $validated = $this->validateSuratMasuk($request);

        if ($request->hasFile('file_scan')) {
            if ($suratMasuk->file_scan && Storage::disk('uploads')->exists($suratMasuk->file_scan)) {
                Storage::disk('uploads')->delete($suratMasuk->file_scan);
            }
            $validated['file_scan'] = $request->file('file_scan')->store('surat-masuk', 'uploads');
        }

        $suratMasuk->update($validated);
        AuditLog::record('UBAH_SURAT_MASUK', 'surat_masuk', $suratMasuk->id, $validated);

        return redirect()
            ->route('persuratan.surat-masuk.show', $suratMasuk)
            ->with('success', 'Data surat masuk berhasil diperbarui.');
    }

    public function destroy(SuratMasuk $suratMasuk): RedirectResponse
    {
        $this->authorize('delete', $suratMasuk);

        if ($suratMasuk->file_scan && Storage::disk('uploads')->exists($suratMasuk->file_scan)) {
            Storage::disk('uploads')->delete($suratMasuk->file_scan);
        }

        $agenda = "#{$suratMasuk->no_agenda}/{$suratMasuk->tahun}";
        $id = $suratMasuk->id;
        $suratMasuk->delete();
        AuditLog::record('HAPUS_SURAT_MASUK', 'surat_masuk', $id, ['no_agenda' => $agenda]);

        return redirect()
            ->route('persuratan.surat-masuk.index')
            ->with('success', "Surat masuk {$agenda} berhasil dihapus.");
    }

    public function disposisi(Request $request, SuratMasuk $suratMasuk): RedirectResponse
    {
        $this->authorize('disposisi', $suratMasuk);

        $validated = $request->validate([
            'kepada_id' => ['required', 'exists:users,id'],
            'instruksi' => ['required', 'string'],
            'batas_waktu' => ['nullable', 'date'],
        ]);

        Disposisi::create([
            'surat_masuk_id' => $suratMasuk->id,
            'dari_id' => Auth::id(),
            'kepada_id' => (int) $validated['kepada_id'],
            'instruksi' => $validated['instruksi'],
            'batas_waktu' => $validated['batas_waktu'] ?? null,
            'status' => 'BARU',
        ]);

        $suratMasuk->update(['status' => SuratMasuk::STATUS_DIDISPOSISI]);
        AuditLog::record('DISPOSISI_SURAT_MASUK', 'surat_masuk', $suratMasuk->id, $validated);

        return back()->with('success', 'Disposisi berhasil dikirim.');
    }

    private function validateSuratMasuk(Request $request): array
    {
        return $request->validate([
            'nomor_surat_pengirim' => ['nullable', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:80'],
            'tanggal_surat' => ['nullable', 'date'],
            'tanggal_diterima' => ['required', 'date'],
            'pengirim' => ['required', 'string', 'max:255'],
            'nama_penerima' => ['nullable', 'string', 'max:120'],
            'perihal' => ['required', 'string'],
            'kode_arsip' => ['nullable', 'string', 'max:30'],
            'file_scan' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ]);
    }
}
