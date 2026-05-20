<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'PS Zone')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#030712] text-white overflow-x-hidden">
    <!-- Background -->
    <div class="fixed inset-0 -z-10">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-950 via-blue-950 to-slate-950"></div>
        <div class="absolute top-0 left-0 w-[600px] h-[600px] bg-cyan-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-[700px] h-[700px] bg-blue-600/10 rounded-full blur-3xl"></div>
        <div class="absolute inset-0 bg-[linear-gradient(rgba(59,130,246,0.08)_1px,transparent_1px),linear-gradient(90deg,rgba(59,130,246,0.08)_1px,transparent_1px)] bg-[size:60px_60px]"></div>
    </div>

    <div class="max-w-7xl mx-auto px-5 py-6">

        <!-- Navbar -->
        <nav class="sticky top-4 z-50 mb-10">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 bg-slate-950/85 backdrop-blur-xl border border-cyan-500/20 rounded-3xl px-5 py-4 shadow-2xl shadow-blue-900/30">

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
                <div class="flex flex-wrap items-center gap-2">
                    @auth
                        @if(auth()->user()->role == 'admin')
                            <a href="/admin/dashboard"
                            class="px-4 py-2 rounded-xl text-sm font-bold transition
                            {{ request()->is('admin/dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-700/30' : 'text-slate-300 hover:text-white hover:bg-blue-600/30' }}">
                                Dashboard
                            </a>

                            <a href="/admin/bookings"
                            class="px-4 py-2 rounded-xl text-sm font-bold transition
                            {{ request()->is('admin/bookings*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-700/30' : 'text-slate-300 hover:text-white hover:bg-blue-600/30' }}">
                                Booking
                            </a>

                            <a href="/admin/revenue"
                            class="px-4 py-2 rounded-xl text-sm font-bold transition
                            {{ request()->is('admin/revenue*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-700/30' : 'text-slate-300 hover:text-white hover:bg-blue-600/30' }}">
                                Pendapatan
                            </a>

                            <a href="/admin/playstations"
                            class="px-4 py-2 rounded-xl text-sm font-bold transition
                            {{ request()->is('admin/playstations*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-700/30' : 'text-slate-300 hover:text-white hover:bg-blue-600/30' }}">
                                PlayStation
                            </a>

                            <a href="/admin/games"
                            class="px-4 py-2 rounded-xl text-sm font-bold transition
                            {{ request()->is('admin/games*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-700/30' : 'text-slate-300 hover:text-white hover:bg-blue-600/30' }}">
                                Games
                            </a>

                            <a href="/booking"
                            class="px-4 py-2 rounded-xl text-sm font-bold text-slate-300 hover:text-white hover:bg-cyan-600/30 transition">
                                Halaman User
                            </a>
                        @else
                            <a href="/booking"
                            class="px-4 py-2 rounded-xl text-sm font-bold transition
                            {{ request()->is('booking') ? 'bg-blue-600 text-white shadow-lg shadow-blue-700/30' : 'text-slate-300 hover:text-white hover:bg-blue-600/30' }}">
                                Booking
                            </a>
                        @endif

                        <!-- User Info -->
                        <div class="flex items-center gap-2 bg-slate-900/80 border border-blue-500/30 rounded-2xl px-3 py-2">
                            <div class="w-9 h-9 rounded-xl bg-blue-500/20 flex items-center justify-center">
                                👤
                            </div>

                            <div>
                                <p class="text-xs text-slate-400">
                                    {{ auth()->user()->role == 'admin' ? 'Admin' : 'User' }}
                                </p>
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
                    @else
                        <a href="/login"
                        class="bg-blue-600 hover:bg-cyan-500 px-4 py-2 rounded-xl text-sm font-bold transition">
                            Login
                        </a>

                        <a href="/register"
                        class="bg-slate-800 hover:bg-slate-700 border border-blue-500/30 px-4 py-2 rounded-xl text-sm font-bold transition">
                            Register
                        </a>
                    @endauth
                </div>
            </div>
        </nav>

        <!-- Alert -->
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

        @if($errors->any())
            <div class="bg-red-500/20 border border-red-400 text-red-300 p-4 rounded-xl mb-6">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>