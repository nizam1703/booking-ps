<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>PS Zone - Booking</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#030712] text-white overflow-x-hidden">
    <!-- Background futuristic -->
    <div class="fixed inset-0 -z-10">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-950 via-blue-950 to-slate-950"></div>
        <div class="absolute top-0 left-0 w-[600px] h-[600px] bg-cyan-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-[700px] h-[700px] bg-blue-600/10 rounded-full blur-3xl"></div>
        <div class="absolute inset-0 bg-[linear-gradient(rgba(59,130,246,0.08)_1px,transparent_1px),linear-gradient(90deg,rgba(59,130,246,0.08)_1px,transparent_1px)] bg-[size:60px_60px]"></div>
    </div>

    <div class="max-w-7xl mx-auto px-5 py-6">

       <!-- NAVBAR STICKY -->
        <nav class="sticky top-4 z-50 mb-10">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-slate-950/80 backdrop-blur-xl border border-cyan-500/20 rounded-3xl px-5 py-4 shadow-2xl shadow-blue-900/30">

                <!-- Logo -->
                <a href="{{ auth()->check() && auth()->user()->role == 'admin' ? '/admin/dashboard' : '/booking' }}"
                class="flex items-center gap-4">
                    <div class="relative">
                        <div class="absolute inset-0 bg-cyan-400/30 rounded-2xl blur-md"></div>

                        <div class="relative w-16 h-16 rounded-2xl bg-slate-950/80 border border-cyan-400/40 flex items-center justify-center overflow-hidden shadow-lg shadow-cyan-500/20">
                            <img src="{{ asset('images/logo-ps-zone.png') }}"
                                alt="Logo PS Zone"
                                class="w-14 h-14 object-contain">
                        </div>
                    </div>

                    <div>
                        <h1 class="text-2xl font-extrabold tracking-wider leading-none">
                            PS ZONE
                        </h1>
                        <p class="text-xs text-cyan-400 tracking-[0.25em] uppercase mt-1">
                            Online Booking System
                        </p>
                    </div>
                </a>

                <!-- Menu -->
                <div class="flex flex-wrap items-center gap-2 md:gap-3">
                    <a href="#kategori"
                    class="nav-link px-4 py-2 rounded-xl text-sm font-bold text-slate-300 hover:text-white hover:bg-blue-600/30 transition"
                    data-section="kategori">
                        Kategori
                    </a>

                    <a href="#playstation"
                    class="nav-link px-4 py-2 rounded-xl text-sm font-bold text-slate-300 hover:text-white hover:bg-blue-600/30 transition"
                    data-section="playstation">
                        PlayStation
                    </a>

                    <a href="#games_panel"
                    class="nav-link px-4 py-2 rounded-xl text-sm font-bold text-slate-300 hover:text-white hover:bg-blue-600/30 transition"
                    data-section="games_panel">
                        Games
                    </a>

                    <a href="#riwayat"
                    class="nav-link px-4 py-2 rounded-xl text-sm font-bold text-slate-300 hover:text-white hover:bg-blue-600/30 transition"
                    data-section="riwayat">
                        Riwayat
                    </a>

                    @if(auth()->user()->role == 'admin')
                        <a href="/admin/dashboard"
                        class="px-4 py-2 rounded-xl text-sm font-bold bg-blue-600 hover:bg-cyan-500 transition shadow-lg shadow-blue-700/30">
                            Admin
                        </a>
                    @endif

                    <!-- User -->
                    <div class="flex items-center gap-2 bg-slate-900/80 border border-blue-500/30 rounded-2xl px-3 py-2">
                        <div class="w-9 h-9 rounded-xl bg-blue-500/20 flex items-center justify-center">
                            👤
                        </div>

                        <div>
                            <p class="text-xs text-slate-400">User</p>
                            <p class="text-sm font-extrabold text-cyan-400 leading-none">
                                {{ auth()->user()->name }}
                            </p>
                        </div>
                    </div>

                    <form method="POST" action="/logout">
                        @csrf
                        <button class="bg-red-600 hover:bg-red-500 px-4 py-2 rounded-xl text-sm font-bold transition">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </nav>

        <!-- HERO -->
        <section id="home" class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center mb-12 scroll-mt-32">
            <div class="relative bg-slate-950/70 border border-blue-500/25 rounded-[2rem] p-8 min-h-[465px] shadow-2xl shadow-blue-900/30 overflow-hidden flex items-center">
                <div class="absolute -top-20 -right-20 w-56 h-56 bg-cyan-500/10 rounded-full blur-3xl"></div>
                <div class="absolute -bottom-24 -left-24 w-72 h-72 bg-blue-600/10 rounded-full blur-3xl"></div>

                <div class="relative">
                    <div class="inline-flex items-center gap-2 bg-cyan-500/10 border border-cyan-400/30 text-cyan-300 px-4 py-2 rounded-full text-xs font-bold tracking-widest uppercase">
                        <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
                        Futuristic Gaming Room
                    </div>

                    <h2 class="text-4xl md:text-6xl font-extrabold mt-6 leading-tight">
                        Booking PS Lebih
                        <span class="text-cyan-400">Mudah</span>
                        dan Cepat
                    </h2>

                    <p class="text-slate-400 mt-5 max-w-xl text-base leading-relaxed">
                        Pilih kategori ruangan, cek spesifikasi, lihat game yang tersedia,
                        lalu booking sesuai jadwal tanpa takut bentrok.
                    </p>

                    <div class="grid grid-cols-3 gap-3 mt-8">
                        <div class="bg-slate-900/80 border border-cyan-500/20 rounded-2xl p-4">
                            <p class="text-3xl font-extrabold text-cyan-400">{{ $playstations->count() }}</p>
                            <p class="text-xs text-slate-400 mt-1">Unit PS</p>
                        </div>

                        <div class="bg-slate-900/80 border border-blue-500/20 rounded-2xl p-4">
                            <p class="text-3xl font-extrabold text-blue-400">{{ $games->count() }}</p>
                            <p class="text-xs text-slate-400 mt-1">Games</p>
                        </div>

                        <div class="bg-slate-900/80 border border-emerald-500/20 rounded-2xl p-4">
                            <p class="text-3xl font-extrabold text-emerald-400">24H</p>
                            <p class="text-xs text-slate-400 mt-1">Booking</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative bg-slate-950/70 border border-cyan-500/25 rounded-[2rem] min-h-[465px] shadow-2xl shadow-cyan-900/20 overflow-hidden flex items-center justify-center">
                <!-- Background glow -->
                <div class="absolute inset-0 bg-gradient-to-br from-blue-600/10 via-transparent to-cyan-400/10"></div>
                <div class="absolute w-[360px] h-[360px] bg-cyan-500/15 rounded-full blur-3xl"></div>
                <div class="absolute -top-24 -right-24 w-72 h-72 bg-blue-600/20 rounded-full blur-3xl"></div>
                <div class="absolute -bottom-24 -left-24 w-80 h-80 bg-cyan-500/10 rounded-full blur-3xl"></div>

                <!-- Badge -->
                <div class="absolute top-6 right-6 z-20">
                    <span class="px-4 py-2 rounded-full bg-cyan-500/20 text-cyan-300 border border-cyan-400/40 text-sm font-bold">
                        Premium Experience
                    </span>
                </div>

                <!-- Logo wrapper -->
                <div class="relative z-10 flex flex-col items-center justify-center px-8 pt-8">
                    <div class="relative rounded-[2rem] overflow-hidden border border-cyan-500/20 shadow-2xl shadow-cyan-500/20 bg-slate-950/60">
                        <div class="absolute inset-0 bg-gradient-to-br from-cyan-500/10 to-blue-600/10 z-10 pointer-events-none"></div>

                        <img src="{{ asset('images/logo-ps-zone.png') }}"
                            alt="Logo PS Zone"
                            class="relative w-[300px] md:w-[340px] lg:w-[360px] h-auto object-contain opacity-95">
                    </div>

                    <div class="mt-5 h-[2px] w-44 bg-gradient-to-r from-transparent via-cyan-400 to-transparent"></div>

                    <p class="mt-4 text-cyan-400 font-bold tracking-[0.4em] text-xs uppercase text-center">
                        Futuristic Gaming Rental
                    </p>
                </div>
            </div>
        </section>

        <!-- ALERT -->
        @if(session('success'))
            <div class="bg-green-500/20 border border-green-400 text-green-300 p-4 rounded-xl mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-500/20 border border-red-400 text-red-300 p-4 rounded-xl mb-6">
                {{ session('error') }}
            </div>
        @endif

        <!-- MAIN LAYOUT -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            <!-- LEFT CONTENT -->
            <main class="lg:col-span-8 space-y-10">

                <!-- KATEGORI -->
                <section id="kategori" class="scroll-mt-32">
                    <div class="mb-4">
                        <p class="text-cyan-400 font-semibold tracking-widest uppercase text-sm">
                            Kategori Ruangan
                        </p>
                        <h2 class="text-3xl font-extrabold mt-1">
                            Pilih Kategori
                        </h2>
                    </div>

                    <div class="grid grid-cols-4 gap-4 w-full">
                        <button
                            type="button"
                            class="category-btn w-full rounded-2xl px-6 py-4 text-center font-bold text-lg transition
                            bg-blue-600 border border-blue-400 text-white shadow-lg shadow-blue-700/30"
                            data-category="all"
                        >
                            Semua
                        </button>

                        <button
                            type="button"
                            class="category-btn w-full rounded-2xl px-6 py-4 text-center font-bold text-lg transition
                            bg-slate-950 border border-cyan-500/40 text-white hover:bg-blue-600/30"
                            data-category="PS3"
                        >
                            PS3
                        </button>

                        <button
                            type="button"
                            class="category-btn w-full rounded-2xl px-6 py-4 text-center font-bold text-lg transition
                            bg-slate-950 border border-cyan-500/40 text-white hover:bg-blue-600/30"
                            data-category="PS4"
                        >
                            PS4
                        </button>

                        <button
                            type="button"
                            class="category-btn w-full rounded-2xl px-6 py-4 text-center font-bold text-lg transition
                            bg-slate-950 border border-yellow-500/40 text-white hover:bg-blue-600/30"
                            data-category="VIP"
                        >
                            VIP
                        </button>
                    </div>
                </section>

                <!-- TANGGAL SWIPE -->
                <section class="mb-10">
                    <div class="mb-4">
                        <p class="text-cyan-400 font-semibold tracking-widest uppercase text-sm">
                            Pilih Tanggal
                        </p>
                        <h2 class="text-3xl font-extrabold mt-1">
                            Jadwal Booking
                        </h2>
                    </div>

                    <div class="flex gap-3 overflow-x-auto pb-3 scrollbar-hide">
                        @for ($i = 0; $i < 7; $i++)
                            @php
                                $date = now('Asia/Jakarta')->addDays($i);
                                $dateValue = $date->format('Y-m-d');

                                if ($i == 0) {
                                    $dayLabel = 'Today';
                                } elseif ($i == 1) {
                                    $dayLabel = 'Besok';
                                } else {
                                    $dayLabel = $date->translatedFormat('D');
                                }
                            @endphp

                            <button type="button"
                                    class="date-btn shrink-0 min-w-[120px] rounded-2xl border px-5 py-4 text-center transition
                                    {{ $i == 0 ? 'bg-blue-600 border-blue-400 text-white shadow-lg shadow-blue-700/30' : 'bg-slate-950 border-blue-500/40 text-slate-300 hover:bg-blue-600' }}"
                                    data-date="{{ $dateValue }}">
                                <p class="text-sm font-bold">
                                    {{ $dayLabel }}
                                </p>

                                <p class="text-2xl font-extrabold mt-1">
                                    {{ $date->format('d') }}
                                </p>

                                <p class="text-xs text-slate-400 mt-1">
                                    {{ $date->translatedFormat('M') }}
                                </p>
                            </button>
                        @endfor
                    </div>
                </section>

                <!-- PLAYSTATION LIST -->
                <section id="playstation" class="scroll-mt-32">
                    <div class="mb-5">
                        <p class="text-cyan-400 font-semibold tracking-widest uppercase text-sm">Pilih PlayStation</p>
                        <h2 class="text-3xl font-extrabold mt-1">Daftar Ruangan</h2>
                        <p id="ps_filter_text" class="text-slate-400 mt-1">Menampilkan semua ruangan yang tersedia.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($playstations as $ps)
                            <div class="ps-card group bg-slate-950/70 border border-blue-500/25 rounded-3xl overflow-hidden shadow-xl shadow-blue-900/20 hover:border-cyan-400 hover:scale-[1.01] transition cursor-pointer"
                                 data-id="{{ $ps->id }}"
                                 data-name="{{ $ps->name }}"
                                 data-price="{{ $ps->price_per_hour }}"
                                 data-category="{{ $ps->room_category }}"
                                 data-specs="{{ $ps->specs }}"
                                 data-services="{{ $ps->services }}"
                                 data-type="{{ $ps->type }}">

                                <div class="relative">
                                    <img src="{{ $ps->image ? (str_starts_with($ps->image, 'http') ? $ps->image : asset('storage/' . $ps->image)) : 'https://placehold.co/700x420/0f172a/38bdf8?text=PlayStation+Room' }}"
                                    class="w-full h-52 object-cover opacity-90 group-hover:opacity-100 transition"
                                    alt="{{ $ps->name }}">
                                       
                                   

                                    <div class="absolute top-4 left-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-950/80 text-cyan-300 border border-cyan-400/40">
                                            {{ $ps->room_category }}
                                        </span>
                                    </div>

                                    <div class="absolute top-4 right-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-green-500/20 text-green-300 border border-green-400/40">
                                            Available
                                        </span>
                                    </div>
                                </div>

                                <div class="p-5">
                                    <div class="flex justify-between gap-4">
                                        <div>
                                            <h3 class="text-2xl font-extrabold">{{ $ps->name }}</h3>
                                            <p class="text-sm text-cyan-400">{{ $ps->type }} • {{ $ps->room_category }}</p>
                                        </div>

                                        <div class="text-right">
                                            <p class="text-xl font-extrabold text-yellow-400">
                                                Rp{{ number_format($ps->price_per_hour, 0, ',', '.') }}
                                            </p>
                                            <p class="text-xs text-slate-400">per jam</p>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 gap-3 mt-5 text-sm">
                                        <div class="bg-slate-900/80 border border-blue-500/20 rounded-2xl p-4">
                                            <p class="font-bold text-slate-200 mb-1">Spesifikasi</p>
                                            <p class="text-slate-400">{{ $ps->specs ?? 'Belum ada spesifikasi.' }}</p>
                                        </div>

                                        <div class="bg-slate-900/80 border border-cyan-500/20 rounded-2xl p-4">
                                            <p class="font-bold text-slate-200 mb-1">Layanan</p>
                                            <p class="text-slate-400">{{ $ps->services ?? 'Belum ada layanan.' }}</p>
                                        </div>
                                    </div>

                                    <button type="button"
                                            class="mt-5 w-full bg-blue-600 hover:bg-blue-500 transition rounded-2xl py-3 font-extrabold shadow-lg shadow-blue-700/30">
                                        Pilih & Booking
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>

                <!-- DETAIL + FORM BOOKING -->
                <section class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                    <!-- DETAIL PS -->
                    <div class="bg-slate-950/70 border border-cyan-500/25 rounded-3xl p-6 shadow-xl shadow-cyan-900/20">
                        <p class="text-cyan-400 font-semibold tracking-widest uppercase text-sm">Detail Pilihan</p>
                        <h2 class="text-3xl font-extrabold mt-1 mb-5">Ruangan Dipilih</h2>

                        <div id="empty_detail_box" class="bg-slate-900/70 border border-blue-500/20 rounded-2xl p-6 text-center">
                            <p class="text-5xl mb-3">🎮</p>
                            <p class="text-slate-400">Pilih salah satu ruangan untuk melihat detail spesifikasi dan layanan.</p>
                        </div>

                        <div id="ps_detail_box" class="hidden space-y-4">
                            <div class="bg-slate-900/80 border border-cyan-500/20 rounded-2xl p-5">
                                <p class="text-xs text-slate-400">PS Dipilih</p>
                                <h3 id="detail_ps_name" class="text-2xl font-extrabold text-cyan-400 mt-1">-</h3>
                                <p id="detail_ps_type" class="text-sm text-slate-400 mt-1">-</p>
                            </div>

                            <div class="bg-slate-900/80 border border-blue-500/20 rounded-2xl p-5">
                                <p class="font-bold text-slate-200 mb-2">Spesifikasi</p>
                                <p id="detail_ps_specs" class="text-slate-400 text-sm">-</p>
                            </div>

                            <div class="bg-slate-900/80 border border-cyan-500/20 rounded-2xl p-5">
                                <p class="font-bold text-slate-200 mb-2">Layanan</p>
                                <p id="detail_ps_services" class="text-slate-400 text-sm">-</p>
                            </div>
                        </div>
                    </div>

                    <!-- FORM -->
                    <div id="booking_form_section" class="bg-slate-950/70 border border-blue-500/25 rounded-3xl p-6 shadow-xl shadow-blue-900/20">
                        <p class="text-cyan-400 font-semibold tracking-widest uppercase text-sm">Booking Form</p>
                        <h2 class="text-3xl font-extrabold mt-1 mb-5">Reservasi Jadwal</h2>

                        <form method="POST" action="/booking" class="space-y-5">
                            @csrf

                            <input type="hidden" name="playstation_id" id="playstation_id">

                            <div class="bg-slate-900/80 border border-cyan-500/20 rounded-2xl p-4">
                                <p class="text-xs text-slate-400">PS Dipilih</p>
                                <p id="selected_ps_name" class="font-bold text-cyan-400 mt-1">Belum memilih PS</p>
                            </div>

                            <div>
                                <label class="block mb-2 text-sm font-semibold text-slate-300">Tanggal</label>
                                <input type="hidden" name="booking_date" id="booking_date" value="{{ now('Asia/Jakarta')->format('Y-m-d') }}">

                                <div class="bg-slate-900/80 border border-blue-500/30 rounded-2xl p-4">
                                    <p class="text-xs text-slate-400">Tanggal Dipilih</p>
                                    <p id="selected_date_text" class="font-bold text-cyan-400 mt-1">
                                        {{ now()->translatedFormat('l, d F Y') }}
                                    </p>
                                </div>
                            </div>

                            <input type="hidden" name="start_time" id="start_time">
                            <input type="hidden" name="end_time" id="end_time">

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <button type="button"
                                        id="open_start_picker"
                                        class="text-left bg-slate-950 border border-blue-500/40 rounded-2xl p-4 hover:border-cyan-400 transition">
                                    <p class="text-xs text-slate-400">Jam Mulai</p>
                                    <p id="start_time_text" class="text-2xl font-extrabold text-cyan-400 mt-1">
                                        Pilih
                                    </p>
                                </button>

                                <button type="button"
                                        id="open_end_picker"
                                        class="text-left bg-slate-950 border border-blue-500/40 rounded-2xl p-4 hover:border-cyan-400 transition">
                                    <p class="text-xs text-slate-400">Jam Selesai</p>
                                    <p id="end_time_text" class="text-2xl font-extrabold text-cyan-400 mt-1">
                                        Pilih
                                    </p>
                                </button>
                            </div>

                            <div class="flex flex-wrap gap-3 text-xs text-slate-400">
                                <div class="flex items-center gap-2">
                                    <span class="w-3 h-3 rounded-full bg-green-500"></span>
                                    <span>Tersedia</span>
                                </div>

                                <div class="flex items-center gap-2">
                                    <span class="w-3 h-3 rounded-full bg-red-500"></span>
                                    <span>Tidak tersedia</span>
                                </div>
                            </div>

                            <div>
                                <label class="block mb-2 text-sm font-semibold text-slate-300">Metode Pembayaran</label>
                                <select name="payment_method"
                                        class="w-full bg-slate-950 border border-blue-500/40 rounded-xl p-3 text-white focus:outline-none focus:ring-2 focus:ring-cyan-500"
                                        required>
                                    <option value="cash">Cash / Bayar di Tempat</option>
                                    <option value="transfer">Transfer</option>
                                    <option value="ewallet">E-Wallet</option>
                                </select>
                            </div>

                            <div class="bg-blue-600/20 border border-cyan-400/40 rounded-2xl p-5">
                                <p class="text-sm text-slate-300">Estimasi Total Harga</p>
                                <h3 id="total_price_preview" class="text-3xl font-extrabold text-cyan-400 mt-1">Rp0</h3>
                                <p id="duration_preview" class="text-xs text-slate-400 mt-1">
                                    Pilih PS dan jam terlebih dahulu.
                                </p>
                            </div>

                            <button class="w-full bg-blue-600 hover:bg-cyan-500 transition font-extrabold py-4 rounded-2xl shadow-lg shadow-blue-700/40">
                                Booking Sekarang
                            </button>
                        </form>
                    </div>
                </section>
            </main>

            <!-- RIGHT SIDEBAR -->
            <aside class="lg:col-span-4 space-y-8">

                <!-- GAMES -->
                <section id="games_panel" class="scroll-mt-32 bg-slate-950/70 border border-cyan-500/25 rounded-3xl p-6 shadow-xl shadow-cyan-900/20 sticky top-28">
                <div class="mb-5">
                    <p class="text-cyan-400 font-semibold tracking-widest uppercase text-sm">
                        Game Library
                    </p>

                    <h2 class="text-2xl font-extrabold mt-1">
                        Game Tersedia
                    </h2>

                    <p id="game_filter_text" class="text-slate-400 text-sm mt-1">
                        Menampilkan semua game yang tersedia.
                    </p>
                </div>

                <div id="game_list_wrapper" class="relative">
                    <div id="game_list" class="grid grid-cols-2 gap-4 max-h-[430px] overflow-hidden pr-2 transition-all duration-300">
                        @forelse($games as $game)
                            <div class="game-card bg-slate-900/80 border border-blue-500/20 rounded-2xl overflow-hidden hover:border-cyan-400 hover:scale-[1.02] transition"
                                data-platform="{{ $game->platform }}">

                                <img src="{{ $game->cover_image ? (str_starts_with($game->cover_image, 'http') ? $game->cover_image : asset('storage/' . $game->cover_image)) : 'https://placehold.co/300x420/0f172a/38bdf8?text=Game' }}"
                                    class="w-full h-40 object-cover"
                                    alt="{{ $game->title }}">

                                <div class="p-3">
                                    <h3 class="font-bold text-white leading-tight text-sm">
                                        {{ $game->title }}
                                    </h3>

                                    <p class="text-xs text-cyan-400 mt-1">
                                        {{ $game->platform }}
                                    </p>
                                </div>
                            </div>
                        @empty
                            <p class="text-slate-400">Belum ada data game.</p>
                        @endforelse
                    </div>

                    <div id="game_blur_overlay"
                        class="absolute bottom-0 left-0 right-0 h-28 bg-gradient-to-t from-slate-950 via-slate-950/90 to-transparent flex items-end justify-center pb-2">
                        <button type="button"
                                id="toggle_games_btn"
                                class="w-full bg-slate-800/90 hover:bg-blue-600 border border-blue-500/30 transition rounded-2xl py-3 font-bold text-sm shadow-lg shadow-blue-900/30">
                            Lihat Semua Game
                        </button>
                    </div>
                </div>
            </section>
            </aside>
        </div>

        <!-- RIWAYAT -->
        <section id="riwayat" class="scroll-mt-32 mt-12 bg-slate-950/70 border border-blue-500/25 rounded-3xl p-6 shadow-xl shadow-blue-900/20">
            <div class="mb-5">
                <p class="text-cyan-400 font-semibold tracking-widest uppercase text-sm">Booking History</p>
                <h2 class="text-3xl font-extrabold mt-1">Riwayat Booking Saya</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-blue-900/60 text-blue-100">
                            <th class="p-3 text-left rounded-l-xl">PS</th>
                            <th class="p-3 text-left">Tanggal</th>
                            <th class="p-3 text-left">Jam</th>
                            <th class="p-3 text-left">Pembayaran</th>
                            <th class="p-3 text-left rounded-r-xl">Status Booking</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($bookings as $booking)
                            <tr class="border-b border-slate-700 hover:bg-slate-800/70 transition">
                                <td class="p-3">
                                    <p class="font-bold">{{ $booking->playstation->name ?? '-' }}</p>
                                    <p class="text-xs text-cyan-400">{{ $booking->playstation->room_category ?? '-' }}</p>
                                </td>

                                <td class="p-3">{{ $booking->booking_date }}</td>
                                <td class="p-3">{{ $booking->start_time }} - {{ $booking->end_time }}</td>

                                <td class="p-3">
                                    @if($booking->payment)
                                        <p class="text-xs text-slate-400 mb-1">{{ ucfirst($booking->payment->payment_method) }}</p>

                                        @if($booking->payment->payment_status == 'paid')
                                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-green-500/20 text-green-300 border border-green-400/40">
                                                Paid
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-red-500/20 text-red-300 border border-red-400/40">
                                                Unpaid
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-slate-500 text-xs">Belum ada pembayaran</span>
                                    @endif
                                </td>

                                <td class="p-3">
                                    @if($booking->status == 'pending')
                                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-yellow-500/20 text-yellow-300 border border-yellow-400/40">
                                            Pending
                                        </span>
                                    @elseif($booking->status == 'confirmed')
                                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-green-500/20 text-green-300 border border-green-400/40">
                                            Confirmed
                                        </span>
                                    @elseif($booking->status == 'canceled')
                                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-red-500/20 text-red-300 border border-red-400/40">
                                            Canceled
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-400/40">
                                            Done
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-slate-400">
                                    Belum ada riwayat booking.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- MODAL PILIH WAKTU -->
    <div id="time_picker_modal"
        class="fixed inset-0 z-50 hidden items-end justify-center bg-black/60 backdrop-blur-sm">

        <div class="w-full max-w-lg bg-slate-950 border border-blue-500/30 rounded-t-3xl p-6 shadow-2xl shadow-blue-900/40">
            <div class="w-24 h-1.5 bg-slate-700 rounded-full mx-auto mb-5"></div>

            <h2 id="time_picker_title" class="text-2xl font-extrabold text-center mb-2">
                Pilih Waktu Booking
            </h2>

            <p class="text-center text-slate-400 text-sm mb-6">
                Hijau tersedia, merah sudah dibooking atau sudah lewat.
            </p>

            <div id="time_option_list" class="max-h-[320px] overflow-y-auto space-y-3 pr-2"></div>

            <button type="button"
                    id="close_time_picker"
                    class="w-full mt-6 bg-blue-600 hover:bg-cyan-500 transition font-extrabold py-4 rounded-2xl shadow-lg shadow-blue-700/40">
                Tutup
            </button>
        </div>
    </div>

    <!-- SCRIPT -->
    <script>
        const bookedTimes = @json($allBookedTimes);

        const categoryButtons = document.querySelectorAll('.category-btn');
        const psCards = document.querySelectorAll('.ps-card');
        const gameCards = document.querySelectorAll('.game-card');
        const dateButtons = document.querySelectorAll('.date-btn');

        const playstationInput = document.getElementById('playstation_id');
        const selectedPsName = document.getElementById('selected_ps_name');

        const emptyDetailBox = document.getElementById('empty_detail_box');
        const psDetailBox = document.getElementById('ps_detail_box');
        const detailPsName = document.getElementById('detail_ps_name');
        const detailPsType = document.getElementById('detail_ps_type');
        const detailPsSpecs = document.getElementById('detail_ps_specs');
        const detailPsServices = document.getElementById('detail_ps_services');

        const gameFilterText = document.getElementById('game_filter_text');
        const psFilterText = document.getElementById('ps_filter_text');

        const bookingDateInput = document.getElementById('booking_date');
        const selectedDateText = document.getElementById('selected_date_text');

        const startTimeInput = document.getElementById('start_time');
        const endTimeInput = document.getElementById('end_time');

        const startTimeText = document.getElementById('start_time_text');
        const endTimeText = document.getElementById('end_time_text');

        const openStartPicker = document.getElementById('open_start_picker');
        const openEndPicker = document.getElementById('open_end_picker');

        const timePickerModal = document.getElementById('time_picker_modal');
        const timePickerTitle = document.getElementById('time_picker_title');
        const timeOptionList = document.getElementById('time_option_list');
        const closeTimePicker = document.getElementById('close_time_picker');

        const totalPricePreview = document.getElementById('total_price_preview');
        const durationPreview = document.getElementById('duration_preview');

        let selectedPrice = 0;
        let selectedPsId = null;

        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(number);
        }

        function formatTanggalIndonesia(dateString) {
            const date = new Date(dateString + 'T00:00:00');

            const hari = [
                'Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'
            ];

            const bulan = [
                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ];

            const namaHari = hari[date.getDay()];
            const tanggal = String(date.getDate()).padStart(2, '0');
            const namaBulan = bulan[date.getMonth()];
            const tahun = date.getFullYear();

            return `${namaHari}, ${tanggal} ${namaBulan} ${tahun}`;
        }

        function getHour(time) {
            if (!time) return null;
            return parseInt(time.split(':')[0]);
        }

        function normalizeTime(time) {
            if (!time) return '';
            return time.substring(0, 5);
        }

        function calculateTotal() {
            const startHour = getHour(startTimeInput.value);
            const endHour = getHour(endTimeInput.value);

            if (!selectedPrice) {
                totalPricePreview.textContent = 'Rp0';
                durationPreview.textContent = 'Pilih PS terlebih dahulu.';
                return;
            }

            if (startHour === null || endHour === null) {
                totalPricePreview.textContent = 'Rp0';
                durationPreview.textContent = 'Pilih jam mulai dan jam selesai terlebih dahulu.';
                return;
            }

            if (endHour <= startHour) {
                totalPricePreview.textContent = 'Rp0';
                durationPreview.textContent = 'Jam selesai harus lebih besar dari jam mulai.';
                return;
            }

            const duration = endHour - startHour;
            const total = duration * selectedPrice;

            totalPricePreview.textContent = formatRupiah(total);
            durationPreview.textContent = `Durasi ${duration} jam × ${formatRupiah(selectedPrice)} per jam`;
        }

        function isPastTime(time) {
            const selectedDate = bookingDateInput.value;
            const today = new Date();
            const todayString = today.toISOString().slice(0, 10);

            if (selectedDate > todayString) {
                return false;
            }

            if (selectedDate < todayString) {
                return true;
            }

            const hour = getHour(time);
            const currentHour = today.getHours();

            return hour <= currentHour;
        }

        function isTimeBooked(time) {
            if (!selectedPsId || !bookingDateInput.value) {
                return false;
            }

            const selectedHour = getHour(time);

            return bookedTimes.some(booking => {
                const bookingPsId = parseInt(booking.playstation_id);
                const bookingDate = booking.booking_date;

                const start = getHour(normalizeTime(booking.start_time));
                const end = getHour(normalizeTime(booking.end_time));

                return bookingPsId === parseInt(selectedPsId)
                    && bookingDate === bookingDateInput.value
                    && selectedHour >= start
                    && selectedHour < end;
            });
        }

        function filterGames(category) {
            gameCards.forEach(game => {
                const platform = game.dataset.platform || '';

                if (category === 'all' || platform.includes(category)) {
                    game.classList.remove('hidden');
                } else {
                    game.classList.add('hidden');
                }
            });

            gameFilterText.textContent = category === 'all'
                ? 'Menampilkan semua game yang tersedia.'
                : `Menampilkan game untuk kategori ${category}.`;
        }

        function filterPlaystations(category) {
            psCards.forEach(card => {
                const cardCategory = card.dataset.category;

                if (category === 'all' || cardCategory === category) {
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
            });

            psFilterText.textContent = category === 'all'
                ? 'Menampilkan semua ruangan yang tersedia.'
                : `Menampilkan ruangan kategori ${category}.`;
        }

        function resetSelectedPs() {
            playstationInput.value = '';
            selectedPsName.textContent = 'Belum memilih PS';
            selectedPrice = 0;
            selectedPsId = null;

            startTimeInput.value = '';
            endTimeInput.value = '';
            startTimeText.textContent = 'Pilih';
            endTimeText.textContent = 'Pilih';

            emptyDetailBox.classList.remove('hidden');
            psDetailBox.classList.add('hidden');

            psCards.forEach(card => {
                card.classList.remove('ring-2', 'ring-cyan-400');
            });

            calculateTotal();
        }

        function openTimePicker(type) {
            if (!selectedPsId) {
                alert('Pilih ruangan PS terlebih dahulu.');
                return;
            }

            timeOptionList.innerHTML = '';

            if (type === 'start') {
                timePickerTitle.textContent = 'Pilih Waktu Mulai Booking';
            } else {
                timePickerTitle.textContent = 'Pilih Waktu Selesai Booking';
            }

            let startHour = type === 'start' ? 0 : 1;
            let endHour = 23;

            for (let hour = startHour; hour <= endHour; hour++) {
                const time = `${String(hour).padStart(2, '0')}:00`;

                const button = document.createElement('button');
                button.type = 'button';
                button.dataset.time = time;
                button.className = 'w-full flex items-center justify-between rounded-2xl border px-5 py-4 font-extrabold transition';

                let unavailable = false;
                let reason = '';

                if (type === 'start') {
                    if (isPastTime(time) || isTimeBooked(time)) {
                        unavailable = true;
                        reason = 'Tidak tersedia';
                    }
                }

                if (type === 'end') {
                    const startSelectedHour = getHour(startTimeInput.value);
                    const endSelectedHour = getHour(time);

                    if (startSelectedHour === null) {
                        unavailable = true;
                        reason = 'Pilih jam mulai dulu';
                    } else if (endSelectedHour <= startSelectedHour) {
                        unavailable = true;
                        reason = 'Harus lebih besar';
                    }
                }

                if (unavailable) {
                    button.disabled = true;
                    button.classList.add(
                        'bg-red-500/20',
                        'border-red-400/40',
                        'text-red-300',
                        'opacity-60',
                        'cursor-not-allowed'
                    );

                    button.innerHTML = `
                        <span>${time}</span>
                        <span class="text-xs font-bold">${reason}</span>
                    `;
                } else {
                    button.classList.add(
                        'bg-green-500/20',
                        'border-green-400/40',
                        'text-green-300',
                        'hover:bg-green-500/30'
                    );

                    button.innerHTML = `
                        <span>${time}</span>
                        <span class="text-xs font-bold">Tersedia</span>
                    `;

                    button.addEventListener('click', function () {
                        selectTime(type, time);
                    });
                }

                timeOptionList.appendChild(button);
            }

            timePickerModal.classList.remove('hidden');
            timePickerModal.classList.add('flex');
        }

        function selectTime(type, time) {
            if (type === 'start') {
                startTimeInput.value = time;
                startTimeText.textContent = time;

                endTimeInput.value = '';
                endTimeText.textContent = 'Pilih';
            }

            if (type === 'end') {
                endTimeInput.value = time;
                endTimeText.textContent = time;
            }

            calculateTotal();

            timePickerModal.classList.add('hidden');
            timePickerModal.classList.remove('flex');
        }

        categoryButtons.forEach(button => {
            button.addEventListener('click', function () {
                const category = this.dataset.category;

                categoryButtons.forEach(btn => {
                    btn.classList.remove('bg-blue-600', 'border-blue-400', 'shadow-lg', 'shadow-blue-700/30');
                    btn.classList.add('bg-slate-950', 'border-cyan-500/40');
                });

                this.classList.remove('bg-slate-950', 'border-cyan-500/40');
                this.classList.add('bg-blue-600', 'border-blue-400', 'shadow-lg', 'shadow-blue-700/30');

                filterPlaystations(category);
                filterGames(category);
                resetSelectedPs();
            });
        });

        dateButtons.forEach(button => {
            button.addEventListener('click', function () {
                const selectedDate = this.dataset.date;

                dateButtons.forEach(btn => {
                    btn.classList.remove('bg-blue-600', 'border-blue-400', 'text-white', 'shadow-lg', 'shadow-blue-700/30');
                    btn.classList.add('bg-slate-950', 'border-blue-500/40', 'text-slate-300');
                });

                this.classList.remove('bg-slate-950', 'border-blue-500/40', 'text-slate-300');
                this.classList.add('bg-blue-600', 'border-blue-400', 'text-white', 'shadow-lg', 'shadow-blue-700/30');

                bookingDateInput.value = selectedDate;
                selectedDateText.textContent = formatTanggalIndonesia(selectedDate);

                startTimeInput.value = '';
                endTimeInput.value = '';
                startTimeText.textContent = 'Pilih';
                endTimeText.textContent = 'Pilih';

                calculateTotal();
            });
        });

        psCards.forEach(card => {
            card.addEventListener('click', function () {
                psCards.forEach(item => {
                    item.classList.remove('ring-2', 'ring-cyan-400');
                });

                this.classList.add('ring-2', 'ring-cyan-400');

                const psId = this.dataset.id;
                const psName = this.dataset.name;
                const psPrice = parseInt(this.dataset.price);
                const psCategory = this.dataset.category;
                const psSpecs = this.dataset.specs;
                const psServices = this.dataset.services;
                const psType = this.dataset.type;

                playstationInput.value = psId;
                selectedPsId = psId;
                selectedPsName.textContent = psName;
                selectedPrice = psPrice;

                startTimeInput.value = '';
                endTimeInput.value = '';
                startTimeText.textContent = 'Pilih';
                endTimeText.textContent = 'Pilih';

                emptyDetailBox.classList.add('hidden');
                psDetailBox.classList.remove('hidden');

                detailPsName.textContent = psName;
                detailPsType.textContent = `${psType} • ${psCategory}`;
                detailPsSpecs.textContent = psSpecs || '-';
                detailPsServices.textContent = psServices || '-';

                filterGames(psCategory);
                calculateTotal();

                const formSection = document.getElementById('booking_form_section');

                if (formSection) {
                    window.scrollTo({
                        top: formSection.offsetTop - 100,
                        behavior: 'smooth'
                    });
                }
            });
        });

        if (openStartPicker) {
            openStartPicker.addEventListener('click', function () {
                openTimePicker('start');
            });
        }

        if (openEndPicker) {
            openEndPicker.addEventListener('click', function () {
                openTimePicker('end');
            });
        }

        if (closeTimePicker) {
            closeTimePicker.addEventListener('click', function () {
                timePickerModal.classList.add('hidden');
                timePickerModal.classList.remove('flex');
            });
        }
    
    // ACTIVE NAVBAR SAAT SCROLL
    const observedSections = document.querySelectorAll('#kategori, #playstation, #riwayat');

    const navLinks = document.querySelectorAll('.nav-link');

    function setActiveNav(sectionId) {
        navLinks.forEach(link => {
            link.classList.remove('bg-blue-600', 'text-white', 'shadow-lg', 'shadow-blue-700/30');
            link.classList.add('text-slate-300');

            if (link.dataset.section === sectionId) {
                link.classList.remove('text-slate-300');
                link.classList.add('bg-blue-600', 'text-white', 'shadow-lg', 'shadow-blue-700/30');
            }
        });
    }

    const sectionObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                setActiveNav(entry.target.id);
            }
        });
    }, {
        threshold: 0.45,
        rootMargin: '-140px 0px -45% 0px'
    });

    observedSections.forEach(section => {
        sectionObserver.observe(section);
    });

    navLinks.forEach(link => {
        link.addEventListener('click', function () {
            const sectionId = this.dataset.section;

            if (sectionId) {
                setActiveNav(sectionId);
            }
        });
    });

    const gameList = document.getElementById('game_list');
    const gameBlurOverlay = document.getElementById('game_blur_overlay');
    const toggleGamesBtn = document.getElementById('toggle_games_btn');

    let gamesExpanded = false;

    if (toggleGamesBtn) {
        toggleGamesBtn.addEventListener('click', function () {
            gamesExpanded = !gamesExpanded;

            if (gamesExpanded) {
                gameList.classList.remove('max-h-[430px]', 'overflow-hidden');
                gameList.classList.add('max-h-[900px]', 'overflow-y-auto');

                gameBlurOverlay.classList.remove('h-28', 'bg-gradient-to-t', 'from-slate-950', 'via-slate-950/90', 'to-transparent');
                gameBlurOverlay.classList.add('relative', 'h-auto', 'mt-4');

                toggleGamesBtn.textContent = 'Tampilkan Lebih Sedikit';
            } else {
                gameList.classList.add('max-h-[430px]', 'overflow-hidden');
                gameList.classList.remove('max-h-[900px]', 'overflow-y-auto');

                gameBlurOverlay.classList.add('h-28', 'bg-gradient-to-t', 'from-slate-950', 'via-slate-950/90', 'to-transparent');
                gameBlurOverlay.classList.remove('relative', 'h-auto', 'mt-4');

                toggleGamesBtn.textContent = 'Lihat Semua Game';
            }
        });
    }
    </script>
</body>
</html>