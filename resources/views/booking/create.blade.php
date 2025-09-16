<x-app-layout>
    <h1>Booking Motor: {{ $motor->merk }} ({{ $motor->nomor_polisi }})</h1>

    <form action="{{ route('booking.store') }}" method="POST">
        @csrf
        <input type="hidden" name="motor_id" value="{{ $motor->id }}">

        <label>Mulai sewa</label>
        <input type="datetime-local" name="start_at" required>

        <label>Selesai sewa</label>
        <input type="datetime-local" name="end_at" required>

        <button type="submit">Booking Sekarang</button>
    </form>
</x-app-layout>
