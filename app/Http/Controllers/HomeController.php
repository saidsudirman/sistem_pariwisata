<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Package;

class HomeController extends Controller
{
    public function index()
    {
        $destinations = Destination::where('status', 'aktif')
            ->latest()
            ->take(6)
            ->get();

        $packages = Package::where('status', 'aktif')
            ->latest()
            ->take(6)
            ->get();

        return view('welcome', compact(
            'destinations',
            'packages'
        ));
    }
}
