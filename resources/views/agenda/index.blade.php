@extends('layouts.app')

@section('title', 'Agenda Saya · SI Perkantoran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Agenda Saya · {{ $user->name }}</h1>
        <p class="page-subtitle">Kalender kegiatan pribadi yang menampilkan seluruh kegiatan di mana Anda terlibat.</p>
    </div>
    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
        <a href="{{ route('agenda.index', ['month' => now()->format('Y-m')]) }}" class="btn btn-secondary btn-sm">Bulan Ini</a>
        <a href="{{ route('agenda.index', ['month' => $prevMonth]) }}" class="btn btn-secondary btn-sm">‹</a>
        <form method="GET" action="{{ route('agenda.index') }}" style="display:inline-flex;gap:6px;align-items:center;">
            <input type="month" name="month" class="form-control" style="padding:6px 10px;width:auto;" value="{{ $currentMonth->format('Y-m') }}" onchange="this.form.submit()">
        </form>
        <a href="{{ route('agenda.index', ['month' => $nextMonth]) }}" class="btn btn-secondary btn-sm">›</a>
    </div>
</div>

<div class="card" style="padding:0;overflow:hidden;">
    <div style="padding:14px 20px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
        <h2 style="font-size:18px;font-weight:700;">
            {{ $currentMonth->translatedFormat('F Y') }}
        </h2>
        <div style="display:flex;gap:10px;align-items:center;font-size:12px;color:var(--text-secondary);">
            <span>Menampilkan <strong>{{ $monthActivities->count() }} kegiatan</strong> Anda di bulan ini</span>
        </div>
    </div>

    {{-- Day of week header --}}
    <div style="display:grid;grid-template-columns:repeat(7, minmax(0, 1fr));background:var(--bg-canvas);border-bottom:1px solid var(--border);">
        @foreach(['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $dayName)
            <div style="padding:10px 8px;text-align:center;font-size:12px;font-weight:700;color:var(--text-secondary);border-right:1px solid var(--border);">
                {{ $dayName }}
            </div>
        @endforeach
    </div>

    {{-- Calendar grid --}}
    <div style="display:flex;flex-direction:column;">
        @foreach($weeks as $week)
            <div style="display:grid;grid-template-columns:repeat(7, minmax(0, 1fr));border-bottom:1px solid var(--border);">
                @foreach($week as $day)
                    <div style="min-height:112px;padding:6px;border-right:1px solid var(--border);background:{{ $day['isCurrentMonth'] ? '#fff' : '#f8fafc' }};display:flex;flex-direction:column;gap:4px;">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:2px;">
                            @if($day['isToday'])
                                <span style="width:24px;height:24px;border-radius:999px;background:var(--brand-primary);color:#fff;font-size:12px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;">
                                    {{ $day['date']->day }}
                                </span>
                            @else
                                <span style="font-size:12px;font-weight:{{ $day['isCurrentMonth'] ? '600' : '400' }};color:{{ $day['isCurrentMonth'] ? 'var(--text-primary)' : 'var(--text-muted)' }};padding:2px 4px;">
                                    {{ $day['date']->day }}
                                </span>
                            @endif
                        </div>

                        @foreach($day['events']->take(3) as $ev)
                            @php
                                $act = $ev['activity'];
                                $c = $ev['color'];
                                $marker = $ev['marker'];
                            @endphp
                            <a href="{{ route('activities.show', $act) }}"
                               title="{{ $marker }}: {{ $act->nama_kegiatan }} ({{ ucfirst($act->status) }})"
                               style="display:block;padding:3px 6px;border-radius:5px;font-size:11px;font-weight:600;text-decoration:none;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;background:{{ $c['bg'] }};color:{{ $c['text'] }};border-left:3px solid {{ $c['border'] }};">
                                {{ $marker }}: {{ $act->nama_kegiatan }}
                            </a>
                        @endforeach

                        @if($day['events']->count() > 3)
                            <span style="font-size:10.5px;color:var(--text-muted);padding-left:4px;">
                                +{{ $day['events']->count() - 3 }} lainnya
                            </span>
                        @endif
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>
</div>

<div class="card">
    <h3 class="card-title">Daftar Agenda Anda pada {{ $currentMonth->translatedFormat('F Y') }}</h3>
    @if($monthActivities->isEmpty())
        <p class="text-muted">Tidak ada kegiatan yang terjadwal untuk Anda pada bulan ini.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Nama Kegiatan</th>
                    <th>Peran Anda</th>
                    <th>Ketua Tim</th>
                    <th>Jadwal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($monthActivities as $act)
                    @php
                        $myMember = $act->members->first();
                        $peran = $myMember?->pivot?->peran ?? ($act->ketua_tim_id === $user->id ? 'Ketua Tim' : 'Anggota');
                        $badgeClass = match($act->status) {
                            'selesai' => 'badge-success',
                            'persiapan' => 'badge-warning',
                            default => 'badge-info',
                        };
                    @endphp
                    <tr onclick="window.location='{{ route('activities.show', $act) }}'" style="cursor:pointer;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''">
                        <td><strong>{{ $act->nama_kegiatan }}</strong></td>
                        <td><span class="badge badge-neutral">{{ $peran }}</span></td>
                        <td>{{ $act->ketuaTim?->name ?? '-' }}</td>
                        <td>{{ $act->tanggal_mulai->format('d M Y') }} – {{ $act->tanggal_selesai->format('d M Y') }}</td>
                        <td><span class="badge {{ $badgeClass }}">{{ ucfirst($act->status) }}</span></td>
                        <td onclick="event.stopPropagation()">
                            <a href="{{ route('activities.show', $act) }}" class="btn btn-sm btn-secondary">Detail</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
