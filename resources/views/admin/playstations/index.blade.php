@extends('layouts.app')

@section('title', 'Kelola PlayStation - PS Zone')

@section('content')
<section class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <p class="text-cyan-400 font-semibold tracking-widest uppercase text-sm">
            Admin Panel
        </p>

        <h2 class="text-4xl font-extrabold mt-2">
            Kelola PlayStation
        </h2>

        <p class="text-slate-400 mt-2">
            Tambah, edit, hapus, dan atur data unit PlayStation.
        </p>
    </div>

    <a href="/admin/playstations/create"
       class="bg-blue-600 hover:bg-cyan-500 transition font-extrabold px-5 py-3 rounded-2xl shadow-lg shadow-blue-700/40">
        + Tambah PS
    </a>
</section>

<div class="bg-slate-950/70 border border-blue-500/25 rounded-3xl p-6 shadow-xl shadow-blue-900/20">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-blue-900/60 text-blue-100">
                    <th class="p-3 text-left rounded-l-xl">Gambar</th>
                    <th class="p-3 text-left">Nama</th>
                    <th class="p-3 text-left">Kategori</th>
                    <th class="p-3 text-left">Harga</th>
                    <th class="p-3 text-left">Status</th>
                    <th class="p-3 text-left rounded-r-xl">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($playstations as $ps)
                    <tr class="border-b border-slate-700 hover:bg-slate-800/70 transition">
                        <td class="p-3">
                        <img src="{{ $ps->image ? (str_starts_with($ps->image, 'http') ? $ps->image : asset('storage/' . $ps->image)) : 'https://placehold.co/120x80/020617/38bdf8?text=PS' }}"
                            class="w-24 h-16 object-cover rounded-xl border border-blue-500/30"
                            alt="{{ $ps->name }}">                               
                        </td>

                        <td class="p-3">
                            <p class="font-bold">{{ $ps->name }}</p>
                            <p class="text-xs text-cyan-400">{{ $ps->type }}</p>
                        </td>

                        <td class="p-3">
                            {{ $ps->room_category }}
                        </td>

                        <td class="p-3 text-cyan-300 font-bold">
                            Rp{{ number_format($ps->price_per_hour, 0, ',', '.') }}
                        </td>

                        <td class="p-3">
                            @if($ps->status == 'available')
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-green-500/20 text-green-300 border border-green-400/40">
                                    Available
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-red-500/20 text-red-300 border border-red-400/40">
                                    Maintenance
                                </span>
                            @endif
                        </td>

                        <td class="p-3">
                            <div class="flex gap-2">
                                <a href="/admin/playstations/{{ $ps->id }}/edit"
                                   class="bg-yellow-500 hover:bg-yellow-400 text-slate-950 px-3 py-2 rounded-xl text-xs font-bold">
                                    Edit
                                </a>

                                <form method="POST" action="/admin/playstations/{{ $ps->id }}"
                                      onsubmit="return confirm('Yakin ingin menghapus PS ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="bg-red-600 hover:bg-red-500 px-3 py-2 rounded-xl text-xs font-bold">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-6 text-center text-slate-400">
                            Belum ada data PlayStation.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection