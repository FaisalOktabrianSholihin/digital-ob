<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'username', 'email', 'password', 'role', 'jabatan', 'aktif'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLES = [
        'admin'    => 'Admin',
        'pimpinan' => 'Pimpinan',
        'petugas'  => 'Petugas CS/OB',
    ];

    /** Izin per role. Dipakai menu sidebar ('can' di config/ui.php). */
    private const IZIN = [
        'dashboard.lihat' => ['admin', 'pimpinan'],
        'master.kelola'   => ['admin'],
        'scan.isi'        => ['admin', 'petugas'],
        'riwayat.lihat'   => ['admin', 'pimpinan', 'petugas'],
        'tugas.lihat'     => ['admin', 'pimpinan', 'petugas'],
        'tugas.kelola'    => ['admin', 'pimpinan'],
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'aktif' => 'boolean',
        ];
    }

    public function bisa(string $izin): bool
    {
        return in_array($this->role, self::IZIN[$izin] ?? [], true);
    }

    protected function roleLabel(): Attribute
    {
        return Attribute::get(fn () => self::ROLES[$this->role] ?? $this->role);
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }
}
