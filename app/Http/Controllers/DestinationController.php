<?php

namespace App\Http\Controllers;

use App\Models\Destination;

class DestinationController extends Controller
{
    /**
     * Menampilkan seluruh destinasi wisata.
     */
    public function index()
    {
        $destinations = Destination::with([
            'category',
            'images',
        ])
            ->where('status', 'aktif')
            ->latest()
            ->paginate(9);

        return view('destinations.index', compact('destinations'));
    }

    /**
     * Menampilkan detail destinasi wisata.
     */
    public function show($slug)
    {
        $destination = Destination::with([
            'category',
            'images',
        ])
            ->where('slug', $slug)
            ->where('status', 'aktif')
            ->firstOrFail();

        $relatedDestinations = Destination::with([
            'category',
            'images',
        ])
            ->where('category_id', $destination->category_id)
            ->where('status', 'aktif')
            ->where('id', '!=', $destination->id)
            ->latest()
            ->take(3)
            ->get();

        return view('destinations.show', compact(
            'destination',
            'relatedDestinations'
        ));
    }
}
