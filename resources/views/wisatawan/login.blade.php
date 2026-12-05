
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Wisatawan | Pariwisata</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #0d9488;
            --primary-dark: #064e4b;
            --text-dark: #173b39;
            --text-muted: #84918f;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
            background: #f0f7f6;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1000px;
            min-height: 590px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            overflow: hidden;
            background: white;
            border-radius: 25px;
            box-shadow: 0 20px 60px rgba(6, 78, 75, .10);
        }

        /* Panel Kiri */
        .login-banner {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 45px;
            overflow: hidden;
            color: white;
            background: linear-gradient(145deg, #064e4b, #0d9488);
        }

        .login-banner::before,
        .login-banner::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,.07);
        }

        .login-banner::before {
            width: 350px;
            height: 350px;
            top: -130px;
            right: -150px;
        }

        .login-banner::after {
            width: 280px;
            height: 280px;
            bottom: -150px;
            left: -100px;
        }

        .banner-content,
        .banner-footer {
            position: relative;
            z-index: 1;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 17px;
            font-weight: 800;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            background: rgba(255,255,255,.16);
            font-size: 20px;
        }

        .banner-content {
            margin: 55px 0;
        }

        .banner-label {
            display: inline-block;
            padding: 8px 13px;
            margin-bottom: 20px;
            border-radius: 50px;
            background: rgba(255,255,255,.14);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .banner-content h1 {
            font-size: 34px;
            line-height: 1.35;
            font-weight: 800;
            margin-bottom: 17px;
        }

        .banner-content p {
            max-width: 340px;
            color: rgba(255,255,255,.8);
            font-size: 13px;
            line-height: 1.9;
        }

        .banner-illustration {
            width: 100%;
            height: 130px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 25px;
            margin-top: 25px;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 20px;
            background: rgba(255,255,255,.09);
        }

        .banner-illustration i {
            font-size: 55px;
            color: rgba(255,255,255,.9);
        }

        .banner-illustration i:nth-child(2) {
            font-size: 75px;
            color: #b7f3e9;
        }

        .banner-footer {
            color: rgba(255,255,255,.65);
            font-size: 11px;
        }

        /* Panel Kanan */
        .login-form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 45px;
        }

        .login-form-content {
            width: 100%;
            max-width: 360px;
        }

        .form-heading {
            margin-bottom: 30px;
        }

        .form-heading h2 {
            color: var(--text-dark);
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .form-heading p {
            color: var(--text-muted);
            font-size: 12px;
            line-height: 1.8;
            margin-bottom: 0;
        }

        .form-label {
            color: var(--text-dark);
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .input-group-custom {
            position: relative;
        }

        .input-group-custom > i {
            position: absolute;
            top: 50%;
            left: 16px;
            transform: translateY(-50%);
            color: #9aabaa;
            font-size: 14px;
            z-index: 5;
        }

        .form-control {
            height: 49px;
            padding-left: 43px;
            border: 1px solid #e5eeec;
            border-radius: 10px !important;
            color: var(--text-dark);
            font-size: 12px;
            box-shadow: none !important;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(13,148,136,.09) !important;
        }

        .form-control::placeholder {
            color: #b1bfbd;
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #9aabaa;
            cursor: pointer;
            z-index: 5;
        }

        .password-input {
            padding-right: 45px;
        }

        .btn-login {
            height: 49px;
            border: none;
            border-radius: 10px;
            background: var(--primary);
            color: white;
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-login:hover {
            background: var(--primary-dark);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 7px 18px rgba(13,148,136,.2);
        }

        .register-text {
            color: var(--text-muted);
            font-size: 12px;
        }

        .register-text a {
            color: var(--primary);
            font-weight: 700;
        }

        .register-text a:hover {
            color: var(--primary-dark);
        }

        .back-home {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--text-muted);
            font-size: 12px;
            text-decoration: none;
            transition: .2s;
        }

        .back-home:hover {
            color: var(--primary);
        }

        .alert {
            border: none;
            border-radius: 10px;
            font-size: 12px;
        }

        @media (max-width: 768px) {
            body {
                padding: 20px 15px;
            }

            .login-wrapper {
                max-width: 450px;
                min-height: auto;
                grid-template-columns: 1fr;
            }

            .login-banner {
                padding: 28px;
            }

            .banner-content {
                margin: 35px 0 20px;
            }

            .banner-content h1 {
                font-size: 25px;
            }

            .banner-content p {
                margin-bottom: 0;
            }

            .banner-illustration {
                display: none;
            }

            .banner-footer {
                display: none;
            }

            .login-form-panel {
                padding: 35px 28px;
            }

            .form-heading h2 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    {{-- Panel Informasi --}}
    <div class="login-banner">

        <div class="brand">
            <div class="brand-icon">
                <i class="fas fa-compass"></i>
            </div>
            <span>PARIWISATA</span>
        </div>

        <div class="banner-content">
            <span class="banner-label">
                <i class="fas fa-location-dot me-2"></i>
                EXPLORE YOUR JOURNEY
            </span>

            <h1>
                Temukan Keindahan dan Pengalaman Baru.
            </h1>

            <p>
                Jelajahi berbagai destinasi wisata menarik dan
                rencanakan perjalanan terbaik bersama layanan
                informasi pariwisata kami.
            </p>

            <div class="banner-illustration">
                <i class="fas fa-tree"></i>
                <i class="fas fa-mountain-sun"></i>
                <i class="fas fa-camera"></i>
            </div>
        </div>

        <div class="banner-footer">
            &copy; {{ date('Y') }} Sistem Informasi Pariwisata.
            All rights reserved.
        </div>

    </div>

    {{-- Panel Form Login --}}
    <div class="login-form-panel">
        <div class="login-form-content">

            <div class="form-heading">
                <span class="text-uppercase fw-bold mb-2 d-block"
                      style="color: #0d9488; font-size: 11px; letter-spacing: 1px;">
                    Selamat Datang Kembali
                </span>

                <h2>Login Wisatawan</h2>

                <p>
                    Masuk ke akun Anda untuk menjelajahi destinasi
                    dan menemukan paket wisata pilihan.
                </p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger d-flex align-items-center gap-2">
                    <i class="fas fa-circle-exclamation"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <input type="hidden" name="role" value="wisatawan">

                <div class="mb-3">
                    <label for="email" class="form-label">Alamat Email</label>

                    <div class="input-group-custom">
                        <i class="fas fa-envelope"></i>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email') }}"
                            placeholder="Masukkan email Anda"
                            autocomplete="email"
                            required
                        >
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>

                    <div class="input-group-custom">
                        <i class="fas fa-lock"></i>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control password-input"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            id="togglePassword"
                            aria-label="Tampilkan password"
                        >
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-login w-100">
                    <i class="fas fa-right-to-bracket me-2"></i>
                    Masuk ke Akun
                </button>
            </form>

            <div class="text-center mt-4">
                <p class="register-text mb-0">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-decoration-none">
                        Daftar Sekarang
                    </a>
                </p>
            </div>

            <div class="text-center mt-4">
                <a href="/" class="back-home">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Beranda
                </a>
            </div>

        </div>
    </div>

</div>

<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    togglePassword.addEventListener('click', function () {
        const isPassword = passwordInput.type === 'password';

        passwordInput.type = isPassword ? 'text' : 'password';

        this.innerHTML = isPassword
            ? '<i class="fas fa-eye-slash"></i>'
            : '<i class="fas fa-eye"></i>';

        this.setAttribute(
            'aria-label',
            isPassword ? 'Sembunyikan password' : 'Tampilkan password'
        );
    });
</script>

</body>
</html>