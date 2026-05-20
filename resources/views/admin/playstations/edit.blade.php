@extends('layouts.app')

@section('title', 'Edit PlayStation - PS Zone')

@section('content')
<div class="max-w-3xl mx-auto">
    <section class="mb-8">
        <p class="text-cyan-400 font-semibold tracking-widest uppercase text-sm">
            Admin Panel
        </p>

        <h2 class="text-4xl font-extrabold mt-2">
            Edit PlayStation
        </h2>

        <p class="text-slate-400 mt-2">
            Perbarui data unit PlayStation.
        </p>
    </section>

    <div class="bg-slate-950/70 border border-blue-500/25 rounded-3xl p-6 shadow-xl shadow-blue-900/20">
        <form method="POST" action="/admin/playstations/{{ $playstation->id }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            @include('admin.playstations.form', ['playstation' => $playstation])

            <div class="flex gap-3">
                <button class="bg-blue-600 hover:bg-cyan-500 transition font-extrabold px-5 py-3 rounded-2xl shadow-lg shadow-blue-700/40">
                    Update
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