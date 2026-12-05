<?php

namespace App\Http\Controllers\Wisatawan;

use App\Http\Controllers\Controller;
use App\Models\PackageBooking;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $totalPemesanan = PackageBooking::where('user_id', $userId)
            ->count();

        $pemesananMenunggu = PackageBooking::where('user_id', $userId)
            ->where('status', 'menunggu')
            ->count();

        $pemesananDiterima = PackageBooking::where('user_id', $userId)
            ->where('status', 'diterima')
            ->count();

        $pemesananSelesai = PackageBooking::where('user_id', $userId)
            ->where('status', 'selesai')
            ->count();

        $pemesananTerbaru = PackageBooking::with('package')
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        return view('wisatawan.dashboard', compact(
            'totalPemesanan',
            'pemesananMenunggu',
            'pemesananDiterima',
            'pemesananSelesai',
            'pemesananTerbaru'
        ));
    }
}
