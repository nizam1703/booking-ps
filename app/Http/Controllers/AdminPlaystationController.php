<?php

namespace App\Http\Controllers;

use App\Models\Playstation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPlaystationController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses hanya untuk admin');
        }

        $playstations = Playstation::latest()->get();

        return view('admin.playstations.index', compact('playstations'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses hanya untuk admin');
        }

        return view('admin.playstations.create');
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses hanya untuk admin');
        }

        $request->validate([
            'name' => 'required',
            'type' => 'required|in:PS3,PS4,PS5',
            'room_category' => 'required|in:PS3,PS4,VIP',
            'price_per_hour' => 'required|numeric|min:0',
            'status' => 'required|in:available,maintenance',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'specs' => 'nullable',
            'services' => 'nullable',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('playstations', 'public');
        }

        Playstation::create([
            'name' => $request->name,
            'type' => $request->type,
            'room_category' => $request->room_category,
            'price_per_hour' => $request->price_per_hour,
            'status' => $request->status,
            'image' => $imagePath,
            'specs' => $request->specs,
            'services' => $request->services,
        ]);

        return redirect('/admin/playstations')->with('success', 'Data PlayStation berhasil ditambahkan!');
    }

    public function edit(Playstation $playstation)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses hanya untuk admin');
        }

        return view('admin.playstations.edit', compact('playstation'));
    }

    public function update(Request $request, Playstation $playstation)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses hanya untuk admin');
        }

        $request->validate([
            'name' => 'required',
            'type' => 'required|in:PS3,PS4,PS5',
            'room_category' => 'required|in:PS3,PS4,VIP',
            'price_per_hour' => 'required|numeric|min:0',
            'status' => 'required|in:available,maintenance',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'specs' => 'nullable',
            'services' => 'nullable',
        ]);

        $imagePath = $playstation->image;

        if ($request->hasFile('image')) {
            if ($playstation->image && !str_starts_with($playstation->image, 'http')) {
                Storage::disk('public')->delete($playstation->image);
            }

            $imagePath = $request->file('image')->store('playstations', 'public');
        }

        $playstation->update([
            'name' => $request->name,
            'type' => $request->type,
            'room_category' => $request->room_category,
            'price_per_hour' => $request->price_per_hour,
            'status' => $request->status,
            'image' => $imagePath,
            'specs' => $request->specs,
            'services' => $request->services,
        ]);

        return redirect('/admin/playstations')->with('success', 'Data PlayStation berhasil diperbarui!');
    }

    public function destroy(Playstation $playstation)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses hanya untuk admin');
        }

        if ($playstation->image && !str_starts_with($playstation->image, 'http')) {
            Storage::disk('public')->delete($playstation->image);
        }

        $playstation->delete();

        return redirect('/admin/playstations')->with('success', 'Data PlayStation berhasil dihapus!');
    }
}