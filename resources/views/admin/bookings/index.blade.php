@extends('layouts.app')

@section('title', 'Kelola Booking - PS Zone')

@section('content')
<section class="mb-8">
    <p class="text-cyan-400 font-semibold tracking-widest uppercase text-sm">
        Admin Panel
    </p>

    <h2 class="text-4xl font-extrabold mt-2">
        Kelola Booking
    </h2>

    <p class="text-slate-400 mt-2">
        Pantau seluruh booking, verifikasi pembayaran, dan ubah status pemesanan.
    </p>
</section>

<div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">
    <div class="bg-slate-950/70 border border-blue-500/25 rounded-3xl p-5">
        <p class="text-slate-400 text-sm">Total Booking</p>
        <h3 class="text-3xl font-extrabold text-blue-400 mt-2">{{ $bookings->count() }}</h3>
    </div>

    <div class="bg-slate-950/70 border border-yellow-500/25 rounded-3xl p-5">
        <p class="text-slate-400 text-sm">Pending</p>
        <h3 class="text-3xl font-extrabold text-yellow-400 mt-2">{{ $bookings->where('status', 'pending')->count() }}</h3>
    </div>

    <div class="bg-slate-950/70 border border-green-500/25 rounded-3xl p-5">
        <p class="text-slate-400 text-sm">Confirmed</p>
        <h3 class="text-3xl font-extrabold text-green-400 mt-2">{{ $bookings->where('status', 'confirmed')->count() }}</h3>
    </div>

    <div class="bg-slate-950/70 border border-cyan-500/25 rounded-3xl p-5">
        <p class="text-slate-400 text-sm">Done</p>
        <h3 class="text-3xl font-extrabold text-cyan-400 mt-2">{{ $bookings->where('status', 'done')->count() }}</h3>
    </div>
</div>

<div class="bg-slate-950/70 border border-blue-500/25 rounded-3xl p-6 shadow-xl shadow-blue-900/20">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-blue-900/60 text-blue-100">
                    <th class="p-3 text-left rounded-l-xl">User</th>
                    <th class="p-3 text-left">PlayStation</th>
                    <th class="p-3 text-left">Tanggal</th>
                    <th class="p-3 text-left">Jam</th>
                    <th class="p-3 text-left">Total</th>
                    <th class="p-3 text-left">Pembayaran</th>
                    <th class="p-3 text-left">Status</th>
                    <th class="p-3 text-left rounded-r-xl">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($bookings as $booking)
                    <tr class="border-b border-slate-700 hover:bg-slate-800/70 transition">
                        <td class="p-3">
                            <p class="font-bold">{{ $booking->user->name ?? '-' }}</p>
                            <p class="text-xs text-slate-400">{{ $booking->user->phone ?? '-' }}</p>
                        </td>

                        <td class="p-3">
                            <p class="font-bold">{{ $booking->playstation->name ?? '-' }}</p>
                            <p class="text-xs text-cyan-400">{{ $booking->playstation->room_category ?? '-' }}</p>
                        </td>

                        <td class="p-3">{{ $booking->booking_date }}</td>
                        <td class="p-3">{{ $booking->start_time }} - {{ $booking->end_time }}</td>

                        <td class="p-3 font-bold text-cyan-300">
                            Rp{{ number_format($booking->total_price, 0, ',', '.') }}
                        </td>

                        <td class="p-3">
                            @if($booking->payment)
                                <p class="text-xs text-slate-400 mb-1">
                                    {{ ucfirst($booking->payment->payment_method) }}
                                </p>

                                <form method="POST" action="/admin/payments/{{ $booking->payment->id }}/status">
                                    @csrf
                                    @method('PATCH')

                                    <select name="payment_status"
                                            onchange="this.form.submit()"
                                            class="bg-slate-950 border border-cyan-500/40 rounded-xl px-3 py-2 text-white text-xs">
                                        <option value="unpaid" {{ $booking->payment->payment_status == 'unpaid' ? 'selected' : '' }}>
                                            Unpaid
                                        </option>

                                        <option value="paid" {{ $booking->payment->payment_status == 'paid' ? 'selected' : '' }}>
                                            Paid
                                        </option>
                                    </select>
                                </form>
                            @else
                                <span class="text-slate-500 text-xs">Belum ada payment</span>
                            @endif
                        </td>

                        <td class="p-3">
                            <form method="POST" action="/admin/bookings/{{ $booking->id }}/status">
                                @csrf
                                @method('PATCH')

                                <select name="status"
                                        onchange="this.form.submit()"
                                        class="bg-slate-950 border border-blue-500/40 rounded-xl px-3 py-2 text-white text-xs">
                                    <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                    <option value="canceled" {{ $booking->status == 'canceled' ? 'selected' : '' }}>Canceled</option>
                                    <option value="done" {{ $booking->status == 'done' ? 'selected' : '' }}>Done</option>
                                </select>
                            </form>
                        </td>

                        <td class="p-3">
                            <form method="POST" action="/admin/bookings/{{ $booking->id }}"
                                  onsubmit="return confirm('Yakin ingin menghapus booking ini?')">
                                @csrf
                                @method('DELETE')

                                <button class="bg-red-600 hover:bg-red-500 px-3 py-2 rounded-xl text-xs font-bold">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="p-6 text-center text-slate-400">
                            Belum ada data booking.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection