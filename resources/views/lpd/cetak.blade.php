<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Perjalanan Dinas · {{ $peserta->nama_lengkap }}</title>
<style>
  @page { margin: 18mm 18mm 18mm 18mm; }
  body {
    font-family: "DejaVu Sans", Arial, sans-serif;
    font-size: 10pt;
    line-height: 1.5;
    color: #0f172a;
    margin: 0;
    padding: {{ !empty($isPdf) ? '0' : '24px' }};
    background: {{ !empty($isPdf) ? '#ffffff' : '#f1f5f9' }};
  }
  .sheet {
    max-width: 210mm;
    margin: 0 auto;
    background: #ffffff;
    padding: {{ !empty($isPdf) ? '0' : '20mm 18mm' }};
    box-shadow: {{ !empty($isPdf) ? 'none' : '0 4px 20px rgba(0,0,0,.08)' }};
  }
  .kop {
    text-align: center;
    border-bottom: 2.5px solid #0f172a;
    padding-bottom: 8px;
    margin-bottom: 16px;
  }
  .kop-title { font-size: 12pt; font-weight: bold; text-transform: uppercase; }
  .kop-sub { font-size: 10.5pt; font-weight: bold; }
  h1.doc-title {
    text-align: center;
    font-size: 11.5pt;
    text-decoration: underline;
    margin: 0 0 14px 0;
    text-transform: uppercase;
  }
  table.meta { width: 100%; border-collapse: collapse; margin-bottom: 14px; font-size: 9.5pt; }
  table.meta td { padding: 3px 5px; vertical-align: top; }
  table.meta td.lbl { width: 28%; font-weight: bold; }
  .section-box { margin-bottom: 12px; }
  .section-lbl { font-weight: bold; margin-bottom: 4px; font-size: 10pt; }
  .section-body {
    border: 1px solid #cbd5e1;
    padding: 8px 10px;
    border-radius: 4px;
    white-space: pre-line;
    word-break: break-word;
  }
  .foto-grid { width: 100%; border-collapse: collapse; margin-top: 6px; }
  .foto-grid td { width: 50%; padding: 6px; text-align: center; vertical-align: top; }
  .foto-grid img { max-width: 100%; max-height: 70mm; border: 1px solid #cbd5e1; }
  .ttd-wrap { width: 100%; margin-top: 24px; }
  .ttd-box { width: 45%; margin-left: auto; text-align: center; font-size: 9.5pt; }
  @media print {
    body { background: #fff; padding: 0; }
    .sheet { box-shadow: none; padding: 0; }
    .no-print { display: none; }
  }
</style>
</head>
<body>
@if(empty($isPdf))
<div class="no-print" style="max-width:210mm; margin:0 auto 12px auto; display:flex; justify-content:flex-end; gap:8px;">
  <button onclick="window.print()" style="padding:8px 14px; background:#0b5cad; color:#fff; border:none; border-radius:6px; cursor:pointer; font-weight:600;">Cetak (Print)</button>
</div>
@endif
<div class="sheet">
  <div class="kop">
    <div class="kop-title">Badan Pusat Statistik</div>
    <div class="kop-sub">Kota Lubuklinggau</div>
  </div>

  <h1 class="doc-title">Laporan Perjalanan Dinas</h1>

  @php $st = $peserta->suratTugas; @endphp
  <table class="meta">
    <tr><td class="lbl">Nama Pelaksana</td><td>: {{ $peserta->nama_lengkap }}</td></tr>
    <tr><td class="lbl">NIP / Jabatan</td><td>: {{ $peserta->nip ?: ($peserta->user?->nip ?? '-') }} / {{ $peserta->jabatan ?: ($peserta->user?->jabatan ?? '-') }}</td></tr>
    <tr><td class="lbl">Nomor Surat Tugas</td><td>: {{ $st?->suratKeluar?->nomor_lengkap ?? '-' }}</td></tr>
    <tr><td class="lbl">Nomor SPD</td><td>: {{ $peserta->nomor_spd ?: '-' }}</td></tr>
    <tr><td class="lbl">Tujuan / Lokasi</td><td>: {{ $st?->tujuan ?: '-' }}</td></tr>
    <tr><td class="lbl">Tanggal Pelaksanaan</td><td>: {{ $lpd->tanggal_pelaksanaan?->format('d M Y') ?? ($st?->tanggal_mulai?->format('d M Y') ?? '-') }}</td></tr>
    <tr><td class="lbl">Uraian Tugas</td><td>: {{ $st?->tugas ?? '-' }}</td></tr>
  </table>

  <div class="section-box">
    <div class="section-lbl">Hasil Perjalanan Dinas</div>
    <div class="section-body">{{ $lpd->hasil_perjalanan }}</div>
  </div>

  @if(filled($lpd->tindak_lanjut))
  <div class="section-box">
    <div class="section-lbl">Tindak Lanjut / Catatan</div>
    <div class="section-body">{{ $lpd->tindak_lanjut }}</div>
  </div>
  @endif

  @php
    $images = !empty($fotoDataUris) ? $fotoDataUris : collect($lpd->dokumentasi ?? [])->map(fn ($p) => route('uploads.show', $p))->all();
  @endphp
  @if(!empty($images))
  <div class="section-box" style="margin-top:12px;">
    <div class="section-lbl">Lampiran Dokumentasi Kegiatan</div>
    <table class="foto-grid">
      @foreach(array_chunk($images, 2) as $pair)
      <tr>
        @foreach($pair as $src)
          <td><img src="{{ $src }}" alt="Dokumentasi LPD"></td>
        @endforeach
        @if(count($pair) === 1)
          <td></td>
        @endif
      </tr>
      @endforeach
    </table>
  </div>
  @endif

  <div class="ttd-wrap">
    <div class="ttd-box">
      Lubuklinggau, {{ $lpd->updated_at?->format('d M Y') ?? date('d M Y') }}<br>
      Pelaksana Perjalanan Dinas,<br><br><br><br>
      <strong>{{ $peserta->nama_lengkap }}</strong><br>
      {{ $peserta->nip ? 'NIP. ' . $peserta->nip : '' }}
    </div>
  </div>
</div>
</body>
</html>
