<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\PackageBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function create($slug)
    {
        $package = Package::where('slug', $slug)
            ->where('status', 'aktif')
            ->firstOrFail();

        return view('wisatawan.bookings.create', compact('package'));
    }

    public function store(Request $request, $slug)
    {
        $package = Package::where('slug', $slug)
            ->where('status', 'aktif')
            ->firstOrFail();

        $validated = $request->validate([
            'participants' => 'required|integer|min:1',
            'departure_date' => 'required|date|after_or_equal:today',
            'notes' => 'nullable|string|max:1000',
        ]);

        if (
            $package->quota !== null &&
            $validated['participants'] > $package->quota
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'participants' => 'Jumlah peserta melebihi kuota paket wisata.'
                ]);
        }

        $totalPrice = $package->price * $validated['participants'];

        do {
            $bookingCode = 'BOOK-' . strtoupper(Str::random(8));
        } while (PackageBooking::where('booking_code', $bookingCode)->exists());

        PackageBooking::create([
            'user_id' => $request->user()->getAuthIdentifier(),
            'package_id' => $package->id,
            'booking_code' => $bookingCode,
            'participants' => $validated['participants'],
            'departure_date' => $validated['departure_date'],
            'price_per_person' => $package->price,
            'total_price' => $totalPrice,
            'status' => 'menunggu',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('wisatawan.dashboard')
            ->with('success', 'Pemesanan paket wisata berhasil dikirim.');
    }
}
