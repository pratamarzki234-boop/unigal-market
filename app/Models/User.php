<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'nim',
        'fakultas',
        'prodi',
        'semester',
        'whatsapp',
        'telegram',
        'bio',
        'foto',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // ===== RELASI =====

    public function jasa()
    {
        return $this->hasMany(Jasa::class);
    }

    public function pesananSebagaiPembeli()
    {
        return $this->hasMany(Pesanan::class, 'pembeli_id');
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class);
    }
}