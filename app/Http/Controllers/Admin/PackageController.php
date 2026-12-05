<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PackageController extends Controller
{
    // Menampilkan daftar paket wisata
    public function index()
    {
        $packages = Package::with('destinations')
            ->withCount('bookings')
            ->latest()
            ->paginate(10);

        return view('admin.packages.index', compact('packages'));
    }

    // Form tambah paket wisata
    public function create()
    {
        $destinations = Destination::where('status', 'aktif')
            ->orderBy('name')
            ->get();

        return view('admin.packages.create', compact('destinations'));
    }

    // Menyimpan paket wisata
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:packages,name',
            'description' => 'required|string',
            'duration_days' => 'required|integer|min:1',
            'duration_nights' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'quota' => 'nullable|integer|min:1',
            'meeting_point' => 'nullable|string|max:255',
            'facilities' => 'nullable|array',
            'facilities.*' => 'nullable|string|max:255',
            'requirements' => 'nullable|array',
            'requirements.*' => 'nullable|string|max:255',
            'status' => 'required|in:aktif,nonaktif',

            'destination_ids' => 'required|array|min:1',
            'destination_ids.*' => 'required|exists:destinations,id',

            'itineraries' => 'required|array|min:1',
            'itineraries.*.day' => 'required|integer|min:1',
            'itineraries.*.activity' => 'required|string|max:255',
            'itineraries.*.description' => 'nullable|string',
            'itineraries.*.time' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($validated) {

            $package = Package::create([
                'name' => $validated['name'],
                'slug' => $this->generateSlug($validated['name']),
                'description' => $validated['description'],
                'duration_days' => $validated['duration_days'],
                'duration_nights' => $validated['duration_nights'],
                'price' => $validated['price'],
                'quota' => $validated['quota'] ?? null,
                'meeting_point' => $validated['meeting_point'] ?? null,
                'facilities' => array_values(array_filter(
                    $validated['facilities'] ?? []
                )),
                'requirements' => array_values(array_filter(
                    $validated['requirements'] ?? []
                )),
                'status' => $validated['status'],
            ]);

            $package->destinations()->sync(
                $validated['destination_ids']
            );

            $package->itineraries()->createMany(
                $validated['itineraries']
            );
        });

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Paket wisata berhasil ditambahkan.');
    }

    // Form edit paket wisata
    public function edit(Package $package)
    {
        $package->load(['destinations', 'itineraries']);

        $destinations = Destination::where('status', 'aktif')
            ->orderBy('name')
            ->get();

        return view('admin.packages.edit', compact(
            'package',
            'destinations'
        ));
    }

    // Memperbarui paket wisata
    public function update(Request $request, Package $package)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('packages', 'name')->ignore($package->id),
            ],
            'description' => 'required|string',
            'duration_days' => 'required|integer|min:1',
            'duration_nights' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'quota' => 'nullable|integer|min:1',
            'meeting_point' => 'nullable|string|max:255',
            'facilities' => 'nullable|array',
            'facilities.*' => 'nullable|string|max:255',
            'requirements' => 'nullable|array',
            'requirements.*' => 'nullable|string|max:255',
            'status' => 'required|in:aktif,nonaktif',

            'destination_ids' => 'required|array|min:1',
            'destination_ids.*' => 'required|exists:destinations,id',

            'itineraries' => 'required|array|min:1',
            'itineraries.*.day' => 'required|integer|min:1',
            'itineraries.*.activity' => 'required|string|max:255',
            'itineraries.*.description' => 'nullable|string',
            'itineraries.*.time' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($validated, $package) {

            $package->update([
                'name' => $validated['name'],
                'slug' => $this->generateSlug(
                    $validated['name'],
                    $package->id
                ),
                'description' => $validated['description'],
                'duration_days' => $validated['duration_days'],
                'duration_nights' => $validated['duration_nights'],
                'price' => $validated['price'],
                'quota' => $validated['quota'] ?? null,
                'meeting_point' => $validated['meeting_point'] ?? null,
                'facilities' => array_values(array_filter(
                    $validated['facilities'] ?? []
                )),
                'requirements' => array_values(array_filter(
                    $validated['requirements'] ?? []
                )),
                'status' => $validated['status'],
            ]);

            // Memperbarui relasi destinasi
            $package->destinations()->sync(
                $validated['destination_ids']
            );

            // Memperbarui itinerary
            $package->itineraries()->delete();

            $package->itineraries()->createMany(
                $validated['itineraries']
            );
        });

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Paket wisata berhasil diperbarui.');
    }

    // Menghapus paket wisata
    public function destroy(Package $package)
    {
        $package->delete();

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Paket wisata berhasil dihapus.');
    }

    // Membuat slug unik
    private function generateSlug(
        string $name,
        ?int $ignoreId = null
    ): string {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;

        while (
            Package::where('slug', $slug)
                ->when($ignoreId, function ($query) use ($ignoreId) {
                    $query->where('id', '!=', $ignoreId);
                })
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
