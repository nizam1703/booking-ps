@extends('layouts.app')

@section('title', 'Kelola Game - PS Zone')

@section('content')
<section class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <p class="text-cyan-400 font-semibold tracking-widest uppercase text-sm">
            Admin Panel
        </p>

        <h2 class="text-4xl font-extrabold mt-2">
            Kelola Game
        </h2>

        <p class="text-slate-400 mt-2">
            Tambah, edit, hapus, dan atur cover game yang tersedia.
        </p>
    </div>

    <a href="/admin/games/create"
       class="bg-blue-600 hover:bg-cyan-500 transition font-extrabold px-5 py-3 rounded-2xl shadow-lg shadow-blue-700/40">
        + Tambah Game
    </a>
</section>

<div class="bg-slate-950/70 border border-blue-500/25 rounded-3xl p-6 shadow-xl shadow-blue-900/20">
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-5">
        @forelse($games as $game)
            <div class="bg-slate-900/80 border border-blue-500/20 rounded-2xl overflow-hidden hover:border-cyan-400 transition">
                <img src="{{ $game->cover_image ? (str_starts_with($game->cover_image, 'http') ? $game->cover_image : asset('storage/' . $game->cover_image)) : 'https://placehold.co/300x420/020617/38bdf8?text=Game' }}"
                     class="w-full h-56 object-cover"
                     alt="{{ $game->title }}">

                <div class="p-4">
                    <h3 class="font-extrabold text-white leading-tight">
                        {{ $game->title }}
                    </h3>

                    <p class="text-xs text-cyan-400 mt-1">
                        {{ $game->platform }}
                    </p>

                    <div class="flex gap-2 mt-4">
                        <a href="/admin/games/{{ $game->id }}/edit"
                           class="flex-1 text-center bg-yellow-500 hover:bg-yellow-400 text-slate-950 px-3 py-2 rounded-xl text-xs font-bold">
                            Edit
                        </a>

                        <form method="POST"
                              action="/admin/games/{{ $game->id }}"
                              class="flex-1"
                              onsubmit="return confirm('Yakin ingin menghapus game ini?')">
                            @csrf
                            @method('DELETE')

                            <button class="w-full bg-red-600 hover:bg-red-500 px-3 py-2 rounded-xl text-xs font-bold">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center text-slate-400 py-10">
                Belum ada data game.
            </div>
        @endforelse
    </div>
</div>
@endsection