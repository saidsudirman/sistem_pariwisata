
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Wisatawan | Pariwisata</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #f1f5f9;
            font-family: Arial, sans-serif;
        }
        .login-card {
            max-width: 430px;
            margin: 70px auto;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,.06);
        }
        .login-icon {
            width: 65px;
            height: 65px;
            background: #ccfbf1;
            color: #0d9488;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
            font-size: 26px;
        }
        .btn-login {
            background: #0d9488;
            color: white;
        }
        .btn-login:hover {
            background: #0f766e;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="login-card">

        <div class="text-center mb-4">
            <div class="login-icon mb-3">
                <i class="fa-solid fa-user"></i>
            </div>
            <h4 class="fw-bold">Login Wisatawan</h4>
            <p class="text-secondary small">Masuk untuk menikmati informasi dan paket wisata</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <input type="hidden" name="role" value="wisatawan">

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email"
                    class="form-control" value="{{ old('email') }}"
                    placeholder="Masukkan email" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password"
                    class="form-control" placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn btn-login w-100 py-2 fw-semibold">
                Masuk
            </button>
        </form>

        <div class="text-center mt-3">
            <span class="small text-secondary">Belum punya akun?</span>
            <a href="{{ route('register') }}" class="text-decoration-none fw-semibold">
                Daftar Sekarang
            </a>
        </div>

        <div class="text-center mt-3">
            <a href="/" class="text-decoration-none small text-secondary">
                Kembali ke Beranda
            </a>
        </div>

    </div>
</div>

</body>
</html>
