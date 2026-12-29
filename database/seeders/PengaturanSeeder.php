<?php

namespace Database\Seeders;

use App\Models\Pengaturan;
use Illuminate\Database\Seeder;

class PengaturanSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['kode_satker', '16740', 'Kode Satuan Kerja BPS Kota Lubuklinggau'],
            ['tahun_aktif', '2026', 'Tahun anggaran / penomoran aktif'],
            ['digit_urut', '3', 'Jumlah digit nol di depan nomor urut (contoh: 3 -> 001)'],
            ['format_surat_keluar', 'B-{urut}/{satker}/{kode_arsip}/{tahun}', 'Format nomor Surat Keluar umum'],
            ['format_nota_dinas', '{urut}/{satker}/{kode_arsip}/{tahun}', 'Format nomor Nota Dinas'],
            ['format_sk', 'SK-{urut}/{satker}/{kode_arsip}/{tahun}', 'Format nomor Surat Keputusan (SK)'],
            ['format_bast', '{urut}/BAST-BMN/{satker}/{tahun}', 'Format nomor Berita Acara Serah Terima (BAST)'],
            ['format_surat_tugas', '{urut}/{satker}/{kode_arsip}/{tahun}', 'Format nomor Surat Tugas (tanpa awalan B-)'],
            ['format_spd', '{urut}/{satker}/SPD/{kode_arsip}/{tahun}', 'Format nomor Surat Perjalanan Dinas (SPD)'],
        ];

        foreach ($items as [$kunci, $nilai, $keterangan]) {
            Pengaturan::setValue($kunci, $nilai, $keterangan);
        }
    }
}
