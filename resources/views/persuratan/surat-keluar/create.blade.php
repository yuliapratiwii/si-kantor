@extends('layouts.app')

@section('title', 'Ambil Nomor Surat Keluar · SI Perkantoran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Ambil Nomor Surat Keluar</h1>
        <p class="page-subtitle">Nomor surat resmi akan dikunci oleh server saat diterbitkan.</p>
    </div>
    <a href="{{ route('persuratan.surat-keluar.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<form id="sk-form" method="POST" action="{{ route('persuratan.surat-keluar.store') }}" style="display:flex; flex-direction:column; gap:18px;">
    @csrf
    <div class="grid-3" style="grid-template-columns: 2fr 1fr;">
        <div class="card">
            <div class="card-title">Detail Surat Keluar</div>
            <div class="form-row-2">
                <div class="form-group">
                    <label>Jenis Surat *</label>
                    <select name="jenis" id="sk-jenis" class="form-control" required onchange="refreshNomorPreview()">
                        @foreach($jenisList as $j => $lbl)
                            <option value="{{ $j }}" @selected(old('jenis', 'Surat Undangan') === $j)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Tanggal Surat *</label>
                    <input type="date" name="tanggal_surat" id="sk-tanggal" value="{{ old('tanggal_surat', date('Y-m-d')) }}" class="form-control" required onchange="refreshNomorPreview()">
                </div>
            </div>

            <div class="form-row-2">
                <div class="form-group">
                    <label>Kode Arsip *</label>
                    <input type="text" name="kode_arsip" id="sk-kode" list="kode-arsip-list" value="{{ old('kode_arsip') }}" class="form-control" placeholder="Pilih atau ketik kode arsip..." required oninput="refreshNomorPreview()">
                    <datalist id="kode-arsip-list">
                        @foreach($kodeArsips as $ka)
                            <option value="{{ $ka->kode }}">{{ $ka->kode }} — {{ $ka->uraian }}</option>
                        @endforeach
                    </datalist>
                </div>
                <div class="form-group">
                    <label>Nama Penyusun / Pemohon Nomor *</label>
                    <input type="text" name="penyusun_nama" list="pegawai-list" value="{{ old('penyusun_nama', auth()->user()->name) }}" class="form-control" required>
                    <datalist id="pegawai-list">
                        @foreach($users as $u)
                            <option value="{{ $u->name }}">
                        @endforeach
                    </datalist>
                </div>
            </div>

            <div class="form-group">
                <label>Perihal *</label>
                <textarea name="perihal" id="sk-perihal" rows="2" class="form-control" required>{{ old('perihal') }}</textarea>
            </div>

            <div style="display:flex; align-items:center; gap:10px; padding:10px 12px; background:var(--bg-canvas); border-radius:8px; border:1px solid var(--border);">
                <input type="checkbox" name="buat_dokumen" id="sk-buat-dok" value="1" @checked(old('buat_dokumen')) onchange="toggleDokumenSection()">
                <label for="sk-buat-dok" style="font-size:13px; font-weight:600; cursor:pointer;">Sekalian Generate Dokumen Surat (Cetak PDF / Unduh Word)</label>
            </div>

            <div id="sk-dok-section" style="display:{{ old('buat_dokumen') ? 'flex' : 'none' }}; flex-direction:column; gap:14px; padding-top:8px; border-top:1px solid var(--border);">
                <div class="form-row-2">
                    <div class="form-group">
                        <label>Sifat</label>
                        <select name="sifat" id="sk-sifat" class="form-control">
                            @foreach(['Biasa','Penting','Segera','Rahasia'] as $sf)
                                <option value="{{ $sf }}" @selected(old('sifat', 'Biasa') === $sf)>{{ $sf }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Lampiran</label>
                        <input type="text" name="lampiran" id="sk-lampiran" value="{{ old('lampiran', '-') }}" class="form-control">
                    </div>
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label>Alamat / Tujuan Surat (Yth.) *</label>
                        <input type="text" name="alamat_tujuan" id="sk-tujuan" value="{{ old('alamat_tujuan') }}" class="form-control" placeholder="mis. Kepala Dinas Kominfo Kota Lubuklinggau">
                    </div>
                    <div class="form-group">
                        <label>Tempat Tujuan (di bawah Yth.)</label>
                        <input type="text" name="tempat_tujuan" id="sk-tempat" value="{{ old('tempat_tujuan', 'di tempat') }}" class="form-control">
                    </div>
                </div>

                <div class="form-group">
                    <label>Isi Surat</label>
                    <textarea name="isi_surat" id="sk-isi" rows="9" class="form-control">{{ old('isi_surat', $defaultIsi) }}</textarea>
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label>Jabatan Penandatangan</label>
                        <input type="text" name="penandatangan_jabatan" id="sk-ttd-jabatan" value="{{ old('penandatangan_jabatan', 'Kepala BPS Kota Lubuk Linggau') }}" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Nama Penandatangan</label>
                        <input type="text" name="penandatangan_nama" id="sk-ttd-nama" value="{{ old('penandatangan_nama', 'Uray Naviandi') }}" class="form-control">
                    </div>
                </div>

                <div class="form-group">
                    <label>Tembusan Yth. (1 baris per tujuan, opsional)</label>
                    <textarea name="tembusan" id="sk-tembusan" rows="2" class="form-control">{{ old('tembusan', "Walikota Lubuk Linggau\nKepala BPS Provinsi Sumatera Selatan (sebagai laporan)") }}</textarea>
                </div>

                <div>
                    <button type="button" class="btn btn-secondary" onclick="previewDraf()">Pratinjau Draf (A4)</button>
                </div>
            </div>

            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn btn-primary">Terbitkan Nomor Surat</button>
                <a href="{{ route('persuratan.surat-keluar.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </div>

        <div class="card" style="height:fit-content; display:flex; flex-direction:column; gap:14px;">
            <div class="card-title" style="margin-bottom:0;">Pratinjau &amp; Mode Nomor</div>
            <div style="padding:14px; border-radius:10px; background:var(--info-bg); border:1px solid #bfdbfe;">
                <div id="sk-nomor-preview" class="font-mono" style="font-size:16px; font-weight:700; color:#1e3a8a; word-break:break-all;">{{ $pratinjauNomor }}</div>
                <div id="sk-nomor-hint" style="font-size:12px; color:#1e40af; margin-top:8px;">Estimasi nomor urut berikutnya. Nomor resmi dikunci saat diterbitkan.</div>
            </div>

            @php
                $initMode = old('mode_nomor', $selectedVoid ? 'pakai_ulang' : 'otomatis');
            @endphp
            <div class="form-group">
                <label>Mode Penomoran</label>
                <select name="mode_nomor" id="sk-mode-nomor" class="form-control" onchange="toggleModeNomor()">
                    <option value="otomatis" @selected($initMode === 'otomatis')>Nomor Urut Otomatis</option>
                    <option value="sisipan" @selected($initMode === 'sisipan')>Sisip Nomor Terlewat (40A, 40B, ...)</option>
                    @if($voidOptions->isNotEmpty())
                        <option value="pakai_ulang" @selected($initMode === 'pakai_ulang')>Pakai Ulang Nomor VOID ({{ $voidOptions->count() }})</option>
                    @endif
                </select>
            </div>

            <div id="sk-sisipan-wrap" class="form-group" style="display:{{ $initMode === 'sisipan' ? 'flex' : 'none' }};">
                <label>Sisip Setelah Nomor Urut *</label>
                <input type="number" name="sisipan_nomor" id="sk-sisipan-nomor" value="{{ old('sisipan_nomor') }}" min="1" class="form-control" placeholder="mis. 40" oninput="refreshNomorPreview()">
                <span style="font-size:11.5px; color:#64748b;">Huruf sisipan (A, B, C, ...) dipilih otomatis setelah nomor tersebut.</span>
            </div>

            @if($voidOptions->isNotEmpty())
            <div id="sk-void-wrap" class="form-group" style="display:{{ $initMode === 'pakai_ulang' ? 'flex' : 'none' }};">
                <label>Pilih Nomor VOID *</label>
                <select name="pakai_ulang_id" id="sk-void-id" class="form-control" onchange="refreshNomorPreview()">
                    <option value="">-- Pilih Nomor VOID --</option>
                    @foreach($voidOptions as $vo)
                        <option value="{{ $vo->id }}" data-jenis="{{ $vo->jenis }}" data-tahun="{{ $vo->tahun }}" @selected((string) old('pakai_ulang_id', $selectedVoid?->id) === (string) $vo->id)>
                            {{ $vo->nomor_lengkap }} ({{ $vo->jenis }} · {{ $vo->tahun }})
                        </option>
                    @endforeach
                </select>
                <span style="font-size:11.5px; color:#64748b;">Jenis &amp; tahun surat harus sesuai kelompok urutan nomor VOID yang dipilih.</span>
            </div>
            @endif
        </div>
    </div>
</form>

<script>
function toggleDokumenSection() {
    const checked = document.getElementById('sk-buat-dok').checked;
    document.getElementById('sk-dok-section').style.display = checked ? 'flex' : 'none';
}

function toggleModeNomor() {
    const mode = document.getElementById('sk-mode-nomor').value;
    const sisipanWrap = document.getElementById('sk-sisipan-wrap');
    const voidWrap = document.getElementById('sk-void-wrap');
    if (sisipanWrap) sisipanWrap.style.display = mode === 'sisipan' ? 'flex' : 'none';
    if (voidWrap) voidWrap.style.display = mode === 'pakai_ulang' ? 'flex' : 'none';
    refreshNomorPreview();
}

async function refreshNomorPreview() {
    const jenis = document.getElementById('sk-jenis').value;
    const kode = document.getElementById('sk-kode').value || 'KODE';
    const tanggal = document.getElementById('sk-tanggal').value;
    const mode = document.getElementById('sk-mode-nomor')?.value || 'otomatis';
    const sisipanNomor = document.getElementById('sk-sisipan-nomor')?.value || '';
    const pakaiUlangId = document.getElementById('sk-void-id')?.value || '';

    const res = await fetch('{{ route("persuratan.surat-keluar.pratinjau-nomor") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({
            jenis,
            kode_arsip: kode,
            tanggal_surat: tanggal,
            mode_nomor: mode,
            sisipan_nomor: sisipanNomor,
            pakai_ulang_id: pakaiUlangId
        })
    });
    if (res.ok) {
        const data = await res.json();
        document.getElementById('sk-nomor-preview').textContent = data.nomor;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('sk-mode-nomor')?.value !== 'otomatis') {
        refreshNomorPreview();
    }
});

async function previewDraf() {
    const form = document.getElementById('sk-form');
    const fd = new FormData(form);
    const payload = Object.fromEntries(fd.entries());
    const res = await fetch('{{ route("persuratan.surat-keluar.preview-draf") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify(payload)
    });
    if (res.ok) {
        const data = await res.json();
        window.open(data.url, '_blank');
    }
}
</script>
@endsection
