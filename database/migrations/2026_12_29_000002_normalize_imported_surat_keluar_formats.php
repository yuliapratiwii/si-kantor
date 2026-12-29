<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $rows = DB::table('surat_keluar')
            ->whereIn('jenis', ['BAST', 'Nota Dinas', 'Surat Tugas'])
            ->orderBy('id')
            ->get();

        foreach ($rows as $row) {
            $kode = $row->kode_arsip ?: 'UM.000';
            $tahun = (int) ($row->tahun ?: 2026);
            $urut = (int) $row->nomor_urut;
            $urutStr = $row->jenis === 'Surat Tugas' && $urut >= 1000
                ? (string) $urut
                : str_pad((string) $urut, 3, '0', STR_PAD_LEFT);

            $dupSuffix = '';
            if (preg_match('/(\s*\(Dup[^)]+\))$/i', (string) $row->nomor_lengkap, $m)) {
                $dupSuffix = $m[1];
            }

            $newJenisUrutan = match ($row->jenis) {
                'BAST' => 'BAST',
                'Nota Dinas' => 'NOTA_DINAS',
                'Surat Tugas' => 'SURAT_TUGAS',
                default => $row->jenis_urutan,
            };

            $newNomor = match ($row->jenis) {
                'BAST' => "{$urutStr}/BAST-BMN/16740/{$tahun}{$dupSuffix}",
                'Nota Dinas', 'Surat Tugas' => "{$urutStr}/16740/{$kode}/{$tahun}{$dupSuffix}",
                default => $row->nomor_lengkap,
            };

            if ($newNomor !== $row->nomor_lengkap) {
                $exists = DB::table('surat_keluar')
                    ->where('nomor_lengkap', $newNomor)
                    ->where('id', '!=', $row->id)
                    ->exists();
                if ($exists) {
                    $newNomor .= " (#{$row->id})";
                }
            }

            DB::table('surat_keluar')
                ->where('id', $row->id)
                ->update([
                    'jenis_urutan' => $newJenisUrutan,
                    'nomor_lengkap' => $newNomor,
                    'updated_at' => now(),
                ]);
        }

        // Sinkronkan nomor_terakhir di urutan_nomor untuk BAST, NOTA_DINAS, SURAT_TUGAS
        foreach ([
            ['BAST', 'BAST'],
            ['NOTA_DINAS', 'Nota Dinas'],
            ['SURAT_TUGAS', 'Surat Tugas'],
        ] as [$seqKey, $jenis]) {
            $years = DB::table('surat_keluar')->where('jenis', $jenis)->distinct()->pluck('tahun');
            foreach ($years as $th) {
                $max = (int) (DB::table('surat_keluar')->where('jenis', $jenis)->where('tahun', $th)->max('nomor_urut') ?? 0);
                DB::table('urutan_nomor')->updateOrInsert(
                    ['jenis_urutan' => $seqKey, 'tahun' => (int) $th],
                    ['nomor_terakhir' => $max, 'updated_at' => now(), 'created_at' => now()]
                );
            }
        }
    }

    public function down(): void
    {
        // Tidak perlu dikembalikan ke format lama
    }
};
