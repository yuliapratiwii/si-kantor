@extends('layouts.app')

@section('title', 'Ubah Surat Tugas & SPD · SI Perkantoran')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Ubah Surat Tugas &amp; SPD</h1>
        <p class="page-subtitle font-mono">{{ $peserta->suratTugas?->suratKeluar?->nomor_lengkap ?? '-' }}</p>
    </div>
    <a href="{{ route('persuratan.surat-tugas.show', $peserta) }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="card">
    <form method="POST" action="{{ route('persuratan.surat-tugas.update', $peserta) }}" style="display:flex; flex-direction:column; gap:16px;">
        @csrf
        @method('PUT')

        <div class="form-row-2">
            <div class="form-group">
                <label>Tanggal Surat *</label>
                <input type="date" name="tanggal_surat" value="{{ old('tanggal_surat', $peserta->suratTugas?->suratKeluar?->tanggal_surat?->format('Y-m-d')) }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Sumber Anggaran</label>
                <select name="sumber_anggaran" class="form-control">
                    @foreach(App\Models\SuratTugas::SUMBER_ANGGARAN_LIST as $k => $lbl)
                        <option value="{{ $k }}" @selected(old('sumber_anggaran', $peserta->suratTugas?->sumber_anggaran) === $k)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label>Nama Penandatangan *</label>
                <input type="text" name="penandatangan_nama" value="{{ old('penandatangan_nama', $peserta->suratTugas?->penandatangan_nama) }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Jabatan Penandatangan *</label>
                <input type="text" name="penandatangan_jabatan" value="{{ old('penandatangan_jabatan', $peserta->suratTugas?->penandatangan_jabatan) }}" class="form-control" required>
            </div>
        </div>

        <div class="form-group">
            <label>Menimbang</label>
            <textarea name="menimbang" rows="3" class="form-control">{{ old('menimbang', $peserta->suratTugas?->menimbang) }}</textarea>
        </div>

        <div class="form-group">
            <label>Untuk (Uraian Tugas) *</label>
            <textarea name="tugas" rows="3" class="form-control" required>{{ old('tugas', $peserta->suratTugas?->tugas) }}</textarea>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label>Tanggal Berangkat / Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', $peserta->suratTugas?->tanggal_mulai?->format('Y-m-d')) }}" class="form-control">
            </div>
            <div class="form-group">
                <label>Tanggal Kembali / Selesai</label>
                <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', $peserta->suratTugas?->tanggal_selesai?->format('Y-m-d')) }}" class="form-control">
            </div>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label>Tujuan</label>
                <input type="text" name="tujuan" value="{{ old('tujuan', $peserta->suratTugas?->tujuan) }}" class="form-control">
            </div>
            <div class="form-group">
                <label>MAK</label>
                <input type="text" name="mak" value="{{ old('mak', $peserta->suratTugas?->mak) }}" class="form-control font-mono">
            </div>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label>Tempat Berangkat</label>
                <input type="text" name="tempat_berangkat" value="{{ old('tempat_berangkat', $peserta->suratTugas?->tempat_berangkat) }}" class="form-control">
            </div>
            <div class="form-group">
                <label>Tempat Kembali</label>
                <input type="text" name="tempat_kembali" value="{{ old('tempat_kembali', $peserta->suratTugas?->tempat_kembali) }}" class="form-control">
            </div>
        </div>

        <div class="form-row-2">
            <div class="form-group">
                <label>Alat Angkutan</label>
                <input type="text" name="angkutan" value="{{ old('angkutan', $peserta->suratTugas?->angkutan) }}" class="form-control">
            </div>
            <div class="form-group">
                <label>Lembar Visum</label>
                <input type="text" name="lembar_visum" value="{{ old('lembar_visum', $peserta->suratTugas?->lembar_visum) }}" class="form-control">
            </div>
        </div>

        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('persuratan.surat-tugas.show', $peserta) }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
