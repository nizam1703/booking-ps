<div>
    <label class="block mb-2 text-sm font-semibold text-slate-300">
        Judul Game
    </label>

    <input type="text" name="title"
           value="{{ old('title', $game->title ?? '') }}"
           placeholder="Contoh: GTA V"
           class="w-full bg-slate-950 border border-blue-500/40 rounded-xl p-3 text-white focus:outline-none focus:ring-2 focus:ring-cyan-500"
           required>
</div>

<div>
    <label class="block mb-2 text-sm font-semibold text-slate-300">
        Platform / Kategori
    </label>

    <select name="platform"
            class="w-full bg-slate-950 border border-blue-500/40 rounded-xl p-3 text-white focus:outline-none focus:ring-2 focus:ring-cyan-500"
            required>
        <option value="PS3" {{ old('platform', $game->platform ?? '') == 'PS3' ? 'selected' : '' }}>PS3</option>
        <option value="PS4" {{ old('platform', $game->platform ?? '') == 'PS4' ? 'selected' : '' }}>PS4</option>
        <option value="VIP" {{ old('platform', $game->platform ?? '') == 'VIP' ? 'selected' : '' }}>VIP</option>
        <option value="PS4 / VIP" {{ old('platform', $game->platform ?? '') == 'PS4 / VIP' ? 'selected' : '' }}>PS4 / VIP</option>
        <option value="PS3 / PS4" {{ old('platform', $game->platform ?? '') == 'PS3 / PS4' ? 'selected' : '' }}>PS3 / PS4</option>
        <option value="PS3 / PS4 / VIP" {{ old('platform', $game->platform ?? '') == 'PS3 / PS4 / VIP' ? 'selected' : '' }}>PS3 / PS4 / VIP</option>
    </select>
</div>

<div>
    <label class="block mb-2 text-sm font-semibold text-slate-300">
        Upload Cover Game
    </label>

    <input type="file" name="cover_image" accept="image/*"
           class="w-full bg-slate-950 border border-blue-500/40 rounded-xl p-3 text-white focus:outline-none focus:ring-2 focus:ring-cyan-500">

    @if(isset($game) && $game && $game->cover_image)
        <div class="mt-4">
            <p class="text-sm text-slate-400 mb-2">
                Cover saat ini:
            </p>

            <img src="{{ str_starts_with($game->cover_image, 'http') ? $game->cover_image : asset('storage/' . $game->cover_image) }}"
                 class="w-40 h-56 object-cover rounded-xl border border-blue-500/30"
                 alt="{{ $game->title }}">
        </div>
    @endif
</div>