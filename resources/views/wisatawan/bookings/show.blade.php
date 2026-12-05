
@extends('layouts.app')

@section('title', 'Detail Pemesanan')

@section('content')

<style>
    .detail-hero {
        position: relative;
        overflow: hidden;
        padding: 55px 0;
        color: white;
        background: linear-gradient(120deg, #064e4b, #0d9488, #14b8a6);
    }

    .detail-hero::before,
    .detail-hero::after {
        content: '';
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
    }

    .detail-hero::before {
        width: 280px;
        height: 280px;
        top: -140px;
        right: -50px;
    }

    .detail-hero::after {
        width: 200px;
        height: 200px;
        bottom: -120px;
        left: -50px;
    }

    .detail-hero .container {
        position: relative;
        z-index: 1;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #0d9488;
        font-weight: 700;
        text-decoration: none;
        transition: .2s;
    }

    .back-link:hover {
        color: #0f766e;
        transform: translateX(-3px);
    }

    .detail-card {
        background: white;
        border: 1px solid #f1f5f9;
        border-radius: 22px;
        box-shadow: 0 10px 35px rgba(15,23,42,.05);
    }

    .detail-code {
        color: #0d9488;
        font-size: 18px;
        font-weight: 800;
    }

    .detail-package {
        font-size: 23px;
        font-weight: 800;
        color: #1e293b;
    }

    .detail-section-title {
        font-size: 16px;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 20px;
    }

    .detail-info {
        height: 100%;
        padding: 20px;
        border-radius: 15px;
        background: #f8fafc;
    }

    .detail-info small {
        display: block;
        color: #94a3b8;
        font-size: 12px;
        margin-bottom: 8px;
    }

    .detail-info strong {
        color: #334155;
        font-size: 15px;
    }

    .detail-info .total-price {
        color: #0d9488;
        font-size: 21px;
        font-weight: 800;
    }

    .detail-note {
        padding: 20px;
        border-radius: 15px;
        background: #f8fafc;
        color: #475569;
        line-height: 1.8;
        min-height: 75px;
        overflow-wrap: anywhere;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 15px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-menunggu {
        color: #92400e;
        background: #fef3c7;
    }

    .status-diterima {
        color: #166534;
        background: #dcfce7;
    }

    .status-ditolak {
        color: #991b1b;
        background: #fee2e2;
    }

    .status-selesai {
        color: #334155;
        background: #e2e8f0;
    }

    .status-dibatalkan {
        color: #475569;
        background: #f1f5f9;
    }

    .detail-divider {
        border-top: 1px solid #f1f5f9;
        margin: 28px 0;
    }

    .detail-action .btn {
        padding: 12px 20px;
        border-radius: 11px;
        font-weight: 700;
    }

    @media(max-width: 767px) {
        .detail-hero {
            padding: 40px 0;
        }

        .detail-card .card-body {
            padding: 22px !important;
        }

        .detail-package {
            font-size: 19px;
        }
    }
</style>

@php
    $statusConfig = match($booking->status) {
        'menunggu' => [
            'class' => 'status-menunggu',
            'icon' => 'fa-clock',
            'label' => 'Menunggu',
        ],
        'diterima' => [
            'class' => 'status-diterima',
            'icon' => 'fa-check-circle',
            'label' => 'Diterima',
        ],
        'ditolak' => [
            'class' => 'status-ditolak',
            'icon' => 'fa-times-circle',
            'label' => 'Ditolak',
        ],
        'selesai' => [
            'class' => 'status-selesai',
            'icon' => 'fa-flag-checkered',
            'label' => 'Selesai',
        ],
        'dibatalkan' => [
            'class' => 'status-dibatalkan',
            'icon' => 'fa-ban',
            'label' => 'Dibatalkan',
        ],
        default => [
            'class' => 'status-dibatalkan',
            'icon' => 'fa-info-circle',
            'label' => ucfirst($booking->status),
        ],
    };
@endphp

<!-- Hero -->
<section class="detail-hero">
    <div class="container">
        <span class="small fw-bold" style="letter-spacing: 1px; color: rgba(255,255,255,.8);">
            <i class="fas fa-ticket-alt me-2"></i>
            INFORMASI PEMESANAN
        </span>

        <h1 class="fw-bold mt-3 mb-2">
            Detail Pemesanan
        </h1>

        <p class="mb-0" style="color: rgba(255,255,255,.85);">
            Lihat informasi lengkap paket wisata yang telah Anda pesan.
        </p>
    </div>
</section>

<section class="py-5" style="background: #f8fafc;">
    <div class="container">

        <!-- Kembali -->
        <a href="{{ route('wisatawan.bookings.index') }}"
           class="back-link mb-4">
            <i class="fas fa-arrow-left"></i>
            Kembali ke Riwayat
        </a>

        <!-- Notifikasi -->
        @if(session('error'))
            <div class="alert alert-danger border-0 rounded-3 shadow-sm mt-3">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
            </div>
        @endif

        <div class="detail-card mt-3">
            <div class="card-body p-4 p-lg-5">

                <!-- Header Detail -->
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

                    <div>
                        <small class="text-muted d-block mb-2">
                            KODE PEMESANAN
                        </small>

                        <div class="detail-code">
                            <i class="fas fa-receipt me-2"></i>
                            {{ $booking->booking_code }}
                        </div>
                    </div>

                    <span class="status-badge {{ $statusConfig['class'] }}">
                        <i class="fas {{ $statusConfig['icon'] }}"></i>
                        {{ $statusConfig['label'] }}
                    </span>

                </div>

                <div class="detail-divider"></div>

                <!-- Paket Wisata -->
                <div class="mb-4">
                    <small class="text-muted fw-semibold">
                        PAKET WISATA
                    </small>

                    <h3 class="detail-package mt-2 mb-0">
                        {{ $booking->package->name ?? 'Paket tidak tersedia' }}
                    </h3>
                </div>

                <!-- Informasi Pemesanan -->
                <h6 class="detail-section-title">
                    <i class="fas fa-clipboard-list me-2 text-success"></i>
                    Informasi Pemesanan
                </h6>

                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="detail-info">
                            <small>
                                <i class="far fa-calendar-alt me-1"></i>
                                Tanggal Keberangkatan
                            </small>

                            <strong>
                                {{ \Carbon\Carbon::parse($booking->departure_date)->format('d M Y') }}
                            </strong>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-info">
                            <small>
                                <i class="fas fa-users me-1"></i>
                                Jumlah Peserta
                            </small>

                            <strong>
                                {{ $booking->participants }} Orang
                            </strong>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-info">
                            <small>
                                <i class="fas fa-tag me-1"></i>
                                Harga Per Orang
                            </small>

                            <strong>
                                Rp {{ number_format($booking->price_per_person, 0, ',', '.') }}
                            </strong>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-info">
                            <small>
                                <i class="fas fa-wallet me-1"></i>
                                Total Harga
                            </small>

                            <div class="total-price">
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>

                </div>

                <div class="detail-divider"></div>

                <!-- Catatan Pemesan -->
                <h6 class="detail-section-title">
                    <i class="fas fa-comment-alt me-2 text-success"></i>
                    Catatan Pemesan
                </h6>

                <div class="detail-note">
                    {{ $booking->notes ?: 'Tidak ada catatan dari pemesan.' }}
                </div>

                <!-- Catatan Admin -->
                <h6 class="detail-section-title mt-4">
                    <i class="fas fa-user-shield me-2 text-success"></i>
                    Catatan Admin
                </h6>

                <div class="detail-note">
                    {{ $booking->admin_notes ?: 'Belum ada catatan dari admin.' }}
                </div>

                <!-- Pembatalan -->
                @if($booking->status === 'menunggu')
                    <div class="detail-divider"></div>

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div>
                            <h6 class="fw-bold mb-1">
                                Ingin membatalkan pemesanan?
                            </h6>

                            <small class="text-muted">
                                Pemesanan yang masih menunggu dapat dibatalkan.
                            </small>
                        </div>

                        <form action="{{ route('wisatawan.bookings.cancel', $booking->id) }}"
                              method="POST"
                              onsubmit="return confirm('Apakah kamu yakin ingin membatalkan pemesanan ini?')">

                            @csrf

                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-times me-2"></i>
                                Batalkan Pemesanan
                            </button>
                        </form>
                    </div>
                @endif

                <!-- Kembali -->
                <div class="detail-action mt-4">
                    <a href="{{ route('wisatawan.bookings.index') }}"
                       class="btn btn-outline-success">
                        <i class="fas fa-arrow-left me-2"></i>
                        Kembali ke Riwayat
                    </a>
                </div>

            </div>
        </div>

    </div>
</section>

@endsection
