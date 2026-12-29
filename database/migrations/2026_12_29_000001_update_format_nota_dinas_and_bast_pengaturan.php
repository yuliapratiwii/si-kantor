<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('pengaturan')
            ->where('kunci', 'format_nota_dinas')
            ->update(['nilai' => '{urut}/{satker}/{kode_arsip}/{tahun}', 'updated_at' => now()]);

        DB::table('pengaturan')
            ->where('kunci', 'format_bast')
            ->update(['nilai' => '{urut}/BAST-BMN/{satker}/{tahun}', 'updated_at' => now()]);
    }

    public function down(): void
    {
        DB::table('pengaturan')
            ->where('kunci', 'format_nota_dinas')
            ->update(['nilai' => 'ND-{urut}/{satker}/{kode_arsip}/{tahun}', 'updated_at' => now()]);

        DB::table('pengaturan')
            ->where('kunci', 'format_bast')
            ->update(['nilai' => 'BAST-{urut}/{satker}/{kode_arsip}/{tahun}', 'updated_at' => now()]);
    }
};
