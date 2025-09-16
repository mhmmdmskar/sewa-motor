<x-app-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="bg-white shadow-lg rounded-2xl p-8 w-full max-w-lg text-center border border-gray-200">

            <h1 class="text-2xl font-bold text-gray-800 mb-6">Pembayaran Sewa Motor</h1>

            <div class="mb-6">
                <p class="text-lg font-semibold text-gray-700">{{ $booking->motor->merk }} - {{ $booking->motor->nomor_polisi }}</p>
                <p class="text-sm text-gray-500">Durasi: {{ $booking->durasi_jam }} jam</p>
                <p class="text-sm text-gray-500">Tarif / Jam: Rp{{ number_format($booking->tarif_per_jam,0,',','.') }}</p>
                <p class="text-lg mt-2 font-bold text-black">Total: Rp{{ number_format($booking->total,0,',','.') }}</p>
            </div>

            <form action="{{ route('payments.pay', $booking->id) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="metode" class="block text-sm font-medium text-gray-700">Pilih Metode Pembayaran</label>
                    <select name="metode" id="metode" required class="mt-2 w-full border-gray-300 rounded-lg focus:ring-black focus:border-black">
                        <option value="">-- pilih metode --</option>
                        <option value="transfer">Transfer Bank</option>
                        <option value="cash">Bayar Tunai</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-black text-white py-3 rounded-lg shadow hover:bg-gray-900 transition">
                    Konfirmasi Pembayaran
                </button>
            </form>

            <div class="mt-6 text-xs text-gray-400">
                <p>Desain minimalis hitam-putih • Soft & simetris</p>
            </div>
        </div>
    </div>
</x-app-layout>
