@extends('layouts.app')

@section('title', 'Edit User · SI Perkantoran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Edit User: {{ $user->name }}</h1>
        <p class="page-subtitle">Perbarui data pegawai, role, status, atau reset kata sandi.</p>
    </div>
    <a href="{{ route('users.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<form method="POST" action="{{ route('users.update', $user) }}" style="display:flex;flex-direction:column;gap:18px;">
    @csrf
    @method('PUT')
    @include('users._form')
    <div style="display:flex;justify-content:flex-end;gap:10px;">
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </div>
</form>
@endsection
