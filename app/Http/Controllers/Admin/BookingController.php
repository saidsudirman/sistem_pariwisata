<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PackageBooking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Menampilkan seluruh data pemesanan.
     */
    public function index(Request $request)
    {
        $query = PackageBooking::with(['user', 'package'])
            ->latest();

        // Pencarian berdasarkan kode, wisatawan, atau paket.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('package', function ($packageQuery) use ($search) {
                        $packageQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter berdasarkan status.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->paginate(10)->withQueryString();

        $totalBookings = PackageBooking::count();
        $waitingBookings = PackageBooking::where('status', 'menunggu')->count();
        $acceptedBookings = PackageBooking::where('status', 'diterima')->count();
        $completedBookings = PackageBooking::where('status', 'selesai')->count();

        return view('admin.bookings.index', compact(
            'bookings',
            'totalBookings',
            'waitingBookings',
            'acceptedBookings',
            'completedBookings'
        ));
    }

    /**
     * Menampilkan detail pemesanan.
     */
    public function show($id)
    {
        $booking = PackageBooking::with([
            'user',
            'package.destinations',
            'package.itineraries'
        ])->findOrFail($id);

        return view('admin.bookings.show', compact('booking'));
    }

    /**
     * Menerima pemesanan.
     */
    public function accept($id)
    {
        $booking = PackageBooking::findOrFail($id);

        if ($booking->status !== 'menunggu') {
            return back()->with(
                'error',
                'Pemesanan ini tidak dapat diterima karena statusnya bukan menunggu.'
            );
        }

        $booking->update([
            'status' => 'diterima',
            'admin_notes' => null,
        ]);

        return redirect()
            ->route('admin.bookings.show', $booking->id)
            ->with('success', 'Pemesanan berhasil diterima.');
    }

    /**
     * Menolak pemesanan.
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'admin_notes' => 'required|string|max:1000',
        ]);

        $booking = PackageBooking::findOrFail($id);

        if ($booking->status !== 'menunggu') {
            return back()->with(
                'error',
                'Pemesanan ini tidak dapat ditolak karena statusnya bukan menunggu.'
            );
        }

        $booking->update([
            'status' => 'ditolak',
            'admin_notes' => $request->admin_notes,
        ]);

        return redirect()
            ->route('admin.bookings.show', $booking->id)
            ->with('success', 'Pemesanan berhasil ditolak.');
    }

    /**
     * Menyelesaikan pemesanan.
     */
    public function complete($id)
    {
        $booking = PackageBooking::findOrFail($id);

        if ($booking->status !== 'diterima') {
            return back()->with(
                'error',
                'Hanya pemesanan yang sudah diterima yang dapat diselesaikan.'
            );
        }

        $booking->update([
            'status' => 'selesai',
        ]);

        return redirect()
            ->route('admin.bookings.show', $booking->id)
            ->with('success', 'Pemesanan berhasil diselesaikan.');
    }
}
