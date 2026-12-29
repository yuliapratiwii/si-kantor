@extends('layouts.app')

@section('title', 'Kode Arsip & Pengaturan Nomor · SI Perkantoran')

@section('content')
@php $activeTab = request('tab') === 'pengaturan' && !empty($settings) ? 'pengaturan' : 'kode'; @endphp
<div class="page-header">
    <div>
        <h1 class="page-title">{{ !empty($settings) ? 'Kode Arsip & Pengaturan Nomor' : 'Master Kode Arsip' }}</h1>
        <p class="page-subtitle">Klasifikasi kode arsip serta konfigurasi format penomoran surat otomatis.</p>
    </div>
    <div id="kode-header-actions" style="display:{{ $activeTab === 'kode' ? 'flex' : 'none' }}; gap:10px; flex-wrap:wrap;">
        <a href="{{ route('persuratan.kode-arsip.template') }}" class="btn btn-secondary">Template Excel</a>
        @can('create', App\Models\KodeArsip::class)
            <form method="POST" action="{{ route('persuratan.kode-arsip.import') }}" enctype="multipart/form-data" style="display:flex; gap:6px; align-items:center;">
                @csrf
                <label class="btn btn-secondary" style="margin:0; cursor:pointer;">
                    Import Excel
                    <input type="file" name="file_excel" accept=".xlsx,.xls,.csv" style="display:none;" onchange="this.form.submit()">
                </label>
            </form>
        @endcan
    </div>
</div>

@if(!empty($settings))
<div style="display:flex; gap:8px; flex-wrap:wrap;">
    <button type="button" id="tab-btn-kode" class="btn {{ $activeTab === 'kode' ? 'btn-primary' : 'btn-secondary' }}" onclick="switchKodeTab('kode')">Master Kode Arsip</button>
    <button type="button" id="tab-btn-pengaturan" class="btn {{ $activeTab === 'pengaturan' ? 'btn-primary' : 'btn-secondary' }}" onclick="switchKodeTab('pengaturan')">Pengaturan Nomor</button>
</div>
@endif

<div id="tab-pane-kode" style="display:{{ $activeTab === 'kode' ? 'flex' : 'none' }}; flex-direction:column; gap:16px;">

@can('create', App\Models\KodeArsip::class)
<div class="card">
    <div class="card-title">Tambah Kode Arsip</div>
    <form method="POST" action="{{ route('persuratan.kode-arsip.store') }}" style="display:flex; gap:10px; flex-wrap:wrap; align-items:end;">
        @csrf
        <div class="form-group" style="width:150px;">
            <label>Kode *</label>
            <input type="text" name="kode" class="form-control font-mono" placeholder="mis. KU.340" required>
        </div>
        <div class="form-group" style="flex:1; min-width:220px;">
            <label>Uraian *</label>
            <input type="text" name="uraian" class="form-control" placeholder="Uraian klasifikasi arsip" required>
        </div>
        <div class="form-group" style="width:160px;">
            <label>Kategori</label>
            <input type="text" name="kategori" class="form-control" placeholder="Opsional">
        </div>
        <button type="submit" class="btn btn-primary">+ Tambah</button>
    </form>
</div>
@endcan

<div class="card">
    <form method="GET" action="{{ route('persuratan.kode-arsip.index') }}" style="display:flex; gap:10px; flex-wrap:wrap; align-items:end;">
        <div class="form-group" style="flex:1; min-width:200px;">
            <label>Cari</label>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Kode, uraian, kategori...">
        </div>
        <div class="form-group" style="width:140px;">
            <label>Status</label>
            <select name="aktif" class="form-control">
                <option value="">Semua</option>
                <option value="1" @selected(request('aktif') === '1')>Aktif</option>
                <option value="0" @selected(request('aktif') === '0')>Nonaktif</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Filter</button>
        @if(request()->hasAny(['search','aktif']))
            <a href="{{ route('persuratan.kode-arsip.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>

    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Uraian</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kodeArsips as $ka)
                    <tr>
                        <td class="font-mono" style="font-weight:600;">{{ $ka->kode }}</td>
                        <td>{{ $ka->uraian }}</td>
                        <td>{{ $ka->kategori ?: '-' }}</td>
                        <td>
                            <span class="badge {{ $ka->aktif ? 'badge-success' : 'badge-neutral' }}">{{ $ka->aktif ? 'Aktif' : 'Nonaktif' }}</span>
                        </td>
                        <td style="text-align:right; white-space:nowrap;">
                            @can('update', $ka)
                                <button type="button" class="btn btn-secondary btn-sm"
                                    data-id="{{ $ka->id }}"
                                    data-kode="{{ $ka->kode }}"
                                    data-uraian="{{ $ka->uraian }}"
                                    data-kategori="{{ $ka->kategori }}"
                                    data-aktif="{{ $ka->aktif ? '1' : '0' }}"
                                    onclick="openEditKodeModal(this)">Ubah</button>
                                <form method="POST" action="{{ route('persuratan.kode-arsip.update', $ka) }}" style="display:inline;">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="kode" value="{{ $ka->kode }}">
                                    <input type="hidden" name="uraian" value="{{ $ka->uraian }}">
                                    <input type="hidden" name="kategori" value="{{ $ka->kategori }}">
                                    <input type="hidden" name="aktif" value="{{ $ka->aktif ? '0' : '1' }}">
                                    <button type="submit" class="btn btn-secondary btn-sm">{{ $ka->aktif ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </form>
                            @endcan
                            @can('delete', $ka)
                                <form method="POST" action="{{ route('persuratan.kode-arsip.destroy', $ka) }}" style="display:inline;" onsubmit="return confirm('Hapus kode arsip {{ $ka->kode }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; color:var(--text-muted); padding:28px;">Belum ada data kode arsip.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        {{ $kodeArsips->links() }}
    </div>
</div>
</div>

@if(!empty($settings))
<div id="tab-pane-pengaturan" class="card" style="display:{{ $activeTab === 'pengaturan' ? 'flex' : 'none' }};">
    <form method="POST" action="{{ route('persuratan.pengaturan.update') }}" style="display:flex; flex-direction:column; gap:18px;">
        @csrf
        @method('PUT')

        <div class="grid-3">
            <div class="form-group">
                <label>Kode Satker *</label>
                <input type="text" name="kode_satker" value="{{ old('kode_satker', $settings['kode_satker']) }}" class="form-control font-mono" required>
            </div>
            <div class="form-group">
                <label>Tahun Aktif *</label>
                <input type="number" name="tahun_aktif" value="{{ old('tahun_aktif', $settings['tahun_aktif']) }}" class="form-control font-mono" required>
            </div>
            <div class="form-group">
                <label>Jumlah Digit Urut *</label>
                <input type="number" name="digit_urut" min="2" max="5" value="{{ old('digit_urut', $settings['digit_urut']) }}" class="form-control font-mono" required>
            </div>
        </div>

        <hr style="border:none; border-top:1px solid var(--border);">

        <div>
            <div class="card-title">Template Format Nomor</div>
            <div class="text-muted">Variabel yang tersedia: <code>{urut}</code>, <code>{satker}</code>, <code>{kode_arsip}</code>, <code>{tahun}</code></div>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label>Format Surat Keluar Umum *</label>
                <input type="text" name="format_surat_keluar" value="{{ old('format_surat_keluar', $settings['format_surat_keluar']) }}" class="form-control font-mono" required>
            </div>
            <div class="form-group">
                <label>Format Nota Dinas *</label>
                <input type="text" name="format_nota_dinas" value="{{ old('format_nota_dinas', $settings['format_nota_dinas']) }}" class="form-control font-mono" required>
            </div>
            <div class="form-group">
                <label>Format SK *</label>
                <input type="text" name="format_sk" value="{{ old('format_sk', $settings['format_sk']) }}" class="form-control font-mono" required>
            </div>
            <div class="form-group">
                <label>Format BAST *</label>
                <input type="text" name="format_bast" value="{{ old('format_bast', $settings['format_bast']) }}" class="form-control font-mono" required>
            </div>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label>Format Surat Tugas *</label>
                <input type="text" name="format_surat_tugas" value="{{ old('format_surat_tugas', $settings['format_surat_tugas']) }}" class="form-control font-mono" required>
            </div>
            <div class="form-group">
                <label>Format SPD *</label>
                <input type="text" name="format_spd" value="{{ old('format_spd', $settings['format_spd']) }}" class="form-control font-mono" required>
            </div>
        </div>

        <div>
            <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
        </div>
    </form>
</div>
@endif

<div id="edit-kode-modal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.45); z-index:9998; align-items:center; justify-content:center; padding:16px;">
    <div class="card" style="width:100%; max-width:460px;">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <div class="card-title">Ubah Kode Arsip</div>
            <button type="button" class="toast-close" onclick="document.getElementById('edit-kode-modal').style.display='none'">×</button>
        </div>
        <form id="edit-kode-form" method="POST" style="display:flex; flex-direction:column; gap:12px;">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Kode *</label>
                <input type="text" name="kode" id="edit-kode-input" class="form-control font-mono" required>
            </div>
            <div class="form-group">
                <label>Uraian *</label>
                <input type="text" name="uraian" id="edit-uraian-input" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <input type="text" name="kategori" id="edit-kategori-input" class="form-control">
            </div>
            <label style="display:flex; align-items:center; gap:8px; font-size:13px;">
                <input type="checkbox" name="aktif" id="edit-aktif-input" value="1"> Aktif
            </label>
            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('edit-kode-modal').style.display='none'">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
<script>
function openEditKodeModal(btn) {
    document.getElementById('edit-kode-form').action = '{{ url("/persuratan/kode-arsip") }}/' + btn.dataset.id;
    document.getElementById('edit-kode-input').value = btn.dataset.kode || '';
    document.getElementById('edit-uraian-input').value = btn.dataset.uraian || '';
    document.getElementById('edit-kategori-input').value = btn.dataset.kategori || '';
    document.getElementById('edit-aktif-input').checked = btn.dataset.aktif === '1';
    document.getElementById('edit-kode-modal').style.display = 'flex';
}
function switchKodeTab(tab) {
    const isKode = tab === 'kode';
    document.getElementById('tab-pane-kode').style.display = isKode ? 'flex' : 'none';
    const peng = document.getElementById('tab-pane-pengaturan');
    if (peng) peng.style.display = isKode ? 'none' : 'flex';
    const actions = document.getElementById('kode-header-actions');
    if (actions) actions.style.display = isKode ? 'flex' : 'none';
    const bKode = document.getElementById('tab-btn-kode');
    const bPeng = document.getElementById('tab-btn-pengaturan');
    if (bKode && bPeng) {
        bKode.className = 'btn ' + (isKode ? 'btn-primary' : 'btn-secondary');
        bPeng.className = 'btn ' + (!isKode ? 'btn-primary' : 'btn-secondary');
    }
}
</script>
@endsection
