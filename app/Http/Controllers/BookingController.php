<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Motor;
use App\Models\Booking;
use Carbon\Carbon;

class BookingController extends Controller
{
    /**
     * Form create booking (opsional kalau mau ada halaman khusus).
     */
    public function create(Motor $motor)
    {
        // tampilkan detail motor + form pilih tanggal sewa
        return view('booking.create', compact('motor'));
    }

    /**
     * Simpan booking baru (penyewa sewa motor).
     */
    public function store(Request $request)
    {
        $request->validate([
            'motor_id' => 'required|exists:motors,id',
            'start_at' => 'required|date',
            'end_at'   => 'required|date|after:start_at',
        ]);

        $motor = Motor::aktif()->findOrFail($request->motor_id);

        $start = Carbon::parse($request->start_at);
        $end   = Carbon::parse($request->end_at);

        // hitung durasi minimal 1 jam
        $durasi = max(1, $start->diffInHours($end));
        $tarif = $motor->harga_per_jam;

        $subtotal = $durasi * $tarif;
        $deposit = 50000; // contoh fix
        $total = $subtotal + $deposit;

        // simpan ke tabel bookings
        $booking = Booking::create([
            'renter_id'    => auth()->id(),
            'motor_id'     => $motor->id,
            'start_at'     => $start,
            'end_at'       => $end,
            'durasi_jam'   => $durasi,
            'tarif_per_jam'=> $tarif,
            'subtotal'     => $subtotal,
            'deposit'      => $deposit,
            'total'        => $total,
            'status'       => 'menunggu_pembayaran',
        ]);

        // arahkan ke halaman pembayaran
        return redirect()->route('payments.pay', $booking->id)
                         ->with('ok', 'Booking berhasil dibuat, silakan lakukan pembayaran.');
    }
}
