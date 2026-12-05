
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Sistem Informasi Pariwisata')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --primary: #0d9488;
            --primary-dark: #0f766e;
            --primary-light: #ccfbf1;
            --dark: #172b3a;
            --muted: #64748b;
            --light: #f8fafc;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--light);
            color: var(--dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
        }

        /* NAVBAR */
        .main-navbar {
            background: rgba(255, 255, 255, .96);
            backdrop-filter: blur(12px);
            box-shadow: 0 4px 25px rgba(15, 23, 42, .05);
            padding: 15px 0;
            z-index: 1000;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 21px;
            font-weight: 800;
            color: var(--primary) !important;
            letter-spacing: -.7px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--primary-light);
            border-radius: 13px;
            font-size: 19px;
        }

        .navbar-nav {
            align-items: center;
            gap: 5px;
        }

        .navbar-nav .nav-link {
            color: #475569;
            font-size: 13px;
            font-weight: 600;
            padding: 10px 14px !important;
            border-radius: 9px;
            transition: all .25s ease;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: var(--primary);
            background: #f0fdfa;
        }

        .btn-login {
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 11px 23px;
            font-size: 13px;
            font-weight: 700;
            transition: .25s;
        }

        .btn-login:hover {
            background: var(--primary-dark);
            color: white;
            transform: translateY(-2px);
        }

        .user-greeting {
            font-size: 13px;
            font-weight: 600;
            color: var(--dark);
        }

        .btn-logout {
            background: #fff1f2;
            color: #e11d48;
            border: none;
            border-radius: 9px;
            padding: 9px 16px;
            font-size: 12px;
            font-weight: 700;
            transition: .25s;
        }

        .btn-logout:hover {
            background: #ffe4e6;
            color: #be123c;
        }

        /* FOOTER */
        .main-footer {
            background: #102a36;
            color: #cbd5e1;
            margin-top: 70px;
        }

        .footer-brand {
            color: white;
            font-size: 20px;
            font-weight: 800;
        }

        .footer-description {
            color: #94a3b8;
            font-size: 13px;
            line-height: 1.8;
        }

        .footer-divider {
            border-color: rgba(255, 255, 255, .12);
        }

        .footer-bottom {
            color: #94a3b8;
            font-size: 12px;
        }

        /* RESPONSIVE */
        @media (max-width: 991px) {
            .navbar-nav {
                align-items: stretch;
                padding-top: 15px;
            }

            .navbar-nav .nav-link {
                padding: 11px 14px !important;
            }

            .navbar-nav .nav-item:last-child {
                margin-top: 10px;
            }

            .navbar-nav .auth-section {
                padding: 10px 14px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg sticky-top main-navbar">
        <div class="container">

            <a class="navbar-brand" href="/">
                <span class="brand-icon">
                    <i class="fa-solid fa-earth-asia"></i>
                </span>
                <span>Pariwisata.</span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu"
                aria-controls="navbarMenu" aria-expanded="false"
                aria-label="Toggle navigation">
                <i class="fa-solid fa-bars fs-4"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}"
                            href="/">
                            Beranda
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('destinations.*') ? 'active' : '' }}"
                            href="{{ route('destinations.index') }}">
                            Destinasi
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('packages.*') ? 'active' : '' }}"
                            href="{{ route('packages.index') }}">
                            Paket Wisata
                        </a>
                    </li>

                    @auth
                        @if(auth()->user()->role === 'wisatawan')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('wisatawan.bookings.*') ? 'active' : '' }}"
                                    href="{{ route('wisatawan.bookings.index') }}">
                                    Riwayat Pemesanan
                                </a>
                            </li>
                        @endif
                    @endauth

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('wisatawan.about') ? 'active' : '' }}"
                            href="{{ route('about') }}">
                            Tentang
                        </a>
                    </li>

                    <li class="nav-item auth-section">
                        @auth
                            <div class="d-flex align-items-center gap-3">
                                <span class="user-greeting">
                                    <i class="fa-regular fa-circle-user me-1"></i>
                                    Halo, {{ auth()->user()->name }}
                                </span>

                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf

                                    <button type="submit" class="btn-logout">
                                        <i class="fa-solid fa-arrow-right-from-bracket me-1"></i>
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        @else
                            <a href="{{ route('login.wisatawan') }}" class="btn btn-login">
                                <i class="fa-solid fa-right-to-bracket me-1"></i>
                                Masuk
                            </a>
                        @endauth
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    {{-- CONTENT --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="main-footer py-5">
        <div class="container">

            <div class="row align-items-center gy-4">

                <div class="col-lg-6">
                    <h5 class="footer-brand mb-3">
                        <i class="fa-solid fa-earth-asia me-2"></i>
                        Sistem Informasi Pariwisata
                    </h5>

                    <p class="footer-description mb-0">
                        Temukan berbagai destinasi menarik dan pengalaman wisata
                        terbaik melalui platform informasi pariwisata kami.
                    </p>
                </div>

                <div class="col-lg-6 text-lg-end">
                    <div class="footer-description">
                        Jelajahi keindahan destinasi wisata bersama kami.
                    </div>
                </div>

            </div>

            <hr class="footer-divider my-4">

            <div class="d-flex flex-column flex-md-row justify-content-between gap-2">
                <p class="footer-bottom mb-0">
                    &copy; {{ date('Y') }} Sistem Informasi Pariwisata.
                    Seluruh hak cipta dilindungi.
                </p>

                <p class="footer-bottom mb-0">
                    Dibuat untuk memudahkan perjalanan wisata Anda.
                </p>
            </div>

        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
