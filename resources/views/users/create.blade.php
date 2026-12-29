@extends('layouts.app')

@section('title', 'Tambah User · SI Perkantoran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Tambah User / Pegawai Baru</h1>
        <p class="page-subtitle">Buat akun baru dan tentukan role aksesnya.</p>
    </div>
    <a href="{{ route('users.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<form method="POST" action="{{ route('users.store') }}" style="display:flex;flex-direction:column;gap:18px;">
    @csrf
    @include('users._form')
    <div style="display:flex;justify-content:flex-end;gap:10px;">
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan User</button>
    </div>
</form>
@endsection
