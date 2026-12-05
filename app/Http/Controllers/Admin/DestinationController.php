<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Destination;
use App\Models\DestinationImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DestinationController extends Controller
{
    // Menampilkan daftar destinasi
    public function index()
    {
        $destinations = Destination::with('category')
            ->withCount('images')
            ->latest()
            ->paginate(10);

        return view('admin.destinations.index', compact('destinations'));
    }

    // Form tambah destinasi
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.destinations.create', compact('categories'));
    }

    // Menyimpan destinasi
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255|unique:destinations,name',
            'description' => 'required|string',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'ticket_price' => 'required|numeric|min:0',
            'opening_hours' => 'nullable|string|max:255',
            'contact' => 'nullable|string|max:30',
            'status' => 'required|in:aktif,nonaktif',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $destination = Destination::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $this->generateSlug($validated['name']),
            'description' => $validated['description'],
            'address' => $validated['address'],
            'city' => $validated['city'],
            'province' => $validated['province'],
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'ticket_price' => $validated['ticket_price'],
            'opening_hours' => $validated['opening_hours'] ?? null,
            'contact' => $validated['contact'] ?? null,
            'status' => $validated['status'],
        ]);

        $this->saveImages($request, $destination);

        return redirect()
            ->route('admin.destinations.index')
            ->with('success', 'Destinasi wisata berhasil ditambahkan.');
    }

    // Form edit destinasi
    public function edit(Destination $destination)
    {
        $categories = Category::orderBy('name')->get();

        $destination->load('images');

        return view('admin.destinations.edit', compact(
            'destination',
            'categories'
        ));
    }

    // Memperbarui destinasi
    public function update(Request $request, Destination $destination)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('destinations', 'name')->ignore($destination->id),
            ],
            'description' => 'required|string',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'ticket_price' => 'required|numeric|min:0',
            'opening_hours' => 'nullable|string|max:255',
            'contact' => 'nullable|string|max:30',
            'status' => 'required|in:aktif,nonaktif',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $destination->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $this->generateSlug($validated['name'], $destination->id),
            'description' => $validated['description'],
            'address' => $validated['address'],
            'city' => $validated['city'],
            'province' => $validated['province'],
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'ticket_price' => $validated['ticket_price'],
            'opening_hours' => $validated['opening_hours'] ?? null,
            'contact' => $validated['contact'] ?? null,
            'status' => $validated['status'],
        ]);

        // Foto baru ditambahkan tanpa menghapus foto lama.
        $this->saveImages($request, $destination);

        return redirect()
            ->route('admin.destinations.index')
            ->with('success', 'Destinasi wisata berhasil diperbarui.');
    }

    // Menghapus destinasi
    public function destroy(Destination $destination)
    {
        // Hapus semua file foto dari storage.
        foreach ($destination->images as $image) {
            Storage::disk('public')->delete($image->image);
        }

        // Data foto ikut terhapus melalui relasi cascade.
        $destination->delete();

        return redirect()
            ->route('admin.destinations.index')
            ->with('success', 'Destinasi wisata berhasil dihapus.');
    }

    // Menyimpan foto destinasi
    private function saveImages(Request $request, Destination $destination): void
    {
        if (!$request->hasFile('images')) {
            return;
        }

        foreach ($request->file('images') as $file) {
            $path = $file->store('destinations', 'public');

            DestinationImage::create([
                'destination_id' => $destination->id,
                'image' => $path,
                'caption' => $destination->name,
            ]);
        }
    }

    // Membuat slug unik
    private function generateSlug(string $name, ?int $ignoreId = null): string
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;

        while (
            Destination::where('slug', $slug)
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
