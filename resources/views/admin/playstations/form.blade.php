<div>
    <label class="block mb-2 text-sm font-semibold text-slate-300">
        Nama PS
    </label>

    <input type="text" name="name"
           value="{{ old('name', $playstation->name ?? '') }}"
           placeholder="Contoh: PS4 Room 01"
           class="w-full bg-slate-950 border border-blue-500/40 rounded-xl p-3 text-white focus:outline-none focus:ring-2 focus:ring-cyan-500"
           required>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block mb-2 text-sm font-semibold text-slate-300">
            Tipe
        </label>

        <select name="type"
                class="w-full bg-slate-950 border border-blue-500/40 rounded-xl p-3 text-white focus:outline-none focus:ring-2 focus:ring-cyan-500"
                required>
            <option value="PS3" {{ old('type', $playstation->type ?? '') == 'PS3' ? 'selected' : '' }}>PS3</option>
            <option value="PS4" {{ old('type', $playstation->type ?? '') == 'PS4' ? 'selected' : '' }}>PS4</option>
            <option value="PS5" {{ old('type', $playstation->type ?? '') == 'PS5' ? 'selected' : '' }}>PS5</option>
        </select>
    </div>

    <div>
        <label class="block mb-2 text-sm font-semibold text-slate-300">
            Kategori Ruangan
        </label>

        <select name="room_category"
                class="w-full bg-slate-950 border border-blue-500/40 rounded-xl p-3 text-white focus:outline-none focus:ring-2 focus:ring-cyan-500"
                required>
            <option value="PS3" {{ old('room_category', $playstation->room_category ?? '') == 'PS3' ? 'selected' : '' }}>PS3</option>
            <option value="PS4" {{ old('room_category', $playstation->room_category ?? '') == 'PS4' ? 'selected' : '' }}>PS4</option>
            <option value="VIP" {{ old('room_category', $playstation->room_category ?? '') == 'VIP' ? 'selected' : '' }}>VIP</option>
        </select>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block mb-2 text-sm font-semibold text-slate-300">
            Harga per Jam
        </label>

        <input type="number" name="price_per_hour"
               value="{{ old('price_per_hour', $playstation->price_per_hour ?? '') }}"
               placeholder="10000"
               class="w-full bg-slate-950 border border-blue-500/40 rounded-xl p-3 text-white focus:outline-none focus:ring-2 focus:ring-cyan-500"
               required>
    </div>

    <div>
        <label class="block mb-2 text-sm font-semibold text-slate-300">
            Status
        </label>

        <select name="status"
                class="w-full bg-slate-950 border border-blue-500/40 rounded-xl p-3 text-white focus:outline-none focus:ring-2 focus:ring-cyan-500"
                required>
            <option value="available" {{ old('status', $playstation->status ?? '') == 'available' ? 'selected' : '' }}>Available</option>
            <option value="maintenance" {{ old('status', $playstation->status ?? '') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
        </select>
    </div>
</div>

<div>
    <label class="block mb-2 text-sm font-semibold text-slate-300">
        URL Gambar
    </label>

    <div>
    <label class="block mb-2 text-sm font-semibold text-slate-300">
        Upload Gambar
    </label>

    <input type="file" name="image" accept="image/*"
           class="w-full bg-slate-950 border border-blue-500/40 rounded-xl p-3 text-white focus:outline-none focus:ring-2 focus:ring-cyan-500">

    @if(isset($playstation) && $playstation && $playstation->image)
        <div class="mt-4">
            <p class="text-sm text-slate-400 mb-2">Gambar saat ini:</p>

            <img src="{{ str_starts_with($playstation->image, 'http') ? $playstation->image : asset('storage/' . $playstation->image) }}"
                 class="w-48 h-32 object-cover rounded-xl border border-blue-500/30"
                 alt="{{ $playstation->name }}">
        </div>
    @endif
</div>
</div>

<div>
    <label class="block mb-2 text-sm font-semibold text-slate-300">
        Spesifikasi
    </label>

    <textarea name="specs" rows="4"
              class="w-full bg-slate-950 border border-blue-500/40 rounded-xl p-3 text-white focus:outline-none focus:ring-2 focus:ring-cyan-500"
              placeholder="Contoh: PS4 Pro, TV LED 43 inch, 2 controller...">{{ old('specs', $playstation->specs ?? '') }}</textarea>
</div>

<div>
    <label class="block mb-2 text-sm font-semibold text-slate-300">
        Layanan
    </label>

    <textarea name="services" rows="4"
              class="w-full bg-slate-950 border border-blue-500/40 rounded-xl p-3 text-white focus:outline-none focus:ring-2 focus:ring-cyan-500"
              placeholder="Contoh: Free WiFi, ruangan nyaman, AC...">{{ old('services', $playstation->services ?? '') }}</textarea>
</div>