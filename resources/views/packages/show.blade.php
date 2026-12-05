@extends('layouts.app')

@section('title', $package->name)

@section('content')

    <div class="container py-5">

        {{-- BREADCRUMB --}}
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}">Beranda</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('packages.index') }}">Paket Wisata</a>
                </li>
                <li class="breadcrumb-item active">
                    {{ $package->name }}
                </li>
            </ol>
        </nav>

        {{-- JUDUL --}}
        <div class="mb-4">
            <h2 class="fw-bold">{{ $package->name }}</h2>
            <p class="text-muted">
                {{ $package->description }}
            </p>
        </div>

        <div class="row g-4">

            {{-- INFORMASI PAKET --}}
            <div class="col-lg-8">

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">

                        <h4 class="fw-bold mb-3">Informasi Paket Wisata</h4>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded">
                                    <i class="fas fa-calendar-alt text-success me-2"></i>
                                    <strong>Durasi</strong>
                                    <p class="mb-0 mt-2 text-muted">
                                        {{ $package->duration_days }} hari
                                        {{ $package->duration_nights }} malam
                                    </p>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded">
                                    <i class="fas fa-users text-success me-2"></i>
                                    <strong>Kuota</strong>
                                    <p class="mb-0 mt-2 text-muted">
                                        {{ $package->quota ?? 'Tidak dibatasi' }}
                                        {{ $package->quota ? 'orang' : '' }}
                                    </p>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="p-3 bg-light rounded">
                                    <i class="fas fa-map-marker-alt text-success me-2"></i>
                                    <strong>Titik Kumpul</strong>
                                    <p class="mb-0 mt-2 text-muted">
                                        {{ $package->meeting_point ?? 'Belum tersedia' }}
                                    </p>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

                {{-- DESTINASI DALAM PAKET --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">

                        <h4 class="fw-bold mb-3">Destinasi yang Dikunjungi</h4>

                        @forelse($package->destinations as $destination)
                            <div class="d-flex align-items-start mb-3">
                                <i class="fas fa-map-pin text-success me-3 mt-1"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">
                                        {{ $destination->name }}
                                    </h6>
                                    <p class="text-muted small mb-0">
                                        {{ $destination->city ?? '-' }},
                                        {{ $destination->province ?? '-' }}
                                    </p>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted mb-0">
                                Belum ada destinasi yang ditambahkan.
                            </p>
                        @endforelse

                    </div>
                </div>

                {{-- FASILITAS --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">

                        <h4 class="fw-bold mb-3">Fasilitas</h4>

                        @if(!empty($package->facilities))
                            <ul class="list-unstyled mb-0">
                                @foreach($package->facilities as $facility)
                                    <li class="mb-2">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        {{ $facility }}
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted mb-0">
                                Informasi fasilitas belum tersedia.
                            </p>
                        @endif

                    </div>
                </div>

                {{-- PERSYARATAN --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">

                        <h4 class="fw-bold mb-3">Persyaratan</h4>

                        @if(!empty($package->requirements))
                            <ul class="list-unstyled mb-0">
                                @foreach($package->requirements as $requirement)
                                    <li class="mb-2">
                                        <i class="fas fa-info-circle text-success me-2"></i>
                                        {{ $requirement }}
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted mb-0">
                                Informasi persyaratan belum tersedia.
                            </p>
                        @endif

                    </div>
                </div>

                {{-- ITINERARY --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">

                        <h4 class="fw-bold mb-4">Itinerary Perjalanan</h4>

                        @forelse($package->itineraries->sortBy('day') as $itinerary)
                            <div class="d-flex mb-4">

                                <div class="me-3">
                                    <span class="badge bg-success rounded-pill p-2">
                                        Hari {{ $itinerary->day }}
                                    </span>
                                </div>

                                <div>
                                    <h6 class="fw-bold mb-1">
                                        {{ $itinerary->activity }}
                                    </h6>

                                    @if($itinerary->time)
                                        <p class="text-success small mb-1">
                                            <i class="fas fa-clock me-1"></i>
                                            {{ $itinerary->time }}
                                        </p>
                                    @endif

                                    <p class="text-muted mb-0">
                                        {{ $itinerary->description }}
                                    </p>
                                </div>

                            </div>
                        @empty
                            <p class="text-muted mb-0">
                                Itinerary belum tersedia.
                            </p>
                        @endforelse

                    </div>
                </div>

            </div>

            {{-- HARGA DAN PEMESANAN --}}
            <div class="col-lg-4">

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">

                        <p class="text-muted mb-1">Harga per orang</p>

                        <h3 class="fw-bold text-success mb-3">
                            Rp{{ number_format($package->price, 0, ',', '.') }}
                        </h3>

                        <p class="text-muted small">
                            Harga paket dapat mengikuti ketentuan yang berlaku.
                        </p>


                        @auth
                            @if(auth()->user()->role === 'wisatawan')
                                <a href="{{ route('wisatawan.bookings.create', $package->slug) }}" class="btn btn-success w-100">
                                    <i class="fas fa-calendar-check me-2"></i>
                                    Pesan Paket Sekarang
                                </a>
                            @else
                                <div class="alert alert-info">
                                    Login sebagai wisatawan untuk memesan paket.
                                </div>
                            @endif
                        @else
                            <a href="{{ route('login.wisatawan') }}" class="btn btn-success w-100">
                                Login untuk Memesan
                            </a>
                        @endauth


                        <a href="{{ route('packages.index') }}" class="btn btn-outline-secondary w-100 mt-2">
                            Kembali ke Paket Wisata
                        </a>

                    </div>
                </div>

            </div>

        </div>

        {{-- PAKET LAINNYA --}}
        @if($relatedPackages->isNotEmpty())
            <div class="mt-5">

                <h4 class="fw-bold mb-4">Paket Wisata Lainnya</h4>

                <div class="row g-3">

                    @foreach($relatedPackages as $related)
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body">

                                    <h6 class="fw-bold">
                                        {{ $related->name }}
                                    </h6>

                                    <p class="text-success fw-bold">
                                        Rp{{ number_format($related->price, 0, ',', '.') }}
                                    </p>

                                    <a href="{{ route('packages.show', $related->slug) }}" class="btn btn-outline-success btn-sm">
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