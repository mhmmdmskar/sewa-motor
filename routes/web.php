<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Redirect setelah login sesuai role
Route::get('/redirect-after-login', function () {
    $role = auth()->user()->role;

    if ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($role === 'pemilik') {
        return redirect()->route('owner.dashboard');
    } else {
        return redirect()->route('dashboard');
    }
})->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', fn() => view('admin.dashboard'))->name('admin.dashboard');
    Route::get('/pemilik/dashboard', fn() => view('pemilik.dashboard'))->name('pemilik.dashboard');
    Route::get('/penyewa/dashboard', fn() => view('penyewa.dashboard'))->name('penyewa.dashboard');
});

// Profile routes (bawaan Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
