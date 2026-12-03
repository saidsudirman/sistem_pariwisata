<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Package;
use App\Models\User;
use App\Models\PackageBooking;

class DashboardController extends Controller
{
    public function index()
    {
        $totalDestinasi = Destination::count();

        $totalPaket = Package::count();

        $totalWisatawan = User::where('role', 'wisatawan')->count();

        $totalPemesanan = PackageBooking::count();

        $pemesananTerbaru = PackageBooking::with(['user', 'package'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalDestinasi',
            'totalPaket',
            'totalWisatawan',
            'totalPemesanan',
            'pemesananTerbaru'
        ));
    }
}
