
@extends('layouts.app')

@section('content')
<div class="container py-5">

    {{-- Header Dashboard --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h3 class="fw-bold">
                Selamat Datang, {{ auth()->user()->name }}!
            </h3>

            <p class="text-muted mb-0">
                Selamat datang di Dashboard Wisatawan.
                Temukan destinasi dan paket wisata menarik untuk perjalanan Anda.
            </p>
        </div>
    </div>

    {{-- Statistik Pemesanan --}}
    <div class="row g-4 mb-4">

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Total Pemesanan</p>
                            <h2 class="fw-bold mb-0">
                                {{ $totalPemesanan }}
                            </h2>
                        </div>

                        <i class="fas fa-calendar-check fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Menunggu</p>
                            <h2 class="fw-bold mb-0">
                                {{ $pemesananMenunggu }}
                            </h2>
                        </div>

                        <i class="fas fa-clock fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Diterima</p>
                            <h2 class="fw-bold mb-0">
                                {{ $pemesananDiterima }}
                            </h2>
                        </div>

                        <i class="fas fa-check-circle fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Selesai</p>
                            <h2 class="fw-bold mb-0">
                                {{ $pemesananSelesai }}
                            </h2>
                        </div>

                        <i class="fas fa-flag-checkered fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Menu Destinasi dan Paket --}}
    <div class="row g-4 mb-4">

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <i class="fas fa-map-marked-alt fa-2x text-success mb-3"></i>

                    <h5 class="fw-bold">Destinasi Wisata</h5>

                    <p class="text-muted">
                        Jelajahi berbagai destinasi wisata menarik.
                    </p>

                    <a href="{{ route('destinations.index') }}"
                       class="btn btn-success">
                        Lihat Destinasi
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <i class="fas fa-suitcase-rolling fa-2x text-success mb-3"></i>

                    <h5 class="fw-bold">Paket Wisata</h5>

                    <p class="text-muted">
                        Temukan paket perjalanan sesuai kebutuhan Anda.
                    </p>

                    <a href="{{ route('packages.index') }}"
                       class="btn btn-success">
                        Lihat Paket
                    </a>
                </div>
            </div>
        </div>

    </div>

    {{-- Riwayat Pemesanan Terbaru --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <div>
                    <h5 class="fw-bold mb-1">Pemesanan Terbaru</h5>
                    <p class="text-muted mb-0">
                        Lima aktivitas pemesanan terakhir Anda.
                    </p>
                </div>

                <a href="{{ route('wisatawan.bookings.index') }}"
                   class="btn btn-outline-success">
                    Lihat Semua
                </a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Kode Pemesanan</th>
                            <th>Paket Wisata</th>
                            <th>Tanggal</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pemesananTerbaru as $booking)
                            @php
                                $statusClass = match($booking->status) {
                                    'menunggu' => 'bg-warning text-dark',
                                    'diproses' => 'bg-info text-dark',
                                    'diterima' => 'bg-success',
                                    'ditolak' => 'bg-danger',
                                    'selesai' => 'bg-secondary',
                                    'dibatalkan' => 'bg-dark',
                                    default => 'bg-light text-dark',
                                };
                            @endphp

                            <tr>
                                <td class="fw-semibold">
                                    {{ $booking->booking_code }}
                                </td>

                                <td>
                                    {{ $booking->package->name ?? 'Paket tidak tersedia' }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($booking->departure_date)->format('d M Y') }}
                                </td>

                                <td class="fw-semibold text-success">
                                    Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                </td>

                                <td>
                                    <span class="badge {{ $statusClass }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    Belum ada pemesanan paket wisata.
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
