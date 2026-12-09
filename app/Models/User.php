<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements FilamentUser
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'id_login',
        'password',
        'user_group',
    ];

    protected static function booted(): void
    {
        // ID login dibuat otomatis jika admin tidak mengisinya (ADM001, KSR001, ...)
        static::creating(function (User $user) {
            $user->id_login = filled($user->id_login)
                ? strtoupper(trim($user->id_login))
                : static::idLoginBerikutnya($user->user_group);
        });

        static::updating(function (User $user) {
            if ($user->isDirty('id_login')) {
                $user->id_login = filled($user->id_login)
                    ? strtoupper(trim($user->id_login))
                    : static::idLoginBerikutnya($user->user_group);
            }
        });
    }

    public static function idLoginBerikutnya(?string $peran): string
    {
        $prefix = $peran === self::PERAN_ADMIN ? 'ADM' : 'KSR';
        $nomor  = (int) static::where('id_login', 'like', $prefix . '%')
            ->selectRaw('MAX(CAST(SUBSTRING(id_login, ?) AS UNSIGNED)) as n', [strlen($prefix) + 1])
            ->value('n');

        return $prefix . str_pad((string) ($nomor + 1), 3, '0', STR_PAD_LEFT);
    }

    /** Halaman tujuan setelah login, sesuai peran */
    public function halamanAwal(): string
    {
        return $this->isAdmin() ? url('/admin') : route('kasir.index');
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    public const PERAN_ADMIN = 'admin';
    public const PERAN_KASIR = 'kasir';

    /** Admin = pemilik / staf IT */
    public function isAdmin(): bool
    {
        return $this->user_group === self::PERAN_ADMIN;
    }

    public function isKasir(): bool
    {
        return $this->user_group === self::PERAN_KASIR;
    }

    public function punyaPeran(string ...$peran): bool
    {
        return in_array($this->user_group, $peran, true);
    }

    /** Halaman kasir boleh dipakai kasir dan admin */
    public function bisaPakaiKasir(): bool
    {
        return $this->punyaPeran(self::PERAN_ADMIN, self::PERAN_KASIR);
    }

    public function labelPeran(): string
    {
        return config("kreato.peran.{$this->user_group}", ucfirst((string) $this->user_group));
    }

    /**
     * Panel /admin hanya untuk admin (pemilik / staf IT).
     * Daftar putih: akun dengan peran lain/kosong otomatis ditolak.
     * WAJIB ada untuk production — tanpa ini Filament menolak semua user.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->isAdmin();
    }
}
