@extends('layouts.app')

@section('title', 'Tambah Kegiatan · SI Perkantoran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Tambah Kegiatan Baru</h1>
        <p class="page-subtitle">Isi rincian kegiatan dan pilih pegawai yang terlibat di dalamnya.</p>
    </div>
    <a href="{{ route('activities.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<form method="POST" action="{{ route('activities.store') }}" style="display:flex;flex-direction:column;gap:18px;">
    @csrf
    @include('activities._form')
    <div style="display:flex;justify-content:flex-end;gap:10px;">
        <a href="{{ route('activities.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan Kegiatan</button>
    </div>
</form>
@endsection
