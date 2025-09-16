<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sewa Motor</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-900 font-sans">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-lg hidden md:flex flex-col">
            <div class="px-6 py-4 border-b">
                <h2 class="text-xl font-bold text-gray-800">SewaMotor</h2>
            </div>
            <nav class="flex-1 px-4 py-6 space-y-3">
                <a href="#" class="block px-4 py-2 rounded-lg hover:bg-gray-200 text-gray-700">Dashboard</a>
                <a href="#" class="block px-4 py-2 rounded-lg hover:bg-gray-200 text-gray-700">Produk</a>
                <a href="#" class="block px-4 py-2 rounded-lg hover:bg-gray-200 text-gray-700">Transaksi</a>
                <a href="#" class="block px-4 py-2 rounded-lg hover:bg-gray-200 text-gray-700">Laporan</a>
            </nav>
            <div class="px-6 py-4 border-t">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700">Logout</button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto p-6">
            @yield('content')
        </main>
    </div>
</body>
</html>
