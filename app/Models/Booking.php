<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Motor;
use App\Models\Payment;
use App\Models\ReturnMotor; // <-- pastikan bikin model ini juga

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'renter_id',
        'motor_id',
        'start_at',
        'end_at',
        'durasi_jam',
        'tarif_per_jam',
        'subtotal',
        'deposit',
        'total',
        'status'
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at'   => 'datetime',
    ];

    public function renter()
    {
        return $this->belongsTo(User::class, 'renter_id');
    }

    public function motor()
    {
        return $this->belongsTo(Motor::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function pengembalian()
    {
        return $this->hasOne(ReturnMotor::class, 'booking_id');
    }
}
