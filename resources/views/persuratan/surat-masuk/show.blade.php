@extends('layouts.app')

@section('title', 'Detail Surat Masuk · SI Perkantoran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Surat Masuk #{{ $suratMasuk->no_agenda }}/{{ $suratMasuk->tahun }}</h1>
        <p class="page-subtitle">{{ $suratMasuk->pengirim }}</p>
    </div>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="{{ route('persuratan.surat-masuk.index') }}" class="btn btn-secondary">← Daftar Surat Masuk</a>
        @can('update', $suratMasuk)
            <a href="{{ route('persuratan.surat-masuk.edit', $suratMasuk) }}" class="btn btn-primary">Ubah Data</a>
        @endcan
        @can('delete', $suratMasuk)
            <form method="POST" action="{{ route('persuratan.surat-masuk.destroy', $suratMasuk) }}" onsubmit="return confirm('Hapus surat masuk #{{ $suratMasuk->no_agenda }}/{{ $suratMasuk->tahun }}?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
        @endcan
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-title">Informasi Surat</div>
        <table>
            <tr><th style="width:180px;">Nomor Agenda</th><td class="font-mono">#{{ $suratMasuk->no_agenda }}/{{ $suratMasuk->tahun }}</td></tr>
            <tr><th>Nomor Pengirim</th><td class="font-mono">{{ $suratMasuk->nomor_surat_pengirim ?: '-' }}</td></tr>
            <tr><th>Tanggal Surat</th><td>{{ $suratMasuk->tanggal_surat?->format('d M Y') ?: '-' }}</td></tr>
            <tr><th>Tanggal Diterima</th><td>{{ $suratMasuk->tanggal_diterima?->format('d M Y') }}</td></tr>
            <tr><th>Pengirim</th><td>{{ $suratMasuk->pengirim }}</td></tr>
            <tr><th>Penerima</th><td>{{ $suratMasuk->nama_penerima ?: '-' }}</td></tr>
            <tr><th>Kategori</th><td><span class="badge badge-neutral">{{ $suratMasuk->kategori }}</span></td></tr>
            <tr><th>Kode Arsip</th><td class="font-mono">{{ $suratMasuk->kode_arsip ?: '-' }}</td></tr>
            <tr><th>Status</th><td><span class="badge badge-info">{{ $suratMasuk->status }}</span></td></tr>
            <tr><th>Perihal</th><td>{{ $suratMasuk->perihal }}</td></tr>
            <tr>
                <th>File Scan</th>
                <td>
                    @if($suratMasuk->file_scan)
                        <a href="{{ route('uploads.show', $suratMasuk->file_scan) }}" target="_blank" class="btn btn-secondary btn-sm">Buka Scan PDF</a>
                    @else
                        <span class="text-muted">Belum ada file scan.</span>
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <div class="card">
        <div class="card-title">Riwayat Disposisi</div>
        @forelse($suratMasuk->disposisi as $d)
            <div style="border:1px solid var(--border); border-radius:8px; padding:12px;">
                <div style="display:flex; justify-content:space-between; gap:8px;">
                    <strong>Kepada: {{ $d->kepada?->name ?? '-' }}</strong>
                    <span class="badge badge-warning">{{ $d->status }}</span>
                </div>
                <div style="font-size:13px; margin-top:6px;">{{ $d->instruksi }}</div>
                <div class="text-muted" style="margin-top:6px;">
                    Dari: {{ $d->dari?->name ?? '-' }}
                    @if($d->batas_waktu) · Batas: {{ $d->batas_waktu->format('d M Y') }} @endif
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada disposisi untuk surat ini.</p>
        @endforelse

        @can('disposisi', $suratMasuk)
            <hr style="border:none; border-top:1px solid var(--border); margin:6px 0;">
            <div class="card-title">Kirim Disposisi Baru</div>
            <form method="POST" action="{{ route('persuratan.surat-masuk.disposisi', $suratMasuk) }}" style="display:flex; flex-direction:column; gap:12px;">
                @csrf
                <div class="form-group">
                    <label>Disposisi Kepada *</label>
                    <select name="kepada_id" class="form-control" required>
                        <option value="">-- Pilih Pegawai --</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Instruksi Disposisi *</label>
                    <textarea name="instruksi" rows="3" class="form-control" required></textarea>
                </div>
                <div class="form-group">
                    <label>Batas Waktu (Opsional)</label>
                    <input type="date" name="batas_waktu" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary">Kirim Disposisi</button>
            </form>
        @endcan
    </div>
</div>
@endsection
