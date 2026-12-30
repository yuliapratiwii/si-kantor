<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TautanAdministrasi extends Model
{
    protected $table = 'tautan_administrasi';

    protected $fillable = [
        'judul',
        'kategori',
        'url',
        'deskripsi',
        'is_active',
        'urutan',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
