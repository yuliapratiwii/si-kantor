@extends('layouts.app')

@section('title', 'Surat Tugas & SPD · SI Perkantoran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Surat Tugas &amp; SPD</h1>
        <p class="page-subtitle">Penerbitan Surat Tugas (Pegawai &amp; Mitra Statistik) serta SPD otomatis untuk Pegawai.</p>
    </div>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="{{ route('persuratan.surat-tugas.export', request()->query()) }}" class="btn btn-secondary">Export Excel</a>
        @can('create', App\Models\SuratTugasPeserta::class)
            <a href="{{ route('persuratan.surat-tugas.create') }}" class="btn btn-primary">+ Buat Surat Tugas &amp; SPD</a>
        @endcan
    </div>
</div>

<div class="card">
    <form method="GET" action="{{ route('persuratan.surat-tugas.index') }}" style="display:flex; gap:10px; flex-wrap:wrap; align-items:end;">
        <div class="form-group" style="flex:1; min-width:180px;">
            <label>Cari</label>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Nama pegawai/mitra, nomor ST, nomor SPD, tujuan, tugas...">
        </div>
        <div class="form-group" style="width:120px;">
            <label>Tipe Peserta</label>
            <select name="tipe_peserta" class="form-control">
                <option value="">Semua</option>
                <option value="PEGAWAI" @selected(request('tipe_peserta') === 'PEGAWAI')>Pegawai</option>
                <option value="MITRA" @selected(request('tipe_peserta') === 'MITRA')>Mitra</option>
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
        <div class="form-group" style="width:130px;">
            <label>Anggaran</label>
            <select name="sumber_anggaran" class="form-control">
                <option value="">Semua</option>
                @foreach(App\Models\SuratTugas::SUMBER_ANGGARAN_LIST as $sa => $lbl)
                    <option value="{{ $sa }}" @selected(request('sumber_anggaran') === $sa)>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Filter</button>
        @if(request()->hasAny(['search','tipe_peserta','tahun','bulan','sumber_anggaran']))
            <a href="{{ route('persuratan.surat-tugas.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>

    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>No. ST</th>
                    <th>No. SPD</th>
                    <th>Peserta</th>
                    <th>Tipe</th>
                    <th>Tanggal</th>
                    <th>Tugas / Tujuan</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pesertaList as $p)
                    @php
                        $isPegawai = $p->user_id || filled($p->nomor_spd);
                        $tipeLabel = $isPegawai ? 'PEGAWAI' : 'MITRA';
                        $jabatanLabel = $p->jabatan ?: ($p->user?->jabatan ?? '-');
                    @endphp
                    <tr>
                        <td class="font-mono" style="font-size:12px; max-width:150px; word-break:break-word;">{{ $p->suratTugas?->suratKeluar?->nomor_lengkap ?? '-' }}</td>
                        <td class="font-mono" style="font-size:12px; max-width:155px; word-break:break-word;">{{ $p->nomor_spd ?: '-' }}</td>
                        <td>
                            <div style="font-weight:600;">{{ $p->nama_lengkap }}</div>
                            <div class="text-muted">{{ $jabatanLabel }}</div>
                        </td>
                        <td>
                            <span class="badge {{ $isPegawai ? 'badge-info' : 'badge-neutral' }}">{{ $tipeLabel }}</span>
                        </td>
                        <td style="white-space:nowrap; font-size:12px;">
                            {{ $p->suratTugas?->tanggal_mulai?->format('d M Y') }}
                            @if($p->suratTugas?->tanggal_selesai && $p->suratTugas->tanggal_selesai->ne($p->suratTugas->tanggal_mulai))
                                – {{ $p->suratTugas->tanggal_selesai->format('d M Y') }}
                            @endif
                        </td>
                        <td>
                            <div>{{ \Illuminate\Support\Str::limit($p->suratTugas?->tugas, 45) }}</div>
                            @if($p->suratTugas?->tujuan)
                                <div class="text-muted">Tujuan: {{ $p->suratTugas->tujuan }}</div>
                            @endif
                        </td>
                        <td style="text-align:right; white-space:nowrap;">
                            <a href="{{ route('persuratan.surat-tugas.show', $p) }}" class="btn btn-secondary btn-sm">Detail</a>
                            @if($p->suratTugas || filled($p->nomor_spd))
                                <div class="dropdown">
                                    <button type="button" class="btn btn-primary btn-sm" onclick="toggleDropdown(this, event)">Dokumen ▾</button>
                                    <div class="dropdown-menu">
                                        @if($p->suratTugas)
                                            <div class="dropdown-label">Surat Tugas</div>
                                            <a href="{{ route('surat-tugas.cetak', $p->suratTugas) }}" target="_blank" class="dropdown-item">Preview / Cetak ST</a>
                                            <a href="{{ route('surat-tugas.pdf', $p->suratTugas) }}" class="dropdown-item">Unduh PDF ST</a>
                                            <a href="{{ route('surat-tugas.docx', $p->suratTugas) }}" class="dropdown-item">Unduh Word ST (.docx)</a>
                                        @endif
                                        @if(filled($p->nomor_spd))
                                            <div class="dropdown-divider"></div>
                                            <div class="dropdown-label">SPD</div>
                                            <a href="{{ route('spd.cetak', $p) }}" target="_blank" class="dropdown-item">Preview / Cetak SPD</a>
                                            <a href="{{ route('spd.pdf', $p) }}" class="dropdown-item">Unduh PDF SPD</a>
                                            <a href="{{ route('spd.docx', $p) }}" class="dropdown-item">Unduh Word SPD (.docx)</a>
                                        @endif
                                        @if(auth()->user()->can('update', $p) || auth()->user()->can('delete', $p))
                                            <div class="dropdown-divider"></div>
                                            @can('update', $p)
                                                <a href="{{ route('persuratan.surat-tugas.edit', $p) }}" class="dropdown-item">Ubah Data</a>
                                            @endcan
                                            @can('delete', $p)
                                                <form method="POST" action="{{ route('persuratan.surat-tugas.destroy', $p) }}" onsubmit="return confirm('Hapus data Surat Tugas ({{ $p->nama_lengkap }})?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="dropdown-item" style="width:100%; text-align:left; background:none; border:none; cursor:pointer; color:var(--danger);">Hapus</button>
                                                </form>
                                            @endcan
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; color:var(--text-muted); padding:28px;">Belum ada data Surat Tugas &amp; SPD.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        {{ $pesertaList->links() }}
    </div>
</div>
@endsection
