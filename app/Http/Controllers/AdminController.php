<?php

namespace App\Http\Controllers;
use App\Models\Booking;
use Carbon\Carbon;
use App\Models\Playstation;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses hanya untuk admin');
        }
        
        $this->updateExpiredBookings();
        $totalBookings = Booking::count();
        $totalUsers = User::where('role', 'user')->count();
        $totalPlaystations = Playstation::count();
        $weeklyRevenue = Booking::whereIn('status', ['confirmed', 'done'])
            ->whereBetween('booking_date', [
                now('Asia/Jakarta')->startOfWeek()->toDateString(),
                now('Asia/Jakarta')->endOfWeek()->toDateString()
            ])
            ->sum('total_price');

        $latestBookings = Booking::with(['user', 'playstation', 'payment'])
            ->whereHas('payment')
            ->latest()
            ->get();
        
        $pendingBookings = Booking::where('status', 'pending')->count();

        $unpaidPayments = \App\Models\Payment::where('payment_status', 'unpaid')->count();

        $maintenancePlaystations = Playstation::where('status', 'maintenance')->count();

        $doneToday = Booking::where('status', 'done')
            ->whereDate('updated_at', today())
            ->count();

        return view('admin.dashboard', compact(
            'totalBookings',
            'totalUsers',
            'totalPlaystations',
            'weeklyRevenue',
            'latestBookings',
            'pendingBookings',
            'unpaidPayments',
            'maintenancePlaystations',
            'doneToday'
        ));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses hanya untuk admin');
        }

        $request->validate([
            'status' => 'required|in:pending,confirmed,canceled,done',
        ]);

        $booking->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Status booking berhasil diperbarui!');
    }

    public function bookings()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses hanya untuk admin');
        }

        $this->updateExpiredBookings();

        $bookings = Booking::with(['user', 'playstation', 'payment'])
            ->whereHas('payment')
            ->latest()
            ->get();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function deleteBooking(Booking $booking)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses hanya untuk admin');
        }

        $booking->delete();

        return back()->with('success', 'Booking berhasil dihapus!');
    }

    public function updatePaymentStatus(Request $request, Payment $payment)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses hanya untuk admin');
        }

        $request->validate([
            'payment_status' => 'required|in:paid,unpaid',
        ]);

        $payment->update([
            'payment_status' => $request->payment_status,
            'payment_date' => $request->payment_status == 'paid' ? now() : null,
        ]);

        if ($request->payment_status == 'paid') {
            $payment->booking->update([
                'status' => 'confirmed',
            ]);
        }

        if ($request->payment_status == 'unpaid') {
            $payment->booking->update([
                'status' => 'pending',
            ]);
        }

        return back()->with('success', 'Status pembayaran berhasil diperbarui!');
    }

    private function updateExpiredBookings()
    {
        $now = Carbon::now('Asia/Jakarta');

        Booking::whereIn('status', ['pending', 'confirmed'])
            ->where(function ($query) use ($now) {
                $query->where('booking_date', '<', $now->toDateString())
                    ->orWhere(function ($q) use ($now) {
                        $q->where('booking_date', $now->toDateString())
                        ->where('end_time', '<=', $now->format('H:i:s'));
                    });
            })
            ->update([
                'status' => 'done',
            ]);
    }

    public function revenue()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses hanya untuk admin');
        }

        $today = now('Asia/Jakarta');

        $todayRevenue = Booking::whereIn('status', ['confirmed', 'done'])
            ->whereDate('booking_date', $today->toDateString())
            ->sum('total_price');

        $weeklyRevenue = Booking::whereIn('status', ['confirmed', 'done'])
            ->whereBetween('booking_date', [
                $today->copy()->startOfWeek()->toDateString(),
                $today->copy()->endOfWeek()->toDateString()
            ])
            ->sum('total_price');

        $monthlyRevenue = Booking::whereIn('status', ['confirmed', 'done'])
            ->whereYear('booking_date', $today->year)
            ->whereMonth('booking_date', $today->month)
            ->sum('total_price');

        $totalRevenue = Booking::whereIn('status', ['confirmed', 'done'])
            ->sum('total_price');

        $monthlyReports = Booking::selectRaw('YEAR(booking_date) as year, MONTH(booking_date) as month, SUM(total_price) as total')
            ->whereIn('status', ['confirmed', 'done'])
            ->groupBy('year', 'month')
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->get();

        $revenueBookings = Booking::with(['user', 'playstation', 'payment'])
            ->whereIn('status', ['confirmed', 'done'])
            ->latest()
            ->get();

        return view('admin.revenue.index', compact(
            'todayRevenue',
            'weeklyRevenue',
            'monthlyRevenue',
            'totalRevenue',
            'monthlyReports',
            'revenueBookings'
        ));
    }
}