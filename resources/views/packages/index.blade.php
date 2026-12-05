
@extends('layouts.app')

@section('title', 'Jelajahi Paket Wisata')

@push('styles')
<style>
    /* HERO */
    .package-hero {
        background: linear-gradient(120deg, #064e4b, #0d9488);
        padding: 75px 0 85px;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .package-hero::before,
    .package-hero::after {
        content: '';
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
    }
    .package-image {
    position: relative;
    height: 285px;
    background: linear-gradient(135deg, #ccfbf1, #99f6e4);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

    .package-hero::before {
        width: 350px;
        height: 350px;
        right: -80px;
        top: -150px;
    }

    .package-hero::after {
        width: 200px;
        height: 200px;
        right: 30%;
        bottom: -130px;
    }

    .package-hero .container {
        position: relative;
        z-index: 1;
    }

    .hero-badge {
        display: inline-block;
        background: rgba(255,255,255,.15);
        border: 1px solid rgba(255,255,255,.2);
        padding: 9px 16px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .5px;
    }

    .package-hero h1 {
        font-size: clamp(30px, 4vw, 45px);
        font-weight: 800;
        letter-spacing: -1.5px;
    }

    .package-hero p {
        color: rgba(255,255,255,.8);
        font-size: 15px;
        line-height: 1.8;
        max-width: 620px;
    }

    /* SECTION */
    .package-section {
        padding: 65px 0 80px;
    }

    .section-heading {
        color: #172b3a;
        font-weight: 800;
        letter-spacing: -.8px;
    }

    .section-subtitle {
        color: #64748b;
        font-size: 14px;
    }

    /* PACKAGE CARD */
    .package-card {
        height: 100%;
        background: white;
        border: 1px solid #edf2f7;
        border-radius: 18px;
        overflow: hidden;
        transition: .3s ease;
    }

    .package-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 18px 40px rgba(15,23,42,.1);
    }

    .package-image {
        height: 220px;
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #ccfbf1, #99f6e4);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .package-image i {
        font-size: 65px;
        color: #0f766e;
        transition: .4s ease;
    }

    .package-card:hover .package-image i {
        transform: scale(1.12) rotate(-5deg);
    }

    .package-badge {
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

    .package-content {
        padding: 23px;
    }

    .package-name {
        color: #172b3a;
        font-size: 18px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .package-description {
        color: #64748b;
        font-size: 13px;
        line-height: 1.8;
        min-height: 47px;
    }

    .package-info {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        color: #64748b;
        font-size: 12px;
    }

    .package-info i {
        color: #0d9488;
    }

    .package-price-label {
        display: block;
        color: #94a3b8;
        font-size: 11px;
        margin-bottom: 3px;
    }

    .package-price {
        color: #0d9488;
        font-size: 19px;
        font-weight: 800;
    }

    .btn-package {
        display: block;
        width: 100%;
        background: #0d9488;
        color: white;
        border: 1px solid #0d9488;
        padding: 11px;
        border-radius: 9px;
        text-align: center;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        transition: .25s;
    }

    .btn-package:hover {
        background: #0f766e;
        border-color: #0f766e;
        color: white;
    }

    /* EMPTY */
    .empty-package {
        background: #f8fafc;
        border-radius: 18px;
        padding: 65px 20px;
    }

    .empty-package i {
        color: #94a3b8;
    }

    /* PAGINATION */
    .pagination {
        gap: 5px;
    }

    .pagination .page-link {
        border: none;
        border-radius: 8px;
        color: #0d9488;
        font-weight: 600;
        padding: 10px 15px;
    }

    .pagination .page-item.active .page-link {
        background: #0d9488;
        color: white;
    }

    .pagination .page-item.disabled .page-link {
        color: #94a3b8;
    }

    @media(max-width: 767px) {
        .package-hero {
            padding: 55px 0;
        }

        .package-section {
            padding: 45px 0 60px;
        }

        .package-image {
            height: 200px;
        }
    }
</style>
@endpush

@section('content')

{{-- HEADER --}}
<section class="package-hero">
    <div class="container">

        <span class="hero-badge mb-3">
            <i class="fa-solid fa-suitcase-rolling me-2"></i>
            PILIH PERJALANANMU
        </span>

        <h1 class="mt-3 mb-3">
            Jelajahi Paket Wisata
        </h1>

        <p class="mb-0">
            Temukan berbagai pilihan paket perjalanan menarik
            dan rencanakan liburan yang berkesan bersama kami.
        </p>

    </div>
</section>

{{-- DAFTAR PAKET --}}
<section class="package-section">
    <div class="container">

        <div class="mb-5">
            <span class="text-uppercase fw-bold small"
                  style="color: #0d9488; letter-spacing: 1px;">
                Perjalanan pilihan
            </span>

            <h2 class="section-heading mt-2">
                Semua Paket Wisata
            </h2>

            <p class="section-subtitle mb-0">
                Pilih paket perjalanan yang sesuai dengan kebutuhan dan anggaranmu.
            </p>
        </div>

        <div class="row g-4">

            @forelse($packages as $package)

                <div class="col-md-6 col-lg-4">

                    <div class="package-card">

<div class="package-image-badge">
    <i class="fas fa-star"></i>
    <span>Paket Wisata</span>
</div>

                        {{-- INFORMASI PAKET --}}
                        <div class="package-content">

                            <h5 class="package-name">
                                {{ $package->name }}
                            </h5>

                            <p class="package-description">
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

                            <div class="mb-3">
                                <span class="package-price-label">
                                    Harga per orang
                                </span>

                                <span class="package-price">
                                    Rp{{ number_format($package->price ?? 0, 0, ',', '.') }}
                                </span>
                            </div>

                            <a href="{{ route('packages.show', $package->slug) }}"
                               class="btn-package">
                                Lihat Detail
                                <i class="fa-solid fa-arrow-right ms-2"></i>
                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">
                    <div class="empty-package text-center">

                        <i class="fa-solid fa-suitcase-rolling fa-3x mb-3"></i>

                        <h5 class="fw-bold">
                            Belum Ada Paket Wisata
                        </h5>

                        <p class="text-muted mb-0">
                            Saat ini belum tersedia paket wisata.
                            Silakan kunjungi kembali nanti.
                        </p>

                    </div>
                </div>

            @endforelse

        </div>

        {{-- PAGINATION --}}
        @if($packages->hasPages())
            <div class="d-flex justify-content-center mt-5">
                {{ $packages->links() }}
            </div>
        @endif

    </div>
</section>

@endsection
