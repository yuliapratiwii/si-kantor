@extends('layouts.app')

@section('title', 'Catat Surat Masuk · SI Perkantoran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Catat Surat Masuk</h1>
        <p class="page-subtitle">Nomor agenda otomatis per tahun akan dikunci saat disimpan.</p>
    </div>
    <a href="{{ route('persuratan.surat-masuk.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="card">
    <form method="POST" action="{{ route('persuratan.surat-masuk.store') }}" enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:16px;">
        @csrf
        <div class="form-row-2">
            <div class="form-group">
                <label>Nomor Surat dari Pengirim</label>
                <input type="text" name="nomor_surat_pengirim" value="{{ old('nomor_surat_pengirim') }}" class="form-control" placeholder="Ketik apa adanya sesuai surat fisik">
            </div>
            <div class="form-group">
                <label>Kategori Surat Masuk *</label>
                <select name="kategori" class="form-control" required>
                    @foreach(App\Models\SuratMasuk::KATEGORI_LIST as $k => $lbl)
                        <option value="{{ $k }}" @selected(old('kategori', 'Lainnya') === $k)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label>Tanggal Surat</label>
                <input type="date" name="tanggal_surat" value="{{ old('tanggal_surat', date('Y-m-d')) }}" class="form-control">
            </div>
            <div class="form-group">
                <label>Tanggal Diterima *</label>
                <input type="date" name="tanggal_diterima" value="{{ old('tanggal_diterima', date('Y-m-d')) }}" class="form-control" required>
            </div>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label>Pengirim / Instansi *</label>
                <input type="text" name="pengirim" value="{{ old('pengirim') }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Nama Penerima di Kantor</label>
                <input type="text" name="nama_penerima" value="{{ old('nama_penerima') }}" class="form-control">
            </div>
        </div>

        <div class="form-group">
            <label>Perihal / Isi Surat *</label>
            <textarea name="perihal" rows="3" class="form-control" required>{{ old('perihal') }}</textarea>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label>Kode Arsip (Opsional)</label>
                <input type="text" name="kode_arsip" list="kode-arsip-list" value="{{ old('kode_arsip') }}" class="form-control" placeholder="Pilih atau ketik kode arsip...">
                <datalist id="kode-arsip-list">
                    @foreach($kodeArsips as $ka)
                        <option value="{{ $ka->kode }}">{{ $ka->kode }} — {{ $ka->uraian }}</option>
                    @endforeach
                </datalist>
            </div>
            <div class="form-group">
                <label>Unggah Scan PDF (Maks 10MB)</label>
                <input type="file" name="file_scan" accept="application/pdf" class="form-control">
            </div>
        </div>

        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-primary">Simpan Surat Masuk</button>
            <a href="{{ route('persuratan.surat-masuk.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
