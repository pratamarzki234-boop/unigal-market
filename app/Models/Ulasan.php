<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
    protected $table = 'ulasan';

    protected $fillable = [
        'pesanan_id',
        'pemberi_id',
        'jasa_id',
        'rating',
        'komentar',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }

    public function pemberi()
    {
        return $this->belongsTo(User::class, 'pemberi_id');
    }

    public function jasa()
    {
        return $this->belongsTo(Jasa::class);
    }
}