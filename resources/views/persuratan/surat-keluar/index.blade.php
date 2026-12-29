@extends('layouts.app')

@section('title', 'Surat Keluar · SI Perkantoran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Surat Keluar</h1>
        <p class="page-subtitle">Pengambilan nomor otomatis, pembuatan draf surat, cetak PDF, dan unduh Word.</p>
    </div>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="{{ route('persuratan.surat-keluar.export', request()->query()) }}" class="btn btn-secondary">Export Excel</a>
        @can('create', App\Models\SuratKeluar::class)
            <a href="{{ route('persuratan.surat-keluar.create') }}" class="btn btn-primary">+ Ambil Nomor Surat</a>
        @endcan
    </div>
</div>

@if(($pendingScanCount ?? 0) > 0)
<div class="card" style="background:var(--warning-bg); border-color:#fcd34d; flex-direction:row; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
    <div>
        <div style="font-weight:700; color:#92400e; font-size:13.5px;">Pengingat Arsip Scan: {{ $pendingScanCount }} Surat Keluar Anda Belum Diunggah Scan PDF</div>
        <div style="font-size:12.5px; color:#b45309;">Opsional: unggah scan PDF yang sudah ditandatangani pada halaman detail surat untuk arsip kantor.</div>
    </div>
    <div style="display:flex; gap:8px;">
        @if(request()->boolean('belum_scan'))
            <a href="{{ route('persuratan.surat-keluar.index') }}" class="btn btn-secondary btn-sm">Tampilkan Semua</a>
        @else
            <a href="{{ route('persuratan.surat-keluar.index', ['belum_scan' => 1]) }}" class="btn btn-primary btn-sm">Lihat Surat Saya ({{ $pendingScanCount }})</a>
        @endif
    </div>
</div>
@endif

<div class="card">
    <form method="GET" action="{{ route('persuratan.surat-keluar.index') }}" style="display:flex; gap:10px; flex-wrap:wrap; align-items:end;">
        <div class="form-group" style="flex:1; min-width:180px;">
            <label>Cari</label>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Nomor surat, perihal, tujuan, penyusun...">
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
        <div class="form-group" style="width:155px;">
            <label>Jenis Surat</label>
            <select name="jenis" class="form-control">
                <option value="">Semua</option>
                @foreach($jenisList as $j => $lbl)
                    <option value="{{ $j }}" @selected(request('jenis') === $j)>{{ $lbl }}</option>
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
                    App\Models\SuratKeluar::STATUS_DRAF_NOMOR => 'Draf Nomor',
                    App\Models\SuratKeluar::STATUS_MENUNGGU_TTD => 'Menunggu TTD',
                    App\Models\SuratKeluar::STATUS_DITANDATANGANI => 'Ditandatangani',
                    App\Models\SuratKeluar::STATUS_TERKIRIM => 'Terkirim',
                    App\Models\SuratKeluar::STATUS_VOID => 'VOID',
                ] as $st => $lbl)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Filter</button>
        @if(request()->hasAny(['search','tahun','bulan','jenis','kode_arsip','status']))
            <a href="{{ route('persuratan.surat-keluar.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>

    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>No. Urut</th>
                    <th>Nomor Surat</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Tujuan</th>
                    <th>Perihal</th>
                    <th>Penyusun</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suratKeluars as $sk)
                    <tr>
                        <td class="font-mono" style="white-space:nowrap; font-weight:600;">#{{ $sk->nomor_urut }}</td>
                        <td class="font-mono" style="font-weight:600; max-width:170px; word-break:break-word;">
                            <span style="{{ $sk->status === App\Models\SuratKeluar::STATUS_VOID ? 'text-decoration:line-through; color:var(--text-muted);' : '' }}">{{ $sk->nomor_lengkap }}</span>
                            @if($sk->status === App\Models\SuratKeluar::STATUS_VOID)
                                <span class="badge badge-danger" style="margin-left:4px; font-size:10px; padding:2px 6px;">VOID</span>
                            @endif
                        </td>
                        <td style="white-space:nowrap;">{{ $sk->tanggal_surat?->format('d M Y') }}</td>
                        <td><span class="badge badge-neutral">{{ $sk->jenis }}</span></td>
                        <td>{{ \Illuminate\Support\Str::limit($sk->alamat_tujuan ?: '-', 24) }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($sk->perihal, 40) }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($sk->penyusun_nama ?: ($sk->penyusun?->name ?? '-'), 22) }}</td>
                        <td style="text-align:right; white-space:nowrap;">
                            <a href="{{ route('persuratan.surat-keluar.show', $sk) }}" class="btn btn-secondary btn-sm">Detail</a>
                            <div class="dropdown">
                                <button type="button" class="btn btn-primary btn-sm" onclick="toggleDropdown(this, event)">Dokumen ▾</button>
                                <div class="dropdown-menu">
                                    <a href="{{ route('surat-keluar.cetak', $sk) }}" target="_blank" class="dropdown-item">Preview / Cetak (A4)</a>
                                    <a href="{{ route('surat-keluar.pdf', $sk) }}" class="dropdown-item">Unduh PDF</a>
                                    <a href="{{ route('surat-keluar.docx', $sk) }}" class="dropdown-item">Unduh Word (.docx)</a>
                                    @can('update', $sk)
                                        <div class="dropdown-divider"></div>
                                        <a href="{{ route('persuratan.surat-keluar.edit', $sk) }}" class="dropdown-item">Ubah Data</a>
                                    @endcan
                                    @can('void', $sk)
                                        <button type="button" class="dropdown-item" style="width:100%; text-align:left; background:none; border:none; cursor:pointer; color:var(--warning);"
                                            data-id="{{ $sk->id }}"
                                            data-nomor="{{ $sk->nomor_lengkap }}"
                                            onclick="openVoidModal(this)">VOID Nomor</button>
                                    @endcan
                                    @can('delete', $sk)
                                        <form method="POST" action="{{ route('persuratan.surat-keluar.destroy', $sk) }}" onsubmit="return confirm('Hapus surat keluar {{ $sk->nomor_lengkap }}?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="dropdown-item" style="width:100%; text-align:left; background:none; border:none; cursor:pointer; color:var(--danger);">Hapus</button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center; color:var(--text-muted); padding:28px;">Belum ada data surat keluar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        {{ $suratKeluars->links() }}
    </div>
</div>

<div id="void-modal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.45); z-index:9998; align-items:center; justify-content:center; padding:16px;">
    <div class="card" style="width:100%; max-width:460px;">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <div class="card-title">VOID Nomor Surat</div>
            <button type="button" class="toast-close" onclick="document.getElementById('void-modal').style.display='none'">×</button>
        </div>
        <p class="text-muted">Nomor <strong id="void-nomor-label" class="font-mono"></strong> akan ditandai <strong>VOID</strong> dan tidak akan dipakai ulang.</p>
        <form id="void-form" method="POST" style="display:flex; flex-direction:column; gap:12px;">
            @csrf
            <div class="form-group">
                <label>Alasan VOID *</label>
                <textarea name="alasan_void" rows="3" class="form-control" placeholder="Jelaskan alasan pembatalan nomor surat..." required></textarea>
            </div>
            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('void-modal').style.display='none'">Batal</button>
                <button type="submit" class="btn btn-danger">Konfirmasi VOID</button>
            </div>
        </form>
    </div>
</div>
<script>
function openVoidModal(btn) {
    document.getElementById('void-form').action = '{{ url("/persuratan/surat-keluar") }}/' + btn.dataset.id + '/void';
    document.getElementById('void-nomor-label').textContent = btn.dataset.nomor || '';
    document.getElementById('void-modal').style.display = 'flex';
}
</script>
@endsection
