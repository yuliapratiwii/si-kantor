@extends('layouts.app')

@section('title', $activity->nama_kegiatan . ' · SI Perkantoran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $activity->nama_kegiatan }}</h1>
        <p class="page-subtitle">{{ $activity->tim_kerja ?? 'BPS Kota Lubuklinggau' }} · Ketua Tim: {{ $activity->ketuaTim?->name ?? '-' }}</p>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('activities.index') }}" class="btn btn-secondary">← Kembali</a>
        @if(auth()->user()->isAdmin() || $activity->ketua_tim_id === auth()->id())
            <a href="{{ route('activities.edit', $activity) }}" class="btn btn-primary">Edit Kegiatan & Anggota</a>
            <form method="POST" action="{{ route('activities.destroy', $activity) }}" onsubmit="return confirm('Hapus kegiatan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
        @endif
    </div>
</div>

<div class="grid-3">
    <div class="card kpi-card">
        <div class="kpi-label">Jadwal Pelaksanaan</div>
        <div style="font-size:16px;font-weight:700;">
            {{ $activity->tanggal_mulai->format('d M Y') }} – {{ $activity->tanggal_selesai->format('d M Y') }}
        </div>
        <div class="kpi-sub">Dibuat oleh {{ $activity->creator?->name ?? '-' }}</div>
    </div>
    <div class="card kpi-card">
        <div class="kpi-label">Status Kegiatan</div>
        <div>
            @php
                $badgeClass = match($activity->status) {
                    'selesai' => 'badge-success',
                    'persiapan' => 'badge-warning',
                    default => 'badge-info',
                };
            @endphp
            <span class="badge {{ $badgeClass }}">{{ ucfirst($activity->status) }}</span>
        </div>
        <div class="kpi-sub">
            {{ $activity->status === 'berjalan' ? 'Dihitung ke beban kerja aktif' : 'Tidak dihitung ke beban kerja aktif' }}
        </div>
    </div>
    <div class="card kpi-card">
        <div class="kpi-label">Jumlah Pegawai Terlibat</div>
        <div class="kpi-val">{{ $activity->members->count() }} orang</div>
        <div class="kpi-sub">Hanya Ketua Tim yang dapat mengedit</div>
    </div>
</div>

<div class="card">
    <h3 class="card-title">Rincian Kegiatan</h3>
    <p style="font-size:13.5px;color:var(--text-secondary);">
        {{ $activity->rincian_kegiatan ?: 'Tidak ada rincian tambahan.' }}
    </p>
</div>

<div class="card">
    <h3 class="card-title">Anggota yang Terlibat dalam Kegiatan Ini</h3>
    <table>
        <thead>
            <tr>
                <th>Nama Pegawai</th>
                <th>Peran di Kegiatan</th>
                <th>Catatan Tugas</th>
                <th>Beban Kerja Aktif Saat Ini</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($activity->members as $member)
                @php $lvl = $member->workloadLevel($member->active_activities_count); @endphp
                <tr>
                    <td>
                        <strong>{{ $member->name }}</strong>
                        <div class="text-muted">{{ $member->jabatan ?? $member->email }}</div>
                    </td>
                    <td><span class="badge badge-neutral">{{ $member->pivot->peran }}</span></td>
                    <td>{{ $member->pivot->catatan_tugas ?: '-' }}</td>
                    <td>
                        <strong>{{ $member->active_activities_count }} kegiatan</strong> ·
                        <span class="text-muted">{{ $member->active_tasks_count }} tugas aktif</span>
                        <span class="badge {{ $lvl['class'] }}" style="margin-left:6px;">{{ $lvl['label'] }}</span>
                    </td>
                    <td>
                        <a href="{{ route('workload.show', $member) }}" class="btn btn-sm btn-secondary">Lihat Beban Kerja</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;color:var(--text-muted);padding:20px;">
                        Belum ada anggota yang ditambahkan ke kegiatan ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@php
    $canManageAllTasks = auth()->user()->isAdmin() || $activity->ketua_tim_id === auth()->id();
    $isInvolvedMember = $activity->members->contains('id', auth()->id());
@endphp

<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
        <div>
            <h3 class="card-title">Penugasan & Daftar Tugas Kegiatan ({{ $activity->tasks->count() }})</h3>
            <p class="text-muted">Ketua Tim dan Admin dapat membuat penugasan lebih dari 1 tugas ke anggota, dan masing-masing anggota dapat melaporkan pekerjaan tambahan.</p>
        </div>
    </div>

    @if($canManageAllTasks || $isInvolvedMember)
        <form method="POST" action="{{ route('activities.tasks.store', $activity) }}" style="background:#f8fafc;border:1px solid var(--border);border-radius:10px;padding:14px;display:flex;flex-direction:column;gap:10px;">
            @csrf
            <div style="display:grid;grid-template-columns:{{ $canManageAllTasks ? '1.2fr 1.5fr 0.9fr 0.9fr auto' : '1.8fr 1fr 1fr auto' }};gap:10px;align-items:end;">
                @if($canManageAllTasks)
                    <div class="form-group">
                        <label>Anggota *</label>
                        <select name="user_id" class="form-control" required>
                            @foreach($activity->members as $member)
                                <option value="{{ $member->id }}">{{ $member->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div class="form-group">
                    <label>{{ $canManageAllTasks ? 'Judul Tugas *' : 'Lapor / Tambah Tugas Saya *' }}</label>
                    <input name="judul_tugas" class="form-control" required placeholder="Contoh: Pencacahan BS 01 / Entri Data">
                </div>
                <div class="form-group">
                    <label>Target</label>
                    <input name="target" class="form-control" placeholder="Contoh: 24 ruta">
                </div>
                <div class="form-group">
                    <label>Tenggat</label>
                    <input name="tenggat" type="date" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary btn-sm">+ Tambah Tugas</button>
            </div>
        </form>
    @endif

    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Judul Tugas</th>
                    <th>Pelaksana</th>
                    <th>Target & Tenggat</th>
                    <th>Progres & Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($activity->tasks as $task)
                    @php $canEditTask = $canManageAllTasks || $task->user_id === auth()->id(); @endphp
                    <tr>
                        <td>
                            <strong>{{ $task->judul_tugas }}</strong>
                            <div class="text-muted">Dibuat oleh: {{ $task->creator?->name ?? '-' }}</div>
                        </td>
                        <td><strong>{{ $task->assignee?->name ?? '-' }}</strong></td>
                        <td>
                            <div>{{ $task->target ?: '-' }}</div>
                            <div class="text-muted">{{ $task->tenggat ? $task->tenggat->format('d M Y') : '' }}</div>
                        </td>
                        <td style="min-width:150px;">
                            <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">
                                <span class="badge {{ $task->status === 'selesai' ? 'badge-success' : 'badge-info' }}">{{ ucfirst($task->status) }}</span>
                                <strong style="font-size:12px;">{{ $task->progres }}%</strong>
                            </div>
                            <div class="progress-track"><div class="progress-fill" style="width:{{ $task->progres }}%"></div></div>
                        </td>
                        <td style="white-space:nowrap;">
                            @if($canEditTask)
                                <div style="display:flex;gap:6px;align-items:center;flex-wrap:nowrap;">
                                    <form method="POST" action="{{ route('activities.tasks.update', [$activity, $task]) }}" style="display:flex;gap:6px;align-items:center;flex-wrap:nowrap;">
                                        @csrf
                                        @method('PUT')
                                        <input type="number" name="progres" min="0" max="100" value="{{ $task->progres }}" class="form-control" style="width:58px;padding:5px 7px;">
                                        <select name="status" class="form-control" style="width:92px;padding:5px 7px;">
                                            <option value="berjalan" @selected($task->status === 'berjalan')>Berjalan</option>
                                            <option value="selesai" @selected($task->status === 'selesai')>Selesai</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-secondary">Simpan</button>
                                    </form>
                                    @if($canManageAllTasks || $task->created_by === auth()->id())
                                        <form method="POST" action="{{ route('activities.tasks.destroy', [$activity, $task]) }}" onsubmit="return confirm('Hapus tugas ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;color:var(--text-muted);padding:18px;">
                            Belum ada tugas yang ditambahkan pada kegiatan ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <h3 class="card-title">Log / Riwayat Kegiatan</h3>
    <table>
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Aktor</th>
                <th>Aksi</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($activity->logs as $log)
                <tr>
                    <td class="text-muted">{{ $log->created_at->format('d M Y H:i') }}</td>
                    <td><strong>{{ $log->user?->name ?? 'Sistem Otomatis' }}</strong></td>
                    <td><span class="badge badge-neutral">{{ $log->action }}</span></td>
                    <td>{{ $log->description }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;color:var(--text-muted);padding:16px;">
                        Belum ada log tercatat untuk kegiatan ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
