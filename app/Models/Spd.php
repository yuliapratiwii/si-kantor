<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Spd extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_urut',
        'kode_klasifikasi',
        'tahun',
        'nomor_spd',
        'lembar',
        'ppk_user_id',
        'ppk_nama',
        'ppk_nip',
        'pegawai_user_id',
        'pegawai_nama',
        'pangkat_golongan',
        'jabatan_instansi',
        'tingkat_biaya',
        'maksud_perjalanan',
        'alat_angkutan',
        'tempat_berangkat',
        'tempat_tujuan',
        'lama_perjalanan',
        'tanggal_berangkat',
        'tanggal_kembali',
        'pengikut_nama',
        'pengikut_umur',
        'pengikut_keterangan',
        'anggaran_program',
        'anggaran_aktivitas',
        'anggaran_kro',
        'anggaran_ro',
        'anggaran_komponen',
        'anggaran_sub_komponen',
        'anggaran_instansi',
        'anggaran_mata_anggaran',
        'keterangan_lain',
        'tanggal_dikeluarkan',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_berangkat' => 'date',
            'tanggal_kembali' => 'date',
            'tanggal_dikeluarkan' => 'date',
        ];
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pegawai_user_id');
    }

    public function ppk(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ppk_user_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public static function nextNomorUrut(int $tahun): int
    {
        $max = static::where('tahun', $tahun)->max('nomor_urut');

        return $max ? ((int) $max + 1) : 1190;
    }

    public static function formatNomor(int $urut, string $kode, int $tahun): string
    {
        return "{$urut}/16740/SPD/{$kode}/{$tahun}";
    }
}
