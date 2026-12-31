<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan_perjalanan_dinas', function (Blueprint $table) {
            $table->json('rincian_kegiatan')->nullable()->after('tanggal_pelaksanaan');
            $table->text('hasil_perjalanan')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('laporan_perjalanan_dinas', function (Blueprint $table) {
            $table->dropColumn('rincian_kegiatan');
        });
    }
};
