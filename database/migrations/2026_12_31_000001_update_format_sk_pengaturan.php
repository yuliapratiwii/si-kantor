<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('pengaturan')
            ->where('kunci', 'format_sk')
            ->update([
                'nilai' => '{urut}',
                'keterangan' => 'Format nomor Surat Keputusan (SK) - nomor urut tersendiri',
                'updated_at' => now(),
            ]);

        if (! DB::table('pengaturan')->where('kunci', 'format_sk')->exists()) {
            DB::table('pengaturan')->insert([
                'kunci' => 'format_sk',
                'nilai' => '{urut}',
                'keterangan' => 'Format nomor Surat Keputusan (SK) - nomor urut tersendiri',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('pengaturan')
            ->where('kunci', 'format_sk')
            ->update([
                'nilai' => 'SK-{urut}/{satker}/{kode_arsip}/{tahun}',
                'updated_at' => now(),
            ]);
    }
};
