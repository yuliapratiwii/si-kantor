<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityTask extends Model
{
    use HasFactory;

    protected $fillable = [
        'activity_id',
        'user_id',
        'judul_tugas',
        'target',
        'catatan',
        'progres',
        'tenggat',
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tenggat' => 'date',
            'progres' => 'integer',
        ];
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
