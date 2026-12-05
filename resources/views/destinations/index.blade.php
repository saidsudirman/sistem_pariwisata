
@extends('layouts.app')

@section('title', 'Jelajahi Destinasi Wisata')

@push('styles')
<style>
    .destination-hero {
        background: linear-gradient(120deg, #064e4b, #0d9488);
        padding: 75px 0 85px;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .destination-hero::after {
        content: '';
        position: absolute;
        width: 350px;
        height: 350px;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
        right: -80px;
        top: -150px;
    }

    .destination-hero .container {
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

    .destination-hero h1 {
        font-size: clamp(30px, 4vw, 45px);
        font-weight: 800;
        letter-spacing: -1.5px;
    }

    .destination-hero p {
        color: rgba(255,255,255,.8);
        font-size: 15px;
        max-width: 650px;
        line-height: 1.8;
    }

    .destination-section {
        padding: 65px 0 80px;
    }

    .section-heading {
        font-weight: 800;
        color: #172b3a;
        letter-spacing: -.8px;
    }

    .section-subtitle {
        color: #64748b;
        font-size: 14px;
    }

    .destination-card {
        height: 100%;
        background: white;
        border: 1px solid #edf2f7;
        border-radius: 18px;
        overflow: hidden;
        transition: .3s ease;
    }

    .destination-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 18px 40px rgba(15,23,42,.1);
    }

    .destination-image {
        height: 230px;
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #ccfbf1, #99f6e4);
    }

    .destination-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .5s ease;
    }

    .destination-card:hover .destination-image img {
        transform: scale(1.07);
    }

    .destination-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #0f766e;
    }

    .destination-placeholder i {
        font-size: 55px;
        margin-bottom: 12px;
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
        z-index: 2;
    }

    .destination-body {
        padding: 22px;
    }

    .destination-name {
        color: #172b3a;
        font-size: 18px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .destination-location {
        font-size: 12px;
        color: #64748b;
        margin-bottom: 15px;
    }

    .destination-description {
        color: #64748b;
        font-size: 13px;
        line-height: 1.8;
        min-height: 47px;
    }

    .destination-price-label {
        display: block;
        color: #94a3b8;
        font-size: 11px;
        margin-bottom: 3px;
    }

    .destination-price {
        color: #0d9488;
        font-size: 17px;
        font-weight: 800;
    }

    .btn-destination {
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

    .btn-destination:hover {
        background: #0f766e;
        border-color: #0f766e;
        color: white;
    }

    .empty-destination {
        background: #f8fafc;
        border-radius: 18px;
        padding: 65px 20px;
    }

    .empty-destination i {
        color: #94a3b8;
    }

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
        .destination-hero {
            padding: 55px 0;
        }

        .destination-section {
            padding: 45px 0 60px;
        }

        .destination-image {
            height: 210px;
        }
    }
</style>
@endpush

@section('content')

{{-- HEADER --}}
<section class="destination-hero">
    <div class="container">

        <span class="hero-badge mb-3">
            <i class="fa-solid fa-compass me-2"></i>
            JELAJAHI INDONESIA
        </span>

        <h1 class="mt-3 mb-3">
            Jelajahi Destinasi Wisata
        </h1>

        <p class="mb-0">
            Temukan keindahan alam, budaya, dan berbagai tempat menarik
            untuk pengalaman perjalanan yang berkesan.
        </p>

    </div>
</section>

{{-- DAFTAR DESTINASI --}}
<section class="destination-section">
    <div class="container">

        <div class="mb-5">
            <span class="text-uppercase fw-bold small"
                  style="color: #0d9488; letter-spacing: 1px;">
                Pilihan perjalanan
            </span>

            <h2 class="section-heading mt-2">
                Semua Destinasi
            </h2>

            <p class="section-subtitle mb-0">
                Temukan destinasi favorit untuk liburan berikutnya.
            </p>
        </div>

        <div class="row g-4">

            @forelse($destinations as $destination)

                <div class="col-md-6 col-lg-4">

                    <div class="destination-card">

                        {{-- FOTO DESTINASI --}}
                        <div class="destination-image">

                            @php
                                $destinationImage = $destination->images->first();
                            @endphp

                            @if($destinationImage && $destinationImage->image)

                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($destinationImage->image) }}"
                                    alt="{{ $destination->name }}"
                                    loading="lazy"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                >

                                <div class="destination-placeholder"
                                     style="display: none;">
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
                        <div class="destination-body">

                            <h5 class="destination-name">
                                {{ $destination->name }}
                            </h5>

                            <p class="destination-location">
                                <i class="fa-solid fa-location-dot me-1"></i>
                                {{ $destination->city ?? '-' }},
                                {{ $destination->province ?? '-' }}
                            </p>

                            <p class="destination-description">
                                {{ \Illuminate\Support\Str::limit($destination->description, 100) }}
                            </p>

                            <div class="mt-4 mb-3">
                                <span class="destination-price-label">
                                    Harga tiket masuk
                                </span>

                                <span class="destination-price">
                                    Rp{{ number_format($destination->ticket_price ?? 0, 0, ',', '.') }}
                                </span>
                            </div>

                            <a href="{{ route('destinations.show', $destination->slug) }}"
                               class="btn-destination">
                                Lihat Detail
                                <i class="fa-solid fa-arrow-right ms-2"></i>
                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">
                    <div class="empty-destination text-center">

                        <i class="fa-solid fa-map-location-dot fa-3x mb-3"></i>

                        <h5 class="fw-bold">
                            Belum Ada Destinasi
                        </h5>

                        <p class="text-muted mb-0">
                            Saat ini belum tersedia destinasi wisata.
                            Silakan kunjungi kembali nanti.
                        </p>

                    </div>
                </div>

            @endforelse

        </div>

        {{-- PAGINATION --}}
        @if($destinations->hasPages())
            <div class="d-flex justify-content-center mt-5">
                {{ $destinations->links() }}
            </div>
        @endif

    </div>
</section>

@endsection
