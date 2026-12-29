@extends('layouts.app')

@section('title', 'Surat Masuk · SI Perkantoran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Surat Masuk</h1>
        <p class="page-subtitle">Pencatatan agenda surat masuk, upload scan PDF, dan disposisi pimpinan.</p>
    </div>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="{{ route('persuratan.surat-masuk.export', request()->query()) }}" class="btn btn-secondary">Export Excel</a>
        @can('create', App\Models\SuratMasuk::class)
            <a href="{{ route('persuratan.surat-masuk.create') }}" class="btn btn-primary">+ Catat Surat Masuk</a>
        @endcan
    </div>
</div>

<div class="card">
    <form method="GET" action="{{ route('persuratan.surat-masuk.index') }}" style="display:flex; gap:10px; flex-wrap:wrap; align-items:end;">
        <div class="form-group" style="flex:1; min-width:180px;">
            <label>Cari</label>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="No. agenda, nomor pengirim, pengirim, perihal...">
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
        <div class="form-group" style="width:115px;">
            <label>Bulan</label>
            <select name="bulan" class="form-control">
                <option value="">Semua</option>
                @foreach([1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'Mei',6=>'Jun',7=>'Jul',8=>'Agu',9=>'Sep',10=>'Okt',11=>'Nov',12=>'Des'] as $bm => $bn)
                    <option value="{{ $bm }}" @selected((string) request('bulan') === (string) $bm)>{{ $bn }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group" style="width:140px;">
            <label>Kategori</label>
            <select name="kategori" class="form-control">
                <option value="">Semua</option>
                @foreach(App\Models\SuratMasuk::KATEGORI_LIST as $k => $lbl)
                    <option value="{{ $k }}" @selected(request('kategori') === $k)>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group" style="width:110px;">
            <label>Kode Arsip</label>
            <input type="text" name="kode_arsip" value="{{ request('kode_arsip') }}" class="form-control font-mono" placeholder="mis. KU.340">
        </div>
        <div class="form-group" style="width:130px;">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="">Semua</option>
                @foreach([
                    App\Models\SuratMasuk::STATUS_BARU => 'Baru',
                    App\Models\SuratMasuk::STATUS_DIDISPOSISI => 'Didisposisi',
                    App\Models\SuratMasuk::STATUS_DITINDAKLANJUTI => 'Ditindaklanjuti',
                    App\Models\SuratMasuk::STATUS_SELESAI => 'Selesai',
                ] as $st => $lbl)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Filter</button>
        @if(request()->hasAny(['search','tahun','bulan','kategori','kode_arsip','status']))
            <a href="{{ route('persuratan.surat-masuk.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>

    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>No. Agenda</th>
                    <th>Tgl Diterima</th>
                    <th>Nomor Pengirim</th>
                    <th>Pengirim</th>
                    <th>Perihal</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suratMasuks as $sm)
                    <tr>
                        <td class="font-mono" style="font-weight:600; white-space:nowrap;">#{{ $sm->no_agenda }}/{{ $sm->tahun }}</td>
                        <td style="white-space:nowrap;">{{ $sm->tanggal_diterima?->format('d M Y') }}</td>
                        <td class="font-mono" style="font-size:12px; max-width:140px; word-break:break-word;">{{ $sm->nomor_surat_pengirim ?: '-' }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($sm->pengirim, 35) }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($sm->perihal, 45) }}</td>
                        <td><span class="badge badge-neutral">{{ $sm->kategori }}</span></td>
                        <td>
                            @php
                                $badgeClass = match($sm->status) {
                                    App\Models\SuratMasuk::STATUS_SELESAI => 'badge-success',
                                    App\Models\SuratMasuk::STATUS_DIDISPOSISI, App\Models\SuratMasuk::STATUS_DITINDAKLANJUTI => 'badge-warning',
                                    App\Models\SuratMasuk::STATUS_BARU => 'badge-info',
                                    default => 'badge-neutral',
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ $sm->status }}</span>
                        </td>
                        <td style="text-align:right; white-space:nowrap;">
                            <a href="{{ route('persuratan.surat-masuk.show', $sm) }}" class="btn btn-secondary btn-sm">Detail</a>
                            @if(auth()->user()->can('update', $sm) || auth()->user()->can('delete', $sm))
                                <div class="dropdown">
                                    <button type="button" class="btn btn-primary btn-sm" onclick="toggleDropdown(this, event)">Aksi ▾</button>
                                    <div class="dropdown-menu">
                                        @can('update', $sm)
                                            <a href="{{ route('persuratan.surat-masuk.edit', $sm) }}" class="dropdown-item">Ubah Data</a>
                                        @endcan
                                        @can('delete', $sm)
                                            <form method="POST" action="{{ route('persuratan.surat-masuk.destroy', $sm) }}" onsubmit="return confirm('Hapus surat masuk #{{ $sm->no_agenda }}/{{ $sm->tahun }}?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="dropdown-item" style="width:100%; text-align:left; background:none; border:none; cursor:pointer; color:var(--danger);">Hapus</button>
                                            </form>
                                        @endcan
                                    </div>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center; color:var(--text-muted); padding:28px;">Belum ada data surat masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        {{ $suratMasuks->links() }}
    </div>
</div>
@endsection
