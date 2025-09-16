<!-- resources/views/welcome.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sewa Motor</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-900 flex items-center justify-center min-h-screen">
    <div class="text-center">
        <h1 class="text-4xl font-extrabold mb-4 tracking-tight">Selamat Datang di <span class="text-gray-800">Sewa Motor</span></h1>
        <p class="text-gray-500 mb-8 text-lg">Sewa motor harian, mingguan, dan bulanan dengan mudah.</p>

        <div class="flex justify-center space-x-4">
            <a href="{{ route('register') }}"
               class="px-8 py-3 rounded-xl bg-black text-white font-semibold shadow-md hover:bg-gray-800 transition duration-300">
                Register
            </a>
            <a href="{{ route('login') }}"
               class="px-8 py-3 rounded-xl bg-white text-gray-900 font-semibold border border-gray-300 shadow-sm hover:bg-gray-100 transition duration-300">
                Login
            </a>
        </div>
    </div>
</body>
</html>
