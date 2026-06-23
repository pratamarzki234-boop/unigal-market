<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jasa extends Model
{
    use HasFactory;

    protected $table = 'jasa';

    protected $fillable = [
        'user_id',
        'judul',
        'kategori',
        'harga',
        'estimasi_waktu',
        'maks_revisi',
        'deskripsi',
        'portofolio',
        'rating',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class);
    }
    public function ulasan()
{
    return $this->hasMany(Ulasan::class);
}

public function getRatingRataAttribute()
{
    $avg = $this->ulasan()->avg('rating');
    return $avg ? round($avg, 1) : 0;
}
}