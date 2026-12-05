
@extends('layouts.admin')

@section('title', 'Edit Paket Wisata')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Edit Paket Wisata</h4>
            <p class="text-muted mb-0">Perbarui informasi paket wisata.</p>
        </div>
        <a href="{{ route('admin.packages.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.packages.update', $package->id) }}"
          method="POST">
        @csrf
        @method('PUT')

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Informasi Paket</h6>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Paket</label>
                        <input type="text" name="name"
                               class="form-control"
                               value="{{ old('name', $package->name) }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="aktif"
                                {{ old('status', $package->status) == 'aktif' ? 'selected' : '' }}>
                                Aktif
                            </option>
                            <option value="nonaktif"
                                {{ old('status', $package->status) == 'nonaktif' ? 'selected' : '' }}>
                                Nonaktif
                            </option>
                        </select>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control"
                                  rows="4" required>{{ old('description', $package->description) }}</textarea>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Durasi Hari</label>
                        <input type="number" name="duration_days"
                               class="form-control"
                               min="1"
                               value="{{ old('duration_days', $package->duration_days) }}"
                               required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Durasi Malam</label>
                        <input type="number" name="duration_nights"
                               class="form-control"
                               min="0"
                               value="{{ old('duration_nights', $package->duration_nights) }}"
                               required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="price"
                               class="form-control"
                               min="0"
                               value="{{ old('price', $package->price) }}"
                               required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Kuota Peserta</label>
                        <input type="number" name="quota"
                               class="form-control"
                               min="1"
                               value="{{ old('quota', $package->quota) }}">
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Titik Kumpul</label>
                        <input type="text" name="meeting_point"
                               class="form-control"
                               value="{{ old('meeting_point', $package->meeting_point) }}">
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Destinasi Wisata</h6>
            </div>
            <div class="card-body">
                @php
                    $selectedDestinations = old(
                        'destination_ids',
                        $package->destinations->pluck('id')->toArray()
                    );
                @endphp

                <div class="row">
                    @forelse ($destinations as $destination)
                        <div class="col-md-6 mb-2">
                            <label class="form-check">
                                <input type="checkbox"
                                       name="destination_ids[]"
                                       value="{{ $destination->id }}"
                                       class="form-check-input"
                                       {{ in_array($destination->id, $selectedDestinations) ? 'checked' : '' }}>
                                <span class="form-check-label">
                                    {{ $destination->name }}
                                </span>
                            </label>
                        </div>
                    @empty
                        <p class="text-muted mb-0">
                            Belum ada destinasi aktif.
                        </p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Fasilitas Paket</h6>
            </div>
            <div class="card-body">
                <div id="facilities-container">
                    @php
                        $facilities = old('facilities', $package->facilities ?? []);
                    @endphp

                    @forelse ($facilities as $facility)
                        <div class="input-group mb-2 facility-item">
                            <input type="text" name="facilities[]"
                                   class="form-control"
                                   value="{{ $facility }}"
                                   placeholder="Contoh: Transportasi wisata">
                            <button type="button"
                                    class="btn btn-outline-danger remove-item">
                                Hapus
                            </button>
                        </div>
                    @empty
                        <div class="input-group mb-2 facility-item">
                            <input type="text" name="facilities[]"
                                   class="form-control"
                                   placeholder="Contoh: Transportasi wisata">
                            <button type="button"
                                    class="btn btn-outline-danger remove-item">
                                Hapus
                            </button>
                        </div>
                    @endforelse
                </div>

                <button type="button" class="btn btn-sm btn-outline-success"
                        id="add-facility">
                    + Tambah Fasilitas
                </button>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Persyaratan Paket</h6>
            </div>
            <div class="card-body">
                <div id="requirements-container">
                    @php
                        $requirements = old('requirements', $package->requirements ?? []);
                    @endphp

                    @forelse ($requirements as $requirement)
                        <div class="input-group mb-2 requirement-item">
                            <input type="text" name="requirements[]"
                                   class="form-control"
                                   value="{{ $requirement }}"
                                   placeholder="Masukkan persyaratan">
                            <button type="button"
                                    class="btn btn-outline-danger remove-item">
                                Hapus
                            </button>
                        </div>
                    @empty
                        <div class="input-group mb-2 requirement-item">
                            <input type="text" name="requirements[]"
                                   class="form-control"
                                   placeholder="Masukkan persyaratan">
                            <button type="button"
                                    class="btn btn-outline-danger remove-item">
                                Hapus
                            </button>
                        </div>
                    @endforelse
                </div>

                <button type="button" class="btn btn-sm btn-outline-success"
                        id="add-requirement">
                    + Tambah Persyaratan
                </button>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Itinerary / Jadwal Perjalanan</h6>
            </div>
            <div class="card-body">
                <div id="itinerary-container"
                    data-next-index="{{ count($itineraries) }}">
                    @php
                        $itineraries = old('itineraries', $package->itineraries->toArray());
                    @endphp

                    @foreach ($itineraries as $index => $itinerary)
                        <div class="border rounded p-3 mb-3 itinerary-item">
                            <div class="d-flex justify-content-between mb-3">
                                <strong>Jadwal Perjalanan</strong>
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger remove-item">
                                    Hapus
                                </button>
                            </div>

                            <div class="row">
                                <div class="col-md-2 mb-3">
                                    <label class="form-label">Hari</label>
                                    <input type="number"
                                           name="itineraries[{{ $index }}][day]"
                                           class="form-control"
                                           min="1"
                                           value="{{ data_get($itinerary, 'day') }}"
                                           required>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Waktu</label>
                                    <input type="text"
                                           name="itineraries[{{ $index }}][time]"
                                           class="form-control"
                                           value="{{ data_get($itinerary, 'time') }}"
                                           placeholder="08:00">
                                </div>

                                <div class="col-md-7 mb-3">
                                    <label class="form-label">Aktivitas</label>
                                    <input type="text"
                                           name="itineraries[{{ $index }}][activity]"
                                           class="form-control"
                                           value="{{ data_get($itinerary, 'activity') }}"
                                           required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Deskripsi</label>
                                    <textarea name="itineraries[{{ $index }}][description]"
                                              class="form-control"
                                              rows="2">{{ data_get($itinerary, 'description') }}</textarea>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="button" class="btn btn-sm btn-outline-success"
                        id="add-itinerary">
                    + Tambah Jadwal
                </button>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="{{ route('admin.packages.index') }}"
               class="btn btn-light border">
                Batal
            </a>
            <button type="submit" class="btn btn-success">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    function addInput(containerId, className, name, placeholder) {
        const container = document.getElementById(containerId);

        const wrapper = document.createElement('div');
        wrapper.className = `input-group mb-2 ${className}`;

        wrapper.innerHTML = `
            <input type="text" name="${name}"
                   class="form-control"
                   placeholder="${placeholder}">
            <button type="button"
                    class="btn btn-outline-danger remove-item">
                Hapus
            </button>
        `;

        container.appendChild(wrapper);
    }

    document.getElementById('add-facility').addEventListener('click', function () {
        addInput('facilities-container', 'facility-item',
                 'facilities[]', 'Masukkan fasilitas');
    });

    document.getElementById('add-requirement').addEventListener('click', function () {
        addInput('requirements-container', 'requirement-item',
                 'requirements[]', 'Masukkan persyaratan');
    });

const itineraryContainer = document.getElementById('itinerary-container');

let itineraryIndex = Number(itineraryContainer.dataset.nextIndex);

    document.getElementById('add-itinerary').addEventListener('click', function () {
        const container = itineraryContainer;

        const wrapper = document.createElement('div');
        wrapper.className = 'border rounded p-3 mb-3 itinerary-item';

        wrapper.innerHTML = `
            <div class="d-flex justify-content-between mb-3">
                <strong>Jadwal Perjalanan</strong>
                <button type="button"
                        class="btn btn-sm btn-outline-danger remove-item">
                    Hapus
                </button>
            </div>

            <div class="row">
                <div class="col-md-2 mb-3">
                    <label class="form-label">Hari</label>
                    <input type="number"
                           name="itineraries[${itineraryIndex}][day]"
                           class="form-control" min="1"
                           value="1" required>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Waktu</label>
                    <input type="text"
                           name="itineraries[${itineraryIndex}][time]"
                           class="form-control" placeholder="08:00">
                </div>

                <div class="col-md-7 mb-3">
                    <label class="form-label">Aktivitas</label>
                    <input type="text"
                           name="itineraries[${itineraryIndex}][activity]"
                           class="form-control" required>
                </div>

                <div class="col-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea
                        name="itineraries[${itineraryIndex}][description]"
                        class="form-control" rows="2"></textarea>
                </div>
            </div>
        `;

        container.appendChild(wrapper);
        itineraryIndex++;
    });

    document.addEventListener('click', function (event) {
        if (event.target.classList.contains('remove-item')) {
            const item = event.target.closest(
                '.facility-item, .requirement-item, .itinerary-item'
            );

            if (item) {
                item.remove();
            }
        }
    });
});
</script>
@endsection
