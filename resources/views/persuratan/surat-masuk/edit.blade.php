@extends('layouts.app')

@section('title', 'Ubah Surat Masuk · SI Perkantoran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Ubah Surat Masuk #{{ $suratMasuk->no_agenda }}/{{ $suratMasuk->tahun }}</h1>
        <p class="page-subtitle">Perbarui informasi pencatatan surat masuk.</p>
    </div>
    <a href="{{ route('persuratan.surat-masuk.show', $suratMasuk) }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="card">
    <form method="POST" action="{{ route('persuratan.surat-masuk.update', $suratMasuk) }}" enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:16px;">
        @csrf
        @method('PUT')

        <div class="form-row-2">
            <div class="form-group">
                <label>Nomor Surat dari Pengirim</label>
                <input type="text" name="nomor_surat_pengirim" value="{{ old('nomor_surat_pengirim', $suratMasuk->nomor_surat_pengirim) }}" class="form-control">
            </div>
            <div class="form-group">
                <label>Kategori Surat Masuk *</label>
                <select name="kategori" class="form-control" required>
                    @foreach(App\Models\SuratMasuk::KATEGORI_LIST as $k => $lbl)
                        <option value="{{ $k }}" @selected(old('kategori', $suratMasuk->kategori) === $k)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label>Tanggal Surat</label>
                <input type="date" name="tanggal_surat" value="{{ old('tanggal_surat', $suratMasuk->tanggal_surat?->format('Y-m-d')) }}" class="form-control">
            </div>
            <div class="form-group">
                <label>Tanggal Diterima *</label>
                <input type="date" name="tanggal_diterima" value="{{ old('tanggal_diterima', $suratMasuk->tanggal_diterima?->format('Y-m-d')) }}" class="form-control" required>
            </div>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label>Pengirim / Instansi *</label>
                <input type="text" name="pengirim" value="{{ old('pengirim', $suratMasuk->pengirim) }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Nama Penerima di Kantor</label>
                <input type="text" name="nama_penerima" value="{{ old('nama_penerima', $suratMasuk->nama_penerima) }}" class="form-control">
            </div>
        </div>

        <div class="form-group">
            <label>Perihal / Isi Surat *</label>
            <textarea name="perihal" rows="3" class="form-control" required>{{ old('perihal', $suratMasuk->perihal) }}</textarea>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label>Kode Arsip (Opsional)</label>
                <input type="text" name="kode_arsip" list="kode-arsip-list" value="{{ old('kode_arsip', $suratMasuk->kode_arsip) }}" class="form-control">
                <datalist id="kode-arsip-list">
                    @foreach($kodeArsips as $ka)
                        <option value="{{ $ka->kode }}">{{ $ka->kode }} — {{ $ka->uraian }}</option>
                    @endforeach
                </datalist>
            </div>
            <div class="form-group">
                <label>Ganti Scan PDF (Opsional)</label>
                <input type="file" name="file_scan" accept="application/pdf" class="form-control">
                @if($suratMasuk->file_scan)
                    <span class="text-muted">File saat ini: <a href="{{ route('uploads.show', $suratMasuk->file_scan) }}" target="_blank">Lihat PDF</a></span>
                @endif
            </div>
        </div>

        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('persuratan.surat-masuk.show', $suratMasuk) }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
