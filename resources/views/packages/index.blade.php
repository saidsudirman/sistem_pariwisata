
@extends('layouts.app')

@section('title', 'Paket Wisata')

@section('content')

<section class="py-5 text-white" style="background: linear-gradient(120deg, #064e4b, #0d9488);">
    <div class="container py-4">
        <h1 class="fw-bold">Paket Wisata</h1>
        <p class="mb-0">Temukan paket perjalanan terbaik untuk liburanmu.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">

            @forelse($packages as $package)
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100">

                        <div class="bg-light d-flex align-items-center justify-content-center"
                             style="height: 180px;">
                            <i class="fas fa-suitcase-rolling fa-3x text-success"></i>
                        </div>

                        <div class="card-body">
                            <h5 class="fw-bold">{{ $package->name }}</h5>

                            <p class="text-muted">
                                {{ \Illuminate\Support\Str::limit($package->description, 100) }}
                            </p>

                            <p class="text-muted small mb-2">
                                <i class="fas fa-clock me-1"></i>
                                {{ $package->duration_days }} hari
                                {{ $package->duration_nights }} malam
                            </p>

                            <h5 class="text-success fw-bold">
                                Rp{{ number_format($package->price, 0, ',', '.') }}
                            </h5>

                            <a href="{{ route('packages.show', $package->slug) }}"
                               class="btn btn-outline-success w-100 mt-2">
                                Lihat Detail
                            </a>
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="fas fa-suitcase fa-3x text-muted mb-3"></i>
                    <h5>Belum Ada Paket Wisata</h5>
                    <p class="text-muted">Paket wisata belum tersedia saat ini.</p>
                </div>
            @endforelse

        </div>

        <div class="mt-4">
            {{ $packages->links() }}
        </div>
    </div>
</section>

@endsection
