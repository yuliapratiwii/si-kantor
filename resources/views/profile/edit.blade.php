@extends('layouts.app')

@section('title', 'Profil Saya · SI Perkantoran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Profil & Pengaturan Akun</h1>
        <p class="page-subtitle">Perbarui data diri atau ubah kata sandi akun Anda.</p>
    </div>
    <span class="badge badge-info">Role: {{ $user->role }}</span>
</div>

<form method="POST" action="{{ route('profile.update') }}" style="display:flex;flex-direction:column;gap:18px;">
    @csrf
    @method('PUT')

    <div class="card">
        <h3 class="card-title">Data Pegawai</h3>
        <div class="form-row-2">
            <div class="form-group">
                <label for="name">Nama Lengkap *</label>
                <input id="name" name="name" class="form-control" required value="{{ old('name', $user->name) }}">
            </div>
            <div class="form-group">
                <label for="email">Email *</label>
                <input id="email" name="email" type="email" class="form-control" required value="{{ old('email', $user->email) }}">
            </div>
        </div>
        <div class="form-row-2">
            <div class="form-group">
                <label for="nip">NIP</label>
                <input id="nip" name="nip" class="form-control" value="{{ old('nip', $user->nip) }}">
            </div>
            <div class="form-group">
                <label for="jabatan">Jabatan</label>
                <input id="jabatan" name="jabatan" class="form-control" value="{{ old('jabatan', $user->jabatan) }}">
            </div>
        </div>
        <div class="form-group" style="max-width:300px;">
            <label for="golongan">Golongan</label>
            <input id="golongan" name="golongan" class="form-control" value="{{ old('golongan', $user->golongan) }}">
        </div>
    </div>

    <div class="card">
        <h3 class="card-title">Ubah Kata Sandi</h3>
        <p class="text-muted">Kosongkan kolom di bawah ini jika Anda tidak ingin mengubah kata sandi.</p>
        <div class="form-group" style="max-width:380px;">
            <label for="current_password">Kata Sandi Saat Ini</label>
            <input id="current_password" name="current_password" type="password" class="form-control" placeholder="Wajib diisi jika mengganti sandi">
        </div>
        <div class="form-row-2">
            <div class="form-group">
                <label for="new_password">Kata Sandi Baru</label>
                <input id="new_password" name="new_password" type="password" class="form-control" placeholder="Minimal 6 karakter">
            </div>
            <div class="form-group">
                <label for="new_password_confirmation">Konfirmasi Kata Sandi Baru</label>
                <input id="new_password_confirmation" name="new_password_confirmation" type="password" class="form-control" placeholder="Ulangi kata sandi baru">
            </div>
        </div>
    </div>

    <div style="display:flex;justify-content:flex-end;">
        <button type="submit" class="btn btn-primary">Simpan Perubahan Akun</button>
    </div>
</form>
@endsection
