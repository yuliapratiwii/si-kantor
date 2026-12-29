@extends('layouts.app')

@section('title', 'Log & Statistik Persuratan · SI Perkantoran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Log &amp; Statistik Persuratan</h1>
        <p class="page-subtitle">Ringkasan volume persuratan dan jejak audit seluruh aktivitas sistem.</p>
    </div>
</div>

<div class="grid-4">
    <div class="card kpi-card">
        <div class="kpi-label">Total Surat Masuk</div>
        <div class="kpi-val">{{ number_format($stats['surat_masuk']) }}</div>
        <div class="kpi-sub">Agenda tercatat</div>
    </div>
    <div class="card kpi-card">
        <div class="kpi-label">Total Surat Keluar</div>
        <div class="kpi-val">{{ number_format($stats['surat_keluar']) }}</div>
        <div class="kpi-sub">{{ number_format($stats['surat_void']) }} berstatus VOID</div>
    </div>
    <div class="card kpi-card">
        <div class="kpi-label">Surat Tugas &amp; SPD</div>
        <div class="kpi-val">{{ number_format($stats['surat_tugas']) }}</div>
        <div class="kpi-sub">{{ number_format($stats['spd_terbit']) }} SPD diterbitkan</div>
    </div>
    <div class="card kpi-card">
        <div class="kpi-label">Total Jejak Audit</div>
        <div class="kpi-val">{{ number_format($stats['total_logs']) }}</div>
        <div class="kpi-sub">Rekaman aktivitas</div>
    </div>
</div>

<div class="card">
    <form method="GET" action="{{ route('persuratan.audit-log.index') }}" style="display:flex; gap:10px; flex-wrap:wrap; align-items:end;">
        <div class="form-group" style="flex:1; min-width:180px;">
            <label>Cari</label>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="User, aksi, entitas, detail...">
        </div>
        <div class="form-group" style="width:200px;">
            <label>Aksi</label>
            <select name="aksi" class="form-control">
                <option value="">Semua Aksi</option>
                @foreach($aksiList as $ak)
                    <option value="{{ $ak }}" @selected(request('aksi') === $ak)>{{ $ak }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group" style="width:160px;">
            <label>Entitas</label>
            <select name="entitas" class="form-control">
                <option value="">Semua Entitas</option>
                @foreach($entitasList as $en)
                    <option value="{{ $en }}" @selected(request('entitas') === $en)>{{ $en }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Filter</button>
        @if(request()->hasAny(['search','aksi','entitas']))
            <a href="{{ route('persuratan.audit-log.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>

    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Pengguna</th>
                    <th>Aksi</th>
                    <th>Entitas</th>
                    <th>Detail</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td style="white-space:nowrap; font-size:12px;">{{ $log->created_at?->format('d M Y H:i') }}</td>
                        <td>{{ $log->user?->name ?? 'Sistem' }}</td>
                        <td><span class="badge badge-info">{{ $log->aksi }}</span></td>
                        <td class="font-mono" style="font-size:12px;">{{ $log->entitas }}{{ $log->entitas_id ? ' #' . $log->entitas_id : '' }}</td>
                        <td style="font-size:12px; max-width:340px; word-break:break-word;">
                            @if(!empty($log->detail))
                                {{ collect($log->detail)->map(fn($v, $k) => $k . ': ' . (is_array($v) ? json_encode($v) : $v))->implode(' · ') }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="font-mono" style="font-size:12px; white-space:nowrap;">{{ $log->ip ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; color:var(--text-muted); padding:28px;">Belum ada rekaman audit log.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        {{ $logs->links() }}
    </div>
</div>
@endsection
