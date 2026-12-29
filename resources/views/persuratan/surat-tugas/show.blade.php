@extends('layouts.app')

@section('title', 'Detail Surat Tugas & SPD · SI Perkantoran')

@section('content')
@php
    $st = $peserta->suratTugas;
    $isPegawai = $peserta->user_id || filled($peserta->nomor_spd);
    $tipeLabel = $isPegawai ? 'PEGAWAI' : 'MITRA';
    $jabatanLabel = $peserta->jabatan ?: ($peserta->user?->jabatan ?? '-');
    $nipLabel = $peserta->nip ?: ($peserta->user?->nip ?? '-');
@endphp
<div class="page-header">
    <div>
        <h1 class="page-title">{{ $peserta->nama_lengkap }}</h1>
        <p class="page-subtitle font-mono">{{ $st?->suratKeluar?->nomor_lengkap ?? '-' }}</p>
    </div>
    <div style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
        <a href="{{ route('persuratan.surat-tugas.index') }}" class="btn btn-secondary">← Daftar Surat Tugas</a>
        @can('update', $peserta)
            <a href="{{ route('persuratan.surat-tugas.edit', $peserta) }}" class="btn btn-secondary">Ubah</a>
        @endcan
        @if($st || filled($peserta->nomor_spd))
            <div class="dropdown">
                <button type="button" class="btn btn-primary" onclick="toggleDropdown(this, event)">Preview / Unduh ▾</button>
                <div class="dropdown-menu">
                    @if($st)
                        <div class="dropdown-label">Surat Tugas</div>
                        <a href="{{ route('surat-tugas.cetak', $st) }}" target="_blank" class="dropdown-item">Preview / Cetak ST</a>
                        <a href="{{ route('surat-tugas.pdf', $st) }}" class="dropdown-item">Unduh PDF ST</a>
                        <a href="{{ route('surat-tugas.docx', $st) }}" class="dropdown-item">Unduh Word ST (.docx)</a>
                    @endif
                    @if(filled($peserta->nomor_spd))
                        <div class="dropdown-divider"></div>
                        <div class="dropdown-label">SPD</div>
                        <a href="{{ route('spd.cetak', $peserta) }}" target="_blank" class="dropdown-item">Preview / Cetak SPD</a>
                        <a href="{{ route('spd.pdf', $peserta) }}" class="dropdown-item">Unduh PDF SPD</a>
                        <a href="{{ route('spd.docx', $peserta) }}" class="dropdown-item">Unduh Word SPD (.docx)</a>
                    @endif
                </div>
            </div>
        @endif
        @can('delete', $peserta)
            <form method="POST" action="{{ route('persuratan.surat-tugas.destroy', $peserta) }}" onsubmit="return confirm('Hapus data Surat Tugas ({{ $peserta->nama_lengkap }})?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
        @endcan
    </div>
</div>

@if(isset($batchCount) && $batchCount > 1)
<div class="card" style="background:var(--info-bg); border-color:#93c5fd;">
    <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
        <div>
            <div style="font-weight:700; color:#1e3a8a; font-size:14px;">Batch Impor Bersama ({{ $batchCount }} Surat Tugas)</div>
            <div style="font-size:12.5px; color:#1e40af;">Unduh semua dokumen yang diimpor bersamaan, atau gunakan tombol <strong>Preview / Unduh ▾</strong> di atas untuk mengunduh satu dokumen Mitra ini saja.</div>
        </div>
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
            <a href="{{ route('persuratan.surat-tugas.batch-download', ['format' => 'pdf']) }}" class="btn btn-primary btn-sm">Unduh Semua PDF (ZIP)</a>
            <a href="{{ route('persuratan.surat-tugas.batch-download', ['format' => 'docx']) }}" class="btn btn-secondary btn-sm">Unduh Semua Word (ZIP)</a>
        </div>
    </div>
</div>
@endif

<div class="{{ $isPegawai ? 'grid-2' : '' }}">
    <div class="card">
        <div class="card-title">Informasi Surat Tugas</div>
        <table>
            <tr><th style="width:170px;">No. Surat Tugas</th><td class="font-mono">{{ $st?->suratKeluar?->nomor_lengkap ?? '-' }}</td></tr>
            @if($isPegawai)
                <tr><th>No. SPD</th><td class="font-mono">{{ $peserta->nomor_spd ?: '-' }}</td></tr>
            @endif
            <tr><th>Peserta</th><td>{{ $peserta->nama_lengkap }} <span class="badge {{ $isPegawai ? 'badge-info' : 'badge-neutral' }}" style="margin-left:6px;">{{ $tipeLabel }}</span></td></tr>
            <tr><th>Jabatan</th><td>{{ $jabatanLabel }}</td></tr>
            <tr><th>Tanggal Surat</th><td>{{ $st?->suratKeluar?->tanggal_surat?->format('d M Y') ?? '-' }}</td></tr>
            <tr><th>Penandatangan</th><td>{{ $st?->penandatangan_nama }} ({{ $st?->penandatangan_jabatan }})</td></tr>
            <tr><th>Uraian Tugas (Untuk)</th><td>{{ $st?->tugas }}</td></tr>
            <tr><th>Menimbang</th><td style="white-space:pre-line;">{{ $st?->menimbang ?: '-' }}</td></tr>
        </table>
    </div>

    @if($isPegawai)
    <div class="card">
        <div class="card-title">Informasi Perjalanan Dinas (SPD)</div>
        <table>
            <tr><th style="width:170px;">Peserta</th><td>{{ $peserta->nama_lengkap }} ({{ $tipeLabel }})</td></tr>
            <tr><th>Jabatan / NIP</th><td>{{ $jabatanLabel }} · {{ $nipLabel }}</td></tr>
            <tr><th>Tujuan</th><td>{{ $st?->tujuan ?: '-' }}</td></tr>
            <tr><th>Tanggal</th><td>{{ $st?->tanggal_mulai?->format('d M Y') }} s.d. {{ $st?->tanggal_selesai?->format('d M Y') }}</td></tr>
            <tr><th>Berangkat / Kembali</th><td>{{ $st?->tempat_berangkat ?: '-' }} → {{ $st?->tempat_kembali ?: '-' }}</td></tr>
            <tr><th>Angkutan</th><td>{{ $st?->angkutan ?: '-' }}</td></tr>
            <tr><th>Anggaran / MAK</th><td>{{ $st?->sumber_anggaran ?: '-' }} · <span class="font-mono">{{ $st?->mak ?: '-' }}</span></td></tr>
        </table>
    </div>
    @endif
</div>
@endsection
