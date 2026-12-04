
@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="mb-4">
        <h3 class="fw-bold">Dashboard</h3>
        <p class="text-muted mb-0">
            Selamat datang di halaman Administrator Sistem Informasi Pariwisata.
        </p>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Statistik --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Destinasi</p>
                            <h3 class="fw-bold mb-0">{{ $totalDestinasi }}</h3>
                        </div>
                        <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                            <i class="fas fa-map-marked-alt text-primary fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Paket Wisata</p>
                            <h3 class="fw-bold mb-0">{{ $totalPaket }}</h3>
                        </div>
                        <div class="rounded-circle bg-success bg-opacity-10 p-3">
                            <i class="fas fa-suitcase-rolling text-success fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Wisatawan</p>
                            <h3 class="fw-bold mb-0">{{ $totalWisatawan }}</h3>
                        </div>
                        <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                            <i class="fas fa-users text-warning fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Pemesanan</p>
                            <h3 class="fw-bold mb-0">{{ $totalPemesanan }}</h3>
                        </div>
                        <div class="rounded-circle bg-danger bg-opacity-10 p-3">
                            <i class="fas fa-clipboard-list text-danger fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Pemesanan Terbaru --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Pemesanan Terbaru</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Kode Pemesanan</th>
                            <th>Wisatawan</th>
                            <th>Paket Wisata</th>
                            <th>Jumlah Peserta</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pemesananTerbaru as $pemesanan)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $pemesanan->booking_code }}
                                </td>

                                <td>
                                    {{ $pemesanan->user->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $pemesanan->package->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $pemesanan->participants }} orang
                                </td>

                                <td>
                                    Rp{{ number_format($pemesanan->total_price, 0, ',', '.') }}
                                </td>

                                <td>
                                    @php
                                        $statusClass = match($pemesanan->status) {
                                            'menunggu' => 'bg-warning text-dark',
                                            'dikonfirmasi' => 'bg-success',
                                            'ditolak' => 'bg-danger',
                                            'selesai' => 'bg-primary',
                                            default => 'bg-secondary',
                                        };
                                    @endphp

                                    <span class="badge {{ $statusClass }}">
                                        {{ ucfirst($pemesanan->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                    Belum ada pemesanan wisata.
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
