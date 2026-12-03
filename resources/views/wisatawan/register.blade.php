
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Wisatawan | Pariwisata</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f1f5f9;
            font-family: Arial, sans-serif;
        }
        .register-card {
            max-width: 450px;
            margin: 50px auto;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,.06);
        }
        .btn-register {
            background: #0d9488;
            color: white;
        }
        .btn-register:hover {
            background: #0f766e;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="register-card">

        <div class="text-center mb-4">
            <h4 class="fw-bold">Daftar Wisatawan</h4>
            <p class="text-secondary small">Buat akun untuk mulai menjelajahi wisata</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

 <form action="{{ route('register.process') }}" method="POST" autocomplete="off">
    @csrf

    {{-- Nama Lengkap --}}
    <div class="mb-3">
        <label for="name" class="form-label">Nama Lengkap</label>
        <input
            type="text"
            name="name"
            id="name"
            class="form-control"
            placeholder="Masukkan nama lengkap"
            autocomplete="off"
            required
        >
    </div>

    {{-- Email --}}
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input
            type="email"
            name="email"
            id="email"
            class="form-control"
            placeholder="Masukkan email"
            autocomplete="off"
            required
        >
    </div>

    {{-- Password --}}
    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input
            type="password"
            name="password"
            id="password"
            class="form-control"
            placeholder="Masukkan password"
            autocomplete="new-password"
            required
        >
    </div>

    {{-- Konfirmasi Password --}}
    <div class="mb-3">
        <label for="password_confirmation" class="form-label">
            Konfirmasi Password
        </label>
        <input
            type="password"
            name="password_confirmation"
            id="password_confirmation"
            class="form-control"
            placeholder="Ulangi password"
            autocomplete="new-password"
            required
        >
    </div>

    <button type="submit" class="btn btn-primary w-100">
        Daftar Sekarang
    </button>
</form>

        <div class="text-center mt-3 small">
            Sudah punya akun?
            <a href="{{ route('login.wisatawan') }}" class="text-decoration-none fw-semibold">
                Login
            </a>
        </div>

    </div>
</div>

</body>
</html>
