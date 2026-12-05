
@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold">Riwayat Pemesanan</h2>
        <p class="text-muted">
            Daftar paket wisata yang pernah kamu pesan.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

    @forelse($bookings as $booking)
        <div class="card border-0 shadow-sm rounded-4 mb-3">
            <div class="card-body p-4">

                <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
                    <div>
                        <small class="text-muted">Kode Pemesanan</small>
                        <h6 class="fw-bold mb-0">
                            {{ $booking->booking_code }}
                        </h6>
                    </div>

                    @php
                        $statusClass = match($booking->status) {
                            'menunggu' => 'bg-warning text-dark',
                            'diproses' => 'bg-info text-dark',
                            'diterima' => 'bg-success',
                            'ditolak' => 'bg-danger',
                            'selesai' => 'bg-secondary',
                            default => 'bg-light text-dark',
                        };
                    @endphp

                    <span class="badge {{ $statusClass }} align-self-start">
                        {{ ucfirst($booking->status) }}
                    </span>
                </div>

                <h5 class="fw-bold">
                    {{ $booking->package->name ?? 'Paket tidak tersedia' }}
                </h5>

                <div class="row mt-3">
                    <div class="col-md-4 mb-2">
                        <small class="text-muted">Keberangkatan</small>
                        <p class="mb-0 fw-semibold">
                            {{ \Carbon\Carbon::parse($booking->departure_date)->format('d M Y') }}
                        </p>
                    </div>

                    <div class="col-md-4 mb-2">
                        <small class="text-muted">Jumlah Peserta</small>
                        <p class="mb-0 fw-semibold">
                            {{ $booking->participants }} Orang
                        </p>
                    </div>

                    <div class="col-md-4 mb-2">
                        <small class="text-muted">Total Harga</small>
                        <p class="mb-0 fw-semibold text-success">
                            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

<div class="d-flex flex-wrap gap-2 mt-3">

    <a href="{{ route('wisatawan.bookings.show', $booking->id) }}"
       class="btn btn-outline-success">
        <i class="fas fa-eye me-1"></i>
        Lihat Detail
    </a>

    @if($booking->status === 'menunggu')
        <form action="{{ route('wisatawan.bookings.cancel', $booking->id) }}"
              method="POST"
              onsubmit="return confirm('Apakah kamu yakin ingin membatalkan pemesanan ini?')">
            @csrf

            <button type="submit" class="btn btn-outline-danger">
                <i class="fas fa-times me-1"></i>
                Batalkan Pemesanan
            </button>
        </form>
    @endif

</div>

            </div>
        </div>
    @empty
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body text-center py-5">
                <i class="fas fa-calendar-xmark fa-3x text-muted mb-3"></i>
                <h5 class="fw-bold">Belum Ada Pemesanan</h5>
                <p class="text-muted">
                    Kamu belum pernah melakukan pemesanan paket wisata.
                </p>

                <a href="{{ route('packages.index') }}"
                   class="btn btn-success">
                    Jelajahi Paket Wisata
                </a>
            </div>
        </div>
    @endforelse

    <div class="mt-4">
        {{ $bookings->links() }}
    </div>

</div>
@endsection
