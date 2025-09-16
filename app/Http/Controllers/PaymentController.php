<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Payment;

class PaymentController extends Controller
{
    /**
     * Tampilkan halaman pembayaran.
     */
    public function show(Booking $booking)
    {
        return view('payments.show', compact('booking'));
    }

    /**
     * Simpan data pembayaran (simulasi bukti bayar).
     */
    public function pay(Request $request, Booking $booking)
    {
        $request->validate([
            'metode' => 'required|string'
        ]);

        $payment = $booking->payment()->create([
            'metode' => $request->metode,
            'amount' => $booking->total,
            'status' => 'pending'
        ]);

        return redirect()->route('dashboard')->with('ok', 'Pembayaran berhasil dikirim, menunggu konfirmasi admin.');
    }
}
