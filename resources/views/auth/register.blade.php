<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Sewa Motor</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-100">

    <div class="flex w-[90%] max-w-5xl bg-white shadow-2xl rounded-3xl overflow-hidden">

        {{-- Panel Kiri --}}
        <div class="w-1/3 bg-gradient-to-br from-gray-900 via-gray-800 to-black text-white p-10 flex flex-col justify-center items-center">
            <h2 class="text-2xl font-bold mb-4">Selamat Datang!</h2>
            <p class="text-gray-300 text-sm text-center mb-6">
                Daftar sekarang untuk mulai menggunakan layanan penyewaan motor kami.
            </p>
            <a href="{{ route('login') }}" 
               class="px-6 py-2 bg-white text-gray-900 font-semibold rounded-full hover:bg-gray-200 transition">
                Login
            </a>
        </div>

        {{-- Panel Kanan --}}
        <div class="w-2/3 p-10 bg-gray-50">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Buat Akun Baru</h2>

            {{-- Pesan Error --}}
            @if ($errors->any())
                <div class="mb-6">
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl">
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
            
            <form method="POST" action="{{ route('register') }}" class="grid grid-cols-2 gap-5">
                @csrf

                {{-- Nama --}}
                <input type="text" name="name" placeholder="Nama Lengkap" value="{{ old('name') }}" required
                    class="col-span-2 rounded-xl border border-gray-300 px-4 py-3 text-sm focus:ring-black focus:border-black outline-none" />

                {{-- Email --}}
                <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required
                    class="rounded-xl border border-gray-300 px-4 py-3 text-sm focus:ring-black focus:border-black outline-none" />

                {{-- Phone --}}
                <input type="text" name="phone" placeholder="No. Telepon" value="{{ old('phone') }}" required
                    class="rounded-xl border border-gray-300 px-4 py-3 text-sm focus:ring-black focus:border-black outline-none" />

                {{-- Role --}}
               <select name="role" required
    class="col-span-2 rounded-xl border border-gray-300 px-4 py-3 text-sm focus:ring-black focus:border-black outline-none text-gray-700">
    <option value="">Daftar Sebagai</option>
    <option value="pemilik" {{ old('role')=='pemilik' ? 'selected' : '' }}>Pemilik</option>
    <option value="penyewa" {{ old('role')=='penyewa' ? 'selected' : '' }}>Penyewa</option>
</select>

                {{-- Password --}}
                <input type="password" name="password" placeholder="Password" required
                    class="rounded-xl border border-gray-300 px-4 py-3 text-sm focus:ring-black focus:border-black outline-none" />

                {{-- Confirm --}}
                <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required
                    class="rounded-xl border border-gray-300 px-4 py-3 text-sm focus:ring-black focus:border-black outline-none" />

                {{-- Tombol --}}
                <button type="submit"
                    class="col-span-2 w-full rounded-xl bg-black text-white py-3 font-semibold hover:bg-gray-800 transition">
                    Daftar
                </button>
            </form>
        </div>
    </div>

</body>
</html>
