@extends('layouts.app')

@section('title', 'Laporan Pendapatan - PS Zone')

@section('content')
<section class="mb-8">
    <p class="text-cyan-400 font-semibold tracking-widest uppercase text-sm">
        Admin Panel
    </p>

    <h2 class="text-4xl font-extrabold mt-2">
        Laporan Pendapatan
    </h2>

    <p class="text-slate-400 mt-2">
        Pantau pendapatan harian, mingguan, bulanan, dan total keseluruhan.
    </p>
</section>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="bg-slate-950/70 border border-cyan-500/25 rounded-3xl p-6 shadow-xl shadow-cyan-900/20">
        <p class="text-slate-400 text-sm">Hari Ini</p>
        <h3 class="text-3xl font-extrabold text-cyan-400 mt-2">
            Rp{{ number_format($todayRevenue, 0, ',', '.') }}
        </h3>
    </div>

    <div class="bg-slate-950/70 border border-blue-500/25 rounded-3xl p-6 shadow-xl shadow-blue-900/20">
        <p class="text-slate-400 text-sm">Minggu Ini</p>
        <h3 class="text-3xl font-extrabold text-blue-400 mt-2">
            Rp{{ number_format($weeklyRevenue, 0, ',', '.') }}
        </h3>
    </div>

    <div class="bg-slate-950/70 border border-emerald-500/25 rounded-3xl p-6 shadow-xl shadow-emerald-900/20">
        <p class="text-slate-400 text-sm">Bulan Ini</p>
        <h3 class="text-3xl font-extrabold text-emerald-400 mt-2">
            Rp{{ number_format($monthlyRevenue, 0, ',', '.') }}
        </h3>
    </div>

    <div class="bg-slate-950/70 border border-yellow-500/25 rounded-3xl p-6 shadow-xl shadow-yellow-900/20">
        <p class="text-slate-400 text-sm">Total Pendapatan</p>
        <h3 class="text-3xl font-extrabold text-yellow-400 mt-2">
            Rp{{ number_format($totalRevenue, 0, ',', '.') }}
        </h3>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-1 bg-slate-950/70 border border-blue-500/25 rounded-3xl p-6 shadow-xl shadow-blue-900/20">
        <p class="text-cyan-400 font-semibold tracking-widest uppercase text-sm">
            Monthly Report
        </p>

        <h3 class="text-2xl font-extrabold mt-1 mb-5">
            Riwayat Bulanan
        </h3>

        <div class="space-y-3">
            @forelse($monthlyReports as $report)
                @php
                    $bulan = [
                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                    ];
                @endphp

                <div class="bg-slate-900/80 border border-blue-500/20 rounded-2xl p-4">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="font-bold text-white">
                                {{ $bulan[(int) $report->month] }} {{ $report->year }}
                            </p>
                            <p class="text-xs text-slate-400">
                                Pendapatan bulanan
                            </p>
                        </div>

                        <p class="font-extrabold text-cyan-400">
                            Rp{{ number_format($report->total, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            @empty
                <p class="text-slate-400 text-sm">
                    Belum ada pendapatan bulanan.
                </p>
            @endforelse
        </div>
    </div>

    <div class="lg:col-span-2 bg-slate-950/70 border border-cyan-500/25 rounded-3xl p-6 shadow-xl shadow-cyan-900/20">
        <p class="text-cyan-400 font-semibold tracking-widest uppercase text-sm">
            Revenue History
        </p>

        <h3 class="text-2xl font-extrabold mt-1 mb-5">
            Riwayat Booking Berbayar
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-blue-900/60 text-blue-100">
                        <th class="p-3 text-left rounded-l-xl">User</th>
                        <th class="p-3 text-left">PlayStation</th>
                        <th class="p-3 text-left">Tanggal</th>
                        <th class="p-3 text-left">Jam</th>
                        <th class="p-3 text-left">Status</th>
                        <th class="p-3 text-left rounded-r-xl">Total</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($revenueBookings as $booking)
                        <tr class="border-b border-slate-700 hover:bg-slate-800/70 transition">
                            <td class="p-3">
                                <p class="font-bold">{{ $booking->user->name ?? '-' }}</p>
                                <p class="text-xs text-slate-400">{{ $booking->user->phone ?? '-' }}</p>
                            </td>

                            <td class="p-3">
                                <p class="font-bold">{{ $booking->playstation->name ?? '-' }}</p>
                                <p class="text-xs text-cyan-400">{{ $booking->playstation->room_category ?? '-' }}</p>
                            </td>

                            <td class="p-3">
                                {{ $booking->booking_date }}
                            </td>

                            <td class="p-3">
                                {{ $booking->start_time }} - {{ $booking->end_time }}
                            </td>

                            <td class="p-3">
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-green-500/20 text-green-300 border border-green-400/40">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>

                            <td class="p-3 font-extrabold text-cyan-400">
                                Rp{{ number_format($booking->total_price, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-slate-400">
                                Belum ada data pendapatan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection