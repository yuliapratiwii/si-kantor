@extends('layouts.app')

@section('title', 'Beban Kerja Pegawai · SI Perkantoran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Beban Kerja Pegawai</h1>
        <p class="page-subtitle">Dihitung otomatis hanya dari kegiatan yang berstatus <strong>Berjalan</strong>. Kegiatan yang telah selesai tetap tercatat di riwayat.</p>
    </div>
    <a href="{{ route('activities.create') }}" class="btn btn-primary">+ Tambah Kegiatan</a>
</div>

<div class="grid-3">
    <div class="card kpi-card">
        <div class="kpi-label">Rata-rata Beban Aktif</div>
        <div class="kpi-val">{{ $avgWorkload }} kegiatan</div>
        <div class="kpi-sub">Status berjalan per pegawai</div>
    </div>
    <div class="card kpi-card">
        <div class="kpi-label">Beban Aktif Tertinggi</div>
        <div class="kpi-val" style="color:var(--brand-primary);">{{ $maxWorkload }} kegiatan</div>
        <div class="kpi-sub">Keterlibatan aktif maksimum</div>
    </div>
    <div class="card kpi-card">
        <div class="kpi-label">Pegawai Beban Tinggi (≥ 4)</div>
        <div class="kpi-val" style="color:var(--warning);">{{ $highCount }} orang</div>
        <div class="kpi-sub">Kegiatan berjalan ≥ 4</div>
    </div>
</div>

<div class="card">
    <form method="GET" action="{{ route('workload.index') }}" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
        <input type="text" name="search" class="form-control" style="max-width:260px;" placeholder="Cari nama atau jabatan..." value="{{ request('search') }}">
        <select name="status" class="form-control" style="max-width:200px;">
            <option value="">Semua Status Beban</option>
            <option value="tinggi" @selected(request('status') === 'tinggi')>Tinggi (≥ 4 kegiatan)</option>
            <option value="sedang" @selected(request('status') === 'sedang')>Sedang (2–3 kegiatan)</option>
            <option value="normal" @selected(request('status') === 'normal')>Normal (0–1 kegiatan)</option>
        </select>
        <button type="submit" class="btn btn-secondary">Filter</button>
        @if(request()->hasAny(['search', 'status']))
            <a href="{{ route('workload.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>

    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Nama Pegawai</th>
                    <th>Kegiatan Berjalan</th>
                    <th>Tugas Aktif</th>
                    <th>Indikator Beban</th>
                    <th>Riwayat Lainnya</th>
                    <th>Status Beban</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    @php
                        $lvl = $user->workloadLevel($user->active_activities_count);
                        $pct = min(100, (int) round(($user->active_activities_count / max(4, $maxWorkload)) * 100));
                    @endphp
                    <tr onclick="window.location='{{ route('workload.show', $user) }}'" style="cursor:pointer;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''">
                        <td>
                            <a href="{{ route('workload.show', $user) }}" style="font-weight:700;color:var(--brand-primary);text-decoration:none;">
                                {{ $user->name }}
                            </a>
                            <div class="text-muted">{{ $user->jabatan ?? $user->role }}</div>
                        </td>
                        <td><strong>{{ $user->active_activities_count }} kegiatan</strong></td>
                        <td>
                            <strong>{{ $user->active_tasks_count }} tugas aktif</strong>
                            <div class="text-muted">{{ $user->completed_tasks_count }} selesai</div>
                        </td>
                        <td style="min-width:140px;">
                            <div class="progress-track">
                                <div class="progress-fill {{ $user->active_activities_count >= 4 ? 'warning' : '' }}" style="width:{{ $pct }}%"></div>
                            </div>
                        </td>
                        <td>
                            <span class="text-muted">
                                {{ $user->persiapan_count }} persiapan · {{ $user->selesai_count }} selesai
                            </span>
                        </td>
                        <td><span class="badge {{ $lvl['class'] }}">{{ $lvl['label'] }}</span></td>
                        <td onclick="event.stopPropagation()">
                            <a href="{{ route('workload.show', $user) }}" class="btn btn-sm btn-secondary">Detail</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
