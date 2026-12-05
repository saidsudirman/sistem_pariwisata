
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Wisatawan | Pariwisata</title>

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

        .register-wrapper {
            width: 100%;
            max-width: 1000px;
            min-height: 650px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            overflow: hidden;
            background: white;
            border-radius: 25px;
            box-shadow: 0 20px 60px rgba(6, 78, 75, .10);
        }

        /* Panel Informasi */
        .register-banner {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 45px;
            overflow: hidden;
            color: white;
            background: linear-gradient(145deg, #064e4b, #0d9488);
        }

        .register-banner::before,
        .register-banner::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,.07);
        }

        .register-banner::before {
            width: 350px;
            height: 350px;
            top: -130px;
            right: -150px;
        }

        .register-banner::after {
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

        /* Panel Form */
        .register-form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 45px;
        }

        .register-form-content {
            width: 100%;
            max-width: 360px;
        }

        .form-heading {
            margin-bottom: 25px;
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
            margin-bottom: 8px;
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
            height: 46px;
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

        .password-input {
            padding-right: 45px;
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

        .btn-register {
            height: 49px;
            border: none;
            border-radius: 10px;
            background: var(--primary);
            color: white;
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-register:hover {
            background: var(--primary-dark);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 7px 18px rgba(13,148,136,.2);
        }

        .login-text {
            color: var(--text-muted);
            font-size: 12px;
        }

        .login-text a {
            color: var(--primary);
            font-weight: 700;
        }

        .login-text a:hover {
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
            font-size: 11px;
        }

        .alert ul {
            padding-left: 18px;
        }

        @media (max-width: 768px) {
            body {
                padding: 20px 15px;
            }

            .register-wrapper {
                max-width: 450px;
                min-height: auto;
                grid-template-columns: 1fr;
            }

            .register-banner {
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

            .banner-illustration,
            .banner-footer {
                display: none;
            }

            .register-form-panel {
                padding: 35px 28px;
            }

            .form-heading h2 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

<div class="register-wrapper">

    {{-- Panel Informasi --}}
    <div class="register-banner">

        <div class="brand">
            <div class="brand-icon">
                <i class="fas fa-compass"></i>
            </div>
            <span>PARIWISATA</span>
        </div>

        <div class="banner-content">
            <span class="banner-label">
                <i class="fas fa-globe-asia me-2"></i>
                START YOUR ADVENTURE
            </span>

            <h1>
                Petualangan Baru Dimulai dari Sini.
            </h1>

            <p>
                Bergabunglah bersama kami untuk menemukan berbagai
                destinasi wisata menarik, mendapatkan informasi
                perjalanan, dan merencanakan liburan impian Anda.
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

    {{-- Panel Registrasi --}}
    <div class="register-form-panel">
        <div class="register-form-content">

            <div class="form-heading">
                <span class="text-uppercase fw-bold mb-2 d-block"
                      style="color: #0d9488; font-size: 11px; letter-spacing: 1px;">
                    Bergabung Bersama Kami
                </span>

                <h2>Buat Akun Wisatawan</h2>

                <p>
                    Lengkapi informasi berikut untuk membuat akun
                    dan mulai menjelajahi berbagai pilihan wisata.
                </p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <div class="d-flex align-items-center gap-2 mb-2 fw-bold">
                        <i class="fas fa-circle-exclamation"></i>
                        Periksa kembali data Anda.
                    </div>

                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.process') }}"
                  method="POST"
                  autocomplete="off">

                @csrf

                {{-- Nama Lengkap --}}
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap</label>

                    <div class="input-group-custom">
                        <i class="fas fa-user"></i>

                        <input
                            type="text"
                            name="name"
                            id="name"
                            class="form-control"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap"
                            autocomplete="off"
                            required
                        >
                    </div>
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label">Alamat Email</label>

                    <div class="input-group-custom">
                        <i class="fas fa-envelope"></i>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control"
                            value="{{ old('email') }}"
                            placeholder="Masukkan email"
                            autocomplete="off"
                            required
                        >
                    </div>
                </div>

                {{-- Password --}}
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>

                    <div class="input-group-custom">
                        <i class="fas fa-lock"></i>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control password-input"
                            placeholder="Buat password"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            data-target="password"
                            aria-label="Tampilkan password"
                        >
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                {{-- Konfirmasi Password --}}
                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">
                        Konfirmasi Password
                    </label>

                    <div class="input-group-custom">
                        <i class="fas fa-shield-halved"></i>

                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            class="form-control password-input"
                            placeholder="Ulangi password"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            data-target="password_confirmation"
                            aria-label="Tampilkan konfirmasi password"
                        >
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-register w-100">
                    <i class="fas fa-user-plus me-2"></i>
                    Daftar Sekarang
                </button>

            </form>

            <div class="text-center mt-4">
                <p class="login-text mb-0">
                    Sudah punya akun?
                    <a href="{{ route('login.wisatawan') }}"
                       class="text-decoration-none">
                        Login Sekarang
                    </a>
                </p>
            </div>

            <div class="text-center mt-3">
                <a href="/" class="back-home">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Beranda
                </a>
            </div>

        </div>
    </div>

</div>

<script>
    document.querySelectorAll('.password-toggle').forEach(button => {
        button.addEventListener('click', function () {
            const target = document.getElementById(this.dataset.target);
            const isPassword = target.type === 'password';

            target.type = isPassword ? 'text' : 'password';

            this.innerHTML = isPassword
                ? '<i class="fas fa-eye-slash"></i>'
                : '<i class="fas fa-eye"></i>';

            this.setAttribute(
                'aria-label',
                isPassword ? 'Sembunyikan password' : 'Tampilkan password'
            );
        });
    });
</script>

</body>
</html>