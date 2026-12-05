
@extends('layouts.app')

@section('title', 'Dashboard Wisatawan')

@section('content')
<style>
    .dashboard-hero {
        position: relative;
        overflow: hidden;
        padding: 42px;
        border-radius: 24px;
        color: white;
        background: linear-gradient(120deg, #064e4b, #0d9488);
    }

    .dashboard-hero::before,
    .dashboard-hero::after {
        content: '';
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .07);
    }

    .dashboard-hero::before {
        width: 250px;
        height: 250px;
        right: -55px;
        top: -120px;
    }

    .dashboard-hero::after {
        width: 180px;
        height: 180px;
        right: 130px;
        bottom: -125px;
    }

    .hero-content {
        position: relative;
        z-index: 1;
    }

    .hero-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        margin-bottom: 18px;
        border-radius: 50px;
        background: rgba(255,255,255,.14);
        font-size: 12px;
        font-weight: 600;
    }

    .hero-title {
        font-size: clamp(25px, 4vw, 34px);
        font-weight: 800;
        margin-bottom: 12px;
    }

    .hero-description {
        max-width: 570px;
        color: rgba(255,255,255,.82);
        line-height: 1.8;
        margin-bottom: 24px;
    }

    .hero-button {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 12px 20px;
        border-radius: 10px;
        background: white;
        color: #08766e;
        text-decoration: none;
        font-weight: 700;
        transition: .2s;
    }

    .hero-button:hover {
        background: #e6fffb;
        color: #064e4b;
        transform: translateY(-2px);
    }

    .hero-icon {
        position: absolute;
        right: 7%;
        top: 50%;
        transform: translateY(-50%);
        width: 145px;
        height: 145px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 35px;
        background: rgba(255,255,255,.12);
        border: 1px solid rgba(255,255,255,.18);
        color: white;
        font-size: 65px;
        z-index: 1;
    }

    .section-heading {
        font-size: 19px;
        font-weight: 800;
        color: #173b39;
        margin-bottom: 5px;
    }

    .section-description {
        color: #84918f;
        font-size: 13px;
        margin-bottom: 0;
    }

    .stat-card {
        height: 100%;
        padding: 22px;
        background: white;
        border: 1px solid #edf2f1;
        border-radius: 18px;
        box-shadow: 0 5px 20px rgba(0,0,0,.035);
        transition: .25s;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0,0,0,.07);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        font-size: 20px;
    }

    .stat-number {
        font-size: 29px;
        font-weight: 800;
        color: #173b39;
        margin: 18px 0 4px;
    }

    .stat-label {
        color: #84918f;
        font-size: 13px;
        margin: 0;
    }

    .stat-total .stat-icon {
        background: #e0f2f1;
        color: #0d9488;
    }

    .stat-waiting .stat-icon {
        background: #fff4d9;
        color: #d69b19;
    }

    .stat-accepted .stat-icon {
        background: #e0edff;
        color: #3678c9;
    }

    .stat-completed .stat-icon {
        background: #e1f5e9;
        color: #24945a;
    }

    .quick-card {
        display: flex;
        align-items: center;
        gap: 18px;
        height: 100%;
        padding: 24px;
        border: 1px solid #edf2f1;
        border-radius: 18px;
        background: white;
        box-shadow: 0 5px 20px rgba(0,0,0,.035);
        transition: .25s;
    }

    .quick-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0,0,0,.07);
    }

    .quick-icon {
        flex-shrink: 0;
        width: 58px;
        height: 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
        background: #e0f2f1;
        color: #0d9488;
        font-size: 25px;
    }

    .quick-content {
        flex: 1;
    }

    .quick-content h5 {
        font-size: 16px;
        font-weight: 800;
        color: #173b39;
        margin-bottom: 6px;
    }

    .quick-content p {
        font-size: 13px;
        color: #84918f;
        margin-bottom: 12px;
    }

    .quick-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #0d9488;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
    }

    .quick-link:hover {
        color: #064e4b;
    }

    .dashboard-panel {
        background: white;
        border: 1px solid #edf2f1;
        border-radius: 18px;
        box-shadow: 0 5px 20px rgba(0,0,0,.035);
        overflow: hidden;
    }

    .panel-header {
        padding: 23px 25px;
        border-bottom: 1px solid #edf2f1;
    }

    .panel-body {
        padding: 20px 25px;
    }

    .booking-table {
        margin-bottom: 0;
    }

    .booking-table thead th {
        padding: 13px 15px;
        background: #f7faf9;
        color: #84918f;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
        border-bottom: 1px solid #edf2f1;
        white-space: nowrap;
    }

    .booking-table tbody td {
        padding: 17px 15px;
        color: #526360;
        font-size: 13px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f3f2;
    }

    .booking-table tbody tr:last-child td {
        border-bottom: none;
    }

    .booking-code {
        color: #173b39;
        font-weight: 700;
    }

    .booking-package {
        color: #173b39;
        font-weight: 600;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 11px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-menunggu {
        background: #fff4d9;
        color: #a87508;
    }

    .status-diterima {
        background: #e1f5e9;
        color: #21834e;
    }

    .status-ditolak {
        background: #fee8e7;
        color: #c43e38;
    }

    .status-selesai {
        background: #e9edf2;
        color: #586575;
    }

    .status-dibatalkan {
        background: #eeeeee;
        color: #555;
    }

    .status-default {
        background: #edf2f1;
        color: #526360;
    }

    .empty-state {
        padding: 45px 20px;
        text-align: center;
    }

    .empty-state-icon {
        width: 65px;
        height: 65px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        border-radius: 20px;
        background: #e0f2f1;
        color: #0d9488;
        font-size: 27px;
    }

    .empty-state h6 {
        font-weight: 800;
        color: #173b39;
    }

    .empty-state p {
        color: #84918f;
        font-size: 13px;
    }

    .btn-dashboard-outline {
        border: 1px solid #0d9488;
        color: #0d9488;
        border-radius: 9px;
        padding: 9px 15px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s;
    }

    .btn-dashboard-outline:hover {
        background: #0d9488;
        color: white;
    }

    @media (max-width: 767px) {
        .dashboard-hero {
            padding: 30px 24px;
        }

        .hero-icon {
            display: none;
        }

        .stat-card {
            padding: 18px;
        }

        .quick-card {
            padding: 19px;
        }

        .panel-header,
        .panel-body {
            padding: 18px;
        }
    }
</style>

<div class="container py-4">

    {{-- Hero Dashboard --}}
    <div class="dashboard-hero mb-4">
        <div class="hero-content">
            <div class="hero-label">
                <i class="fas fa-compass"></i>
                DASHBOARD WISATAWAN
            </div>

            <h2 class="hero-title">
                Selamat Datang, {{ auth()->user()->name }}!
            </h2>

            <p class="hero-description">
                Siap untuk petualangan berikutnya?
                Jelajahi destinasi menarik dan temukan paket wisata
                terbaik untuk pengalaman perjalanan yang menyenangkan.
            </p>

            <a href="{{ route('destinations.index') }}" class="hero-button">
                Jelajahi Destinasi
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="hero-icon">
            <i class="fas fa-mountain-sun"></i>
        </div>
    </div>

    {{-- Statistik Pemesanan --}}
    <div class="mb-4">
        <div class="mb-3">
            <h5 class="section-heading">Ringkasan Pemesanan</h5>
            <p class="section-description">
                Pantau aktivitas pemesanan perjalanan Anda.
            </p>
        </div>

        <div class="row g-3">
            <div class="col-6 col-lg-3">
                <div class="stat-card stat-total">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h3 class="stat-number">{{ $totalPemesanan }}</h3>
                    <p class="stat-label">Total Pemesanan</p>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="stat-card stat-waiting">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3 class="stat-number">{{ $pemesananMenunggu }}</h3>
                    <p class="stat-label">Menunggu</p>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="stat-card stat-accepted">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3 class="stat-number">{{ $pemesananDiterima }}</h3>
                    <p class="stat-label">Diterima</p>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="stat-card stat-completed">
                    <div class="stat-icon">
                        <i class="fas fa-flag-checkered"></i>
                    </div>
                    <h3 class="stat-number">{{ $pemesananSelesai }}</h3>
                    <p class="stat-label">Selesai</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Menu Cepat --}}
    <div class="mb-4">
        <div class="mb-3">
            <h5 class="section-heading">Jelajahi Wisata</h5>
            <p class="section-description">
                Temukan pengalaman perjalanan yang sesuai dengan keinginan Anda.
            </p>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="quick-card">
                    <div class="quick-icon">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>

                    <div class="quick-content">
                        <h5>Destinasi Wisata</h5>
                        <p>Temukan tempat wisata menarik untuk dikunjungi.</p>

                        <a href="{{ route('destinations.index') }}" class="quick-link">
                            Lihat Destinasi
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="quick-card">
                    <div class="quick-icon">
                        <i class="fas fa-suitcase-rolling"></i>
                    </div>

                    <div class="quick-content">
                        <h5>Paket Wisata</h5>
                        <p>Pilih paket perjalanan sesuai kebutuhan Anda.</p>

                        <a href="{{ route('packages.index') }}" class="quick-link">
                            Lihat Paket
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Pemesanan Terbaru --}}
    <div class="dashboard-panel">
        <div class="panel-header d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h5 class="section-heading mb-1">Pemesanan Terbaru</h5>
                <p class="section-description">
                    Lima aktivitas pemesanan terakhir Anda.
                </p>
            </div>

            <a href="{{ route('wisatawan.bookings.index') }}"
               class="btn-dashboard-outline">
                Lihat Semua
                <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="panel-body p-0">
            <div class="table-responsive">
                <table class="table booking-table align-middle">
                    <thead>
                        <tr>
                            <th>Kode Pemesanan</th>
                            <th>Paket Wisata</th>
                            <th>Tanggal Keberangkatan</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pemesananTerbaru as $booking)
                            @php
                                $statusClass = match($booking->status) {
                                    'menunggu' => 'status-menunggu',
                                    'diterima' => 'status-diterima',
                                    'ditolak' => 'status-ditolak',
                                    'selesai' => 'status-selesai',
                                    'dibatalkan' => 'status-dibatalkan',
                                    default => 'status-default',
                                };
                            @endphp

                            <tr>
                                <td>
                                    <span class="booking-code">
                                        {{ $booking->booking_code }}
                                    </span>
                                </td>

                                <td>
                                    <span class="booking-package">
                                        {{ $booking->package->name ?? 'Paket tidak tersedia' }}
                                    </span>
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($booking->departure_date)->format('d M Y') }}
                                </td>

                                <td class="fw-bold text-success">
                                    Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                </td>

                                <td>
                                    <span class="status-badge {{ $statusClass }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <div class="empty-state-icon">
                                            <i class="fas fa-calendar-xmark"></i>
                                        </div>

                                        <h6>Belum Ada Pemesanan</h6>

                                        <p>
                                            Anda belum memiliki pemesanan paket wisata.
                                            Mulai rencanakan perjalanan Anda sekarang.
                                        </p>

                                        <a href="{{ route('packages.index') }}"
                                           class="btn btn-success btn-sm px-3">
                                            Jelajahi Paket Wisata
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
