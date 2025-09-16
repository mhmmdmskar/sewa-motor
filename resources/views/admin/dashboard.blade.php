<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-900">

    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside class="w-64 bg-black text-white p-6 flex flex-col">
            <h2 class="text-xl font-bold mb-8">Admin Panel</h2>
            <nav class="flex flex-col space-y-4">
                <a href="#" class="hover:text-gray-300">Kelola Pengguna</a>
                <a href="#" class="hover:text-gray-300">Kelola Motor</a>
                <a href="#" class="hover:text-gray-300">Transaksi</a>
            </nav>
        </aside>

        {{-- Konten --}}
        <main class="flex-1 p-10">
            <h1 class="text-2xl font-bold mb-6">Selamat Datang, Admin</h1>

            <div class="grid grid-cols-3 gap-6">
                <div class="p-6 bg-white rounded-2xl shadow">Total User: 120</div>
                <div class="p-6 bg-white rounded-2xl shadow">Total Motor: 45</div>
                <div class="p-6 bg-white rounded-2xl shadow">Total Transaksi: 320</div>
            </div>
        </main>
    </div>

</body>
</html>
