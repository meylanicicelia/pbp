<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use HasFactory;

    protected $fillable = ['nama_hotel', 'lokasi', 'harga'];

    // Relasi One-to-Many ke Reservation
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}