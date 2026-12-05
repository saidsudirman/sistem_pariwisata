
@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')

<style>
    .about-hero {
        position: relative;
        overflow: hidden;
        padding: 100px 0;
        color: white;
        background: linear-gradient(120deg, #064e4b, #0d9488, #14b8a6);
    }

    .about-hero::before,
    .about-hero::after {
        content: '';
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .07);
    }

    .about-hero::before {
        width: 350px;
        height: 350px;
        top: -150px;
        right: -70px;
    }

    .about-hero::after {
        width: 250px;
        height: 250px;
        bottom: -130px;
        left: -70px;
    }

    .about-hero .container {
        position: relative;
        z-index: 1;
    }

    .about-label {
        display: inline-block;
        padding: 9px 18px;
        border-radius: 30px;
        background: rgba(255, 255, 255, .16);
        border: 1px solid rgba(255, 255, 255, .25);
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 1px;
    }

    .about-hero h1 {
        font-size: clamp(32px, 5vw, 52px);
        font-weight: 800;
        line-height: 1.2;
    }

    .about-hero p {
        color: rgba(255, 255, 255, .85);
        line-height: 1.8;
    }

    .section-label {
        color: #0d9488;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 1.5px;
    }

    .about-illustration {
        position: relative;
        min-height: 350px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        overflow: hidden;
        border-radius: 28px;
        background: linear-gradient(135deg, #ccfbf1, #99f6e4);
    }

    .about-illustration .main-icon {
        width: 150px;
        height: 150px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: white;
        border-radius: 35px;
        color: #0d9488;
        font-size: 75px;
        box-shadow: 0 15px 35px rgba(15, 118, 110, .12);
        transform: rotate(-5deg);
    }

    .about-illustration h4 {
        color: #0f766e;
        font-weight: 800;
    }

    .about-illustration p {
        color: #64748b;
    }

    .about-card {
        height: 100%;
        padding: 32px;
        border: 1px solid #f1f5f9;
        border-radius: 22px;
        background: white;
        box-shadow: 0 8px 25px rgba(15, 23, 42, .04);
        transition: all .3s ease;
    }

    .about-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 15px 35px rgba(15, 118, 110, .10);
    }

    .about-icon {
        width: 58px;
        height: 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 17px;
        background: #ccfbf1;
        color: #0d9488;
        font-size: 25px;
        margin-bottom: 22px;
    }

    .service-card {
        height: 100%;
        padding: 30px 25px;
        text-align: center;
        border: 1px solid #f1f5f9;
        border-radius: 22px;
        background: white;
        box-shadow: 0 8px 25px rgba(15, 23, 42, .04);
        transition: all .3s ease;
    }

    .service-card:hover {
        transform: translateY(-7px);
        border-color: #99f6e4;
        box-shadow: 0 15px 35px rgba(15, 118, 110, .10);
    }

    .service-icon {
        width: 75px;
        height: 75px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 22px;
        border-radius: 22px;
        background: #ccfbf1;
        color: #0d9488;
        font-size: 32px;
    }

    .about-text {
        color: #64748b;
        line-height: 1.9;
    }

    .about-cta {
        position: relative;
        overflow: hidden;
        background: linear-gradient(120deg, #064e4b, #0f766e);
        border-radius: 28px;
    }

    .about-cta .btn {
        transition: all .3s ease;
    }

    .about-cta .btn:hover {
        transform: translateY(-3px);
    }

    @media (max-width: 767px) {
        .about-hero {
            padding: 75px 0;
        }

        .about-illustration {
            min-height: 280px;
        }

        .about-card {
            padding: 25px;
        }
    }
</style>

<!-- Hero Section -->
<section class="about-hero">
    <div class="container text-center">
        <span class="about-label mb-4">
            <i class="fas fa-globe-asia me-2"></i>
            TENTANG KAMI
        </span>

        <h1 class="mt-4 mb-3">
            Mengenal Sistem Informasi Pariwisata
        </h1>

        <p class="lead mx-auto mb-0" style="max-width: 750px;">
            Temukan berbagai destinasi menarik dan rencanakan perjalanan
            wisata dengan lebih mudah melalui platform informasi pariwisata kami.
        </p>
    </div>
</section>

<!-- Tentang Website -->
<section class="py-5">
    <div class="container py-4">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <div class="about-illustration">
                    <div class="main-icon">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>

                    <h4 class="mt-4 mb-2">
                        Jelajahi Keindahan Wisata
                    </h4>

                    <p class="mb-0 text-center px-3">
                        Satu platform untuk menemukan pengalaman perjalanan.
                    </p>
                </div>
            </div>

            <div class="col-lg-6">
                <span class="section-label">SIAPA KAMI?</span>

                <h2 class="fw-bold mt-3 mb-4">
                    Mengenal Lebih Dekat Platform Kami
                </h2>

                <p class="about-text">
                    Sistem Informasi Pariwisata merupakan platform berbasis
                    web yang menyediakan informasi mengenai destinasi wisata
                    dan paket perjalanan.
                </p>

                <p class="about-text mb-4">
                    Website ini dikembangkan untuk membantu wisatawan
                    memperoleh informasi wisata secara lebih praktis,
                    mulai dari mengenal destinasi hingga melakukan
                    pemesanan paket wisata.
                </p>

                <div class="d-flex align-items-center gap-3">
                    <div class="about-icon mb-0">
                        <i class="fas fa-compass"></i>
                    </div>

                    <div>
                        <h6 class="fw-bold mb-1">Jelajahi Lebih Mudah</h6>
                        <small class="text-muted">
                            Temukan informasi wisata dalam satu platform.
                        </small>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Visi dan Misi -->
<section class="py-5" style="background: #f8fafc;">
    <div class="container py-4">

        <div class="text-center mb-5">
            <span class="section-label">TUJUAN KAMI</span>

            <h2 class="fw-bold mt-2">
                Visi dan Misi
            </h2>

            <p class="text-muted">
                Komitmen kami dalam menyediakan informasi pariwisata.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-6">
                <div class="about-card">
                    <div class="about-icon">
                        <i class="fas fa-eye"></i>
                    </div>

                    <h4 class="fw-bold mb-3">Visi</h4>

                    <p class="about-text mb-0">
                        Menjadi platform informasi pariwisata yang
                        memudahkan masyarakat dalam menemukan dan
                        merencanakan perjalanan wisata.
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="about-card">
                    <div class="about-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>

                    <h4 class="fw-bold mb-3">Misi</h4>

                    <ul class="about-text ps-3 mb-0">
                        <li class="mb-2">Menyediakan informasi destinasi wisata.</li>
                        <li class="mb-2">Menampilkan pilihan paket wisata.</li>
                        <li class="mb-2">Memudahkan proses pemesanan paket wisata.</li>
                        <li>Menyediakan informasi pemesanan bagi wisatawan.</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Layanan -->
<section class="py-5">
    <div class="container py-4">

        <div class="text-center mb-5">
            <span class="section-label">LAYANAN KAMI</span>

            <h2 class="fw-bold mt-2">
                Apa yang Bisa Anda Temukan?
            </h2>

            <p class="text-muted">
                Berbagai fitur untuk membantu perjalanan wisata Anda.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>

                    <h5 class="fw-bold mb-3">
                        Informasi Destinasi
                    </h5>

                    <p class="about-text mb-0">
                        Temukan berbagai destinasi wisata beserta informasi
                        dan daya tariknya.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-suitcase-rolling"></i>
                    </div>

                    <h5 class="fw-bold mb-3">
                        Paket Wisata
                    </h5>

                    <p class="about-text mb-0">
                        Lihat pilihan paket wisata, fasilitas, durasi,
                        dan harga perjalanan.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-ticket-alt"></i>
                    </div>

                    <h5 class="fw-bold mb-3">
                        Pemesanan Online
                    </h5>

                    <p class="about-text mb-0">
                        Lakukan pemesanan paket wisata dan pantau
                        status pemesanan melalui akun Anda.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5">
    <div class="container">
        <div class="about-cta text-center text-white p-5">

            <div class="position-relative" style="z-index: 1;">
                <div class="mb-3">
                    <i class="fas fa-suitcase-rolling fa-3x"></i>
                </div>

                <h2 class="fw-bold mb-3">
                    Siap Memulai Perjalanan Anda?
                </h2>

                <p class="mb-4 mx-auto"
                   style="max-width: 650px; color: rgba(255,255,255,.8);">
                    Jelajahi berbagai destinasi dan temukan paket wisata
                    yang sesuai dengan rencana perjalanan Anda.
                </p>

                <a href="{{ route('packages.index') }}"
                   class="btn btn-light text-success fw-bold px-4 py-3 rounded-3">
                    <i class="fas fa-suitcase me-2"></i>
                    Lihat Paket Wisata
                    <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>

        </div>
    </div>
</section>

@endsection
