@extends('layouts.app')

@section('title', 'Tambah PlayStation - PS Zone')

@section('content')
<div class="max-w-3xl mx-auto">
    <section class="mb-8">
        <p class="text-cyan-400 font-semibold tracking-widest uppercase text-sm">
            Admin Panel
        </p>

        <h2 class="text-4xl font-extrabold mt-2">
            Tambah PlayStation
        </h2>

        <p class="text-slate-400 mt-2">
            Tambahkan unit PS baru beserta gambar, spesifikasi, dan layanan.
        </p>
    </section>

    <div class="bg-slate-950/70 border border-blue-500/25 rounded-3xl p-6 shadow-xl shadow-blue-900/20">
        <form method="POST" action="/admin/playstations" enctype="multipart/form-data" class="space-y-5">
            @csrf

            @include('admin.playstations.form', ['playstation' => null])

            <div class="flex gap-3">
                <button class="bg-blue-600 hover:bg-cyan-500 transition font-extrabold px-5 py-3 rounded-2xl shadow-lg shadow-blue-700/40">
                    Simpan
                </button>

                <a href="/admin/playstations"
                   class="bg-slate-800 hover:bg-slate-700 border border-blue-500/30 transition px-5 py-3 rounded-2xl font-bold">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection