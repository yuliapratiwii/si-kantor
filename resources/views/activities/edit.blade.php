@extends('layouts.app')

@section('title', 'Edit Kegiatan · SI Perkantoran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Edit Kegiatan: {{ $activity->nama_kegiatan }}</h1>
        <p class="page-subtitle">Perbarui rincian kegiatan atau ubah daftar pegawai yang terlibat.</p>
    </div>
    <a href="{{ route('activities.show', $activity) }}" class="btn btn-secondary">← Kembali</a>
</div>

<form method="POST" action="{{ route('activities.update', $activity) }}" style="display:flex;flex-direction:column;gap:18px;">
    @csrf
    @method('PUT')
    @include('activities._form')
    <div style="display:flex;justify-content:flex-end;gap:10px;">
        <a href="{{ route('activities.show', $activity) }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </div>
</form>
@endsection
