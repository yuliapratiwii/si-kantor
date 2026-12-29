@extends('layouts.app')

@section('title', 'Buat Surat Tugas & SPD · SI Perkantoran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Buat Surat Tugas &amp; SPD</h1>
        <p class="page-subtitle">Pilih Pegawai (terbit Surat Tugas + SPD) atau Mitra Statistik (Surat Tugas tanpa SPD).</p>
    </div>
    <a href="{{ route('persuratan.surat-tugas.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<form id="st-form" method="POST" action="{{ route('persuratan.surat-tugas.store') }}" style="display:flex; flex-direction:column; gap:18px;">
    @csrf

    {{-- 1. Daftar Peserta --}}
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap;">
            <div>
                <div class="card-title">1. Daftar Pegawai / Mitra Statistik (Kepada)</div>
                <div class="text-muted">Bisa menambah lebih dari satu peserta atau mengimpor daftar Mitra dari Excel.</div>
            </div>
            <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                <a href="{{ route('persuratan.surat-tugas.template-mitra') }}" class="btn btn-secondary btn-sm">Template Excel Mitra</a>
                <label class="btn btn-secondary btn-sm" style="margin:0; cursor:pointer;">
                    Impor Excel Mitra
                    <input type="file" id="mitra-excel-input" accept=".xlsx,.xls,.csv" style="display:none;" onchange="importMitraExcel(this)">
                </label>
                <button type="button" class="btn btn-primary btn-sm" onclick="addPesertaRow()">+ Tambah Peserta</button>
            </div>
        </div>

        <div id="peserta-container" style="display:flex; flex-direction:column; gap:12px;"></div>
    </div>

    {{-- 2. Informasi Surat Tugas --}}
    <div class="card">
        <div class="card-title">2. Informasi Surat Tugas</div>
        <div style="padding:12px; border-radius:8px; background:var(--info-bg); border:1px solid #bfdbfe; font-size:12.5px; color:#1e3a8a;">
            <div>No. Urut List Berikutnya: <strong class="font-mono">#{{ $nextUrut }}</strong></div>
            <div>Estimasi No. Surat Tugas: <strong class="font-mono">{{ $previewSt }}</strong></div>
            <div id="preview-spd-box">Estimasi No. SPD (Pegawai): <strong class="font-mono">{{ $previewSpd }}</strong></div>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label>Tanggal Surat *</label>
                <input type="date" name="tanggal_surat" value="{{ old('tanggal_surat', date('Y-m-d')) }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Kode Arsip *</label>
                <input type="text" name="kode_arsip" list="kode-arsip-list" value="{{ old('kode_arsip', 'KP.650') }}" class="form-control" required>
                <datalist id="kode-arsip-list">
                    @foreach($kodeArsips as $ka)
                        <option value="{{ $ka->kode }}">{{ $ka->kode }} — {{ $ka->uraian }}</option>
                    @endforeach
                </datalist>
            </div>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label>Nama Penandatangan *</label>
                <input type="text" name="penandatangan_nama" value="{{ old('penandatangan_nama', 'Uray Naviandi') }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Jabatan Penandatangan *</label>
                <input type="text" name="penandatangan_jabatan" value="{{ old('penandatangan_jabatan', 'Kepala BPS Kota Lubuk Linggau') }}" class="form-control" required>
            </div>
        </div>

        <div class="form-group">
            <label>Menimbang</label>
            <textarea name="menimbang" rows="3" class="form-control">{{ old('menimbang', "a. Bahwa dalam rangka pelaksanaan kegiatan BPS Kota Lubuk Linggau;\nb. Bahwa nama yang tersebut dalam surat ini ditugaskan untuk mengikuti kegiatan dimaksud") }}</textarea>
        </div>

        <div class="form-group">
            <label>Untuk (Uraian Tugas Default) *</label>
            <textarea name="tugas" rows="3" class="form-control" placeholder="Uraian tugas di Surat Tugas & Maksud Perjalanan di SPD">{{ old('tugas') }}</textarea>
        </div>

        <div>
            <button type="button" class="btn btn-secondary" onclick="previewDokumen('{{ route('persuratan.surat-tugas.preview-st') }}')">Pratinjau Draf Surat Tugas (A4)</button>
        </div>
    </div>

    {{-- 3. Informasi SPD (khusus jika ada Pegawai) --}}
    <div class="card" id="spd-section">
        <div class="card-title">3. Informasi SPD (Surat Perjalanan Dinas · Khusus Pegawai)</div>
        <div class="form-row-2">
            <div class="form-group">
                <label>Sumber Anggaran</label>
                <select name="sumber_anggaran" class="form-control">
                    @foreach(App\Models\SuratTugas::SUMBER_ANGGARAN_LIST as $k => $lbl)
                        <option value="{{ $k }}" @selected(old('sumber_anggaran', 'DIPA') === $k)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>MAK (Mata Anggaran Kegiatan)</label>
                <input type="text" name="mak" list="mak-list" value="{{ old('mak', '054.01.GG.2899.BMA.006.005.A.524113') }}" class="form-control font-mono">
                <datalist id="mak-list">
                    <option value="054.01.GG.2899.BMA.006.005.A.524113">
                    <option value="054.01.GG.2899.BMA.006.005.A.521213">
                    <option value="054.01.GG.2898.BMA.006.005.A.524113">
                    <option value="054.01.GG.2902.FAN.ZZ1.051.A.524113">
                </datalist>
            </div>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label>Tanggal Berangkat / Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', date('Y-m-d')) }}" class="form-control">
            </div>
            <div class="form-group">
                <label>Tanggal Kembali / Selesai</label>
                <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', date('Y-m-d')) }}" class="form-control">
            </div>
        </div>

        <div class="form-group">
            <label>Tujuan / Lokasi Perjalanan</label>
            <input type="text" name="tujuan" value="{{ old('tujuan') }}" class="form-control" placeholder="mis. Kota Palembang / Kecamatan Lubuk Linggau Barat I">
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label>Tempat Keberangkatan</label>
                <input type="text" name="tempat_berangkat" value="{{ old('tempat_berangkat', 'BPS Kota Lubuklinggau') }}" class="form-control">
            </div>
            <div class="form-group">
                <label>Tempat Kembali</label>
                <input type="text" name="tempat_kembali" value="{{ old('tempat_kembali', 'BPS Kota Lubuklinggau') }}" class="form-control">
            </div>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label>Alat Angkutan</label>
                <select name="angkutan" class="form-control">
                    @foreach(['Kendaraan Umum','Kendaraan Dinas','Pesawat Udara','Kereta Api'] as $ang)
                        <option value="{{ $ang }}" @selected(old('angkutan', 'Kendaraan Umum') === $ang)>{{ $ang }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Lembar Visum (Opsional)</label>
                <input type="text" name="lembar_visum" value="{{ old('lembar_visum') }}" class="form-control">
            </div>
        </div>

        <div>
            <button type="button" class="btn btn-secondary" onclick="previewDokumen('{{ route('persuratan.surat-tugas.preview-spd') }}')">Pratinjau Draf SPD (A4)</button>
        </div>
    </div>

    <div style="display:flex; gap:10px;">
        <button type="submit" class="btn btn-primary">Terbitkan Surat Tugas &amp; SPD</button>
        <a href="{{ route('persuratan.surat-tugas.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>

<script>
const USERS = @json($users);
let rowIdx = 0;

function addPesertaRow(preset = {}) {
    const idx = rowIdx++;
    const tipe = preset.tipe_peserta || 'PEGAWAI';
    const userOptions = USERS.map(u => `<option value="${u.id}" ${String(preset.user_id) === String(u.id) ? 'selected' : ''}>${u.name}${u.jabatan ? ' — ' + u.jabatan : ''}</option>`).join('');

    const div = document.createElement('div');
    div.className = 'peserta-row';
    div.style.cssText = 'border:1px solid var(--border); border-radius:10px; padding:14px; background:var(--bg-canvas); display:flex; flex-direction:column; gap:10px;';
    div.innerHTML = `
        <div style="display:flex; justify-content:space-between; align-items:center; gap:10px;">
            <strong style="font-size:13px;">Peserta #${idx + 1}</strong>
            <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.peserta-row').remove(); toggleSpdSection();">Hapus</button>
        </div>
        <div class="form-row-2">
            <div class="form-group">
                <label>Status Peserta *</label>
                <select name="peserta[${idx}][tipe_peserta]" class="form-control tipe-select" onchange="onTipeChange(this)">
                    <option value="PEGAWAI" ${tipe === 'PEGAWAI' ? 'selected' : ''}>Pegawai (Terbit SPD)</option>
                    <option value="MITRA" ${tipe === 'MITRA' ? 'selected' : ''}>Mitra (Tanpa SPD)</option>
                </select>
            </div>
            <div class="form-group pegawai-field" style="display:${tipe === 'PEGAWAI' ? 'flex' : 'none'};">
                <label>Pilih Pegawai *</label>
                <select name="peserta[${idx}][user_id]" class="form-control">
                    <option value="">-- Pilih Pegawai --</option>
                    ${userOptions}
                </select>
            </div>
            <div class="form-group mitra-field" style="display:${tipe === 'MITRA' ? 'flex' : 'none'};">
                <label>Nama Mitra *</label>
                <input type="text" name="peserta[${idx}][nama_mitra]" class="form-control" placeholder="Nama lengkap mitra">
            </div>
        </div>
        <div class="form-row-2 mitra-extra" style="display:${tipe === 'MITRA' ? 'grid' : 'none'};">
            <div class="form-group">
                <label>Uraian Tugas / Untuk (Khusus Mitra)</label>
                <input type="text" name="peserta[${idx}][tugas]" class="form-control" placeholder="Mengisi bagian Untuk di Surat Tugas">
            </div>
            <div class="form-group">
                <label>Jabatan</label>
                <input type="text" name="peserta[${idx}][jabatan]" class="form-control">
            </div>
            <input type="hidden" name="peserta[${idx}][menimbang]">
            <input type="hidden" name="peserta[${idx}][tanggal_surat]">
        </div>
    `;
    if (tipe === 'MITRA') {
        div.querySelector(`input[name="peserta[${idx}][nama_mitra]"]`).value = preset.nama_mitra || '';
        div.querySelector(`input[name="peserta[${idx}][tugas]"]`).value = preset.tugas || '';
        div.querySelector(`input[name="peserta[${idx}][jabatan]"]`).value = preset.jabatan || 'Mitra Statistik';
        div.querySelector(`input[name="peserta[${idx}][menimbang]"]`).value = preset.menimbang || '';
        div.querySelector(`input[name="peserta[${idx}][tanggal_surat]"]`).value = preset.tanggal_surat || '';
    }
    document.getElementById('peserta-container').appendChild(div);
    toggleSpdSection();
}

function onTipeChange(select) {
    const row = select.closest('.peserta-row');
    const isPegawai = select.value === 'PEGAWAI';
    row.querySelector('.pegawai-field').style.display = isPegawai ? 'flex' : 'none';
    row.querySelector('.mitra-field').style.display = isPegawai ? 'none' : 'flex';
    row.querySelector('.mitra-extra').style.display = isPegawai ? 'none' : 'grid';
    toggleSpdSection();
}

function toggleSpdSection() {
    const hasPegawai = Array.from(document.querySelectorAll('.tipe-select')).some(s => s.value === 'PEGAWAI');
    document.getElementById('spd-section').style.display = hasPegawai ? 'flex' : 'none';
    document.getElementById('preview-spd-box').style.display = hasPegawai ? 'block' : 'none';
}

async function importMitraExcel(input) {
    if (!input.files.length) return;
    const fd = new FormData();
    fd.append('file_excel', input.files[0]);
    const res = await fetch('{{ route("persuratan.surat-tugas.import-mitra") }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: fd
    });
    if (res.ok) {
        const data = await res.json();
        if (data.items && data.items.length) {
            // Hapus baris kosong bawaan sebelum mengisi hasil impor mulai dari baris pertama
            document.querySelectorAll('#peserta-container .peserta-row').forEach(row => {
                const tipe = row.querySelector('.tipe-select')?.value;
                const userId = row.querySelector('select[name*="[user_id]"]')?.value;
                const namaMitra = row.querySelector('input[name*="[nama_mitra]"]')?.value?.trim();
                if ((tipe === 'PEGAWAI' && !userId) || (tipe === 'MITRA' && !namaMitra)) {
                    row.remove();
                }
            });
            rowIdx = 0;
            document.querySelectorAll('#peserta-container .peserta-row').forEach(() => rowIdx++);
            data.items.forEach(item => addPesertaRow(item));

            const firstMenimbang = data.items.find(i => i.menimbang && i.menimbang.trim() !== '')?.menimbang;
            if (firstMenimbang) {
                const menimbangEl = document.querySelector('textarea[name="menimbang"]');
                if (menimbangEl) menimbangEl.value = firstMenimbang;
            }
            const firstTugas = data.items.find(i => i.tugas && i.tugas.trim() !== '')?.tugas;
            if (firstTugas) {
                const tugasEl = document.querySelector('textarea[name="tugas"]');
                if (tugasEl && tugasEl.value.trim() === '') tugasEl.value = firstTugas;
            }

            showToast(data.items.length + ' Mitra berhasil dimuat ke daftar peserta.', 'success', 'Impor Berhasil');
        } else {
            showToast('Tidak ada baris nama mitra yang terbaca dari file Excel.', 'warning', 'Data Kosong');
        }
    } else {
        showToast('Gagal mengimpor file Excel. Pastikan format sesuai template.', 'error');
    }
    input.value = '';
}

async function previewDokumen(url) {
    const form = document.getElementById('st-form');
    const fd = new FormData(form);
    const res = await fetch(url, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: fd
    });
    if (res.ok) {
        const data = await res.json();
        window.open(data.url, '_blank');
    } else {
        showToast('Gagal membuat pratinjau draf dokumen.', 'error');
    }
}

addPesertaRow();
</script>
@endsection
