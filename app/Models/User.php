<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'role', 'jabatan', 'golongan', 'nip', 'status', 'aktif', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    protected static function booted(): void
    {
        static::saving(function (User $user) {
            if ($user->isDirty('status') && ! $user->isDirty('aktif')) {
                $user->aktif = $user->status === 'Aktif';
            } elseif ($user->isDirty('aktif') && ! $user->isDirty('status')) {
                $user->status = $user->aktif ? 'Aktif' : 'Nonaktif';
            } elseif ($user->status === null && $user->aktif !== null) {
                $user->status = $user->aktif ? 'Aktif' : 'Nonaktif';
            }
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'aktif' => 'boolean',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return (bool) ($this->aktif ?? ($this->status === 'Aktif'));
    }

    public function isAdmin(): bool
    {
        return in_array(strtoupper((string) $this->role), ['ADMIN', 'ADMIN_TU'], true);
    }

    public function isSystemAdmin(): bool
    {
        return strtoupper((string) $this->role) === 'ADMIN';
    }

    /**
     * Kegiatan di mana user terlibat sebagai anggota/peserta.
     */
    public function activities(): BelongsToMany
    {
        return $this->belongsToMany(Activity::class, 'activity_user')
            ->withPivot(['peran', 'catatan_tugas'])
            ->withTimestamps();
    }

    /**
     * Kegiatan yang diketuai oleh user ini.
     */
    public function chairedActivities(): HasMany
    {
        return $this->hasMany(Activity::class, 'ketua_tim_id');
    }

    /**
     * Kegiatan yang dibuat oleh user ini.
     */
    public function createdActivities(): HasMany
    {
        return $this->hasMany(Activity::class, 'created_by');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(ActivityTask::class, 'user_id');
    }

    public function suratKeluar(): HasMany
    {
        return $this->hasMany(SuratKeluar::class, 'penyusun_id');
    }

    public function disposisiDiterima(): HasMany
    {
        return $this->hasMany(Disposisi::class, 'kepada_id');
    }

    public function disposisiDikirim(): HasMany
    {
        return $this->hasMany(Disposisi::class, 'dari_id');
    }

    /**
     * Klasifikasi beban kerja berdasarkan jumlah keterlibatan kegiatan.
     */
    public function workloadLevel(int $count): array
    {
        if ($count >= 4) {
            return ['label' => 'Tinggi', 'class' => 'badge-warning'];
        }
        if ($count >= 2) {
            return ['label' => 'Sedang', 'class' => 'badge-info'];
        }

        return ['label' => 'Normal', 'class' => 'badge-success'];
    }
}
