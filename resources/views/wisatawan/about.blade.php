
@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')

<!-- Hero Section -->
<section class="py-5" style="background: linear-gradient(135deg, #0d9488, #0f766e);">
    <div class="container py-5 text-center text-white">
        <span class="badge bg-light text-success px-3 py-2 mb-3">
            Tentang Kami
        </span>

        <h1 class="fw-bold display-5 mb-3">
            Mengenal Sistem Informasi Pariwisata
        </h1>

        <p class="lead mx-auto" style="max-width: 750px;">
            Temukan berbagai destinasi menarik dan rencanakan perjalanan
            wisata dengan lebih mudah melalui platform informasi pariwisata kami.
        </p>
    </div>
</section>

<!-- Tentang Website -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="rounded-4 p-5 text-center"
                     style="background: #e6f7f5;">
                    <i class="fas fa-map-marked-alt"
                       style="font-size: 110px; color: #0d9488;"></i>

                    <h3 class="fw-bold mt-4" style="color: #0f766e;">
                        Jelajahi Keindahan Wisata
                    </h3>

                    <p class="text-muted mb-0">
                        Satu platform untuk menemukan informasi perjalanan
                        dan pilihan paket wisata.
                    </p>
                </div>
            </div>

            <div class="col-lg-6">
                <span class="text-success fw-semibold">
                    SIAPA KAMI?
                </span>

                <h2 class="fw-bold mt-2 mb-4">
                    Mengenal Lebih Dekat Platform Kami
                </h2>

                <p class="text-muted" style="line-height: 1.9;">
                    Sistem Informasi Pariwisata merupakan platform berbasis
                    web yang menyediakan informasi mengenai destinasi wisata
                    dan paket perjalanan.
                </p>

                <p class="text-muted" style="line-height: 1.9;">
                    Website ini dikembangkan untuk membantu wisatawan
                    memperoleh informasi wisata secara lebih praktis,
                    mulai dari mengenal destinasi hingga melakukan
                    pemesanan paket wisata.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Visi dan Misi -->
<section class="py-5" style="background: #f8fafc;">
    <div class="container">
        <div class="text-center mb-5">
            <span class="text-success fw-semibold">TUJUAN KAMI</span>
            <h2 class="fw-bold mt-2">Visi dan Misi</h2>
            <p class="text-muted">
                Komitmen kami dalam menyediakan informasi pariwisata.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-4">
                    <div class="mb-3">
                        <i class="fas fa-eye fa-2x text-success"></i>
                    </div>

                    <h4 class="fw-bold">Visi</h4>

                    <p class="text-muted mb-0" style="line-height: 1.8;">
                        Menjadi platform informasi pariwisata yang
                        memudahkan masyarakat dalam menemukan dan
                        merencanakan perjalanan wisata.
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-4">
                    <div class="mb-3">
                        <i class="fas fa-bullseye fa-2x text-success"></i>
                    </div>

                    <h4 class="fw-bold">Misi</h4>

                    <ul class="text-muted ps-3 mb-0" style="line-height: 1.9;">
                        <li>Menyediakan informasi destinasi wisata.</li>
                        <li>Menampilkan pilihan paket wisata.</li>
                        <li>Memudahkan proses pemesanan paket wisata.</li>
                        <li>Menyediakan informasi pemesanan bagi wisatawan.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Layanan -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="text-success fw-semibold">LAYANAN KAMI</span>
            <h2 class="fw-bold mt-2">Apa yang Bisa Anda Temukan?</h2>
            <p class="text-muted">
                Berbagai fitur untuk membantu perjalanan wisata Anda.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-4 text-center">
                    <i class="fas fa-map-marked-alt fa-3x text-success mb-3"></i>
                    <h5 class="fw-bold">Informasi Destinasi</h5>
                    <p class="text-muted mb-0">
                        Temukan berbagai destinasi wisata beserta informasi
                        dan daya tariknya.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-4 text-center">
                    <i class="fas fa-suitcase-rolling fa-3x text-success mb-3"></i>
                    <h5 class="fw-bold">Paket Wisata</h5>
                    <p class="text-muted mb-0">
                        Lihat pilihan paket wisata, fasilitas, durasi,
                        dan harga perjalanan.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-4 text-center">
                    <i class="fas fa-ticket-alt fa-3x text-success mb-3"></i>
                    <h5 class="fw-bold">Pemesanan Online</h5>
                    <p class="text-muted mb-0">
                        Lakukan pemesanan paket wisata dan pantau
                        status pemesanan melalui akun Anda.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5 text-white"
         style="background: #0f766e;">
    <div class="container text-center py-4">
        <h2 class="fw-bold mb-3">
            Siap Memulai Perjalanan Anda?
        </h2>

        <p class="mb-4">
            Jelajahi berbagai destinasi dan temukan paket wisata
            yang sesuai dengan rencana perjalanan Anda.
        </p>

        <a href="{{ route('packages.index') }}"
           class="btn btn-light text-success fw-semibold px-4 py-2 rounded-3">
            <i class="fas fa-suitcase me-2"></i>
            Lihat Paket Wisata
        </a>
    </div>
</section>

@endsection
