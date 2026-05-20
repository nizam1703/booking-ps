<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminGameController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses hanya untuk admin');
        }

        $games = Game::latest()->get();

        return view('admin.games.index', compact('games'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses hanya untuk admin');
        }

        return view('admin.games.create');
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses hanya untuk admin');
        }

        $request->validate([
            'title' => 'required',
            'platform' => 'required',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $coverPath = null;

        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('games', 'public');
        }

        Game::create([
            'title' => $request->title,
            'platform' => $request->platform,
            'cover_image' => $coverPath,
        ]);

        return redirect('/admin/games')->with('success', 'Data game berhasil ditambahkan!');
    }

    public function edit(Game $game)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses hanya untuk admin');
        }

        return view('admin.games.edit', compact('game'));
    }

    public function update(Request $request, Game $game)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses hanya untuk admin');
        }

        $request->validate([
            'title' => 'required',
            'platform' => 'required',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $coverPath = $game->cover_image;

        if ($request->hasFile('cover_image')) {
            if ($game->cover_image && !str_starts_with($game->cover_image, 'http')) {
                Storage::disk('public')->delete($game->cover_image);
            }

            $coverPath = $request->file('cover_image')->store('games', 'public');
        }

        $game->update([
            'title' => $request->title,
            'platform' => $request->platform,
            'cover_image' => $coverPath,
        ]);

        return redirect('/admin/games')->with('success', 'Data game berhasil diperbarui!');
    }

    public function destroy(Game $game)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses hanya untuk admin');
        }

        if ($game->cover_image && !str_starts_with($game->cover_image, 'http')) {
            Storage::disk('public')->delete($game->cover_image);
        }

        $game->delete();

        return redirect('/admin/games')->with('success', 'Data game berhasil dihapus!');
    }
}