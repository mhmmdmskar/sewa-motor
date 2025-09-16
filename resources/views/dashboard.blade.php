@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white p-6 rounded-2xl shadow-sm">
        <h3 class="text-lg font-semibold">Motor Tersedia</h3>
        <p class="text-2xl font-bold text-gray-800">12</p>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm">
        <h3 class="text-lg font-semibold">Sewa Aktif</h3>
        <p class="text-2xl font-bold text-gray-800">2</p>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm">
        <h3 class="text-lg font-semibold">Histori</h3>
        <p class="text-2xl font-bold text-gray-800">8</p>
    </div>
</div>
@endsection
