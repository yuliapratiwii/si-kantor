@extends('layouts.app')

@section('title', 'Kelola User & Pegawai · SI Perkantoran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Kelola User & Pegawai</h1>
        <p class="page-subtitle">Khusus Admin: Tambah, ubah, atur role, dan kelola akun pegawai BPS Kota Lubuklinggau.</p>
    </div>
    <a href="{{ route('users.create') }}" class="btn btn-primary">+ Tambah User</a>
</div>

<div class="grid-3">
    <div class="card kpi-card">
        <div class="kpi-label">Total Akun Terdaftar</div>
        <div class="kpi-val">{{ $totalUsers }}</div>
        <div class="kpi-sub">Semua role</div>
    </div>
    <div class="card kpi-card">
        <div class="kpi-label">Status Aktif</div>
        <div class="kpi-val" style="color:var(--success);">{{ $activeUsers }}</div>
        <div class="kpi-sub">Dapat login ke sistem</div>
    </div>
    <div class="card kpi-card">
        <div class="kpi-label">Akun Admin (ADMIN / ADMIN_TU)</div>
        <div class="kpi-val" style="color:var(--brand-primary);">{{ $adminCount }}</div>
        <div class="kpi-sub">Memiliki akses kelola user</div>
    </div>
</div>

<div class="card">
    <form method="GET" action="{{ route('users.index') }}" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
        <input type="text" name="search" class="form-control" style="max-width:260px;" placeholder="Cari nama, NIP, email, jabatan..." value="{{ request('search') }}">
        <select name="role" class="form-control" style="max-width:160px;">
            <option value="">Semua Role</option>
            <option value="PEGAWAI" @selected(request('role') === 'PEGAWAI')>PEGAWAI</option>
            <option value="ADMIN_TU" @selected(request('role') === 'ADMIN_TU')>ADMIN_TU</option>
            <option value="KEPALA" @selected(request('role') === 'KEPALA')>KEPALA</option>
            <option value="ADMIN" @selected(request('role') === 'ADMIN')>ADMIN</option>
        </select>
        <select name="status" class="form-control" style="max-width:150px;">
            <option value="">Semua Status</option>
            <option value="Aktif" @selected(request('status') === 'Aktif')>Aktif</option>
            <option value="Nonaktif" @selected(request('status') === 'Nonaktif')>Nonaktif</option>
        </select>
        <button type="submit" class="btn btn-secondary">Filter</button>
        @if(request()->hasAny(['search', 'role', 'status']))
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>

    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Nama & Email</th>
                    <th>NIP</th>
                    <th>Jabatan & Golongan</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Kegiatan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <strong>{{ $user->name }}</strong>
                            <div class="text-muted">{{ $user->email }}</div>
                        </td>
                        <td>{{ $user->nip ?: '-' }}</td>
                        <td>
                            <div>{{ $user->jabatan ?: '-' }}</div>
                            <div class="text-muted">Gol: {{ $user->golongan ?: '-' }}</div>
                        </td>
                        <td>
                            @php
                                $roleCls = match($user->role) {
                                    'ADMIN', 'ADMIN_TU' => 'badge-warning',
                                    'KEPALA' => 'badge-success',
                                    default => 'badge-info',
                                };
                            @endphp
                            <span class="badge {{ $roleCls }}">{{ $user->role }}</span>
                        </td>
                        <td>
                            <span class="badge {{ $user->status === 'Aktif' ? 'badge-success' : 'badge-danger' }}">{{ $user->status }}</span>
                        </td>
                        <td>{{ $user->activities_count }}</td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-secondary">Edit</a>
                                @if($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Hapus user {{ $user->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;color:var(--text-muted);padding:24px;">
                            Tidak ada data user yang sesuai filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
