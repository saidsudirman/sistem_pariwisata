
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') | Pariwisata</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f1f5f9;
        }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #0f172a;
            position: fixed;
            top: 0;
            left: 0;
            padding: 24px 16px;
            color: white;
        }

        .sidebar-brand {
            font-size: 20px;
            font-weight: 800;
            padding: 10px;
            margin-bottom: 30px;
            color: #5eead4;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 5px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #134e4a;
            color: white;
        }

        .main-content {
            margin-left: 260px;
            padding: 30px;
        }

        .topbar {
            background: white;
            padding: 18px 24px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        @media(max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-brand">
            <i class="fa-solid fa-earth-asia me-2"></i>
            Pariwisata
        </div>

        <small class="text-secondary px-3">MENU UTAMA</small>

        <a href="{{ route('admin.dashboard') }}">
            <i class="fa-solid fa-gauge-high me-2"></i>
            Dashboard
        </a>

        <a href="{{ route('admin.categories.index') }}">
            <i class="fa-solid fa-layer-group me-2"></i>
            Kategori Wisata
        </a>

        <a href="{{ route('admin.destinations.index') }}">
            <i class="fa-solid fa-map-location-dot me-2"></i>
            Destinasi Wisata
        </a>

        <a href="{{ route('admin.packages.index') }}">
            <i class="fa-solid fa-suitcase-rolling me-2"></i>
            Paket Wisata
        </a>

        <a href="{{ route('admin.bookings.index') }}">
            <i class="fa-solid fa-calendar-check me-2"></i>
            Pemesanan
        </a>

        <hr class="border-secondary">

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn text-start text-white w-100">
                <i class="fa-solid fa-right-from-bracket me-2"></i>
                Logout
            </button>
        </form>
    </aside>

    <main class="main-content">
        <div class="topbar d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold mb-1">@yield('page-title', 'Dashboard')</h5>
                <small class="text-secondary">Sistem Informasi Pariwisata</small>
            </div>

            <div class="fw-semibold">
                <i class="fa-solid fa-user-circle me-2"></i>
                {{ auth()->user()->name ?? 'Admin' }}
            </div>
        </div>

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>
</html>
