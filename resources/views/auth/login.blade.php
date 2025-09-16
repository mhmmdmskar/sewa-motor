<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sewa Motor</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-100">

    <div class="flex w-[90%] max-w-5xl bg-white shadow-2xl rounded-3xl overflow-hidden">

        {{-- Panel Kiri --}}
        <div class="w-1/3 bg-gradient-to-br from-gray-900 via-gray-800 to-black text-white p-10 flex flex-col justify-center items-center">
            <h2 class="text-2xl font-bold mb-4">Halo, Selamat Datang!</h2>
            <p class="text-gray-300 text-sm text-center mb-6">
                Belum punya akun? Daftar sekarang untuk mulai menggunakan layanan kami.
            </p>
            <a href="{{ route('register') }}" 
               class="px-6 py-2 bg-white text-gray-900 font-semibold rounded-full hover:bg-gray-200 transition">
                Register
            </a>
        </div>

        {{-- Panel Kanan --}}
        <div class="w-2/3 p-10 bg-gray-50">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Login</h2>

            {{-- Notifikasi sukses (misal setelah register) --}}
            @if (session('success'))
                <div class="mb-6 p-4 rounded-xl bg-green-100 border border-green-300 text-green-800 text-sm">
                    ✅ {{ session('success') }}
                </div>
            @endif

            {{-- Pesan Error --}}
            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-100 border border-red-400 text-red-700">
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form Login --}}
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                {{-- Email --}}
                <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required autofocus
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:ring-black focus:border-black outline-none" />

                {{-- Password --}}
                <input type="password" name="password" placeholder="Password" required
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:ring-black focus:border-black outline-none" />

                {{-- Remember Me + Lupa Password --}}
                <div class="flex items-center justify-between">
                    <label class="flex items-center text-sm text-gray-600">
                        <input type="checkbox" name="remember" class="mr-2 rounded border-gray-300 text-black focus:ring-black">
                        Ingat saya
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm text-gray-600 hover:text-black" href="{{ route('password.request') }}">
                            Lupa Password?
                        </a>
                    @endif
                </div>

                {{-- Tombol --}}
                <button type="submit"
                    class="w-full rounded-xl bg-black text-white py-3 font-semibold hover:bg-gray-800 transition">
                    Masuk
                </button>
            </form>
        </div>
    </div>

</body>
</html>
