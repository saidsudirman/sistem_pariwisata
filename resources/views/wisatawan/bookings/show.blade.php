
@extends('layouts.app')

@section('content')
<div class="container py-5">

    <a href="{{ route('wisatawan.bookings.index') }}"
       class="text-decoration-none text-success">
        <i class="fas fa-arrow-left me-2"></i>
        Kembali ke Riwayat
    </a>

    <div class="mt-4 mb-4">
        <h2 class="fw-bold">Detail Pemesanan</h2>
        <p class="text-muted">
            Informasi lengkap pemesanan paket wisata.
        </p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between flex-wrap gap-2 mb-4">
                <div>
                    <small class="text-muted">Kode Pemesanan</small>
                    <h5 class="fw-bold">{{ $booking->booking_code }}</h5>
                </div>

                <span class="badge bg-warning text-dark align-self-start">
                    {{ ucfirst($booking->status) }}
                </span>
            </div>

            <h4 class="fw-bold">
                {{ $booking->package->name ?? 'Paket tidak tersedia' }}
            </h4>

            <hr>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <small class="text-muted">Tanggal Keberangkatan</small>
                    <p class="fw-semibold">
                        {{ \Carbon\Carbon::parse($booking->departure_date)->format('d M Y') }}
                    </p>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Jumlah Peserta</small>
                    <p class="fw-semibold">
                        {{ $booking->participants }} Orang
                    </p>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Harga Per Orang</small>
                    <p class="fw-semibold">
                        Rp {{ number_format($booking->price_per_person, 0, ',', '.') }}
                    </p>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Total Harga</small>
                    <p class="fw-bold text-success fs-5">
                        Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <hr>

            <h6 class="fw-bold">Catatan Pemesan</h6>
            <p>{{ $booking->notes ?: 'Tidak ada catatan.' }}</p>

            <h6 class="fw-bold mt-4">Catatan Admin</h6>
            <p>{{ $booking->admin_notes ?: 'Belum ada catatan dari admin.' }}</p>
            @if(session('error'))
    <div class="alert alert-danger mt-3">
        {{ session('error') }}
    </div>
@endif

@if($booking->status === 'menunggu')
    <form action="{{ route('wisatawan.bookings.cancel', $booking->id) }}"
          method="POST"
          onsubmit="return confirm('Apakah kamu yakin ingin membatalkan pemesanan ini?')"
          class="mt-4">

        @csrf

        <button type="submit" class="btn btn-danger">
            <i class="fas fa-times me-2"></i>
            Batalkan Pemesanan
        </button>
    </form>
@endif

        </div>
    </div>

</div>
@endsection
