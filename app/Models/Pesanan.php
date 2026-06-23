<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanan';

    protected $fillable = [
        'pembeli_id',
        'jasa_id',
        'harga',
        'status',
    ];

    public function pembeli()
    {
        return $this->belongsTo(User::class, 'pembeli_id');
    }

    public function jasa()
    {
        return $this->belongsTo(Jasa::class);
    }
    public function ulasan()
{
    return $this->hasOne(Ulasan::class);
}
}
