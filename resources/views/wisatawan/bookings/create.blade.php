
@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="mb-4">
                <a href="{{ route('packages.show', $package->slug) }}"
                   class="text-decoration-none text-success">
                    <i class="fas fa-arrow-left me-2"></i>
                    Kembali ke Detail Paket
                </a>

                <h2 class="fw-bold mt-3">Formulir Pemesanan</h2>
                <p class="text-muted">
                    Lengkapi informasi berikut untuk memesan paket wisata.
                </p>
            </div>

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold">{{ $package->name }}</h5>

                    <p class="text-muted mb-2">
                        {{ $package->duration_days }} Hari
                        {{ $package->duration_nights }} Malam
                    </p>

                    <h4 class="text-success fw-bold">
                        Rp {{ number_format($package->price, 0, ',', '.') }}
                        <small class="text-muted fs-6">/ orang</small>
                    </h4>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <form action="{{ route('wisatawan.bookings.store', $package->slug) }}"
                          method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nama Pemesan
                            </label>

                            <input type="text"
                                   class="form-control"
                                   value="{{ auth()->user()->name }}"
                                   disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Jumlah Peserta
                            </label>

                            <input type="number"
                                   name="participants"
                                   class="form-control @error('participants') is-invalid @enderror"
                                   min="1"
                                   max="{{ $package->quota }}"
                                   value="{{ old('participants', 1) }}"
                                   required>

                            @error('participants')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            @if($package->quota)
                                <small class="text-muted">
                                    Kuota paket: {{ $package->quota }} peserta.
                                </small>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Tanggal Keberangkatan
                            </label>

                            <input type="date"
                                   name="departure_date"
                                   class="form-control @error('departure_date') is-invalid @enderror"
                                   min="{{ now()->toDateString() }}"
                                   value="{{ old('departure_date') }}"
                                   required>

                            @error('departure_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Catatan Tambahan
                            </label>

                            <textarea name="notes"
                                      class="form-control @error('notes') is-invalid @enderror"
                                      rows="3"
                                      placeholder="Tuliskan catatan jika ada">{{ old('notes') }}</textarea>

                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-light border rounded-3">
                            <small class="text-muted">
                                Total pembayaran akan dihitung berdasarkan
                                harga paket dikalikan jumlah peserta.
                            </small>
                        </div>

                        <button type="submit"
                                class="btn btn-success w-100 py-2">
                            <i class="fas fa-paper-plane me-2"></i>
                            Kirim Pemesanan
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection
