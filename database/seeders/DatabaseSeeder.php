<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Playstation;
use App\Models\Game;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // =========================
        // USER ADMIN DAN USER DEMO
        // =========================

        User::updateOrCreate(
            ['phone' => '08123'],
            [
                'name' => 'admin',
                'password' => Hash::make('123456'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['phone' => '08456'],
            [
                'name' => 'Deru',
                'password' => Hash::make('123456'),
                'role' => 'user',
            ]
        );

        // =========================
        // DATA PLAYSTATION
        // =========================

        Playstation::updateOrCreate(
            ['name' => 'PS3 Room 01'],
            [
                'type' => 'PS3',
                'room_category' => 'PS3',
                'price_per_hour' => 8000,
                'status' => 'available',
                'image' => 'https://placehold.co/700x420/020617/38bdf8?text=PS3+Room+01',
                'specs' => 'PlayStation 3, TV LED 32 inch, 2 controller, resolusi HD, sound system standar.',
                'services' => 'Free WiFi, kipas ruangan, game multiplayer, cocok untuk casual gaming dan nostalgia game PS3.',
            ]
        );

        Playstation::updateOrCreate(
            ['name' => 'PS3 Room 02'],
            [
                'type' => 'PS3',
                'room_category' => 'PS3',
                'price_per_hour' => 8000,
                'status' => 'available',
                'image' => 'https://placehold.co/700x420/0f172a/60a5fa?text=PS3+Room+02',
                'specs' => 'PlayStation 3, TV LED 32 inch, 2 controller, koleksi game klasik, ruangan standar.',
                'services' => 'Free WiFi, kipas ruangan, cocok untuk bermain PES, GTA, dan game fighting klasik.',
            ]
        );

        Playstation::updateOrCreate(
            ['name' => 'PS4 Room 01'],
            [
                'type' => 'PS4',
                'room_category' => 'PS4',
                'price_per_hour' => 10000,
                'status' => 'available',
                'image' => 'https://placehold.co/700x420/172554/93c5fd?text=PS4+Room+01',
                'specs' => 'PlayStation 4 Slim, TV LED 43 inch, 2 controller, resolusi Full HD, headset basic.',
                'services' => 'Free WiFi, ruangan nyaman, cocok untuk FIFA, Tekken, GTA V, dan game multiplayer.',
            ]
        );

        Playstation::updateOrCreate(
            ['name' => 'PS4 Room 02'],
            [
                'type' => 'PS4',
                'room_category' => 'PS4',
                'price_per_hour' => 10000,
                'status' => 'available',
                'image' => 'https://placehold.co/700x420/1e3a8a/bfdbfe?text=PS4+Room+02',
                'specs' => 'PlayStation 4 Pro, TV LED 43 inch, 2 controller, grafis lebih stabil, headset basic.',
                'services' => 'Free WiFi, ruangan nyaman, pilihan game populer, cocok untuk mabar bersama teman.',
            ]
        );

        Playstation::updateOrCreate(
            ['name' => 'PS4 Room 03'],
            [
                'type' => 'PS4',
                'room_category' => 'PS4',
                'price_per_hour' => 12000,
                'status' => 'available',
                'image' => 'https://placehold.co/700x420/1d4ed8/dbeafe?text=PS4+Room+03',
                'specs' => 'PlayStation 4 Pro, TV LED 50 inch, 2 controller, resolusi Full HD, speaker tambahan.',
                'services' => 'Free WiFi, ruangan lebih luas, cocok untuk game bola, racing, fighting, dan action.',
            ]
        );

        Playstation::updateOrCreate(
            ['name' => 'VIP Room 01'],
            [
                'type' => 'PS5',
                'room_category' => 'VIP',
                'price_per_hour' => 20000,
                'status' => 'available',
                'image' => 'https://placehold.co/700x420/0e7490/ecfeff?text=VIP+Room+01',
                'specs' => 'PlayStation 5, Smart TV 55 inch, 4 controller, sofa premium, sound system, resolusi 4K.',
                'services' => 'Ruangan AC, sofa nyaman, free WiFi, priority booking, cocok untuk mabar dan pengalaman premium.',
            ]
        );

        Playstation::updateOrCreate(
            ['name' => 'VIP Room 02'],
            [
                'type' => 'PS5',
                'room_category' => 'VIP',
                'price_per_hour' => 25000,
                'status' => 'available',
                'image' => 'https://placehold.co/700x420/164e63/a5f3fc?text=VIP+Room+02',
                'specs' => 'PlayStation 5 Digital Edition, Smart TV 55 inch, 4 controller, sofa premium, AC, sound system.',
                'services' => 'Ruangan private, AC, sofa premium, free WiFi, cocok untuk party kecil dan kompetisi game.',
            ]
        );

        // =========================
        // DATA GAME PS3
        // =========================

        Game::updateOrCreate(
            ['title' => 'PES 2018'],
            [
                'platform' => 'PS3',
                'cover_image' => 'https://placehold.co/300x420/1e3a8a/ffffff?text=PES+2018',
            ]
        );

        Game::updateOrCreate(
            ['title' => 'GTA San Andreas'],
            [
                'platform' => 'PS3',
                'cover_image' => 'https://placehold.co/300x420/14532d/ffffff?text=GTA+SA',
            ]
        );

        Game::updateOrCreate(
            ['title' => 'Naruto Ultimate Ninja Storm'],
            [
                'platform' => 'PS3',
                'cover_image' => 'https://placehold.co/300x420/7c2d12/ffffff?text=Naruto+Storm',
            ]
        );

        Game::updateOrCreate(
            ['title' => 'Need for Speed Most Wanted'],
            [
                'platform' => 'PS3',
                'cover_image' => 'https://placehold.co/300x420/111827/ffffff?text=NFS+Most+Wanted',
            ]
        );

        // =========================
        // DATA GAME PS4
        // =========================

        Game::updateOrCreate(
            ['title' => 'EA Sports FC 24'],
            [
                'platform' => 'PS4',
                'cover_image' => 'https://placehold.co/300x420/1e40af/ffffff?text=FC+24',
            ]
        );

        Game::updateOrCreate(
            ['title' => 'GTA V'],
            [
                'platform' => 'PS4',
                'cover_image' => 'https://placehold.co/300x420/166534/ffffff?text=GTA+V',
            ]
        );

        Game::updateOrCreate(
            ['title' => 'Tekken 7'],
            [
                'platform' => 'PS4',
                'cover_image' => 'https://placehold.co/300x420/7f1d1d/ffffff?text=Tekken+7',
            ]
        );

        Game::updateOrCreate(
            ['title' => 'Mortal Kombat 11'],
            [
                'platform' => 'PS4',
                'cover_image' => 'https://placehold.co/300x420/450a0a/ffffff?text=Mortal+Kombat+11',
            ]
        );

        Game::updateOrCreate(
            ['title' => 'Spider-Man'],
            [
                'platform' => 'PS4',
                'cover_image' => 'https://placehold.co/300x420/991b1b/ffffff?text=Spider-Man',
            ]
        );

        Game::updateOrCreate(
            ['title' => 'God of War'],
            [
                'platform' => 'PS4',
                'cover_image' => 'https://placehold.co/300x420/111827/ffffff?text=God+of+War',
            ]
        );

        // =========================
        // DATA GAME VIP
        // =========================

        Game::updateOrCreate(
            ['title' => 'Tekken 8'],
            [
                'platform' => 'VIP',
                'cover_image' => 'https://placehold.co/300x420/7f1d1d/ffffff?text=Tekken+8',
            ]
        );

        Game::updateOrCreate(
            ['title' => 'God of War Ragnarok'],
            [
                'platform' => 'VIP',
                'cover_image' => 'https://placehold.co/300x420/111827/ffffff?text=GOW+Ragnarok',
            ]
        );

        Game::updateOrCreate(
            ['title' => 'Spider-Man 2'],
            [
                'platform' => 'VIP',
                'cover_image' => 'https://placehold.co/300x420/991b1b/ffffff?text=Spider-Man+2',
            ]
        );

        Game::updateOrCreate(
            ['title' => 'Gran Turismo 7'],
            [
                'platform' => 'VIP',
                'cover_image' => 'https://placehold.co/300x420/1e3a8a/ffffff?text=Gran+Turismo+7',
            ]
        );

        Game::updateOrCreate(
            ['title' => 'Horizon Forbidden West'],
            [
                'platform' => 'VIP',
                'cover_image' => 'https://placehold.co/300x420/0f766e/ffffff?text=Horizon',
            ]
        );

        // =========================
        // GAME MULTI PLATFORM
        // =========================

        Game::updateOrCreate(
            ['title' => 'FIFA 23'],
            [
                'platform' => 'PS4 / VIP',
                'cover_image' => 'https://placehold.co/300x420/1d4ed8/ffffff?text=FIFA+23',
            ]
        );

        Game::updateOrCreate(
            ['title' => 'NBA 2K24'],
            [
                'platform' => 'PS4 / VIP',
                'cover_image' => 'https://placehold.co/300x420/ea580c/ffffff?text=NBA+2K24',
            ]
        );

        Game::updateOrCreate(
            ['title' => 'Crash Team Racing'],
            [
                'platform' => 'PS4 / VIP',
                'cover_image' => 'https://placehold.co/300x420/facc15/000000?text=CTR',
            ]
        );
    }
}