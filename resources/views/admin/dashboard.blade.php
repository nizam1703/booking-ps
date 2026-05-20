@extends('layouts.app')

@section('title', 'Dashboard Admin - PS Zone')

@section('content')
<section class="mb-8">
    <p class="text-cyan-400 font-semibold tracking-widest uppercase text-sm">
        Admin Panel
    </p>

    <h2 class="text-4xl font-extrabold mt-2">
        Dashboard Booking PS
    </h2>

    <p class="text-slate-400 mt-2">
        Pantau booking, pengguna, unit PlayStation, dan pendapatan sistem.
    </p>
</section>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="bg-slate-950/70 border border-blue-500/25 rounded-3xl p-6 shadow-xl shadow-blue-900/20 hover:scale-[1.02] transition">
        <p class="text-slate-400 text-sm">Total Booking</p>
        <h3 class="text-4xl font-extrabold text-blue-400 mt-2">{{ $totalBookings }}</h3>
        <p class="text-xs text-slate-500 mt-2">Semua pemesanan</p>
    </div>

    <div class="bg-slate-950/70 border border-cyan-500/25 rounded-3xl p-6 shadow-xl shadow-cyan-900/20 hover:scale-[1.02] transition">
        <p class="text-slate-400 text-sm">Total User</p>
        <h3 class="text-4xl font-extrabold text-cyan-400 mt-2">{{ $totalUsers }}</h3>
        <p class="text-xs text-slate-500 mt-2">Pengguna pelanggan</p>
    </div>

    <div class="bg-slate-950/70 border border-indigo-500/25 rounded-3xl p-6 shadow-xl shadow-indigo-900/20 hover:scale-[1.02] transition">
        <p class="text-slate-400 text-sm">Unit PS</p>
        <h3 class="text-4xl font-extrabold text-indigo-400 mt-2">{{ $totalPlaystations }}</h3>
        <p class="text-xs text-slate-500 mt-2">PlayStation tersedia</p>
    </div>

    <div class="bg-slate-950/70 border border-emerald-500/25 rounded-3xl p-6 shadow-xl shadow-emerald-900/20 hover:scale-[1.02] transition">
        <p class="text-slate-400 text-sm">Pendapatan Minggu Ini</p>

        <h3 class="text-3xl font-extrabold text-emerald-400 mt-2">
            Rp{{ number_format($weeklyRevenue, 0, ',', '.') }}
        </h3>

        <p class="text-xs text-slate-500 mt-2">
            Dari booking confirmed dan done
        </p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-slate-950/70 border border-blue-500/25 rounded-3xl p-6 shadow-xl shadow-blue-900/20">
        <div class="flex items-center justify-between mb-5">
            <div>
                <p class="text-cyan-400 font-semibold tracking-widest uppercase text-sm">
                    Recent Booking
                </p>
                <h3 class="text-2xl font-extrabold mt-1">Booking Terbaru</h3>
            </div>

            <a href="/admin/bookings"
               class="bg-blue-600 hover:bg-cyan-500 transition px-4 py-2 rounded-xl font-bold text-sm">
                Lihat Semua
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-blue-900/60 text-blue-100">
                        <th class="p-3 text-left rounded-l-xl">User</th>
                        <th class="p-3 text-left">PS</th>
                        <th class="p-3 text-left">Tanggal</th>
                        <th class="p-3 text-left">Total</th>
                        <th class="p-3 text-left rounded-r-xl">Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($latestBookings as $booking)
                        <tr class="border-b border-slate-700 hover:bg-slate-800/70 transition">
                            <td class="p-3">
                                <p class="font-bold">{{ $booking->user->name ?? '-' }}</p>
                                <p class="text-xs text-slate-400">{{ $booking->user->phone ?? '-' }}</p>
                            </td>

                            <td class="p-3">
                                {{ $booking->playstation->name ?? '-' }}
                            </td>

                            <td class="p-3">
                                {{ $booking->booking_date }}
                            </td>

                            <td class="p-3 text-cyan-300 font-bold">
                                Rp{{ number_format($booking->total_price, 0, ',', '.') }}
                            </td>

                            <td class="p-3">
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-500/20 text-blue-300 border border-blue-400/40">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-5 text-center text-slate-400">
                                Belum ada booking.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-slate-950/70 border border-cyan-500/25 rounded-3xl p-6 shadow-xl shadow-cyan-900/20">
            <p class="text-cyan-400 font-semibold tracking-widest uppercase text-sm">
                Admin Aktif
            </p>

            <h3 class="text-2xl font-extrabold mt-1 mb-4">
                {{ auth()->user()->name }}
            </h3>

            <div class="space-y-3 text-sm">
                <div class="bg-slate-900/80 border border-blue-500/20 rounded-2xl p-4">
                    <p class="text-slate-400">Nomor HP</p>
                    <p class="font-bold text-white">{{ auth()->user()->phone }}</p>
                </div>

                <div class="bg-slate-900/80 border border-blue-500/20 rounded-2xl p-4">
                    <p class="text-slate-400">Role</p>
                    <p class="font-bold text-cyan-400">{{ auth()->user()->role }}</p>
                </div>
            </div>
        </div>

        <div class="bg-slate-950/70 border border-blue-500/25 rounded-3xl p-6 shadow-xl shadow-blue-900/20">
            <p class="text-cyan-400 font-semibold tracking-widest uppercase text-sm">
                Status Sistem
            </p>

            <h3 class="text-2xl font-extrabold mt-1 mb-4">
                Ringkasan Operasional
            </h3>

            <div class="space-y-3">
                <div class="flex items-center justify-between bg-slate-900/80 border border-yellow-500/20 rounded-2xl p-4">
                    <div>
                        <p class="font-bold text-yellow-300">Booking Pending</p>
                        <p class="text-xs text-slate-400">Menunggu konfirmasi</p>
                    </div>

                    <span class="text-2xl font-extrabold text-yellow-400">
                        {{ $pendingBookings ?? 0 }}
                    </span>
                </div>

                <div class="flex items-center justify-between bg-slate-900/80 border border-red-500/20 rounded-2xl p-4">
                    <div>
                        <p class="font-bold text-red-300">Pembayaran Unpaid</p>
                        <p class="text-xs text-slate-400">Belum dibayar</p>
                    </div>

                    <span class="text-2xl font-extrabold text-red-400">
                        {{ $unpaidPayments ?? 0 }}
                    </span>
                </div>

                <div class="flex items-center justify-between bg-slate-900/80 border border-blue-500/20 rounded-2xl p-4">
                    <div>
                        <p class="font-bold text-blue-300">PS Maintenance</p>
                        <p class="text-xs text-slate-400">Tidak bisa dibooking</p>
                    </div>

                    <span class="text-2xl font-extrabold text-blue-400">
                        {{ $maintenancePlaystations ?? 0 }}
                    </span>
                </div>

                <div class="flex items-center justify-between bg-slate-900/80 border border-emerald-500/20 rounded-2xl p-4">
                    <div>
                        <p class="font-bold text-emerald-300">Selesai Hari Ini</p>
                        <p class="text-xs text-slate-400">Booking selesai</p>
                    </div>

                    <span class="text-2xl font-extrabold text-emerald-400">
                        {{ $doneToday ?? 0 }}
                    </span>
                </div>
            </div>
        </div>
        
    </div>
</div>
@endsection