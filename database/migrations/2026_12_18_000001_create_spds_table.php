<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('spds', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('nomor_urut');
            $table->string('kode_klasifikasi')->default('KU.340');
            $table->unsignedSmallInteger('tahun');
            $table->string('nomor_spd')->unique();
            $table->string('lembar')->nullable();

            $table->foreignId('ppk_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('ppk_nama');
            $table->string('ppk_nip')->nullable();

            $table->foreignId('pegawai_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('pegawai_nama');
            $table->string('pangkat_golongan')->nullable();
            $table->string('jabatan_instansi')->nullable();
            $table->string('tingkat_biaya')->default('C');

            $table->text('maksud_perjalanan');
            $table->string('alat_angkutan')->default('Kendaraan Umum');
            $table->string('tempat_berangkat')->default('Kota Lubuk Linggau');
            $table->string('tempat_tujuan');

            $table->string('lama_perjalanan');
            $table->date('tanggal_berangkat');
            $table->date('tanggal_kembali');

            $table->string('pengikut_nama')->nullable();
            $table->string('pengikut_umur')->nullable();
            $table->string('pengikut_keterangan')->nullable();

            $table->string('anggaran_program')->nullable();
            $table->string('anggaran_aktivitas')->nullable();
            $table->string('anggaran_kro')->nullable();
            $table->string('anggaran_ro')->nullable();
            $table->string('anggaran_komponen')->nullable();
            $table->string('anggaran_sub_komponen')->nullable();
            $table->string('anggaran_instansi')->default('Badan Pusat Statistik Kota Lubuk Linggau');
            $table->string('anggaran_mata_anggaran')->default('524111');

            $table->text('keterangan_lain')->nullable();
            $table->date('tanggal_dikeluarkan');
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spds');
    }
};
