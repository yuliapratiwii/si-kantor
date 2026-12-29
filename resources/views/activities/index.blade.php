@extends('layouts.app')

@section('title', 'Daftar Kegiatan · SI Perkantoran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Daftar Kegiatan</h1>
        <p class="page-subtitle">Admin dan Pegawai dapat menambahkan kegiatan, rincian, serta anggota yang terlibat.</p>
    </div>
    <a href="{{ route('activities.create') }}" class="btn btn-primary">+ Tambah Kegiatan</a>
</div>

<div class="grid-4">
    <a href="{{ route('activities.index') }}" class="card kpi-card" style="text-decoration:none;color:inherit;">
        <div class="kpi-label">Total Kegiatan</div>
        <div class="kpi-val">{{ $totalActivities }}</div>
        <div class="kpi-sub">Terdaftar di sistem</div>
    </a>
    <a href="{{ route('activities.index', ['status' => 'berjalan']) }}" class="card kpi-card" style="text-decoration:none;color:inherit;">
        <div class="kpi-label">Kegiatan Berjalan</div>
        <div class="kpi-val" style="color:var(--brand-primary);">{{ $runningActivities }}</div>
        <div class="kpi-sub">Klik untuk filter berjalan</div>
    </a>
    <a href="{{ route('workload.index') }}" class="card kpi-card" style="text-decoration:none;color:inherit;">
        <div class="kpi-label">Total Pegawai</div>
        <div class="kpi-val">{{ $totalEmployees }}</div>
        <div class="kpi-sub">Lihat beban kerja pegawai</div>
    </a>
    <a href="{{ route('workload.index', ['status' => 'tinggi']) }}" class="card kpi-card" style="text-decoration:none;color:inherit;">
        <div class="kpi-label">Pegawai Beban Tinggi</div>
        <div class="kpi-val" style="color:var(--warning);">{{ $highWorkloadCount }}</div>
        <div class="kpi-sub">Terlibat ≥ 4 kegiatan berjalan</div>
    </a>
</div>

<div class="card">
    <form method="GET" action="{{ route('activities.index') }}" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
        <input type="text" name="search" class="form-control" style="max-width:280px;" placeholder="Cari nama kegiatan atau tim..." value="{{ request('search') }}">
        <select name="status" class="form-control" style="max-width:180px;">
            <option value="">Semua Status</option>
            <option value="persiapan" @selected(request('status') === 'persiapan')>Persiapan</option>
            <option value="berjalan" @selected(request('status') === 'berjalan')>Berjalan</option>
            <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
        </select>
        <button type="submit" class="btn btn-secondary">Filter</button>
        @if(request()->hasAny(['search', 'status']))
            <a href="{{ route('activities.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>

    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Nama Kegiatan</th>
                    <th>Tim Kerja</th>
                    <th>Ketua Tim</th>
                    <th>Jadwal</th>
                    <th>Total Anggota</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($activities as $activity)
                    <tr onclick="window.location='{{ route('activities.show', $activity) }}'" style="cursor:pointer;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''">
                        <td>
                            <a href="{{ route('activities.show', $activity) }}" style="font-weight:700;color:var(--brand-primary);text-decoration:none;">
                                {{ $activity->nama_kegiatan }}
                            </a>
                            <div class="text-muted">Dibuat oleh: {{ $activity->creator?->name ?? '-' }}</div>
                        </td>
                        <td>{{ $activity->tim_kerja ?? '-' }}</td>
                        <td><strong>{{ $activity->ketuaTim?->name ?? '-' }}</strong></td>
                        <td>
                            {{ $activity->tanggal_mulai->format('d M Y') }}<br>
                            <span class="text-muted">s/d {{ $activity->tanggal_selesai->format('d M Y') }}</span>
                        </td>
                        <td><span class="badge badge-neutral">{{ $activity->members->count() }} orang</span></td>
                        <td>
                            @php
                                $badgeClass = match($activity->status) {
                                    'selesai' => 'badge-success',
                                    'persiapan' => 'badge-warning',
                                    default => 'badge-info',
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ ucfirst($activity->status) }}</span>
                        </td>
                        <td onclick="event.stopPropagation()">
                            <div style="display:flex;gap:6px;">
                                <a href="{{ route('activities.show', $activity) }}" class="btn btn-sm btn-secondary">Detail</a>
                                @if(auth()->user()->isAdmin() || $activity->ketua_tim_id === auth()->id())
                                    <a href="{{ route('activities.edit', $activity) }}" class="btn btn-sm btn-secondary">Edit</a>
                                    <form method="POST" action="{{ route('activities.destroy', $activity) }}" onsubmit="return confirm('Hapus kegiatan {{ $activity->nama_kegiatan }}?')">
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
                            Belum ada kegiatan. Klik <strong>+ Tambah Kegiatan</strong> untuk membuat kegiatan baru.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
