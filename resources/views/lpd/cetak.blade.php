<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Perjalanan Dinas · {{ $peserta->nama_lengkap }}</title>
<style>
  @page { size: A4 portrait; margin: 18mm 18mm 18mm 18mm; }
  * { box-sizing: border-box; }
  body {
    font-family: "DejaVu Sans", Arial, sans-serif;
    font-size: 10pt;
    line-height: 1.4;
    color: #000000;
    margin: 0;
    padding: {{ !empty($isPdf) ? '0' : '24px' }};
    background: {{ !empty($isPdf) ? '#ffffff' : '#e2e8f0' }};
  }
  .sheet {
    width: {{ !empty($isPdf) ? '100%' : '210mm' }};
    min-height: {{ !empty($isPdf) ? 'auto' : '297mm' }};
    margin: {{ !empty($isPdf) ? '0' : '0 auto 24px auto' }};
    background: #ffffff;
    padding: {{ !empty($isPdf) ? '0' : '18mm' }};
    box-shadow: {{ !empty($isPdf) ? 'none' : '0 4px 20px rgba(0,0,0,.12)' }};
  }
  .sheet + .sheet {
    page-break-before: always;
  }
  h1.doc-title {
    text-align: center;
    font-size: 11.5pt;
    font-weight: bold;
    margin: 0 0 18px 0;
    text-transform: uppercase;
  }
  table.meta {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 14px;
    font-size: 10pt;
    table-layout: fixed;
  }
  table.meta td {
    padding: 2px 4px;
    vertical-align: top;
    word-break: break-word;
    overflow-wrap: anywhere;
  }
  table.meta td.lbl { width: 17%; }
  table.meta td.sep { width: 3%; text-align: center; }
  table.lpd-grid {
    width: 100%;
    border-collapse: collapse;
    font-size: 9.5pt;
    margin-bottom: 20px;
  }
  table.lpd-grid th, table.lpd-grid td {
    border: 1px solid #000000;
    padding: 5px 7px;
    vertical-align: top;
    word-break: break-word;
  }
  table.lpd-grid th {
    font-weight: normal;
    text-align: center;
  }
  table.lpd-grid tr.col-num td {
    text-align: center;
    padding: 3px 6px;
  }
  .ttd-wrap {
    width: 100%;
    margin-top: 14px;
  }
  .ttd-box {
    width: 42%;
    margin-left: auto;
    text-align: left;
    font-size: 10pt;
  }
  table.dok-box {
    width: 100%;
    border-collapse: collapse;
    font-size: 10pt;
  }
  table.dok-box th, table.dok-box td {
    border: 1px solid #000000;
    padding: 6px 10px;
  }
  table.dok-box th {
    text-align: center;
    font-weight: normal;
  }
  table.foto-grid {
    width: 100%;
    border-collapse: collapse;
  }
  table.foto-grid td {
    border: none !important;
    width: 50%;
    padding: 6px;
    text-align: center;
    vertical-align: middle;
  }
  table.foto-grid img {
    width: 100%;
    max-height: 76mm;
    object-fit: cover;
  }
  @media print {
    body { background: #fff; padding: 0; }
    .sheet { width: auto; min-height: auto; box-shadow: none; padding: 0; margin: 0; }
    .no-print { display: none; }
  }
</style>
</head>
<body>
@php
  $st = $peserta->suratTugas;
  $nip = $peserta->nip ?: ($peserta->user?->nip ?? '-');
  $tanggal = $lpd->tanggal_pelaksanaan ?? $st?->tanggal_mulai;
  $tanggalStr = $tanggal ? $tanggal->copy()->locale('id')->translatedFormat('d F Y') : '-';
  $rincian = $lpd->rincian_kegiatan;
  if (empty($rincian) && filled($lpd->hasil_perjalanan)) {
      $rincian = [['jam' => '-', 'uraian' => $lpd->hasil_perjalanan, 'keterangan' => '-']];
  }
  $images = !empty($fotoDataUris)
      ? $fotoDataUris
      : collect($lpd->dokumentasi ?? [])->map(fn ($p) => route('uploads.show', $p))->all();
@endphp

@if(empty($isPdf))
<div class="no-print" style="width:210mm; margin:0 auto 12px auto; display:flex; justify-content:flex-end; gap:8px;">
  <button onclick="window.print()" style="padding:8px 14px; background:#0b5cad; color:#fff; border:none; border-radius:6px; cursor:pointer; font-weight:600;">Cetak (Print)</button>
</div>
@endif

<div class="sheet">
  <h1 class="doc-title">LAPORAN PERJALANAN DINAS</h1>

  <table class="meta">
    <tr><td class="lbl">Nama</td><td class="sep">:</td><td>{{ $peserta->nama_lengkap }}</td></tr>
    <tr><td class="lbl">NIP</td><td class="sep">:</td><td>{{ $nip }}</td></tr>
    <tr><td class="lbl">Tugas</td><td class="sep">:</td><td>{{ $st?->tugas ?? '-' }}</td></tr>
    <tr><td class="lbl">Tanggal</td><td class="sep">:</td><td>{{ $tanggalStr }}</td></tr>
  </table>

  <table class="lpd-grid">
    <thead>
      <tr>
        <th style="width: 7%;">No</th>
        <th style="width: 17%;">Jam</th>
        <th style="width: 60%;">Uraian Laporan Kegiatan</th>
        <th style="width: 16%;">Keterangan</th>
      </tr>
      <tr class="col-num">
        <td>(1)</td>
        <td>(2)</td>
        <td>(3)</td>
        <td>(4)</td>
      </tr>
    </thead>
    <tbody>
      @forelse($rincian ?? [] as $idx => $row)
        <tr>
          <td style="text-align: center;">{{ $idx + 1 }}.</td>
          <td style="text-align: center;">{{ $row['jam'] ?? '-' }}</td>
          <td style="white-space: pre-line;">{{ $row['uraian'] ?? '-' }}</td>
          <td style="text-align: center;">{{ $row['keterangan'] ?? '-' }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="4" style="text-align: center;">Belum ada rincian kegiatan.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <div class="ttd-wrap">
    <div class="ttd-box">
      Yang melaporkan,<br><br><br><br>
      {{ $peserta->nama_lengkap }}<br>
      NIP. {{ $nip }}
    </div>
  </div>
</div>

@if(!empty($images))
<div class="sheet">
  <h1 class="doc-title">LAPORAN PERJALANAN DINAS</h1>

  <table class="meta">
    <tr><td class="lbl">Nama</td><td class="sep">:</td><td>{{ $peserta->nama_lengkap }}</td></tr>
    <tr><td class="lbl">NIP</td><td class="sep">:</td><td>{{ $nip }}</td></tr>
    <tr><td class="lbl">Tugas</td><td class="sep">:</td><td>{{ $st?->tugas ?? '-' }}</td></tr>
    <tr><td class="lbl">Tanggal</td><td class="sep">:</td><td>{{ $tanggalStr }}</td></tr>
  </table>

  <table class="dok-box">
    <thead>
      <tr><th>Dokumentasi</th></tr>
    </thead>
    <tbody>
      <tr>
        <td style="padding: 8px; min-height: 150mm;">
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
        </td>
      </tr>
    </tbody>
  </table>
</div>
@endif
</body>
</html>
