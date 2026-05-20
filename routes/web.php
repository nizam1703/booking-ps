<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminPlaystationController;
use App\Models\Playstation;
use App\Models\Game;
use App\Models\Booking;
use App\Http\Controllers\AdminGameController;

Route::post('/booking', [BookingController::class, 'store'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/booking', function () {
    $playstations = Playstation::where('status', 'available')->get();
    $categories = $playstations->groupBy('room_category');

    $games = Game::latest()->get();

    \App\Models\Booking::whereIn('status', ['pending', 'confirmed'])
    ->get()
    ->each(function ($booking) {
        $endDateTime = \Carbon\Carbon::parse($booking->booking_date . ' ' . $booking->end_time);

        if ($endDateTime->lessThanOrEqualTo(now())) {
            $booking->update([
                'status' => 'done',
            ]);
        }
    });

    $bookings = Booking::with(['playstation', 'payment'])
        ->where('user_id', auth()->id())
        ->whereHas('payment')
        ->latest()
        ->get();

    $allBookedTimes = Booking::whereIn('status', ['pending', 'confirmed'])
        ->get(['playstation_id', 'booking_date', 'start_time', 'end_time']);

    return view('booking', compact(
        'playstations',
        'categories',
        'games',
        'bookings',
        'allBookedTimes'
    ));
})->middleware('auth');

Route::post('/booking', [BookingController::class, 'store'])->middleware('auth');

Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
    ->middleware('auth');

Route::patch('/admin/payments/{payment}/status', [AdminController::class, 'updatePaymentStatus'])
    ->middleware('auth');

Route::get('/admin/playstations', [AdminPlaystationController::class, 'index'])->middleware('auth');
Route::get('/admin/playstations/create', [AdminPlaystationController::class, 'create'])->middleware('auth');
Route::post('/admin/playstations', [AdminPlaystationController::class, 'store'])->middleware('auth');
Route::get('/admin/playstations/{playstation}/edit', [AdminPlaystationController::class, 'edit'])->middleware('auth');
Route::put('/admin/playstations/{playstation}', [AdminPlaystationController::class, 'update'])->middleware('auth');
Route::delete('/admin/playstations/{playstation}', [AdminPlaystationController::class, 'destroy'])->middleware('auth');

Route::get('/admin/bookings', [AdminController::class, 'bookings'])
    ->middleware('auth');

Route::delete('/admin/bookings/{booking}', [AdminController::class, 'deleteBooking'])
    ->middleware('auth');

Route::patch('/admin/payments/{payment}/status', [AdminController::class, 'updatePaymentStatus'])
    ->middleware('auth');

Route::get('/admin/games', [AdminGameController::class, 'index'])->middleware('auth');
Route::get('/admin/games/create', [AdminGameController::class, 'create'])->middleware('auth');
Route::post('/admin/games', [AdminGameController::class, 'store'])->middleware('auth');
Route::get('/admin/games/{game}/edit', [AdminGameController::class, 'edit'])->middleware('auth');
Route::put('/admin/games/{game}', [AdminGameController::class, 'update'])->middleware('auth');
Route::delete('/admin/games/{game}', [AdminGameController::class, 'destroy'])->middleware('auth');

Route::get('/admin/revenue', [AdminController::class, 'revenue'])
    ->middleware('auth');