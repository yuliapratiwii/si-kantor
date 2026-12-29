@extends('layouts.app')

@section('title', 'Beban Kerja ' . $user->name . ' · SI Perkantoran')

@section('content')
@php $lvl = $user->workloadLevel($activeActivities->count()); @endphp

<div class="page-header">
    <div>
        <h1 class="page-title">Beban Kerja: {{ $user->name }}</h1>
        <p class="page-subtitle">{{ $user->jabatan ?? $user->role }} · {{ $user->email }}</p>
    </div>
    <a href="{{ route('workload.index') }}" class="btn btn-secondary">← Kembali ke Beban Kerja</a>
</div>

<div class="grid-3">
    <div class="card kpi-card">
        <div class="kpi-label">Kegiatan Berjalan</div>
        <div class="kpi-val">{{ $activeActivities->count() }} kegiatan</div>
        <div class="kpi-sub">{{ $activeTasks->count() }} tugas aktif sedang berjalan</div>
    </div>
    <div class="card kpi-card">
        <div class="kpi-label">Menjadi Ketua Tim</div>
        <div class="kpi-val">{{ $user->chairedActivities->count() }} kegiatan</div>
        <div class="kpi-sub">Sebagai penanggung jawab tim</div>
    </div>
    <div class="card kpi-card">
        <div class="kpi-label">Status Beban Kerja</div>
        <div><span class="badge {{ $lvl['class'] }}">{{ $lvl['label'] }}</span></div>
        <div class="kpi-sub">Normal (0-1), Sedang (2-3), Tinggi (≥ 4)</div>
    </div>
</div>

<div class="card">
    <h3 class="card-title">Kegiatan Berjalan (Dihitung dalam Beban Kerja)</h3>
    <table>
        <thead>
            <tr>
                <th>Nama Kegiatan</th>
                <th>Tim Kerja & Ketua Tim</th>
                <th>Peran</th>
                <th>Catatan Tugas</th>
                <th>Jadwal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($activeActivities as $act)
                <tr>
                    <td><strong>{{ $act->nama_kegiatan }}</strong></td>
                    <td>
                        <div>{{ $act->tim_kerja ?? '-' }}</div>
                        <div class="text-muted">Ketua: {{ $act->ketuaTim?->name ?? '-' }}</div>
                    </td>
                    <td><span class="badge badge-neutral">{{ $act->pivot->peran }}</span></td>
                    <td>{{ $act->pivot->catatan_tugas ?: '-' }}</td>
                    <td>{{ $act->tanggal_mulai->format('d M') }} – {{ $act->tanggal_selesai->format('d M Y') }}</td>
                    <td><a href="{{ route('activities.show', $act) }}" class="btn btn-sm btn-secondary">Lihat Kegiatan</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;color:var(--text-muted);padding:20px;">
                        Tidak ada kegiatan berjalan untuk {{ $user->name }}.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="card">
    <h3 class="card-title">Tugas Aktif yang Sedang Dikerjakan ({{ $activeTasks->count() }})</h3>
    <table>
        <thead>
            <tr>
                <th>Judul Tugas</th>
                <th>Kegiatan</th>
                <th>Target</th>
                <th>Progres</th>
                <th>Tenggat</th>
            </tr>
        </thead>
        <tbody>
            @forelse($activeTasks as $t)
                <tr>
                    <td><strong>{{ $t->judul_tugas }}</strong></td>
                    <td><a href="{{ route('activities.show', $t->activity) }}" style="color:var(--brand-primary);text-decoration:none;font-weight:600;">{{ $t->activity?->nama_kegiatan ?? '-' }}</a></td>
                    <td>{{ $t->target ?: '-' }}</td>
                    <td><strong>{{ $t->progres }}%</strong></td>
                    <td>{{ $t->tenggat ? $t->tenggat->format('d M Y') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;color:var(--text-muted);padding:16px;">
                        Tidak ada tugas aktif untuk {{ $user->name }}.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="card">
    <h3 class="card-title">Riwayat Kegiatan Lainnya (Persiapan / Selesai)</h3>
    <table>
        <thead>
            <tr>
                <th>Nama Kegiatan</th>
                <th>Peran</th>
                <th>Jadwal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($historyActivities as $act)
                <tr>
                    <td><strong>{{ $act->nama_kegiatan }}</strong></td>
                    <td><span class="badge badge-neutral">{{ $act->pivot->peran }}</span></td>
                    <td>{{ $act->tanggal_mulai->format('d M') }} – {{ $act->tanggal_selesai->format('d M Y') }}</td>
                    <td><span class="badge {{ $act->status === 'selesai' ? 'badge-success' : 'badge-warning' }}">{{ ucfirst($act->status) }}</span></td>
                    <td><a href="{{ route('activities.show', $act) }}" class="btn btn-sm btn-secondary">Lihat Log</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;color:var(--text-muted);padding:16px;">
                        Belum ada riwayat kegiatan lainnya.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
