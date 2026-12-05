
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <a href="{{ route('admin.destinations.index') }}"
           class="text-decoration-none text-success">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Destinasi
        </a>

        <h4 class="fw-bold mt-3 mb-1">Tambah Destinasi Wisata</h4>
        <p class="text-muted mb-0">Masukkan informasi destinasi wisata baru.</p>
    </div>

    <form action="{{ route('admin.destinations.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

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
                               value="{{ old('name') }}"
                               placeholder="Contoh: Pantai Losari" required>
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
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                              placeholder="Jelaskan informasi destinasi wisata..."
                              required>{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat Lengkap</label>
                    <input type="text" name="address"
                           class="form-control @error('address') is-invalid @enderror"
                           value="{{ old('address') }}"
                           placeholder="Masukkan alamat lengkap" required>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Kota/Kabupaten</label>
                        <input type="text" name="city"
                               class="form-control @error('city') is-invalid @enderror"
                               value="{{ old('city') }}" required>
                        @error('city')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Provinsi</label>
                        <input type="text" name="province"
                               class="form-control @error('province') is-invalid @enderror"
                               value="{{ old('province') }}" required>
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
                               value="{{ old('latitude') }}"
                               placeholder="Contoh: -5.147665">
                        @error('latitude')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Longitude (Opsional)</label>
                        <input type="number" step="any" name="longitude"
                               class="form-control @error('longitude') is-invalid @enderror"
                               value="{{ old('longitude') }}"
                               placeholder="Contoh: 119.432732">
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
                               value="{{ old('ticket_price', 0) }}" required>
                        @error('ticket_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Jam Operasional</label>
                        <input type="text" name="opening_hours"
                               class="form-control @error('opening_hours') is-invalid @enderror"
                               value="{{ old('opening_hours') }}"
                               placeholder="Contoh: 08.00 - 17.00 WITA">
                        @error('opening_hours')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Kontak</label>
                    <input type="text" name="contact"
                           class="form-control @error('contact') is-invalid @enderror"
                           value="{{ old('contact') }}"
                           placeholder="Nomor telepon atau kontak pengelola">
                    @error('contact')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Status Destinasi</label>
                    <select name="status" class="form-select" required>
                        <option value="aktif" {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="nonaktif" {{ old('status') === 'nonaktif' ? 'selected' : '' }}>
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
                <label class="form-label fw-semibold">Upload Foto</label>

                <input type="file" name="images[]"
                       class="form-control @error('images') is-invalid @enderror"
                       accept=".jpg,.jpeg,.png,.webp"
                       multiple>

                <small class="text-muted">
                    Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB per foto.
                    Kamu dapat memilih beberapa foto sekaligus.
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
                <i class="fas fa-save me-2"></i>Simpan Destinasi
            </button>

            <a href="{{ route('admin.destinations.index') }}"
               class="btn btn-secondary">Batal</a>
        </div>

    </form>
</div>
@endsection
