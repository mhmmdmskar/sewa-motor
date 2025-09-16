<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pemilik</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 text-gray-900">

    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside class="w-64 bg-gray-900 text-white p-6 flex flex-col">
            <h2 class="text-xl font-bold mb-8">Pemilik</h2>
            <nav class="flex flex-col space-y-4">
                <a href="#" class="hover:text-gray-300">Motor Saya</a>
                <a href="#" class="hover:text-gray-300">Pendapatan</a>
                <a href="#" class="hover:text-gray-300">Pengaturan</a>
            </nav>
        </aside>

        {{-- Konten --}}
        <main class="flex-1 p-10">
            <h1 class="text-2xl font-bold mb-6">Halo, Pemilik!</h1>

            <div class="grid grid-cols-2 gap-6">
                <div class="p-6 bg-white rounded-2xl shadow">Motor Terdaftar: 12</div>
                <div class="p-6 bg-white rounded-2xl shadow">Total Pendapatan: Rp 15.000.000</div>
            </div>
        </main>
    </div>

</body>
</html>
