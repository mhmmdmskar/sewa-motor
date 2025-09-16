<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Booking;

class Motor extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'merk',
        'jenis',
        'nomor_polisi',
        'tahun',
        'warna',
        'deskripsi',
        'harga_per_jam',
        'status',
        'cover_path'
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }
}
