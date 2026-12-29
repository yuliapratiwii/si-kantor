@extends('layouts.app')

@section('title', 'Tugas Saya · SI Perkantoran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Tugas Saya · {{ $user->name }}</h1>
        <p class="page-subtitle">Daftar seluruh tugas Anda di berbagai kegiatan. Anda juga dapat menambahkan laporan pekerjaan baru.</p>
    </div>
</div>

<div class="grid-3">
    <a href="{{ route('tasks.my', ['status' => 'berjalan']) }}" class="card kpi-card" style="text-decoration:none;color:inherit;" onmouseover="this.style.borderColor='var(--brand-primary)'" onmouseout="this.style.borderColor='var(--border)'">
        <div class="kpi-label">Tugas Aktif (Berjalan)</div>
        <div class="kpi-val" style="color:var(--brand-primary);">{{ $activeTasksCount }} tugas</div>
        <div class="kpi-sub">Klik untuk filter tugas berjalan</div>
    </a>
    <a href="{{ route('tasks.my', ['status' => 'selesai']) }}" class="card kpi-card" style="text-decoration:none;color:inherit;" onmouseover="this.style.borderColor='var(--success)'" onmouseout="this.style.borderColor='var(--border)'">
        <div class="kpi-label">Tugas Selesai</div>
        <div class="kpi-val" style="color:var(--success);">{{ $completedTasksCount }} tugas</div>
        <div class="kpi-sub">Klik untuk filter tugas selesai</div>
    </a>
    <a href="#kegiatan-aktif-saya" class="card kpi-card" style="text-decoration:none;color:inherit;" onmouseover="this.style.borderColor='var(--brand-primary)'" onmouseout="this.style.borderColor='var(--border)'">
        <div class="kpi-label">Kegiatan Aktif yang Diikuti</div>
        <div class="kpi-val">{{ $myActivities->count() }} kegiatan</div>
        <div class="kpi-sub">Klik untuk lihat & buka kegiatannya</div>
    </a>
</div>

@if($myActivities->isNotEmpty())
<div id="kegiatan-aktif-saya" class="card" style="padding:14px 20px;">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
        <strong style="font-size:13px;">Kegiatan Aktif yang Anda Ikuti:</strong>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            @foreach($myActivities as $act)
                <a href="{{ route('activities.show', $act) }}" class="badge badge-info" style="text-decoration:none;">
                    {{ $act->nama_kegiatan }} →
                </a>
            @endforeach
        </div>
    </div>
</div>
@endif

@if($myActivities->isNotEmpty())
<div class="card">
    <h3 class="card-title">+ Lapor / Tambah Tugas Saya</h3>
    <form method="POST" action="{{ route('activities.tasks.store', $myActivities->first()) }}" id="my-task-form" style="display:flex;flex-direction:column;gap:12px;">
        @csrf
        <div class="form-row-2">
            <div class="form-group">
                <label>Pilih Kegiatan *</label>
                <select class="form-control" onchange="document.getElementById('my-task-form').action = this.value">
                    @foreach($myActivities as $act)
                        <option value="{{ route('activities.tasks.store', $act) }}">{{ $act->nama_kegiatan }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Judul Tugas / Pekerjaan *</label>
                <input name="judul_tugas" class="form-control" required placeholder="Contoh: Pencacahan BS 02 / Rekap Dokumen">
            </div>
        </div>
        <div class="form-row-2">
            <div class="form-group">
                <label>Target (Opsional)</label>
                <input name="target" class="form-control" placeholder="Contoh: 20 ruta / 1 laporan">
            </div>
            <div class="form-group">
                <label>Tenggat (Opsional)</label>
                <input name="tenggat" type="date" class="form-control">
            </div>
        </div>
        <div style="display:flex;justify-content:flex-end;">
            <button type="submit" class="btn btn-primary">+ Tambah Tugas Saya</button>
        </div>
    </form>
</div>
@endif

<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
        <h3 class="card-title">Daftar Tugas Anda</h3>
        <form method="GET" action="{{ route('tasks.my') }}" style="display:flex;gap:8px;">
            <select name="status" class="form-control" style="width:auto;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="berjalan" @selected(request('status') === 'berjalan')>Berjalan</option>
                <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
            </select>
        </form>
    </div>

    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Judul Tugas</th>
                    <th>Kegiatan</th>
                    <th>Target & Tenggat</th>
                    <th>Progres & Status</th>
                    <th>Update Cepat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tasks as $task)
                    <tr onclick="window.location='{{ route('activities.show', $task->activity) }}'" style="cursor:pointer;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''">
                        <td>
                            <strong>{{ $task->judul_tugas }}</strong>
                            <div class="text-muted">Ditambahkan oleh: {{ $task->creator?->name ?? '-' }}</div>
                        </td>
                        <td>
                            <a href="{{ route('activities.show', $task->activity) }}" style="font-weight:600;color:var(--brand-primary);text-decoration:none;">
                                {{ $task->activity?->nama_kegiatan ?? '-' }}
                            </a>
                        </td>
                        <td>
                            <div>{{ $task->target ?: '-' }}</div>
                            <div class="text-muted">{{ $task->tenggat ? 'Tenggat: ' . $task->tenggat->format('d M Y') : '' }}</div>
                        </td>
                        <td style="min-width:160px;">
                            <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">
                                <span class="badge {{ $task->status === 'selesai' ? 'badge-success' : 'badge-info' }}">{{ ucfirst($task->status) }}</span>
                                <strong style="font-size:12px;">{{ $task->progres }}%</strong>
                            </div>
                            <div class="progress-track"><div class="progress-fill" style="width:{{ $task->progres }}%"></div></div>
                        </td>
                        <td onclick="event.stopPropagation()">
                            <form method="POST" action="{{ route('activities.tasks.update', [$task->activity, $task]) }}" style="display:flex;gap:6px;align-items:center;">
                                @csrf
                                @method('PUT')
                                <input type="number" name="progres" min="0" max="100" value="{{ $task->progres }}" class="form-control" style="width:72px;padding:5px 8px;">
                                <select name="status" class="form-control" style="width:105px;padding:5px 8px;">
                                    <option value="berjalan" @selected($task->status === 'berjalan')>Berjalan</option>
                                    <option value="selesai" @selected($task->status === 'selesai')>Selesai</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;color:var(--text-muted);padding:24px;">
                            Belum ada tugas yang tercatat untuk Anda.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
