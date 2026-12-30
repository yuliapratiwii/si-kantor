@extends('layouts.app')

@section('title', 'Detail Surat Keluar · SI Perkantoran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title font-mono">{{ $suratKeluar->nomor_lengkap }}</h1>
        <p class="page-subtitle">{{ $suratKeluar->jenis }} · {{ $suratKeluar->tanggal_surat?->format('d M Y') }}</p>
    </div>
    <div style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
        <a href="{{ route('persuratan.surat-keluar.index') }}" class="btn btn-secondary">← Daftar Surat Keluar</a>
        @can('update', $suratKeluar)
            <a href="{{ route('persuratan.surat-keluar.edit', $suratKeluar) }}" class="btn btn-secondary">Ubah</a>
        @endcan
        <div class="dropdown">
            <button type="button" class="btn btn-primary" onclick="toggleDropdown(this, event)">Preview / Unduh ▾</button>
            <div class="dropdown-menu">
                <a href="{{ route('surat-keluar.cetak', $suratKeluar) }}" target="_blank" class="dropdown-item">Preview / Cetak (A4)</a>
                <a href="{{ route('surat-keluar.pdf', $suratKeluar) }}" class="dropdown-item">Unduh PDF</a>
                <a href="{{ route('surat-keluar.docx', $suratKeluar) }}" class="dropdown-item">Unduh Word (.docx)</a>
            </div>
        </div>
        @if($suratKeluar->status === App\Models\SuratKeluar::STATUS_VOID && auth()->user()->can('create', App\Models\SuratKeluar::class))
            <a href="{{ route('persuratan.surat-keluar.create', ['pakai_ulang' => $suratKeluar->id]) }}" class="btn btn-primary">Pakai Ulang Nomor Ini</a>
        @endif
        @can('void', $suratKeluar)
            <button type="button" class="btn btn-secondary" style="color:var(--warning); border-color:#fde68a;"
                onclick="document.getElementById('void-show-modal').style.display='flex'">VOID Nomor</button>
        @endcan
        @can('delete', $suratKeluar)
            <form method="POST" action="{{ route('persuratan.surat-keluar.destroy', $suratKeluar) }}" onsubmit="return confirm('Hapus surat keluar {{ $suratKeluar->nomor_lengkap }}?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
        @endcan
    </div>
</div>

<div class="card">
    <table>
        <tr><th style="width:200px;">Nomor Surat</th><td class="font-mono" style="font-weight:700;">{{ $suratKeluar->nomor_lengkap }}</td></tr>
        <tr>
            <th>Status</th>
            <td>
                @if($suratKeluar->status === App\Models\SuratKeluar::STATUS_VOID)
                    <span class="badge badge-danger">VOID</span>
                    @if($suratKeluar->alasan_void)
                        <span class="text-muted" style="margin-left:8px;">Alasan: {{ $suratKeluar->alasan_void }}</span>
                    @endif
                @else
                    <span class="badge badge-info">{{ $suratKeluar->status }}</span>
                @endif
            </td>
        </tr>
        <tr><th>Jenis Surat</th><td><span class="badge badge-neutral">{{ $suratKeluar->jenis }}</span></td></tr>
        <tr><th>Tanggal Surat</th><td>{{ $suratKeluar->tanggal_surat?->format('d M Y') }}</td></tr>
        <tr><th>Kode Arsip</th><td class="font-mono">{{ $suratKeluar->kode_arsip }}</td></tr>
        <tr><th>Penyusun</th><td>{{ $suratKeluar->penyusun_nama ?: ($suratKeluar->penyusun?->name ?? '-') }}</td></tr>
        <tr><th>Perihal</th><td>{{ $suratKeluar->perihal }}</td></tr>
        <tr><th>Tujuan Surat</th><td>{{ $suratKeluar->alamat_tujuan ?: '-' }}</td></tr>
        <tr><th>Penandatangan</th><td>{{ $suratKeluar->penandatangan_nama ?: '-' }} ({{ $suratKeluar->penandatangan_jabatan ?: '-' }})</td></tr>
        <tr>
            <th>Arsip Scan PDF</th>
            <td>
                @if($suratKeluar->file_scan)
                    <a href="{{ route('uploads.show', $suratKeluar->file_scan) }}" target="_blank" class="btn btn-secondary btn-sm">Lihat Scan PDF</a>
                @else
                    <span class="text-muted">Belum diunggah (opsional untuk arsip).</span>
                @endif
                @if($suratKeluar->status !== App\Models\SuratKeluar::STATUS_VOID && (auth()->user()->isAdmin() || $suratKeluar->penyusun_id === auth()->id()))
                    <form method="POST" action="{{ route('persuratan.surat-keluar.upload-scan', $suratKeluar) }}" enctype="multipart/form-data" style="display:flex; gap:8px; align-items:center; flex-wrap:wrap; margin-top:8px;">
                        @csrf
                        <input type="file" name="file_scan" accept="application/pdf" class="form-control" style="max-width:260px;" required>
                        <button type="submit" class="btn btn-primary btn-sm">{{ $suratKeluar->file_scan ? 'Ganti Scan PDF' : 'Unggah Scan PDF' }}</button>
                    </form>
                @endif
            </td>
        </tr>
        @if($suratKeluar->isi_surat)
            <tr><th>Isi Surat</th><td style="white-space:pre-line;">{{ $suratKeluar->isi_surat }}</td></tr>
        @endif
    </table>
</div>

@can('void', $suratKeluar)
<div id="void-show-modal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.45); z-index:9998; align-items:center; justify-content:center; padding:16px;">
    <div class="card" style="width:100%; max-width:460px;">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <div class="card-title">VOID Nomor Surat</div>
            <button type="button" class="toast-close" onclick="document.getElementById('void-show-modal').style.display='none'">×</button>
        </div>
        <p class="text-muted">Nomor <strong class="font-mono">{{ $suratKeluar->nomor_lengkap }}</strong> akan ditandai <strong>VOID</strong> dan tidak akan dipakai ulang.</p>
        <form method="POST" action="{{ route('persuratan.surat-keluar.void', $suratKeluar) }}" style="display:flex; flex-direction:column; gap:12px;">
            @csrf
            <div class="form-group">
                <label>Alasan VOID *</label>
                <textarea name="alasan_void" rows="3" class="form-control" placeholder="Jelaskan alasan pembatalan nomor surat..." required></textarea>
            </div>
            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('void-show-modal').style.display='none'">Batal</button>
                <button type="submit" class="btn btn-danger">Konfirmasi VOID</button>
            </div>
        </form>
    </div>
</div>
@endcan
@endsection
