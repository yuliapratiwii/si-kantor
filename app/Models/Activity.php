<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_kegiatan',
        'tim_kerja',
        'rincian_kegiatan',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
        'ketua_tim_id',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
        ];
    }

    public function ketuaTim(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ketua_tim_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'activity_user')
            ->withPivot(['peran', 'catatan_tugas'])
            ->withTimestamps();
    }

    public function logs(): HasMany
    {
        return $this->hasMany(ActivityLog::class)->latest();
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(ActivityTask::class)->latest();
    }

    public function recordLog(?int $userId, string $action, string $description): ActivityLog
    {
        return $this->logs()->create([
            'user_id' => $userId,
            'action' => $action,
            'description' => $description,
        ]);
    }

    /**
     * Sinkronkan status kegiatan otomatis berdasarkan tanggal:
     * - 'persiapan' -> 'berjalan' jika sudah memasuki tanggal_mulai
     * - selain 'selesai' -> 'selesai' jika telah melewati tanggal_selesai
     */
    public static function syncExpiredStatuses(): void
    {
        $today = Carbon::today();

        $toStart = static::where('status', 'persiapan')
            ->whereDate('tanggal_mulai', '<=', $today)
            ->whereDate('tanggal_selesai', '>=', $today)
            ->get();

        foreach ($toStart as $activity) {
            $activity->update(['status' => 'berjalan']);
            $activity->recordLog(
                null,
                'Status Berubah Otomatis',
                "Status kegiatan otomatis berubah dari 'persiapan' menjadi 'berjalan' karena telah memasuki tanggal mulai ({$activity->tanggal_mulai->format('d M Y')})."
            );
        }

        $expired = static::where('status', '!=', 'selesai')
            ->whereDate('tanggal_selesai', '<', $today)
            ->get();

        foreach ($expired as $activity) {
            $oldStatus = $activity->status;
            $activity->update(['status' => 'selesai']);
            $activity->recordLog(
                null,
                'Status Berubah Otomatis',
                "Status kegiatan berubah dari '{$oldStatus}' menjadi 'selesai' karena telah melewati tanggal selesai ({$activity->tanggal_selesai->format('d M Y')})."
            );
        }
    }
}
