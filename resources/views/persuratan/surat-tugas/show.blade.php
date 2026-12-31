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
                    @if($peserta->laporanPerjalananDinas)
                        <div class="dropdown-divider"></div>
                        <div class="dropdown-label">LPD</div>
                        <a href="{{ route('lpd.cetak', $peserta) }}" target="_blank" class="dropdown-item">Preview / Cetak LPD</a>
                        <a href="{{ route('lpd.pdf', $peserta) }}" class="dropdown-item">Unduh PDF LPD</a>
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
        <table style="table-layout:fixed; width:100%;">
            <tr><th style="width:170px;">No. Surat Tugas</th><td class="font-mono" style="word-break:break-word; overflow-wrap:anywhere;">{{ $st?->suratKeluar?->nomor_lengkap ?? '-' }}</td></tr>
            @if($isPegawai)
                <tr><th>No. SPD</th><td class="font-mono" style="word-break:break-word; overflow-wrap:anywhere;">{{ $peserta->nomor_spd ?: '-' }}</td></tr>
            @endif
            <tr><th>Peserta</th><td>{{ $peserta->nama_lengkap }} <span class="badge {{ $isPegawai ? 'badge-info' : 'badge-neutral' }}" style="margin-left:6px;">{{ $tipeLabel }}</span></td></tr>
            <tr><th>Jabatan</th><td>{{ $jabatanLabel }}</td></tr>
            <tr><th>Tanggal Surat</th><td>{{ $st?->suratKeluar?->tanggal_surat?->format('d M Y') ?? '-' }}</td></tr>
            <tr><th>Penandatangan</th><td>{{ $st?->penandatangan_nama }} ({{ $st?->penandatangan_jabatan }})</td></tr>
            <tr><th>Uraian Tugas (Untuk)</th><td style="word-break:break-word; overflow-wrap:anywhere;">{{ $st?->tugas }}</td></tr>
            <tr><th>Menimbang</th><td style="white-space:pre-line; word-break:break-word; overflow-wrap:anywhere;">{{ $st?->menimbang ?: '-' }}</td></tr>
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

@php
    $lpd = $peserta->laporanPerjalananDinas;
    $canEditLpd = auth()->user()->isAdmin()
        || (int) $peserta->user_id === (int) auth()->id()
        || (int) ($st?->suratKeluar?->penyusun_id) === (int) auth()->id();
@endphp

<div class="card" style="margin-top:16px;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:12px;">
        <div>
            <div class="card-title" style="margin-bottom:2px;">Laporan Perjalanan Dinas (LPD) &amp; Dokumentasi</div>
            <div style="font-size:12.5px; color:#64748b;">Isi ringkasan hasil perjalanan dan sisipkan foto dokumentasi kegiatan agar LPD siap dicetak.</div>
        </div>
        @if($lpd)
            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                <a href="{{ route('lpd.cetak', $peserta) }}" target="_blank" class="btn btn-secondary btn-sm">Preview / Cetak LPD</a>
                <a href="{{ route('lpd.pdf', $peserta) }}" class="btn btn-primary btn-sm">Unduh PDF LPD</a>
            </div>
        @endif
    </div>

    @php
        $rincianRows = old('rincian', $lpd?->rincian_kegiatan ?? []);
        if (empty($rincianRows)) {
            $rincianRows = [
                ['jam' => '08.00-08.30', 'uraian' => 'Perjalanan dari Kantor BPS Kota Lubuk Linggau menuju lokasi tujuan.', 'keterangan' => '-'],
                ['jam' => '08.30-11.30', 'uraian' => '', 'keterangan' => '-'],
            ];
        }
    @endphp

    @if($canEditLpd)
        <form method="POST" action="{{ route('persuratan.surat-tugas.lpd.save', $peserta) }}" enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:12px;">
            @csrf
            <div class="form-row-2">
                <div class="form-group">
                    <label>Tanggal Pelaksanaan</label>
                    <input type="date" name="tanggal_pelaksanaan" value="{{ old('tanggal_pelaksanaan', $lpd?->tanggal_pelaksanaan?->format('Y-m-d') ?? $st?->tanggal_mulai?->format('Y-m-d')) }}" class="form-control">
                </div>
                <div class="form-group">
                    <label>Sisipkan Foto Dokumentasi (bisa pilih lebih dari 1)</label>
                    <input type="file" name="foto_dokumentasi[]" accept="image/*" multiple class="form-control">
                </div>
            </div>

            <div class="form-group">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
                    <label style="margin:0;">Rincian Laporan Kegiatan (Format Tabel LPD) *</label>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="addLpdRow()">+ Tambah Baris</button>
                </div>
                <div style="overflow-x:auto;">
                    <table id="lpd-rincian-table" style="width:100%; border-collapse:collapse;">
                        <thead>
                            <tr>
                                <th style="width:45px; text-align:center;">No</th>
                                <th style="width:140px;">Jam *</th>
                                <th>Uraian Laporan Kegiatan *</th>
                                <th style="width:140px;">Keterangan</th>
                                <th style="width:70px; text-align:center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="lpd-rincian-body">
                            @foreach($rincianRows as $i => $row)
                                <tr class="lpd-row">
                                    <td class="lpd-no" style="text-align:center; font-weight:600;">{{ $i + 1 }}.</td>
                                    <td><input type="text" name="rincian[{{ $i }}][jam]" value="{{ $row['jam'] ?? '' }}" class="form-control" placeholder="09.00-09.30" required></td>
                                    <td><textarea name="rincian[{{ $i }}][uraian]" rows="2" class="form-control" placeholder="Tuliskan uraian kegiatan..." required>{{ $row['uraian'] ?? '' }}</textarea></td>
                                    <td><input type="text" name="rincian[{{ $i }}][keterangan]" value="{{ $row['keterangan'] ?? '-' }}" class="form-control" placeholder="-"></td>
                                    <td style="text-align:center;"><button type="button" class="btn btn-danger btn-sm" onclick="removeLpdRow(this)">Hapus</button></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <button type="submit" class="btn btn-primary">Simpan LPD &amp; Dokumentasi</button>
                <button type="button" class="btn btn-secondary" onclick="previewLpd()">Preview LPD (A4)</button>
            </div>
        </form>

        <script>
        async function previewLpd() {
            const tbody = document.getElementById('lpd-rincian-body');
            const rows = [];
            tbody.querySelectorAll('.lpd-row').forEach(tr => {
                const jam = tr.querySelector('input[name*="[jam]"]')?.value || '';
                const uraian = tr.querySelector('textarea[name*="[uraian]"]')?.value || '';
                const keterangan = tr.querySelector('input[name*="[keterangan]"]')?.value || '-';
                rows.push({ jam, uraian, keterangan });
            });
            const tgl = document.querySelector('input[name="tanggal_pelaksanaan"]')?.value || '';
            const res = await fetch('{{ route("persuratan.surat-tugas.lpd.preview", $peserta) }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ tanggal_pelaksanaan: tgl, rincian: rows })
            });
            if (res.ok) {
                const data = await res.json();
                window.open(data.url, '_blank');
            }
        }
        function reindexLpdRows() {
            const rows = document.querySelectorAll('#lpd-rincian-body .lpd-row');
            rows.forEach((tr, idx) => {
                tr.querySelector('.lpd-no').textContent = (idx + 1) + '.';
                tr.querySelectorAll('input, textarea').forEach(el => {
                    el.name = el.name.replace(/rincian\[\d+\]/, `rincian[${idx}]`);
                });
            });
        }
        function addLpdRow() {
            const tbody = document.getElementById('lpd-rincian-body');
            const idx = tbody.querySelectorAll('.lpd-row').length;
            const tr = document.createElement('tr');
            tr.className = 'lpd-row';
            tr.innerHTML = `
                <td class="lpd-no" style="text-align:center; font-weight:600;">${idx + 1}.</td>
                <td><input type="text" name="rincian[${idx}][jam]" class="form-control" placeholder="09.30-10.30" required></td>
                <td><textarea name="rincian[${idx}][uraian]" rows="2" class="form-control" placeholder="Tuliskan uraian kegiatan..." required></textarea></td>
                <td><input type="text" name="rincian[${idx}][keterangan]" value="-" class="form-control" placeholder="-"></td>
                <td style="text-align:center;"><button type="button" class="btn btn-danger btn-sm" onclick="removeLpdRow(this)">Hapus</button></td>
            `;
            tbody.appendChild(tr);
        }
        function removeLpdRow(btn) {
            const tbody = document.getElementById('lpd-rincian-body');
            if (tbody.querySelectorAll('.lpd-row').length <= 1) return;
            btn.closest('tr').remove();
            reindexLpdRows();
        }
        </script>
    @elseif($lpd)
        <div style="display:flex; flex-direction:column; gap:8px;">
            <div><strong>Tanggal Pelaksanaan:</strong> {{ $lpd->tanggal_pelaksanaan?->format('d M Y') ?? '-' }}</div>
            @if(!empty($lpd->rincian_kegiatan))
                <table>
                    <thead><tr><th style="width:45px;">No</th><th style="width:130px;">Jam</th><th>Uraian Laporan Kegiatan</th><th style="width:130px;">Keterangan</th></tr></thead>
                    <tbody>
                        @foreach($lpd->rincian_kegiatan as $i => $row)
                            <tr>
                                <td>{{ $i + 1 }}.</td>
                                <td>{{ $row['jam'] ?? '-' }}</td>
                                <td style="white-space:pre-line;">{{ $row['uraian'] ?? '-' }}</td>
                                <td>{{ $row['keterangan'] ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div><strong>Hasil Perjalanan:</strong><br><span style="white-space:pre-line;">{{ $lpd->hasil_perjalanan }}</span></div>
            @endif
        </div>
    @else
        <div class="text-muted">Belum ada laporan perjalanan dinas yang diinput.</div>
    @endif

    @if($lpd && !empty($lpd->dokumentasi))
        <div style="margin-top:14px; padding-top:12px; border-top:1px solid var(--border);">
            <div style="font-weight:600; font-size:13px; margin-bottom:8px;">Foto Dokumentasi Tersimpan ({{ count($lpd->dokumentasi) }})</div>
            <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(160px, 1fr)); gap:10px;">
                @foreach($lpd->dokumentasi as $idx => $fotoPath)
                    <div style="border:1px solid var(--border); border-radius:8px; padding:6px; background:#fff; display:flex; flex-direction:column; gap:6px;">
                        <a href="{{ route('uploads.show', $fotoPath) }}" target="_blank">
                            <img src="{{ route('uploads.show', $fotoPath) }}" alt="Dokumentasi {{ $idx + 1 }}" style="width:100%; height:110px; object-fit:cover; border-radius:6px;">
                        </a>
                        @if($canEditLpd)
                            <form method="POST" action="{{ route('persuratan.surat-tugas.lpd.delete-foto', [$peserta, $idx]) }}" onsubmit="return confirm('Hapus foto dokumentasi ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" style="width:100%;">Hapus Foto</button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
