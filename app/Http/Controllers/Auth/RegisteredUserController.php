<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisteredUserController extends Controller
{
    /**
     * Tampilkan form register.
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Proses register user baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            // Nama lengkap
            'name' => [
                'required',
                'regex:/^[A-Z][a-zA-Z\s]*$/',
                'max:255'
            ],

            // Email
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email'
            ],

            // No. Telepon
            'phone' => [
                'required',
                'regex:/^[0-9]+$/',
                'min:10',
                'max:15'
            ],

            // Role
            'role' => [
                'required',
                'in:pemilik,penyewa'
            ],

            // Password
            'password' => [
                'required',
                'confirmed',
                'min:6',
                'regex:/^[A-Z][A-Za-z0-9!@#$%^&*()_+=-]{5,}$/'
            ],
        ], [
            // Custom message
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.regex' => 'Nama harus diawali huruf kapital dan hanya boleh huruf & spasi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'phone.required' => 'No. telepon wajib diisi.',
            'phone.regex' => 'No. telepon hanya boleh angka.',
            'phone.min' => 'No. telepon minimal 10 digit.',
            'phone.max' => 'No. telepon maksimal 15 digit.',
            'role.required' => 'Pilih peran Anda (Pemilik atau Penyewa).',
            'role.in' => 'Peran tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.regex' => 'Password harus diawali huruf kapital, boleh berisi huruf/angka/simbol.',
            'password.confirmed' => 'Konfirmasi password tidak sama.'
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        event(new Registered($user));

        // ❌ Jangan auto-login
        // Auth::login($user);

        // ✅ Redirect ke login dengan notif sukses
        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }
}
