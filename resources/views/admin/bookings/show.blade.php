
@extends('layouts.admin')

@section('title', 'Detail Pemesanan')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1">Detail Pemesanan</h4>
            <p class="text-muted mb-0">
                Informasi lengkap pemesanan paket wisata.
            </p>
        </div>

        <a href="{{ route('admin.bookings.index') }}"
           class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>
            Kembali
        </a>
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

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Informasi Utama --}}
    <div class="row g-4">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Informasi Pemesanan</h6>
                </div>

                <div class="card-body">

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Kode Pemesanan</div>
                        <div class="col-md-8 fw-semibold">
                            {{ $booking->booking_code }}
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Nama Wisatawan</div>
                        <div class="col-md-8">
                            {{ $booking->user->name ?? '-' }}
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Paket Wisata</div>
                        <div class="col-md-8">
                            {{ $booking->package->name ?? '-' }}
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Jumlah Peserta</div>
                        <div class="col-md-8">
                            {{ $booking->participants }} orang
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Tanggal Keberangkatan</div>
                        <div class="col-md-8">
                            {{ $booking->departure_date->format('d F Y') }}
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Harga Per Orang</div>
                        <div class="col-md-8">
                            Rp {{ number_format($booking->price_per_person, 0, ',', '.') }}
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Total Harga</div>
                        <div class="col-md-8 fw-bold text-success">
                            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-4 text-muted">Tanggal Pemesanan</div>
                        <div class="col-md-8">
                            {{ $booking->created_at->format('d F Y, H:i') }}
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-4 text-muted">Catatan Wisatawan</div>
                        <div class="col-md-8">
                            {{ $booking->notes ?: 'Tidak ada catatan.' }}
                        </div>
                    </div>

                </div>
            </div>

            {{-- Destinasi --}}
            @if ($booking->package)
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">Destinasi Paket Wisata</h6>
                    </div>

                    <div class="card-body">
                        @forelse ($booking->package->destinations as $destination)
                            <div class="mb-2">
                                <i class="fas fa-map-marker-alt text-success me-2"></i>
                                {{ $destination->name }}
                            </div>
                        @empty
                            <p class="text-muted mb-0">
                                Tidak ada destinasi.
                            </p>
                        @endforelse
                    </div>
                </div>

                {{-- Itinerary --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">Jadwal Perjalanan</h6>
                    </div>

                    <div class="card-body">
                        @forelse ($booking->package->itineraries->sortBy(['day', 'time']) as $item)
                            <div class="border-start border-3 border-success ps-3 mb-3">
                                <div class="fw-semibold">
                                    Hari {{ $item->day }} - {{ $item->activity }}
                                </div>

                                @if ($item->time)
                                    <small class="text-muted">
                                        <i class="far fa-clock me-1"></i>
                                        {{ $item->time }}
                                    </small>
                                @endif

                                @if ($item->description)
                                    <p class="text-muted mb-0 mt-1">
                                        {{ $item->description }}
                                    </p>
                                @endif
                            </div>
                        @empty
                            <p class="text-muted mb-0">
                                Belum ada jadwal perjalanan.
                            </p>
                        @endforelse
                    </div>
                </div>
            @endif

        </div>

        {{-- Status dan Aksi --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Status Pemesanan</h6>
                </div>

                <div class="card-body">

                    @php
                        $statusClass = [
                            'menunggu' => 'bg-warning text-dark',
                            'diterima' => 'bg-success',
                            'ditolak' => 'bg-danger',
                            'dibatalkan' => 'bg-secondary',
                            'selesai' => 'bg-primary',
                        ];
                    @endphp

                    <div class="mb-3">
                        <span class="badge fs-6 {{ $statusClass[$booking->status] ?? 'bg-secondary' }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </div>

                    @if ($booking->status === 'menunggu')

                        <form action="{{ route('admin.bookings.accept', $booking->id) }}"
                              method="POST"
                              class="mb-2"
                              onsubmit="return confirm('Apakah Anda yakin ingin menerima pemesanan ini?')">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="btn btn-success w-100">
                                <i class="fas fa-check me-1"></i>
                                Terima Pemesanan
                            </button>
                        </form>

                        <hr>

                        <form action="{{ route('admin.bookings.reject', $booking->id) }}"
                              method="POST">
                            @csrf
                            @method('PATCH')

                            <label class="form-label fw-semibold">
                                Alasan Penolakan
                            </label>

                            <textarea name="admin_notes"
                                      class="form-control mb-2"
                                      rows="3"
                                      placeholder="Masukkan alasan penolakan..."
                                      required>{{ old('admin_notes') }}</textarea>

                            <button type="submit"
                                    class="btn btn-danger w-100"
                                    onclick="return confirm('Apakah Anda yakin ingin menolak pemesanan ini?')">
                                <i class="fas fa-times me-1"></i>
                                Tolak Pemesanan
                            </button>
                        </form>

                    @elseif ($booking->status === 'diterima')

                        <form action="{{ route('admin.bookings.complete', $booking->id) }}"
                              method="POST"
                              onsubmit="return confirm('Apakah perjalanan ini sudah selesai?')">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-flag-checkered me-1"></i>
                                Selesaikan Pemesanan
                            </button>
                        </form>

                    @else

                        <p class="text-muted mb-0">
                            Tidak ada tindakan yang tersedia untuk status pemesanan ini.
                        </p>

                    @endif

                </div>
            </div>

            {{-- Catatan Admin --}}
            @if ($booking->admin_notes)
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">Catatan Admin</h6>
                    </div>

                    <div class="card-body">
                        <p class="mb-0">{{ $booking->admin_notes }}</p>
                    </div>
                </div>
            @endif

        </div>

    </div>
</div>
@endsection
