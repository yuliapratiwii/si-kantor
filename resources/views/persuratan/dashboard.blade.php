@extends('layouts.app')

@section('title', 'Dashboard & Register Surat · SI Perkantoran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard &amp; Register Surat</h1>
        <p class="page-subtitle">Ringkasan volume surat tahun aktif {{ $stats['tahun_aktif'] }}, register gabungan, dan jejak aktivitas.</p>
    </div>
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
        @can('create', App\Models\SuratMasuk::class)
            <a href="{{ route('persuratan.surat-masuk.create') }}" class="btn btn-secondary btn-sm">+ Catat Surat Masuk</a>
        @endcan
        @can('create', App\Models\SuratKeluar::class)
            <a href="{{ route('persuratan.surat-keluar.create') }}" class="btn btn-primary btn-sm">+ Ambil Nomor Surat</a>
        @endcan
        @can('create', App\Models\SuratTugasPeserta::class)
            <a href="{{ route('persuratan.surat-tugas.create') }}" class="btn btn-secondary btn-sm">+ Buat Surat Tugas &amp; SPD</a>
        @endcan
    </div>
</div>

@if(($pendingScanCount ?? 0) > 0)
<div class="card" style="background:var(--warning-bg); border-color:#fcd34d; flex-direction:row; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
    <div>
        <div style="font-weight:700; color:#92400e; font-size:13.5px;">Pengingat Arsip Scan: {{ $pendingScanCount }} Surat Keluar Anda Belum Diunggah Scan PDF</div>
        <div style="font-size:12.5px; color:#b45309;">Jika surat sudah selesai ditandatangani, silakan unggah scan PDF-nya untuk arsip (opsional).</div>
    </div>
    <a href="{{ route('persuratan.surat-keluar.index', ['belum_scan' => 1]) }}" class="btn btn-primary btn-sm">Lihat Surat Saya ({{ $pendingScanCount }}) →</a>
</div>
@endif

<div class="grid-4">
    <a href="{{ route('persuratan.surat-masuk.index') }}" class="card kpi-card">
        <div class="kpi-label">Total Surat Masuk</div>
        <div class="kpi-val">{{ number_format($stats['surat_masuk']) }}</div>
        <div class="kpi-sub">{{ number_format($stats['masuk_bulan_ini']) }} masuk bulan ini · Buka →</div>
    </a>
    <a href="{{ route('persuratan.surat-keluar.index') }}" class="card kpi-card">
        <div class="kpi-label">Total Surat Keluar</div>
        <div class="kpi-val" style="color:var(--brand-primary);">{{ number_format($stats['surat_keluar']) }}</div>
        <div class="kpi-sub">{{ number_format($stats['keluar_bulan_ini']) }} bulan ini · {{ number_format($stats['surat_void']) }} VOID →</div>
    </a>
    <a href="{{ route('persuratan.surat-tugas.index') }}" class="card kpi-card">
        <div class="kpi-label">Surat Tugas &amp; SPD</div>
        <div class="kpi-val">{{ number_format($stats['surat_tugas']) }}</div>
        <div class="kpi-sub">{{ number_format($stats['spd_terbit']) }} SPD diterbitkan · Buka →</div>
    </a>
    <a href="{{ $isAdmin ? route('persuratan.kode-arsip.index', ['tab' => 'pengaturan']) : route('persuratan.dashboard', ['tahun' => $stats['tahun_aktif']]) }}" class="card kpi-card">
        <div class="kpi-label">Tahun Penomoran Aktif</div>
        <div class="kpi-val font-mono">{{ $stats['tahun_aktif'] }}</div>
        <div class="kpi-sub">{{ $isAdmin ? 'Atur format & tahun →' : 'Filter tahun aktif →' }}</div>
    </a>
</div>

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap;">
        <div class="card-title">Register Surat (Masuk &amp; Keluar)</div>
        <a href="{{ route('persuratan.register.export', request()->query()) }}" class="btn btn-secondary btn-sm">Export Excel</a>
    </div>

    <form method="GET" action="{{ route('persuratan.dashboard') }}" style="display:flex; gap:10px; flex-wrap:wrap; align-items:end;">
        <div class="form-group" style="flex:1; min-width:170px;">
            <label>Cari</label>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Nomor surat, perihal, pihak terkait...">
        </div>
        <div class="form-group" style="width:120px;">
            <label>Arah</label>
            <select name="arah" class="form-control">
                <option value="">Semua</option>
                <option value="MASUK" @selected(request('arah') === 'MASUK')>Surat Masuk</option>
                <option value="KELUAR" @selected(request('arah') === 'KELUAR')>Surat Keluar</option>
            </select>
        </div>
        <div class="form-group" style="width:95px;">
            <label>Tahun</label>
            <select name="tahun" class="form-control">
                <option value="">Semua</option>
                @foreach([2025, 2026, 2027] as $th)
                    <option value="{{ $th }}" @selected((string) request('tahun') === (string) $th)>{{ $th }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group" style="width:105px;">
            <label>Bulan</label>
            <select name="bulan" class="form-control">
                <option value="">Semua</option>
                @foreach([1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'Mei',6=>'Jun',7=>'Jul',8=>'Agu',9=>'Sep',10=>'Okt',11=>'Nov',12=>'Des'] as $bm => $bn)
                    <option value="{{ $bm }}" @selected((string) request('bulan') === (string) $bm)>{{ $bn }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group" style="width:105px;">
            <label>Kode Arsip</label>
            <input type="text" name="kode_arsip" value="{{ request('kode_arsip') }}" class="form-control font-mono" placeholder="mis. KU.340">
        </div>
        <div class="form-group" style="width:115px;">
            <label>Status</label>
            <input type="text" name="status" value="{{ request('status') }}" class="form-control" placeholder="VOID, BARU">
        </div>
        <button type="submit" class="btn btn-primary">Filter</button>
        @if(request()->hasAny(['search','arah','tahun','bulan','kode_arsip','status']))
            <a href="{{ route('persuratan.dashboard') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>

    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>No. Urut</th>
                    <th>Arah</th>
                    <th>Tanggal</th>
                    <th>Nomor Utama</th>
                    <th>Jenis</th>
                    <th>Pihak Terkait</th>
                    <th>Perihal</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($registers as $r)
                    @php
                        $detailUrl = $r->arah === 'MASUK'
                            ? route('persuratan.surat-masuk.show', $r->sumber_id)
                            : route('persuratan.surat-keluar.show', $r->sumber_id);
                    @endphp
                    <tr>
                        <td class="font-mono" style="white-space:nowrap; font-weight:600;">{{ $r->nomor_urut ? '#' . $r->nomor_urut : '-' }}</td>
                        <td><span class="badge {{ $r->arah === 'MASUK' ? 'badge-info' : 'badge-success' }}">{{ $r->arah }}</span></td>
                        <td style="white-space:nowrap;">{{ $r->tanggal_surat ? \Carbon\Carbon::parse($r->tanggal_surat)->format('d M Y') : '-' }}</td>
                        <td class="font-mono" style="max-width:165px; word-break:break-word;">{{ $r->nomor_utama }}</td>
                        <td>{{ $r->jenis }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($r->pihak_terkait ?: '-', 24) }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($r->perihal, 40) }}</td>
                        <td style="text-align:right; white-space:nowrap;">
                            <a href="{{ $detailUrl }}" class="btn btn-secondary btn-sm">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center; color:var(--text-muted); padding:24px;">Belum ada data register surat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        {{ $registers->links() }}
    </div>
</div>

@if($isAdmin && $logs)
<div class="card">
    <div class="card-title">Jejak Audit Aktivitas Persuratan (Admin)</div>
    <form method="GET" action="{{ route('persuratan.dashboard') }}" style="display:flex; gap:10px; flex-wrap:wrap; align-items:end;">
        <div class="form-group" style="flex:1; min-width:180px;">
            <label>Cari Log</label>
            <input type="text" name="log_search" value="{{ request('log_search') }}" class="form-control" placeholder="User, aksi, entitas, detail...">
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
        <button type="submit" class="btn btn-primary">Filter Log</button>
        @if(request()->hasAny(['log_search','aksi','entitas']))
            <a href="{{ route('persuratan.dashboard') }}" class="btn btn-secondary">Reset</a>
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
                        <td colspan="6" style="text-align:center; color:var(--text-muted); padding:24px;">Belum ada rekaman audit log.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        {{ $logs->links() }}
    </div>
</div>
@endif
@endsection
