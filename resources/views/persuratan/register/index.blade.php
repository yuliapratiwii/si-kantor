@extends('layouts.app')

@section('title', 'Register Surat · SI Perkantoran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Register Surat</h1>
        <p class="page-subtitle">Rekap gabungan Surat Masuk dan Surat Keluar.</p>
    </div>
    <a href="{{ route('persuratan.register.export', request()->query()) }}" class="btn btn-secondary">Export Excel</a>
</div>

<div class="card">
    <form method="GET" action="{{ route('persuratan.register.index') }}" style="display:flex; gap:10px; flex-wrap:wrap; align-items:end;">
        <div class="form-group" style="flex:1; min-width:180px;">
            <label>Cari</label>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Nomor surat, perihal, pihak terkait...">
        </div>
        <div class="form-group" style="width:125px;">
            <label>Arah</label>
            <select name="arah" class="form-control">
                <option value="">Semua</option>
                <option value="MASUK" @selected(request('arah') === 'MASUK')>Surat Masuk</option>
                <option value="KELUAR" @selected(request('arah') === 'KELUAR')>Surat Keluar</option>
            </select>
        </div>
        <div class="form-group" style="width:100px;">
            <label>Tahun</label>
            <select name="tahun" class="form-control">
                <option value="">Semua</option>
                @foreach([2025, 2026, 2027] as $th)
                    <option value="{{ $th }}" @selected((string) request('tahun') === (string) $th)>{{ $th }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group" style="width:110px;">
            <label>Bulan</label>
            <select name="bulan" class="form-control">
                <option value="">Semua</option>
                @foreach([1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'Mei',6=>'Jun',7=>'Jul',8=>'Agu',9=>'Sep',10=>'Okt',11=>'Nov',12=>'Des'] as $bm => $bn)
                    <option value="{{ $bm }}" @selected((string) request('bulan') === (string) $bm)>{{ $bn }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group" style="width:110px;">
            <label>Kode Arsip</label>
            <input type="text" name="kode_arsip" value="{{ request('kode_arsip') }}" class="form-control font-mono" placeholder="mis. KU.340">
        </div>
        <div class="form-group" style="width:125px;">
            <label>Status</label>
            <input type="text" name="status" value="{{ request('status') }}" class="form-control" placeholder="mis. VOID, BARU">
        </div>
        <button type="submit" class="btn btn-primary">Filter</button>
        @if(request()->hasAny(['search','arah','tahun','bulan','kode_arsip','status']))
            <a href="{{ route('persuratan.register.index') }}" class="btn btn-secondary">Reset</a>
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
                    <th>Penyusun / Pencatat</th>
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
                        <td>
                            <span class="badge {{ $r->arah === 'MASUK' ? 'badge-info' : 'badge-success' }}">{{ $r->arah }}</span>
                        </td>
                        <td style="white-space:nowrap;">{{ $r->tanggal_surat ? \Carbon\Carbon::parse($r->tanggal_surat)->format('d M Y') : '-' }}</td>
                        <td class="font-mono" style="max-width:165px; word-break:break-word;">{{ $r->nomor_utama }}</td>
                        <td>{{ $r->jenis }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($r->pihak_terkait ?: '-', 24) }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($r->perihal, 38) }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($r->penyusun_nama ?: '-', 20) }}</td>
                        <td style="text-align:right; white-space:nowrap;">
                            <a href="{{ $detailUrl }}" class="btn btn-secondary btn-sm">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align:center; color:var(--text-muted); padding:28px;">Belum ada data register surat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        {{ $registers->links() }}
    </div>
</div>
@endsection
