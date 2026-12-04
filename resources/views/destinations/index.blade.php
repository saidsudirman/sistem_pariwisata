
@extends('layouts.app')

@section('title', 'Destinasi Wisata')

@section('content')

{{-- HEADER --}}
<section class="py-5 text-white" style="background: linear-gradient(120deg, #064e4b, #0d9488);">
    <div class="container py-4">
        <h1 class="fw-bold">Jelajahi Destinasi Wisata</h1>
        <p class="mb-0">
            Temukan berbagai tempat wisata menarik untuk perjalananmu.
        </p>
    </div>
</section>

{{-- DAFTAR DESTINASI --}}
<section class="py-5">
    <div class="container">

        <div class="row g-4">

            @forelse($destinations as $destination)
                <div class="col-md-6 col-lg-4">

                    <div class="card border-0 shadow-sm h-100">

                        <div class="bg-light d-flex align-items-center justify-content-center"
                             style="height: 210px;">
                            <i class="fas fa-mountain fa-3x text-secondary"></i>
                        </div>

                        <div class="card-body">

                            <span class="badge bg-success mb-2">
                                {{ $destination->category->name ?? 'Wisata' }}
                            </span>

                            <h5 class="fw-bold">
                                {{ $destination->name }}
                            </h5>

                            <p class="text-muted small">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                {{ $destination->city ?? '-' }},
                                {{ $destination->province ?? '-' }}
                            </p>

                            <p class="text-muted">
                                {{ \Illuminate\Support\Str::limit($destination->description, 100) }}
                            </p>

                            <div class="d-flex justify-content-between align-items-center">
                                <strong class="text-success">
                                    Rp{{ number_format($destination->ticket_price, 0, ',', '.') }}
                                </strong>

                                <a href="{{ route('destinations.show', $destination->slug) }}"
                                   class="btn btn-outline-success btn-sm">
                                    Lihat Detail
                                </a>
                            </div>

                        </div>
                    </div>

                </div>
            @empty

                <div class="col-12 text-center py-5">
                    <i class="fas fa-map-marked-alt fa-3x text-muted mb-3"></i>
                    <h5>Belum Ada Destinasi</h5>
                    <p class="text-muted">
                        Saat ini belum tersedia destinasi wisata.
                    </p>
                </div>

            @endforelse

        </div>

        <div class="mt-4">
            {{ $destinations->links() }}
        </div>

    </div>
</section>

@endsection
