
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="mb-4">
        <a href="{{ route('admin.packages.index') }}"
           class="text-decoration-none text-success">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Paket Wisata
        </a>

        <h4 class="fw-bold mt-3 mb-1">Tambah Paket Wisata</h4>
        <p class="text-muted mb-0">
            Tambahkan informasi paket perjalanan wisata.
        </p>
    </div>

    <form action="{{ route('admin.packages.store') }}"
          method="POST">

        @csrf

        {{-- Informasi Paket --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Informasi Paket</h6>
            </div>

            <div class="card-body p-4">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Paket</label>
                    <input type="text" name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}"
                           placeholder="Contoh: Paket Wisata Pantai Losari"
                           required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi Paket</label>
                    <textarea name="description" rows="5"
                              class="form-control @error('description') is-invalid @enderror"
                              placeholder="Jelaskan informasi paket wisata..."
                              required>{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Durasi (Hari)</label>
                        <input type="number" name="duration_days"
                               min="1"
                               class="form-control @error('duration_days') is-invalid @enderror"
                               value="{{ old('duration_days', 1) }}"
                               required>
                        @error('duration_days')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Durasi (Malam)</label>
                        <input type="number" name="duration_nights"
                               min="0"
                               class="form-control @error('duration_nights') is-invalid @enderror"
                               value="{{ old('duration_nights', 0) }}"
                               required>
                        @error('duration_nights')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Harga Paket (Rp)</label>
                        <input type="number" name="price"
                               min="0" step="0.01"
                               class="form-control @error('price') is-invalid @enderror"
                               value="{{ old('price') }}"
                               placeholder="Contoh: 350000"
                               required>
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Kuota Peserta</label>
                        <input type="number" name="quota"
                               min="1"
                               class="form-control @error('quota') is-invalid @enderror"
                               value="{{ old('quota') }}"
                               placeholder="Kosongkan jika tidak dibatasi">
                        @error('quota')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Meeting Point</label>
                    <input type="text" name="meeting_point"
                           class="form-control @error('meeting_point') is-invalid @enderror"
                           value="{{ old('meeting_point') }}"
                           placeholder="Contoh: Pantai Losari, Makassar">
                    @error('meeting_point')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Status Paket</label>
                    <select name="status" class="form-select" required>
                        <option value="aktif" {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>
                </div>

            </div>
        </div>

        {{-- Destinasi --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Destinasi Wisata</h6>
            </div>

            <div class="card-body p-4">

                <label class="form-label fw-semibold">
                    Pilih Destinasi
                </label>

                <div class="border rounded p-3">
                    @forelse($destinations as $destination)
                        <div class="form-check mb-2">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="destination_ids[]"
                                   value="{{ $destination->id }}"
                                   id="destination{{ $destination->id }}"
                                   {{ in_array($destination->id, old('destination_ids', [])) ? 'checked' : '' }}>

                            <label class="form-check-label"
                                   for="destination{{ $destination->id }}">
                                {{ $destination->name }}
                                <small class="text-muted">
                                    ({{ $destination->city }})
                                </small>
                            </label>
                        </div>
                    @empty
                        <p class="text-muted mb-0">
                            Belum ada destinasi wisata aktif.
                            Tambahkan destinasi terlebih dahulu.
                        </p>
                    @endforelse
                </div>

                @error('destination_ids')
                    <div class="text-danger small mt-2">{{ $message }}</div>
                @enderror

                @error('destination_ids.*')
                    <div class="text-danger small mt-2">{{ $message }}</div>
                @enderror

            </div>
        </div>

        {{-- Fasilitas --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Fasilitas Paket</h6>
            </div>

            <div class="card-body p-4">

                <div id="facilities-container">
                    @php
                        $facilities = old('facilities', ['']);
                    @endphp

                    @foreach($facilities as $facility)
                        <div class="input-group mb-2 facility-item">
                            <input type="text"
                                   name="facilities[]"
                                   class="form-control"
                                   value="{{ $facility }}"
                                   placeholder="Contoh: Transportasi wisata">

                            <button type="button"
                                    class="btn btn-outline-danger remove-item">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    @endforeach
                </div>

                <button type="button" class="btn btn-sm btn-outline-success"
                        id="add-facility">
                    <i class="fas fa-plus me-1"></i>Tambah Fasilitas
                </button>

            </div>
        </div>

        {{-- Persyaratan --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Persyaratan Paket</h6>
            </div>

            <div class="card-body p-4">

                <div id="requirements-container">
                    @php
                        $requirements = old('requirements', ['']);
                    @endphp

                    @foreach($requirements as $requirement)
                        <div class="input-group mb-2 requirement-item">
                            <input type="text"
                                   name="requirements[]"
                                   class="form-control"
                                   value="{{ $requirement }}"
                                   placeholder="Contoh: Membawa identitas diri">

                            <button type="button"
                                    class="btn btn-outline-danger remove-item">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    @endforeach
                </div>

                <button type="button" class="btn btn-sm btn-outline-success"
                        id="add-requirement">
                    <i class="fas fa-plus me-1"></i>Tambah Persyaratan
                </button>

            </div>
        </div>

        {{-- Itinerary --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Itinerary Perjalanan</h6>
            </div>

            <div class="card-body p-4">

                <div id="itinerary-container">

                    @php
                        $itineraries = old('itineraries', [
                            [
                                'day' => 1,
                                'activity' => '',
                                'description' => '',
                                'time' => ''
                            ]
                        ]);
                    @endphp

                    @foreach($itineraries as $index => $item)
                        <div class="itinerary-item border rounded p-3 mb-3">

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold mb-0 itinerary-title">
                                    Hari {{ $item['day'] ?? 1 }}
                                </h6>

                                <button type="button"
                                        class="btn btn-sm btn-outline-danger remove-itinerary">
                                    <i class="fas fa-trash me-1"></i>Hapus
                                </button>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-semibold">Hari Ke-</label>
                                    <input type="number"
                                           name="itineraries[{{ $index }}][day]"
                                           class="form-control"
                                           min="1"
                                           value="{{ $item['day'] ?? 1 }}"
                                           required>
                                </div>

                                <div class="col-md-8 mb-3">
                                    <label class="form-label fw-semibold">Waktu</label>
                                    <input type="text"
                                           name="itineraries[{{ $index }}][time]"
                                           class="form-control"
                                           value="{{ $item['time'] ?? '' }}"
                                           placeholder="Contoh: 08:00 - 10:00">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Aktivitas</label>
                                <input type="text"
                                       name="itineraries[{{ $index }}][activity]"
                                       class="form-control"
                                       value="{{ $item['activity'] ?? '' }}"
                                       placeholder="Contoh: Mengunjungi Pantai Losari"
                                       required>
                            </div>

                            <div>
                                <label class="form-label fw-semibold">Deskripsi Aktivitas</label>
                                <textarea name="itineraries[{{ $index }}][description]"
                                          class="form-control"
                                          rows="2"
                                          placeholder="Deskripsi kegiatan...">{{ $item['description'] ?? '' }}</textarea>
                            </div>

                        </div>
                    @endforeach

                </div>

                <button type="button"
                        class="btn btn-sm btn-outline-success"
                        id="add-itinerary">
                    <i class="fas fa-plus me-1"></i>Tambah Jadwal Perjalanan
                </button>

                @error('itineraries')
                    <div class="text-danger small mt-2">{{ $message }}</div>
                @enderror

                @error('itineraries.*.activity')
                    <div class="text-danger small mt-2">{{ $message }}</div>
                @enderror

            </div>
        </div>

        {{-- Tombol --}}
        <div class="d-flex gap-2 mb-4">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save me-2"></i>Simpan Paket Wisata
            </button>

            <a href="{{ route('admin.packages.index') }}"
               class="btn btn-secondary">
                Batal
            </a>
        </div>

    </form>
</div>

{{-- JavaScript --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Tambah fasilitas
    document.getElementById('add-facility').addEventListener('click', function () {
        document.getElementById('facilities-container').insertAdjacentHTML('beforeend', `
            <div class="input-group mb-2 facility-item">
                <input type="text" name="facilities[]" class="form-control"
                       placeholder="Contoh: Konsumsi">
                <button type="button" class="btn btn-outline-danger remove-item">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `);
    });

    // Tambah persyaratan
    document.getElementById('add-requirement').addEventListener('click', function () {
        document.getElementById('requirements-container').insertAdjacentHTML('beforeend', `
            <div class="input-group mb-2 requirement-item">
                <input type="text" name="requirements[]" class="form-control"
                       placeholder="Contoh: Membawa pakaian ganti">
                <button type="button" class="btn btn-outline-danger remove-item">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `);
    });

    // Hapus fasilitas dan persyaratan
    document.addEventListener('click', function (event) {
        const button = event.target.closest('.remove-item');

        if (button) {
            button.closest('.facility-item, .requirement-item').remove();
        }
    });

    // Tambah itinerary
    let itineraryIndex = {{ count($itineraries) }};

    document.getElementById('add-itinerary').addEventListener('click', function () {

        const container = document.getElementById('itinerary-container');
        const day = container.querySelectorAll('.itinerary-item').length + 1;

        const html = `
            <div class="itinerary-item border rounded p-3 mb-3">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0 itinerary-title">Hari ${day}</h6>

                    <button type="button" class="btn btn-sm btn-outline-danger remove-itinerary">
                        <i class="fas fa-trash me-1"></i>Hapus
                    </button>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Hari Ke-</label>
                        <input type="number"
                               name="itineraries[${itineraryIndex}][day]"
                               class="form-control"
                               min="1"
                               value="${day}" required>
                    </div>

                    <div class="col-md-8 mb-3">
                        <label class="form-label fw-semibold">Waktu</label>
                        <input type="text"
                               name="itineraries[${itineraryIndex}][time]"
                               class="form-control"
                               placeholder="Contoh: 08:00 - 10:00">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Aktivitas</label>
                    <input type="text"
                           name="itineraries[${itineraryIndex}][activity]"
                           class="form-control"
                           placeholder="Contoh: Mengunjungi Pantai Losari"
                           required>
                </div>

                <div>
                    <label class="form-label fw-semibold">Deskripsi Aktivitas</label>
                    <textarea name="itineraries[${itineraryIndex}][description]"
                              class="form-control"
                              rows="2"
                              placeholder="Deskripsi kegiatan..."></textarea>
                </div>

            </div>
        `;

        container.insertAdjacentHTML('beforeend', html);
        itineraryIndex++;
    });

    // Hapus itinerary
    document.addEventListener('click', function (event) {
        const button = event.target.closest('.remove-itinerary');

        if (button) {
            const items = document.querySelectorAll('.itinerary-item');

            if (items.length <= 1) {
                alert('Minimal harus ada satu itinerary perjalanan.');
                return;
            }

            button.closest('.itinerary-item').remove();
        }
    });

});
</script>
@endsection
