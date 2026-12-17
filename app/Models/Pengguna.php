<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use Notifiable;

    protected $table = 'pengguna';

    protected $primaryKey = 'id_pengguna';

    protected $fillable = [
        'nama_pengguna',
        'username',
        'password_hash',
        'role',
        'status_aktif',
    ];

    protected $hidden = [
        'password_hash',
    ];

    protected function casts(): array
    {
        return [
            'password_hash' => 'hashed',
        ];
    }

    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    public function isOwner(): bool
    {
        return $this->role === 'Owner';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'Admin';
    }

    public function isAktif(): bool
    {
        return $this->status_aktif === 'Aktif';
    }
}
