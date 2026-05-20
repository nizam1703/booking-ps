@extends('layouts.app')

@section('title', 'Login - PS Zone')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center">
    <div class="w-full max-w-md bg-slate-950/70 border border-blue-500/25 rounded-3xl p-8 shadow-xl shadow-blue-900/20">
        <p class="text-cyan-400 font-semibold tracking-widest uppercase text-sm">
            Welcome Back
        </p>

        <h2 class="text-4xl font-extrabold mt-2 mb-2">
            Login
        </h2>

        <p class="text-slate-400 mb-6">
            Masuk menggunakan nomor HP untuk melakukan booking.
        </p>

        <form method="POST" action="/login" class="space-y-5">
            @csrf

            <div>
                <label class="block mb-2 text-sm font-semibold text-slate-300">
                    Nomor HP
                </label>

                <input type="text" name="phone" placeholder="08xxxxxxxxxx"
                       class="w-full bg-slate-950 border border-blue-500/40 rounded-xl p-3 text-white focus:outline-none focus:ring-2 focus:ring-cyan-500"
                       required>
            </div>

            <div>
                <label class="block mb-2 text-sm font-semibold text-slate-300">
                    Password
                </label>

                <input type="password" name="password"
                       class="w-full bg-slate-950 border border-blue-500/40 rounded-xl p-3 text-white focus:outline-none focus:ring-2 focus:ring-cyan-500"
                       required>
            </div>

            <button class="w-full bg-blue-600 hover:bg-cyan-500 transition font-extrabold py-3 rounded-2xl shadow-lg shadow-blue-700/40">
                Login
            </button>
        </form>

        <p class="text-center text-sm text-slate-400 mt-6">
            Belum punya akun?
            <a href="/register" class="text-cyan-400 hover:underline">
                Register
            </a>
        </p>
    </div>
</div>
@endsection