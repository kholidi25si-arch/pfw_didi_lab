<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** Daftar role yang dikenal aplikasi (dipakai form User & middleware CheckRole). */
    public const ROLE_SUPER_ADMIN = 'Super Admin';
    public const ROLE_PELANGGAN   = 'Pelanggan';
    public const ROLE_MITRA       = 'mitra';

    // Urutan sesuai dropdown di modul: Super Admin, Pelanggan, Mitra
    public const ROLES = [self::ROLE_SUPER_ADMIN, self::ROLE_PELANGGAN, self::ROLE_MITRA];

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
        ];
    }
}
