<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tautan_administrasi', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 150);
            $table->string('kategori', 80)->default('Umum');
            $table->string('url', 500);
            $table->text('deskripsi')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('urutan')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        DB::table('tautan_administrasi')->insert([
            'judul' => 'e-TTD BPS (SSO)',
            'kategori' => 'Layanan Pusat',
            'url' => 'https://ettd.bps.go.id',
            'deskripsi' => 'Portal tanda tangan elektronik resmi BPS menggunakan akun SSO.',
            'is_active' => true,
            'urutan' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('tautan_administrasi');
    }
};
