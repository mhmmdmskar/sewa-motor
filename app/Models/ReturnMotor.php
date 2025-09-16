<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReturnMotor extends Model
{
    use HasFactory;

    // kalau nama tabel kamu "returns"
    protected $table = 'returns';

    protected $fillable = [
        'booking_id',
        'returned_at',
        'denda_keterlambatan',
        'catatan',
        'status'
    ];

    protected $casts = [
        'returned_at' => 'datetime',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
