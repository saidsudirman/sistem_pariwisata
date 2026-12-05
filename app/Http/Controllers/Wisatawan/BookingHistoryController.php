<?php

namespace App\Http\Controllers\Wisatawan;

use App\Http\Controllers\Controller;
use App\Models\PackageBooking;
use Illuminate\Support\Facades\Auth;

class BookingHistoryController extends Controller
{
    public function index()
    {
        $bookings = PackageBooking::with('package')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('wisatawan.bookings.index', compact('bookings'));
    }

    public function show(int $id)
    {
        $booking = PackageBooking::with([
            'package.destinations',
            'package.itineraries'
        ])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('wisatawan.bookings.show', compact('booking'));
    }

    public function cancel(int $id)
    {
        $booking = PackageBooking::where('user_id', Auth::id())
            ->findOrFail($id);

        if ($booking->status !== 'menunggu') {
            return back()->with(
                'error',
                'Pemesanan ini tidak dapat dibatalkan karena statusnya bukan menunggu.'
            );
        }

        $booking->update([
            'status' => 'dibatalkan'
        ]);

        return redirect()
            ->route('wisatawan.bookings.index')
            ->with('success', 'Pemesanan berhasil dibatalkan.');
    }
}
