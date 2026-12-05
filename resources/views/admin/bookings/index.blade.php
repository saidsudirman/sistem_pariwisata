
@extends('layouts.admin')

@section('title', 'Pengelolaan Pemesanan')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Pengelolaan Pemesanan</h4>
        <p class="text-muted mb-0">
            Kelola seluruh pemesanan paket wisata dari wisatawan.
        </p>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Statistik --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-2">Total Pemesanan</div>
                    <h3 class="fw-bold mb-0">{{ $totalBookings }}</h3>
                    <div class="text-muted small mt-2">
                        Seluruh pemesanan
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-2">Menunggu</div>
                    <h3 class="fw-bold text-warning mb-0">{{ $waitingBookings }}</h3>
                    <div class="text-muted small mt-2">
                        Perlu diperiksa
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-2">Diterima</div>
                    <h3 class="fw-bold text-success mb-0">{{ $acceptedBookings }}</h3>
                    <div class="text-muted small mt-2">
                        Pemesanan disetujui
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-2">Selesai</div>
                    <h3 class="fw-bold text-primary mb-0">{{ $completedBookings }}</h3>
                    <div class="text-muted small mt-2">
                        Perjalanan selesai
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Tabel Pemesanan --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h6 class="fw-bold mb-0">Daftar Pemesanan</h6>
            </div>
        </div>

        <div class="card-body">

            {{-- Pencarian dan Filter --}}
            <form action="{{ route('admin.bookings.index') }}"
                  method="GET"
                  class="row g-2 mb-4">

                <div class="col-md-5">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari kode, nama wisatawan, atau paket..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="menunggu"
                            {{ request('status') == 'menunggu' ? 'selected' : '' }}>
                            Menunggu
                        </option>
                        <option value="diterima"
                            {{ request('status') == 'diterima' ? 'selected' : '' }}>
                            Diterima
                        </option>
                        <option value="ditolak"
                            {{ request('status') == 'ditolak' ? 'selected' : '' }}>
                            Ditolak
                        </option>
                        <option value="dibatalkan"
                            {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>
                            Dibatalkan
                        </option>
                        <option value="selesai"
                            {{ request('status') == 'selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>
                    </select>
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-search me-1"></i> Cari
                    </button>

                    <a href="{{ route('admin.bookings.index') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>

            </form>

            {{-- Tabel --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Kode Pemesanan</th>
                            <th>Wisatawan</th>
                            <th>Paket Wisata</th>
                            <th>Peserta</th>
                            <th>Tanggal Berangkat</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($bookings as $booking)
                            <tr>
                                <td>
                                    {{ $bookings->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ $booking->booking_code }}
                                    </span>
                                </td>

                                <td>
                                    {{ $booking->user->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $booking->package->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $booking->participants }} orang
                                </td>

                                <td>
                                    {{ $booking->departure_date->format('d/m/Y') }}
                                </td>

                                <td class="fw-semibold">
                                    Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                </td>

                                <td>
                                    @php
                                        $statusClass = [
                                            'menunggu' => 'bg-warning text-dark',
                                            'diterima' => 'bg-success',
                                            'ditolak' => 'bg-danger',
                                            'dibatalkan' => 'bg-secondary',
                                            'selesai' => 'bg-primary',
                                        ];
                                    @endphp

                                    <span class="badge {{ $statusClass[$booking->status] ?? 'bg-secondary' }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('admin.bookings.show', $booking->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye me-1"></i>
                                        Detail
                                    </a>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <i class="fas fa-inbox fa-2x text-muted mb-3"></i>
                                    <p class="text-muted mb-0">
                                        Belum ada data pemesanan.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $bookings->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
