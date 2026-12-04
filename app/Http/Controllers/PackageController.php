<?php

namespace App\Http\Controllers;

use App\Models\Package;

class PackageController extends Controller
{
    /**
     * Menampilkan daftar paket wisata.
     */
    public function index()
    {
        $packages = Package::with('destinations')
            ->where('status', 'aktif')
            ->latest()
            ->paginate(9);

        return view('packages.index', compact('packages'));
    }

    /**
     * Menampilkan detail paket wisata.
     */
    public function show($slug)
    {
        $package = Package::with([
            'destinations',
            'itineraries',
        ])
        ->where('slug', $slug)
        ->where('status', 'aktif')
        ->firstOrFail();

        $relatedPackages = Package::where('status', 'aktif')
            ->where('id', '!=', $package->id)
            ->latest()
            ->take(3)
            ->get();

        return view('packages.show', compact(
            'package',
            'relatedPackages'
        ));
    }
}
