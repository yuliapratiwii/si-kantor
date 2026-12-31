<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanPerjalananDinas extends Model
{
    protected $table = 'laporan_perjalanan_dinas';

    protected $fillable = [
        'surat_tugas_peserta_id',
        'user_id',
        'tanggal_pelaksanaan',
        'rincian_kegiatan',
        'hasil_perjalanan',
        'tindak_lanjut',
        'dokumentasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pelaksanaan' => 'date',
            'rincian_kegiatan' => 'array',
            'dokumentasi' => 'array',
        ];
    }

    public function peserta(): BelongsTo
    {
        return $this->belongsTo(SuratTugasPeserta::class, 'surat_tugas_peserta_id');
    }

    public function pengisi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
