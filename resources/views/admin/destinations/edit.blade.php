
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <a href="{{ route('admin.destinations.index') }}"
           class="text-decoration-none text-success">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Destinasi
        </a>

        <h4 class="fw-bold mt-3 mb-1">Edit Destinasi Wisata</h4>
        <p class="text-muted mb-0">Perbarui informasi destinasi wisata.</p>
    </div>

    <form action="{{ route('admin.destinations.update', $destination->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Informasi Destinasi</h6>
            </div>

            <div class="card-body p-4">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nama Destinasi</label>
                        <input type="text" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $destination->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Kategori</label>
                        <select name="category_id"
                                class="form-select @error('category_id') is-invalid @enderror"
                                required>
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $destination->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="description" rows="5"
                              class="form-control @error('description') is-invalid @enderror"
                              required>{{ old('description', $destination->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat Lengkap</label>
                    <input type="text" name="address"
                           class="form-control @error('address') is-invalid @enderror"
                           value="{{ old('address', $destination->address) }}" required>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Kota/Kabupaten</label>
                        <input type="text" name="city"
                               class="form-control @error('city') is-invalid @enderror"
                               value="{{ old('city', $destination->city) }}" required>
                        @error('city')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Provinsi</label>
                        <input type="text" name="province"
                               class="form-control @error('province') is-invalid @enderror"
                               value="{{ old('province', $destination->province) }}" required>
                        @error('province')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Latitude (Opsional)</label>
                        <input type="number" step="any" name="latitude"
                               class="form-control @error('latitude') is-invalid @enderror"
                               value="{{ old('latitude', $destination->latitude) }}">
                        @error('latitude')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Longitude (Opsional)</label>
                        <input type="number" step="any" name="longitude"
                               class="form-control @error('longitude') is-invalid @enderror"
                               value="{{ old('longitude', $destination->longitude) }}">
                        @error('longitude')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Informasi Tambahan</h6>
            </div>

            <div class="card-body p-4">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Harga Tiket (Rp)</label>
                        <input type="number" name="ticket_price" min="0" step="0.01"
                               class="form-control @error('ticket_price') is-invalid @enderror"
                               value="{{ old('ticket_price', $destination->ticket_price) }}" required>
                        @error('ticket_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Jam Operasional</label>
                        <input type="text" name="opening_hours"
                               class="form-control @error('opening_hours') is-invalid @enderror"
                               value="{{ old('opening_hours', $destination->opening_hours) }}">
                        @error('opening_hours')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Kontak</label>
                    <input type="text" name="contact"
                           class="form-control @error('contact') is-invalid @enderror"
                           value="{{ old('contact', $destination->contact) }}">
                    @error('contact')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Status Destinasi</label>
                    <select name="status" class="form-select" required>
                        <option value="aktif" {{ old('status', $destination->status) === 'aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="nonaktif" {{ old('status', $destination->status) === 'nonaktif' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Foto Destinasi</h6>
            </div>

            <div class="card-body p-4">

                <label class="form-label fw-semibold">Foto Saat Ini</label>

                <div class="row g-3 mb-4">
                    @forelse($destination->images as $image)
                        <div class="col-6 col-md-3">
                            <img src="{{ asset('storage/' . $image->image) }}"
                                 class="img-fluid rounded"
                                 style="width: 100%; height: 150px; object-fit: cover;"
                                 alt="{{ $image->caption ?? $destination->name }}">
                        </div>
                    @empty
                        <p class="text-muted">Belum ada foto destinasi.</p>
                    @endforelse
                </div>

                <label class="form-label fw-semibold">Tambah Foto Baru</label>

                <input type="file" name="images[]"
                       class="form-control @error('images') is-invalid @enderror"
                       accept=".jpg,.jpeg,.png,.webp"
                       multiple>

                <small class="text-muted">
                    Foto lama tetap tersimpan. Format JPG, JPEG, PNG, WEBP,
                    maksimal 2 MB per foto.
                </small>

                @error('images')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror

                @error('images.*')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror

            </div>
        </div>

        <div class="d-flex gap-2 mb-4">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save me-2"></i>Simpan Perubahan
            </button>

            <a href="{{ route('admin.destinations.index') }}"
               class="btn btn-secondary">Batal</a>
        </div>

    </form>
</div>
@endsection
