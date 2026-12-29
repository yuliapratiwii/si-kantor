<?php

namespace App\Http\Controllers\Persuratan;

use App\Exports\KodeArsipTemplateExport;
use App\Http\Controllers\Controller;
use App\Imports\KodeArsipImport;
use App\Models\KodeArsip;
use App\Models\Pengaturan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class KodeArsipController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', KodeArsip::class);

        $query = KodeArsip::query()->orderBy('kode');

        if ($request->filled('aktif')) {
            $query->where('aktif', $request->input('aktif') === '1');
        }
        if ($request->filled('search')) {
            $s = $request->string('search');
            $query->where(function ($q) use ($s) {
                $q->where('kode', 'like', "%{$s}%")
                    ->orWhere('uraian', 'like', "%{$s}%")
                    ->orWhere('kategori', 'like', "%{$s}%");
            });
        }

        $kodeArsips = $query->paginate(20)->withQueryString();

        $settings = [];
        if (Auth::user()?->isAdmin()) {
            $settings = [
                'kode_satker' => Pengaturan::getValue('kode_satker', '16740'),
                'tahun_aktif' => Pengaturan::getValue('tahun_aktif', '2026'),
                'digit_urut' => Pengaturan::getValue('digit_urut', '3'),
                'format_surat_keluar' => Pengaturan::getValue('format_surat_keluar', 'B-{urut}/{satker}/{kode_arsip}/{tahun}'),
                'format_nota_dinas' => Pengaturan::getValue('format_nota_dinas', '{urut}/{satker}/{kode_arsip}/{tahun}'),
                'format_sk' => Pengaturan::getValue('format_sk', 'SK-{urut}/{satker}/{kode_arsip}/{tahun}'),
                'format_bast' => Pengaturan::getValue('format_bast', '{urut}/BAST-BMN/{satker}/{tahun}'),
                'format_surat_tugas' => Pengaturan::getValue('format_surat_tugas', '{urut}/{satker}/{kode_arsip}/{tahun}'),
                'format_spd' => Pengaturan::getValue('format_spd', '{urut}/{satker}/SPD/{kode_arsip}/{tahun}'),
            ];
        }

        return view('persuratan.kode-arsip.index', compact('kodeArsips', 'settings'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', KodeArsip::class);

        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:30', 'unique:kode_arsip,kode'],
            'uraian' => ['required', 'string', 'max:255'],
            'kategori' => ['nullable', 'string', 'max:80'],
        ]);

        $kode = strtoupper(trim($validated['kode']));
        KodeArsip::create([
            'kode' => $kode,
            'uraian' => trim($validated['uraian']),
            'kategori' => ! empty($validated['kategori']) ? trim($validated['kategori']) : substr($kode, 0, 2),
            'aktif' => true,
        ]);

        Cache::forget('kode_arsip_initial_40');

        return back()->with('success', "Kode Arsip {$kode} berhasil ditambahkan.");
    }

    public function update(Request $request, KodeArsip $kodeArsip): RedirectResponse
    {
        $this->authorize('update', $kodeArsip);

        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:30', Rule::unique('kode_arsip', 'kode')->ignore($kodeArsip->id)],
            'uraian' => ['required', 'string', 'max:255'],
            'kategori' => ['nullable', 'string', 'max:80'],
            'aktif' => ['nullable', 'boolean'],
        ]);

        $kode = strtoupper(trim($validated['kode']));
        $kodeArsip->update([
            'kode' => $kode,
            'uraian' => trim($validated['uraian']),
            'kategori' => ! empty($validated['kategori']) ? trim($validated['kategori']) : substr($kode, 0, 2),
            'aktif' => $request->boolean('aktif'),
        ]);

        Cache::forget('kode_arsip_initial_40');

        return back()->with('success', "Kode Arsip {$kode} berhasil diperbarui.");
    }

    public function destroy(KodeArsip $kodeArsip): RedirectResponse
    {
        $this->authorize('delete', $kodeArsip);

        $kode = $kodeArsip->kode;
        $kodeArsip->delete();
        Cache::forget('kode_arsip_initial_40');

        return back()->with('success', "Kode Arsip {$kode} berhasil dihapus.");
    }

    public function template(): BinaryFileResponse
    {
        $this->authorize('viewAny', KodeArsip::class);

        return Excel::download(new KodeArsipTemplateExport(), 'template-kode-arsip.xlsx');
    }

    public function import(Request $request): RedirectResponse
    {
        $this->authorize('create', KodeArsip::class);

        $request->validate([
            'file_excel' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ]);

        Excel::import(new KodeArsipImport(), $request->file('file_excel'));
        Cache::forget('kode_arsip_initial_40');

        return back()->with('success', 'Kode Arsip berhasil diimpor dari Excel.');
    }
}
