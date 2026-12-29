@extends('layouts.app')

@section('title', 'Pengaturan Penomoran · SI Perkantoran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Pengaturan Sistem Penomoran</h1>
        <p class="page-subtitle">Identitas satuan kerja, tahun aktif, dan template format nomor surat otomatis.</p>
    </div>
</div>

<div class="card">
    <form method="POST" action="{{ route('persuratan.pengaturan.update') }}" style="display:flex; flex-direction:column; gap:18px;">
        @csrf
        @method('PUT')

        <div class="grid-3">
            <div class="form-group">
                <label>Kode Satker *</label>
                <input type="text" name="kode_satker" value="{{ old('kode_satker', $settings['kode_satker']) }}" class="form-control font-mono" required>
            </div>
            <div class="form-group">
                <label>Tahun Aktif *</label>
                <input type="number" name="tahun_aktif" value="{{ old('tahun_aktif', $settings['tahun_aktif']) }}" class="form-control font-mono" required>
            </div>
            <div class="form-group">
                <label>Jumlah Digit Urut *</label>
                <input type="number" name="digit_urut" min="2" max="5" value="{{ old('digit_urut', $settings['digit_urut']) }}" class="form-control font-mono" required>
            </div>
        </div>

        <hr style="border:none; border-top:1px solid var(--border);">

        <div>
            <div class="card-title">Template Format Nomor</div>
            <div class="text-muted">Variabel yang tersedia: <code>{urut}</code>, <code>{satker}</code>, <code>{kode_arsip}</code>, <code>{tahun}</code></div>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label>Format Surat Keluar Umum *</label>
                <input type="text" name="format_surat_keluar" value="{{ old('format_surat_keluar', $settings['format_surat_keluar']) }}" class="form-control font-mono" required>
            </div>
            <div class="form-group">
                <label>Format Nota Dinas *</label>
                <input type="text" name="format_nota_dinas" value="{{ old('format_nota_dinas', $settings['format_nota_dinas']) }}" class="form-control font-mono" required>
            </div>
            <div class="form-group">
                <label>Format SK *</label>
                <input type="text" name="format_sk" value="{{ old('format_sk', $settings['format_sk']) }}" class="form-control font-mono" required>
            </div>
            <div class="form-group">
                <label>Format BAST *</label>
                <input type="text" name="format_bast" value="{{ old('format_bast', $settings['format_bast']) }}" class="form-control font-mono" required>
            </div>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label>Format Surat Tugas *</label>
                <input type="text" name="format_surat_tugas" value="{{ old('format_surat_tugas', $settings['format_surat_tugas']) }}" class="form-control font-mono" required>
            </div>
            <div class="form-group">
                <label>Format SPD *</label>
                <input type="text" name="format_spd" value="{{ old('format_spd', $settings['format_spd']) }}" class="form-control font-mono" required>
            </div>
        </div>

        <div>
            <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
        </div>
    </form>
</div>
@endsection
