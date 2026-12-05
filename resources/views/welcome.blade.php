
@extends('layouts.app')

@section('title', 'Beranda - Sistem Informasi Pariwisata')

@push('styles')
<style>
    /* HERO */
    .hero-section {
        position: relative;
        overflow: hidden;
        background: linear-gradient(120deg, #083f3b, #0d9488 65%, #14b8a6);
        color: white;
        padding: 105px 0;
    }

    .hero-section::before,
    .hero-section::after {
        content: '';
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
    }

    .hero-section::before {
        width: 400px;
        height: 400px;
        right: -100px;
        top: -150px;
    }

    .hero-section::after {
        width: 250px;
        height: 250px;
        right: 25%;
        bottom: -180px;
    }

    .hero-content {
        position: relative;
        z-index: 2;
    }

    .hero-label {
        display: inline-block;
        padding: 9px 16px;
        border-radius: 50px;
        background: rgba(255,255,255,.15);
        border: 1px solid rgba(255,255,255,.15);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .5px;
    }

    .hero-title {
        font-size: clamp(36px, 5vw, 58px);
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -2px;
    }

    .hero-description {
        color: rgba(255,255,255,.82);
        font-size: 16px;
        line-height: 1.9;
        max-width: 560px;
    }

    .hero-button {
        background: white;
        color: #0d9488;
        padding: 14px 25px;
        border-radius: 10px;
        font-weight: 700;
        border: 1px solid white;
        transition: .3s;
    }

    .hero-button:hover {
        background: #ccfbf1;
        border-color: #ccfbf1;
        color: #0f766e;
        transform: translateY(-3px);
    }

    .hero-outline-button {
        border: 1px solid rgba(255,255,255,.6);
        color: white;
        padding: 14px 25px;
        border-radius: 10px;
        font-weight: 700;
        transition: .3s;
    }

    .hero-outline-button:hover {
        background: white;
        color: #0d9488;
    }

    .hero-visual {
        position: relative;
        min-height: 370px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .hero-visual-card {
        width: min(100%, 390px);
        min-height: 300px;
        border-radius: 28px;
        background: linear-gradient(145deg, rgba(255,255,255,.2), rgba(255,255,255,.06));
        border: 1px solid rgba(255,255,255,.25);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        text-align: center;
        padding: 35px;
        box-shadow: 0 25px 60px rgba(0,0,0,.15);
        backdrop-filter: blur(10px);
    }

    .hero-visual-card i {
        font-size: 85px;
        margin-bottom: 20px;
    }

    /* SECTION */
    .section-spacing {
        padding: 85px 0;
    }

    .section-label {
        color: #0d9488;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .section-title {
        color: #172b3a;
        font-weight: 800;
        letter-spacing: -1px;
    }

    .section-description {
        color: #64748b;
        font-size: 14px;
        line-height: 1.8;
    }

    /* DESTINATION & PACKAGE CARD */
    .destination-card,
    .package-card {
        background: white;
        border: 1px solid #edf2f7;
        border-radius: 18px;
        overflow: hidden;
        height: 100%;
        transition: all .3s ease;
    }

    .destination-card:hover,
    .package-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 18px 40px rgba(15, 23, 42, .1);
    }

    .destination-image,
    .package-image {
        height: 225px;
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #ccfbf1, #99f6e4);
    }

    .destination-image img,
    .package-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .5s ease;
    }

    .destination-card:hover .destination-image img,
    .package-card:hover .package-image img {
        transform: scale(1.07);
    }

    .destination-placeholder,
    .package-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        color: #0f766e;
    }

    .destination-placeholder i,
    .package-placeholder i {
        font-size: 55px;
        margin-bottom: 10px;
    }

    .category-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background: white;
        color: #0d9488;
        border-radius: 30px;
        padding: 7px 13px;
        font-size: 11px;
        font-weight: 800;
        box-shadow: 0 3px 10px rgba(0,0,0,.08);
    }

    .destination-content,
    .package-content {
        padding: 23px;
    }

    .destination-name,
    .package-name {
        color: #172b3a;
        font-size: 18px;
        font-weight: 800;
    }

    .location-text {
        color: #64748b;
        font-size: 12px;
    }

    .destination-description,
    .package-description {
        color: #64748b;
        font-size: 13px;
        line-height: 1.8;
        min-height: 47px;
    }

    .price-text {
        color: #0d9488;
        font-size: 18px;
        font-weight: 800;
    }

    .btn-outline-custom {
        display: inline-block;
        border: 1px solid #0d9488;
        color: #0d9488;
        background: white;
        border-radius: 9px;
        padding: 11px;
        font-size: 13px;
        font-weight: 700;
        text-align: center;
        text-decoration: none;
        transition: .3s;
    }

    .btn-outline-custom:hover {
        background: #0d9488;
        color: white;
    }

    /* PACKAGE */
    .package-info {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        color: #64748b;
        font-size: 12px;
    }

    /* FEATURES */
    .feature-section {
        background: #f0fdfa;
    }

    .feature-card {
        background: white;
        padding: 30px 23px;
        border-radius: 16px;
        height: 100%;
        border: 1px solid #e2f5f1;
        transition: .3s;
    }

    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(15, 118, 110, .08);
    }

    .feature-icon {
        width: 55px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        background: #ccfbf1;
        color: #0d9488;
        font-size: 23px;
        margin-bottom: 20px;
    }

    .feature-card h5 {
        font-size: 16px;
        font-weight: 800;
        color: #172b3a;
    }

    .feature-card p {
        color: #64748b;
        font-size: 13px;
        line-height: 1.8;
        margin-bottom: 0;
    }

    /* CTA */
    .cta-section {
        background: linear-gradient(120deg, #064e4b, #0d9488);
        border-radius: 22px;
        padding: 55px 35px;
        color: white;
    }

    .cta-section h2 {
        font-weight: 800;
    }

    .cta-section p {
        color: rgba(255,255,255,.8);
        line-height: 1.8;
    }

    @media (max-width: 767px) {
        .hero-section {
            padding: 75px 0;
        }

        .hero-title {
            letter-spacing: -1px;
        }

        .hero-visual {
            min-height: 260px;
            margin-top: 10px;
        }

        .hero-visual-card {
            min-height: 240px;
        }

        .section-spacing {
            padding: 60px 0;
        }

        .cta-section {
            padding: 40px 22px;
        }

        .destination-image,
        .package-image {
            height: 210px;
        }
    }
</style>
@endpush

@section('content')

{{-- HERO --}}
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center gy-5">

            <div class="col-lg-7 hero-content">

                <span class="hero-label mb-4">
                    <i class="fa-solid fa-compass me-2"></i>
                    JELAJAHI KEINDAHAN INDONESIA
                </span>

                <h1 class="hero-title mt-3">
                    Temukan Destinasi Wisata Impianmu
                </h1>

                <p class="hero-description mt-4">
                    Jelajahi berbagai destinasi menarik dan temukan paket
                    perjalanan terbaik untuk menciptakan pengalaman wisata
                    yang tidak terlupakan.
                </p>

                <div class="d-flex flex-wrap gap-3 mt-4">

                    <a href="#destinasi" class="btn hero-button">
                        Jelajahi Destinasi
                        <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>

                    <a href="#paket" class="btn hero-outline-button">
                        Lihat Paket Wisata
                    </a>

                </div>
            </div>

            <div class="col-lg-5">
                <div class="hero-visual">
                    <div class="hero-visual-card">

                        <i class="fa-solid fa-mountain-sun"></i>

                        <h3 class="fw-bold">
                            Petualangan Dimulai Di Sini
                        </h3>

                        <p class="mb-0 text-white-50">
                            Temukan pengalaman perjalanan terbaik
                            bersama kami.
                        </p>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- DESTINASI --}}
<section class="section-spacing" id="destinasi">
    <div class="container">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-5">

            <div>
                <span class="section-label">
                    Jelajahi tempat menarik
                </span>

                <h2 class="section-title mt-2">
                    Destinasi Wisata
                </h2>

                <p class="section-description mb-0">
                    Temukan tempat wisata menarik untuk perjalananmu berikutnya.
                </p>
            </div>

            <a href="{{ route('destinations.index') }}"
               class="btn btn-outline-custom">
                Semua Destinasi
                <i class="fa-solid fa-arrow-right ms-2"></i>
            </a>

        </div>

        <div class="row g-4">

            @forelse($destinations as $destination)

                @php
                    $destinationImage = $destination->images->first();
                @endphp

                <div class="col-md-6 col-lg-4">

                    <div class="destination-card shadow-sm">

                        {{-- FOTO DESTINASI --}}
                        <div class="destination-image">

                            @if($destinationImage && $destinationImage->image)

                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($destinationImage->image) }}"
                                    alt="{{ $destination->name }}"
                                    loading="lazy"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                >

                                <div class="destination-placeholder"
                                     style="display:none;">
                                    <i class="fa-solid fa-mountain-sun"></i>
                                    <span class="small fw-bold">
                                        Foto tidak tersedia
                                    </span>
                                </div>

                            @else

                                <div class="destination-placeholder">
                                    <i class="fa-solid fa-mountain-sun"></i>
                                    <span class="small fw-bold">
                                        Foto belum tersedia
                                    </span>
                                </div>

                            @endif

                            <span class="category-badge">
                                {{ $destination->category->name ?? 'Wisata' }}
                            </span>

                        </div>

                        {{-- INFORMASI DESTINASI --}}
                        <div class="destination-content">

                            <h5 class="destination-name">
                                {{ $destination->name }}
                            </h5>

                            <p class="location-text mb-3">
                                <i class="fa-solid fa-location-dot me-1"></i>
                                {{ $destination->city ?? '-' }},
                                {{ $destination->province ?? '-' }}
                            </p>

                            <p class="destination-description">
                                {{ \Illuminate\Support\Str::limit($destination->description, 95) }}
                            </p>

                            <div class="mt-4">
                                <small class="text-muted d-block">
                                    Harga tiket
                                </small>

                                <span class="price-text">
                                    Rp{{ number_format($destination->ticket_price ?? 0, 0, ',', '.') }}
                                </span>
                            </div>

                            <a href="{{ route('destinations.show', $destination->slug) }}"
                               class="btn btn-outline-custom w-100 mt-3">
                                Lihat Detail
                                <i class="fa-solid fa-arrow-right ms-1"></i>
                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">
                    <div class="text-center py-5 bg-light rounded-4">

                        <i class="fa-solid fa-map-location-dot fs-1 text-secondary mb-3"></i>

                        <h5 class="fw-bold">
                            Belum Ada Destinasi
                        </h5>

                        <p class="text-muted mb-0">
                            Destinasi wisata akan ditampilkan di sini.
                        </p>

                    </div>
                </div>

            @endforelse

        </div>

    </div>
</section>

{{-- PAKET WISATA --}}
<section class="section-spacing bg-light" id="paket">
    <div class="container">

        <div class="text-center mb-5">

            <span class="section-label">
                Perjalanan pilihan
            </span>

            <h2 class="section-title mt-2">
                Paket Wisata
            </h2>

            <p class="section-description">
                Pilih paket perjalanan yang sesuai dengan keinginanmu.
            </p>

        </div>

        <div class="row g-4">

            @forelse($packages as $package)

                <div class="col-md-6 col-lg-4">

                    <div class="package-card shadow-sm">

                        {{-- GAMBAR PAKET --}}
                        <div class="package-image">
                            <div class="package-placeholder">
                                <i class="fa-solid fa-suitcase-rolling"></i>
                                <span class="small fw-bold">
                                    Paket Wisata
                                </span>
                            </div>
                        </div>

                        {{-- INFORMASI PAKET --}}
                        <div class="package-content">

                            <h5 class="package-name">
                                {{ $package->name }}
                            </h5>

                            <p class="package-description mt-3">
                                {{ \Illuminate\Support\Str::limit($package->description, 100) }}
                            </p>

                            <div class="package-info mt-3">

                                <span>
                                    <i class="fa-regular fa-calendar me-1"></i>
                                    {{ $package->duration_days }} Hari
                                </span>

                                <span>
                                    <i class="fa-regular fa-moon me-1"></i>
                                    {{ $package->duration_nights }} Malam
                                </span>

                            </div>

                            <hr class="my-3">

                            <small class="text-muted">
                                Mulai dari
                            </small>

                            <h4 class="price-text mt-1 mb-3">
                                Rp{{ number_format($package->price ?? 0, 0, ',', '.') }}
                            </h4>

                            <a href="{{ route('packages.show', $package->slug) }}"
                               class="btn btn-outline-custom w-100">
                                Lihat Detail Paket
                                <i class="fa-solid fa-arrow-right ms-1"></i>
                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12 text-center py-5">

                    <i class="fa-solid fa-suitcase fs-1 text-secondary mb-3"></i>

                    <h5 class="fw-bold">
                        Belum Ada Paket Wisata
                    </h5>

                    <p class="text-muted mb-0">
                        Paket wisata akan ditampilkan di sini.
                    </p>

                </div>

            @endforelse

        </div>

    </div>
</section>

{{-- KEUNGGULAN --}}
<section class="section-spacing feature-section">
    <div class="container">

        <div class="text-center mb-5">

            <span class="section-label">
                Mengapa memilih kami?
            </span>

            <h2 class="section-title mt-2">
                Nikmati Kemudahan Berwisata
            </h2>

            <p class="section-description">
                Semua informasi perjalanan dalam satu platform.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-4">
                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="fa-solid fa-map-location-dot"></i>
                    </div>

                    <h5>Informasi Destinasi</h5>

                    <p>
                        Temukan informasi berbagai destinasi wisata
                        beserta lokasi dan harga tiketnya.
                    </p>

                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="fa-solid fa-route"></i>
                    </div>

                    <h5>Paket Wisata Menarik</h5>

                    <p>
                        Pilih paket perjalanan sesuai kebutuhan
                        dan rencana liburanmu.
                    </p>

                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="fa-solid fa-ticket"></i>
                    </div>

                    <h5>Pemesanan Mudah</h5>

                    <p>
                        Lakukan pemesanan paket wisata dan pantau
                        statusnya melalui akun wisatawan.
                    </p>

                </div>
            </div>

        </div>

    </div>
</section>

{{-- CTA --}}
<section class="pb-5">
    <div class="container">

        <div class="cta-section text-center">

            <i class="fa-solid fa-earth-asia fs-1 mb-3"></i>

            <h2>
                Siap Memulai Petualanganmu?
            </h2>

            <p class="mt-3 mb-4">
                Temukan destinasi favorit dan rencanakan perjalanan
                wisata yang berkesan sekarang juga.
            </p>

            @guest

                <a href="{{ route('register') }}"
                   class="btn hero-button">
                    Daftar Sekarang
                    <i class="fa-solid fa-arrow-right ms-2"></i>
                </a>

                <a href="{{ route('login.wisatawan') }}"
                   class="btn hero-outline-button ms-2">
                    Masuk
                </a>

            @else

                <a href="#paket" class="btn hero-button">
                    Jelajahi Paket Wisata
                    <i class="fa-solid fa-arrow-right ms-2"></i>
                </a>

            @endguest

        </div>

    </div>
</section>

@endsection
