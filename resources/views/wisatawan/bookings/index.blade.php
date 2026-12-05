
@extends('layouts.app')

@section('title', 'Riwayat Pemesanan')

@section('content')

<style>
    .booking-hero {
        position: relative;
        overflow: hidden;
        padding: 65px 0;
        color: white;
        background: linear-gradient(120deg, #064e4b, #0d9488, #14b8a6);
    }

    .booking-hero::before,
    .booking-hero::after {
        content: '';
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
    }

    .booking-hero::before {
        width: 280px;
        height: 280px;
        top: -130px;
        right: -50px;
    }

    .booking-hero::after {
        width: 200px;
        height: 200px;
        bottom: -120px;
        left: -50px;
    }

    .booking-hero .container {
        position: relative;
        z-index: 1;
    }

    .booking-label {
        display: inline-block;
        padding: 8px 16px;
        border-radius: 30px;
        background: rgba(255,255,255,.15);
        border: 1px solid rgba(255,255,255,.2);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .booking-card {
        background: white;
        border: 1px solid #f1f5f9;
        border-radius: 20px;
        box-shadow: 0 8px 25px rgba(15,23,42,.04);
        transition: all .3s ease;
    }

    .booking-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 35px rgba(15,118,110,.09);
    }

    .booking-code {
        color: #0d9488;
        font-size: 15px;
        font-weight: 800;
        letter-spacing: .3px;
    }

    .booking-package {
        font-size: 20px;
        font-weight: 800;
        color: #1e293b;
    }

    .booking-info {
        height: 100%;
        padding: 17px;
        border-radius: 14px;
        background: #f8fafc;
    }

    .booking-info small {
        display: block;
        color: #94a3b8;
        font-size: 12px;
        margin-bottom: 7px;
    }

    .booking-info strong {
        color: #334155;
        font-size: 14px;
    }

    .booking-info .price {
        color: #0d9488;
        font-size: 17px;
        font-weight: 800;
    }

    .booking-divider {
        border-top: 1px solid #f1f5f9;
        margin: 22px 0;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 13px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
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

    .booking-action .btn {
        padding: 10px 17px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        transition: all .2s ease;
    }

    .booking-action .btn:hover {
        transform: translateY(-2px);
    }

    .booking-empty {
        padding: 65px 20px;
        border: 1px dashed #cbd5e1;
        border-radius: 22px;
        background: white;
    }

    .empty-icon {
        width: 90px;
        height: 90px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 22px;
        border-radius: 25px;
        background: #ccfbf1;
        color: #0d9488;
        font-size: 38px;
    }

    @media (max-width: 767px) {
        .booking-hero {
            padding: 50px 0;
        }

        .booking-package {
            font-size: 18px;
        }

        .booking-info {
            padding: 13px;
        }
    }
</style>

<!-- Hero -->
<section class="booking-hero">
    <div class="container">
        <span class="booking-label">
            <i class="fas fa-ticket-alt me-2"></i>
            PEMESANAN SAYA
        </span>

        <h1 class="fw-bold mt-3 mb-2">
            Riwayat Pemesanan
        </h1>

        <p class="mb-0" style="color: rgba(255,255,255,.85);">
            Pantau seluruh pemesanan paket wisata Anda dengan mudah.
        </p>
    </div>
</section>

<!-- Daftar Pemesanan -->
<section class="py-5" style="background: #f8fafc;">
    <div class="container">

        <!-- Notifikasi -->
        @if(session('success'))
            <div class="alert alert-success border-0 rounded-3 shadow-sm mb-4">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger border-0 rounded-3 shadow-sm mb-4">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
            </div>
        @endif

        <!-- Header Daftar -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h4 class="fw-bold mb-1">Daftar Pemesanan</h4>
                <p class="text-muted mb-0">
                    Informasi perjalanan yang pernah Anda pesan.
                </p>
            </div>

            <a href="{{ route('packages.index') }}"
               class="btn btn-success rounded-3 fw-semibold px-3 py-2">
                <i class="fas fa-plus me-2"></i>
                Pesan Paket Wisata
            </a>
        </div>

        @forelse($bookings as $booking)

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

            <div class="booking-card mb-4">
                <div class="p-4">

                    <!-- Kode dan Status -->
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

                        <div>
                            <small class="text-muted d-block mb-1">
                                KODE PEMESANAN
                            </small>

                            <div class="booking-code">
                                <i class="fas fa-receipt me-2"></i>
                                {{ $booking->booking_code }}
                            </div>
                        </div>

                        <span class="status-badge {{ $statusConfig['class'] }}">
                            <i class="fas {{ $statusConfig['icon'] }}"></i>
                            {{ $statusConfig['label'] }}
                        </span>

                    </div>

                    <div class="booking-divider"></div>

                    <!-- Nama Paket -->
                    <div class="mb-4">
                        <small class="text-muted d-block mb-2">
                            PAKET WISATA
                        </small>

                        <h5 class="booking-package mb-0">
                            {{ $booking->package->name ?? 'Paket tidak tersedia' }}
                        </h5>
                    </div>

                    <!-- Informasi Pemesanan -->
                    <div class="row g-3">

                        <div class="col-md-4">
                            <div class="booking-info">
                                <small>
                                    <i class="far fa-calendar-alt me-1"></i>
                                    Tanggal Keberangkatan
                                </small>

                                <strong>
                                    {{ \Carbon\Carbon::parse($booking->departure_date)->format('d M Y') }}
                                </strong>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="booking-info">
                                <small>
                                    <i class="fas fa-users me-1"></i>
                                    Jumlah Peserta
                                </small>

                                <strong>
                                    {{ $booking->participants }} Orang
                                </strong>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="booking-info">
                                <small>
                                    <i class="fas fa-wallet me-1"></i>
                                    Total Harga
                                </small>

                                <div class="price">
                                    Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Tombol Aksi -->
                    <div class="booking-divider"></div>

                    <div class="booking-action d-flex flex-wrap gap-2">

                        <a href="{{ route('wisatawan.bookings.show', $booking->id) }}"
                           class="btn btn-outline-success">
                            <i class="fas fa-eye me-2"></i>
                            Lihat Detail
                        </a>

                        @if($booking->status === 'menunggu')
                            <form action="{{ route('wisatawan.bookings.cancel', $booking->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Apakah kamu yakin ingin membatalkan pemesanan ini?')">
                                @csrf

                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="fas fa-times me-2"></i>
                                    Batalkan Pemesanan
                                </button>
                            </form>
                        @endif

                    </div>

                </div>
            </div>

        @empty

            <!-- Tampilan Kosong -->
            <div class="booking-empty text-center shadow-sm">
                <div class="empty-icon">
                    <i class="fas fa-calendar-xmark"></i>
                </div>

                <h4 class="fw-bold mb-2">
                    Belum Ada Pemesanan
                </h4>

                <p class="text-muted mx-auto mb-4"
                   style="max-width: 430px;">
                    Anda belum memiliki riwayat pemesanan paket wisata.
                    Yuk, temukan perjalanan menarik berikutnya!
                </p>

                <a href="{{ route('packages.index') }}"
                   class="btn btn-success rounded-3 fw-semibold px-4 py-3">
                    <i class="fas fa-compass me-2"></i>
                    Jelajahi Paket Wisata
                </a>
            </div>

        @endforelse

        <!-- Pagination -->
        @if($bookings->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $bookings->links() }}
            </div>
        @endif

    </div>
</section>

@endsection
