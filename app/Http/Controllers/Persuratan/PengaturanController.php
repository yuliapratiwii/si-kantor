<?php

namespace App\Http\Controllers\Persuratan;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Pengaturan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengaturanController extends Controller
{
    public function edit(): View
    {
        $this->authorize('viewAny', Pengaturan::class);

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

        return view('persuratan.pengaturan.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $this->authorize('viewAny', Pengaturan::class);

        $validated = $request->validate([
            'kode_satker' => ['required', 'string', 'max:20'],
            'tahun_aktif' => ['required', 'integer', 'min:2020', 'max:2100'],
            'digit_urut' => ['required', 'integer', 'min:2', 'max:5'],
            'format_surat_keluar' => ['required', 'string', 'max:120'],
            'format_nota_dinas' => ['required', 'string', 'max:120'],
            'format_sk' => ['required', 'string', 'max:120'],
            'format_bast' => ['required', 'string', 'max:120'],
            'format_surat_tugas' => ['required', 'string', 'max:120'],
            'format_spd' => ['required', 'string', 'max:120'],
        ]);

        foreach ($validated as $kunci => $nilai) {
            Pengaturan::setValue($kunci, (string) $nilai);
        }

        AuditLog::record('UPDATE_PENGATURAN', 'pengaturan', null, $validated);

        return redirect()
            ->route('persuratan.kode-arsip.index', ['tab' => 'pengaturan'])
            ->with('success', 'Pengaturan sistem penomoran persuratan berhasil disimpan.');
    }
}
