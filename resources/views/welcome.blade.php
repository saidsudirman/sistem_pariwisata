
@extends('layouts.app')

@section('title', 'Beranda - Sistem Informasi Pariwisata')

@section('content')

{{-- HERO SECTION --}}
<section class="py-5 text-white" style="background: linear-gradient(120deg, #064e4b, #0d9488);">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge bg-light text-success mb-3">
                    Jelajahi Keindahan Pariwisata
                </span>

                <h1 class="display-4 fw-bold">
                    Temukan Destinasi Wisata Impianmu
                </h1>

                <p class="lead mt-3">
                    Temukan berbagai destinasi menarik dan paket wisata
                    terbaik untuk pengalaman perjalanan yang berkesan.
                </p>

                <a href="#destinasi" class="btn btn-light text-success fw-bold mt-3">
                    Jelajahi Destinasi
                    <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- DESTINASI --}}
<section class="py-5" id="destinasi">
    <div class="container">

        <div class="text-center mb-4">
            <h2 class="fw-bold">Destinasi Wisata</h2>
            <p class="text-muted">
                Temukan berbagai tempat wisata menarik untuk dikunjungi.
            </p>
        </div>

        <div class="row g-4">
            @forelse($destinations as $destination)
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100">

                        <div class="bg-light d-flex align-items-center justify-content-center"
                             style="height: 210px;">
                            <i class="fas fa-mountain fa-3x text-secondary"></i>
                        </div>

                        <div class="card-body">
                            <h5 class="fw-bold">
                                {{ $destination->name }}
                            </h5>

                            <p class="text-muted small">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                {{ $destination->city ?? 'Lokasi belum tersedia' }}
                            </p>

                            <p class="text-muted">
                                {{ \Illuminate\Support\Str::limit($destination->description, 100) }}
                            </p>
 
                            <p class="fw-bold text-success mb-0">
                                Tiket:
                                Rp{{ number_format($destination->ticket_price, 0, ',', '.') }}
                            </p>

                            <a href="{{ route('destinations.show', $destination->slug) }}"
   class="btn btn-outline-success w-100 mt-3">
    Lihat Detail
</a>
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-4">
                    <p class="text-muted">
                        Belum ada destinasi wisata yang tersedia.
                    </p>
                </div>
            @endforelse
        </div>

    </div>
</section>

{{-- PAKET WISATA --}}
<section class="py-5 bg-light" id="paket">
    <div class="container">

        <div class="text-center mb-4">
            <h2 class="fw-bold">Paket Wisata</h2>
            <p class="text-muted">
                Pilih paket perjalanan yang sesuai dengan keinginanmu.
            </p>
        </div>

        <div class="row g-4">
            @forelse($packages as $package)
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100">

                        <div class="bg-white d-flex align-items-center justify-content-center"
                             style="height: 160px;">
                            <i class="fas fa-suitcase-rolling fa-3x text-success"></i>
                        </div>

                        <div class="card-body">
                            <h5 class="fw-bold">
                                {{ $package->name }}
                            </h5>

                            <p class="text-muted">
                                {{ \Illuminate\Support\Str::limit($package->description, 100) }}
                            </p>

                            <p class="text-muted small">
                                <i class="fas fa-clock me-1"></i>
                                {{ $package->duration_days }} hari
                                {{ $package->duration_nights }} malam
                            </p>

                            <h5 class="text-success fw-bold">
                                Rp{{ number_format($package->price, 0, ',', '.') }}
                            </h5>

                            <a href="{{ route('packages.show', $package->slug) }}"
                            class="btn btn-outline-success w-100 mt-2">
                                Lihat Detail
                            </a>

                            <a href="{{ route('login.wisatawan') }}"
                            class="btn btn-success w-100 mt-2">
                                Login untuk Memesan
                            </a>
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-4">
                    <p class="text-muted">
                        Belum ada paket wisata yang tersedia.
                    </p>
                </div>
            @endforelse
        </div>

    </div>
</section>

{{-- INFORMASI --}}
<section class="py-5">
    <div class="container text-center">
        <h2 class="fw-bold">Mulai Petualanganmu Sekarang!</h2>

        <p class="text-muted">
            Daftar atau login untuk menikmati layanan pemesanan paket wisata.
        </p>

        <a href="{{ route('login.wisatawan') }}"
           class="btn btn-success px-4">
            Login Wisatawan
        </a>

        <a href="{{ route('register') }}"
           class="btn btn-outline-success px-4 ms-2">
            Daftar Akun
        </a>
    </div>
</section>

@endsection
