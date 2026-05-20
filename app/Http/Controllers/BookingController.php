<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Playstation;
use App\Models\Payment;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'playstation_id' => 'required',
            'booking_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ]);

        $exists = Booking::where('playstation_id', $request->playstation_id)
            ->where('booking_date', $request->booking_date)
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                      ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                      ->orWhere(function ($q) use ($request) {
                          $q->where('start_time', '<=', $request->start_time)
                            ->where('end_time', '>=', $request->end_time);
                      });
            })
            ->exists();

        if ($exists) {
             if ($request->expectsJson()) {
                return response()->json([
            'message' => 'Jadwal sudah dibooking!'
        ], 400);
    }

    return back()->with('error', 'Jadwal sudah dibooking!');
}

        $ps = Playstation::findOrFail($request->playstation_id);
        if ($ps->status == 'maintenance') {
            return back()->with('error', 'PlayStation sedang maintenance dan tidak bisa dibooking!');
        }
        $start = Carbon::parse($request->start_time);
        $end = Carbon::parse($request->end_time);

        $hours = $start->diffInHours($end);
        $total = $hours * $ps->price_per_hour;

        $booking = Booking::create([
            'user_id' => auth()->id(),
            'playstation_id' => $request->playstation_id,
            'booking_date' => $request->booking_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'total_price' => $total,
            'status' => 'pending',
        ]);

        Payment::create([
            'booking_id' => $booking->id,
            'payment_method' => $request->payment_method,
            'amount' => $total,
            'payment_status' => 'unpaid',
            'payment_date' => null,
        ]);

    if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Booking berhasil!'
            ]);
        }

        return back()->with('success', 'Booking berhasil!');
    }
}