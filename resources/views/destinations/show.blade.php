
@extends('layouts.app')

@section('title', $destination->name)

@section('content')

<div class="container py-5">

    {{-- BREADCRUMB --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('home') }}">Beranda</a>
            </li>

            <li class="breadcrumb-item">
                <a href="{{ route('destinations.index') }}">Destinasi</a>
            </li>

            <li class="breadcrumb-item active">
                {{ $destination->name }}
            </li>
        </ol>
    </nav>

    {{-- JUDUL --}}
    <div class="mb-4">
        <span class="badge bg-success mb-2">
            {{ $destination->category->name ?? 'Wisata' }}
        </span>

        <h2 class="fw-bold">{{ $destination->name }}</h2>

        <p class="text-muted">
            <i class="fas fa-map-marker-alt text-success me-1"></i>
            {{ $destination->address }},
            {{ $destination->city }},
            {{ $destination->province }}
        </p>
    </div>

    {{-- GALERI FOTO --}}
    <div class="row g-3 mb-5">

        @forelse($destination->images as $image)
            <div class="col-md-4">
                <img
                    src="{{ asset('storage/' . $image->image) }}"
                    alt="{{ $image->caption ?? $destination->name }}"
                    class="img-fluid rounded shadow-sm w-100"
                    style="height: 230px; object-fit: cover;"
                >
            </div>
        @empty
            <div class="col-12">
                <div class="bg-light rounded d-flex align-items-center justify-content-center"
                     style="height: 300px;">
                    <div class="text-center text-muted">
                        <i class="fas fa-image fa-3x mb-2"></i>
                        <p class="mb-0">Foto destinasi belum tersedia.</p>
                    </div>
                </div>
            </div>
        @endforelse

    </div>

    {{-- INFORMASI DESTINASI --}}
    <div class="row g-4">

        <div class="col-lg-8">

            <h4 class="fw-bold mb-3">Tentang Destinasi</h4>

            <p class="text-muted" style="line-height: 1.9;">
                {{ $destination->description }}
            </p>

            <hr>

            <h5 class="fw-bold mb-3">Informasi Destinasi</h5>

            <div class="row g-3">

                <div class="col-md-6">
                    <div class="p-3 bg-light rounded">
                        <i class="fas fa-clock text-success me-2"></i>
                        <strong>Jam Operasional</strong>
                        <p class="mb-0 mt-2 text-muted">
                            {{ $destination->opening_hours ?? 'Belum tersedia' }}
                        </p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="p-3 bg-light rounded">
                        <i class="fas fa-phone text-success me-2"></i>
                        <strong>Kontak</strong>
                        <p class="mb-0 mt-2 text-muted">
                            {{ $destination->contact ?? 'Belum tersedia' }}
                        </p>
                    </div>
                </div>

            </div>

        </div>

        {{-- HARGA TIKET --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <h5 class="fw-bold">Harga Tiket Masuk</h5>

                    <h3 class="text-success fw-bold my-3">
                        Rp{{ number_format($destination->ticket_price, 0, ',', '.') }}
                    </h3>

                    <p class="text-muted small">
                        Harga tiket dapat berubah sesuai ketentuan pengelola destinasi.
                    </p>

                    <a href="{{ route('destinations.index') }}"
                       class="btn btn-outline-success w-100">
                        <i class="fas fa-arrow-left me-2"></i>
                        Kembali ke Destinasi
                    </a>

                </div>
            </div>

        </div>

    </div>

    {{-- DESTINASI TERKAIT --}}
    @if($relatedDestinations->isNotEmpty())

        <div class="mt-5">

            <h4 class="fw-bold mb-4">Destinasi Lainnya</h4>

            <div class="row g-3">

                @foreach($relatedDestinations as $related)
                    <div class="col-md-4">

                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">

                                <h6 class="fw-bold">
                                    {{ $related->name }}
                                </h6>

                                <p class="text-muted small">
                                    {{ $related->city ?? '-' }}
                                </p>

                                <a href="{{ route('destinations.show', $related->slug) }}"
                                   class="btn btn-sm btn-outline-success">
                                    Lihat Detail
                                </a>

                            </div>
                        </div>

                    </div>
                @endforeach

            </div>

        </div>

    @endif

</div>

@endsection
