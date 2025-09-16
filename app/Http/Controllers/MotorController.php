<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Motor;

class MotorController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'merk' => 'required',
            'jenis' => 'required',
            'nomor_polisi' => 'required|unique:motors',
            'cover' => 'image|mimes:jpg,png|max:2048',
        ]);

        $motor = Motor::create([
            'owner_id' => auth()->id(),
            'merk' => $request->merk,
            'jenis' => $request->jenis,
            'nomor_polisi' => $request->nomor_polisi,
            'tahun' => $request->tahun,
            'warna' => $request->warna,
            'deskripsi' => $request->deskripsi,
            'status' => 'menunggu_verifikasi'
        ]);

        if ($request->hasFile('cover')) {
            $path = $request->file('cover')->store('motors', 'public');
            $motor->update(['cover_path' => $path]);
        }

        return back()->with('ok', 'Motor berhasil diajukan untuk verifikasi admin.');
    }
}
