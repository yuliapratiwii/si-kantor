@extends('layouts.app')

@section('title', 'Ubah Surat Keluar · SI Perkantoran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title font-mono">Ubah {{ $suratKeluar->nomor_lengkap }}</h1>
        <p class="page-subtitle">{{ $suratKeluar->jenis }}</p>
    </div>
    <a href="{{ route('persuratan.surat-keluar.show', $suratKeluar) }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="card">
    <form method="POST" action="{{ route('persuratan.surat-keluar.update', $suratKeluar) }}" enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:16px;">
        @csrf
        @method('PUT')

        <div class="form-row-2">
            <div class="form-group">
                <label>Tanggal Surat *</label>
                <input type="date" name="tanggal_surat" value="{{ old('tanggal_surat', $suratKeluar->tanggal_surat?->format('Y-m-d')) }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Kode Arsip *</label>
                <input type="text" name="kode_arsip" list="kode-arsip-list" value="{{ old('kode_arsip', $suratKeluar->kode_arsip) }}" class="form-control font-mono" required>
                <datalist id="kode-arsip-list">
                    @foreach($kodeArsips as $ka)
                        <option value="{{ $ka->kode }}">{{ $ka->kode }} — {{ $ka->uraian }}</option>
                    @endforeach
                </datalist>
            </div>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label>Nama Penyusun *</label>
                <input type="text" name="penyusun_nama" list="pegawai-list" value="{{ old('penyusun_nama', $suratKeluar->penyusun_nama) }}" class="form-control" required>
                <datalist id="pegawai-list">
                    @foreach($users as $u)
                        <option value="{{ $u->name }}">
                    @endforeach
                </datalist>
            </div>
            <div class="form-group">
                <label>Sifat</label>
                <select name="sifat" class="form-control">
                    @foreach(['Biasa','Penting','Segera','Rahasia'] as $sf)
                        <option value="{{ $sf }}" @selected(old('sifat', $suratKeluar->sifat ?? 'Biasa') === $sf)>{{ $sf }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Perihal *</label>
            <textarea name="perihal" rows="2" class="form-control" required>{{ old('perihal', $suratKeluar->perihal) }}</textarea>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label>Alamat / Tujuan Surat (Yth.)</label>
                <input type="text" name="alamat_tujuan" value="{{ old('alamat_tujuan', $suratKeluar->alamat_tujuan) }}" class="form-control">
            </div>
            <div class="form-group">
                <label>Tempat Tujuan</label>
                <input type="text" name="tempat_tujuan" value="{{ old('tempat_tujuan', $suratKeluar->tempat_tujuan) }}" class="form-control">
            </div>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label>Lampiran</label>
                <input type="text" name="lampiran" value="{{ old('lampiran', $suratKeluar->lampiran) }}" class="form-control">
            </div>
            <div class="form-group">
                <label>Jabatan Penandatangan</label>
                <input type="text" name="penandatangan_jabatan" value="{{ old('penandatangan_jabatan', $suratKeluar->penandatangan_jabatan) }}" class="form-control">
            </div>
        </div>

        <div class="form-group">
            <label>Nama Penandatangan</label>
            <input type="text" name="penandatangan_nama" value="{{ old('penandatangan_nama', $suratKeluar->penandatangan_nama) }}" class="form-control">
        </div>

        <div class="form-group">
            <label>Isi Surat</label>
            <textarea name="isi_surat" rows="8" class="form-control">{{ old('isi_surat', $suratKeluar->isi_surat) }}</textarea>
        </div>

        <div class="form-group">
            <label>Tembusan Yth.</label>
            <textarea name="tembusan" rows="2" class="form-control">{{ old('tembusan', $suratKeluar->tembusan) }}</textarea>
        </div>

        <div class="form-group">
            <label>Unggah Scan PDF Bertanda Tangan (Opsional, Maks 10MB)</label>
            <input type="file" name="file_scan" accept="application/pdf" class="form-control">
            @if($suratKeluar->file_scan)
                <span class="text-muted">File saat ini: <a href="{{ route('uploads.show', $suratKeluar->file_scan) }}" target="_blank">Lihat Scan PDF</a></span>
            @endif
        </div>

        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('persuratan.surat-keluar.show', $suratKeluar) }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
