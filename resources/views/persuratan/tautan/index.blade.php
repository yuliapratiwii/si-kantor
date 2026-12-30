@extends('layouts.app')

@section('title', 'Portal Tautan & Dokumen Lainnya · SI Perkantoran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Portal Tautan &amp; Dokumen Lainnya</h1>
        <p class="page-subtitle">Akses satu pintu ke spreadsheet, formulir permintaan, pengadaan, e-TTD, dan tautan administrasi BPS Kota Lubuklinggau.</p>
    </div>
</div>

@if($isAdmin)
<div class="card">
    <div class="card-title">Tambah Tautan Baru</div>
    <form method="POST" action="{{ route('persuratan.tautan.store') }}" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:10px; align-items:end;">
        @csrf
        <div class="form-group">
            <label>Judul Tautan *</label>
            <input type="text" name="judul" class="form-control" placeholder="mis. Spreadsheet Pengadaan" required>
        </div>
        <div class="form-group">
            <label>Kategori *</label>
            <input type="text" name="kategori" class="form-control" list="kategori-tautan-list" placeholder="mis. Keuangan & Pengadaan" required>
            <datalist id="kategori-tautan-list">
                <option value="Keuangan & Pengadaan">
                <option value="Persuratan & BAST">
                <option value="Layanan Pusat">
                <option value="Umum">
            </datalist>
        </div>
        <div class="form-group" style="grid-column: span 2;">
            <label>URL / Link *</label>
            <input type="url" name="url" class="form-control" placeholder="https://..." required>
        </div>
        <div class="form-group" style="grid-column: span 2;">
            <label>Deskripsi Singkat</label>
            <input type="text" name="deskripsi" class="form-control" placeholder="Keterangan fungsi atau kegunaan tautan...">
        </div>
        <div class="form-group">
            <label>Urutan</label>
            <input type="number" name="urutan" class="form-control" value="0" min="0">
        </div>
        <div>
            <button type="submit" class="btn btn-primary" style="width:100%;">+ Tambah Tautan</button>
        </div>
    </form>
</div>
@endif

<div class="card">
    <form method="GET" action="{{ route('persuratan.tautan.index') }}" style="display:flex; gap:10px; flex-wrap:wrap; align-items:end;">
        <div class="form-group" style="flex:1; min-width:220px;">
            <label>Cari Tautan</label>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari judul, kategori, keterangan...">
        </div>
        <div class="form-group" style="width:220px;">
            <label>Kategori</label>
            <select name="kategori" class="form-control">
                <option value="">Semua Kategori</option>
                @foreach($kategoris as $kat)
                    <option value="{{ $kat }}" @selected(request('kategori') === $kat)>{{ $kat }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Filter</button>
        @if(request()->hasAny(['search', 'kategori']))
            <a href="{{ route('persuratan.tautan.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>
</div>

<div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(300px, 1fr)); gap:14px;">
    @forelse($tautans as $item)
        <div class="card" style="display:flex; flex-direction:column; justify-content:space-between; gap:12px; {{ !$item->is_active ? 'opacity:0.65;' : '' }}">
            <div>
                <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:6px;">
                    <span class="badge badge-blue">{{ $item->kategori }}</span>
                    @if(!$item->is_active)
                        <span class="badge badge-gray">Nonaktif</span>
                    @endif
                </div>
                <div style="font-size:15px; font-weight:700; color:#0f172a; margin-bottom:4px;">{{ $item->judul }}</div>
                @if($item->deskripsi)
                    <p style="font-size:12.5px; color:#475569; margin:0; line-height:1.5;">{{ $item->deskripsi }}</p>
                @endif
            </div>
            <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center; justify-content:space-between; border-top:1px solid #e2e8f0; padding-top:10px;">
                <a href="{{ $item->url }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm">Buka Tautan ↗</a>
                @if($isAdmin)
                    <div style="display:flex; gap:6px;">
                        <button type="button" class="btn btn-secondary btn-sm" onclick="document.getElementById('edit-tautan-{{ $item->id }}').style.display='flex'">Ubah</button>
                        <form method="POST" action="{{ route('persuratan.tautan.destroy', $item) }}" onsubmit="return confirm('Hapus tautan {{ addslashes($item->judul) }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>

        @if($isAdmin)
        <div id="edit-tautan-{{ $item->id }}" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,.5); z-index:999; align-items:center; justify-content:center; padding:16px;">
            <div class="card" style="width:100%; max-width:520px;">
                <div class="card-title">Ubah Tautan</div>
                <form method="POST" action="{{ route('persuratan.tautan.update', $item) }}" style="display:flex; flex-direction:column; gap:10px;">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label>Judul *</label>
                        <input type="text" name="judul" value="{{ $item->judul }}" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori *</label>
                        <input type="text" name="kategori" value="{{ $item->kategori }}" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>URL *</label>
                        <input type="url" name="url" value="{{ $item->url }}" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <input type="text" name="deskripsi" value="{{ $item->deskripsi }}" class="form-control">
                    </div>
                    <div style="display:flex; gap:10px;">
                        <div class="form-group" style="width:120px;">
                            <label>Urutan</label>
                            <input type="number" name="urutan" value="{{ $item->urutan }}" class="form-control" min="0">
                        </div>
                        <div class="form-group" style="flex:1; justify-content:flex-end;">
                            <label style="display:flex; align-items:center; gap:6px; cursor:pointer;">
                                <input type="checkbox" name="is_active" value="1" @checked($item->is_active)>
                                Tautan Aktif
                            </label>
                        </div>
                    </div>
                    <div style="display:flex; gap:8px; justify-content:flex-end; margin-top:6px;">
                        <button type="button" class="btn btn-secondary" onclick="document.getElementById('edit-tautan-{{ $item->id }}').style.display='none'">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
        @endif
    @empty
        <div class="card" style="grid-column: 1 / -1; text-align:center; color:#64748b; padding:32px;">
            Belum ada tautan dokumen yang ditambahkan.
        </div>
    @endforelse
</div>
@endsection
