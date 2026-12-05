
@extends('layouts.app')

@section('title', 'Formulir Pemesanan')

@section('content')

<style>
    .booking-form-hero {
        position: relative;
        overflow: hidden;
        padding: 55px 0;
        color: white;
        background: linear-gradient(120deg, #064e4b, #0d9488, #14b8a6);
    }

    .booking-form-hero::before,
    .booking-form-hero::after {
        content: '';
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
    }

    .booking-form-hero::before {
        width: 280px;
        height: 280px;
        top: -130px;
        right: -50px;
    }

    .booking-form-hero::after {
        width: 200px;
        height: 200px;
        bottom: -120px;
        left: -50px;
    }

    .booking-form-hero .container {
        position: relative;
        z-index: 1;
    }

    .booking-form-card {
        border: 1px solid #f1f5f9;
        border-radius: 22px;
        background: white;
        box-shadow: 0 10px 35px rgba(15,23,42,.05);
    }

    .booking-package-card {
        padding: 25px;
        border-radius: 20px;
        background: linear-gradient(135deg, #ecfdf5, #f0fdfa);
        border: 1px solid #ccfbf1;
    }

    .package-icon {
        width: 65px;
        height: 65px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 18px;
        background: white;
        color: #0d9488;
        font-size: 29px;
        box-shadow: 0 5px 15px rgba(15,118,110,.08);
    }

    .package-price {
        color: #0d9488;
        font-size: 25px;
        font-weight: 800;
    }

    .form-label {
        color: #334155;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .form-control {
        padding: 12px 15px;
        border: 1px solid #e2e8f0;
        border-radius: 11px;
        font-size: 14px;
    }

    .form-control:focus {
        border-color: #0d9488;
        box-shadow: 0 0 0 .2rem rgba(13,148,136,.12);
    }

    .form-control:disabled {
        background: #f8fafc;
        color: #64748b;
    }

    .form-section-title {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 17px;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 25px;
    }

    .form-section-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #ccfbf1;
        color: #0d9488;
    }

    .form-hint {
        color: #94a3b8;
        font-size: 12px;
        margin-top: 7px;
    }

    .booking-submit {
        padding: 14px;
        border-radius: 12px;
        font-weight: 700;
        background: #0d9488;
        border: none;
        transition: all .25s ease;
    }

    .booking-submit:hover {
        background: #0f766e;
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(13,148,136,.2);
    }

    .booking-notice {
        padding: 17px;
        border-radius: 13px;
        background: #f0fdfa;
        border: 1px solid #ccfbf1;
        color: #0f766e;
        font-size: 13px;
        line-height: 1.7;
    }

    .booking-back {
        color: #0d9488;
        text-decoration: none;
        font-weight: 700;
        transition: .2s;
    }

    .booking-back:hover {
        color: #0f766e;
        transform: translateX(-3px);
    }

    @media(max-width: 767px) {
        .booking-form-hero {
            padding: 40px 0;
        }

        .booking-form-card {
            border-radius: 17px;
        }

        .package-price {
            font-size: 22px;
        }
    }
</style>

<!-- Hero -->
<section class="booking-form-hero">
    <div class="container">
        <span class="small fw-bold" style="letter-spacing: 1px; color: rgba(255,255,255,.8);">
            <i class="fas fa-ticket-alt me-2"></i>
            PEMESANAN PAKET WISATA
        </span>

        <h1 class="fw-bold mt-3 mb-2">
            Formulir Pemesanan
        </h1>

        <p class="mb-0" style="color: rgba(255,255,255,.85);">
            Lengkapi informasi berikut untuk merencanakan perjalanan Anda.
        </p>
    </div>
</section>

<section class="py-5" style="background: #f8fafc;">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-lg-8">

                <!-- Kembali -->
                <a href="{{ route('packages.show', $package->slug) }}"
                   class="booking-back">
                    <i class="fas fa-arrow-left me-2"></i>
                    Kembali ke Detail Paket
                </a>

                <!-- Informasi Paket -->
                <div class="booking-package-card mt-4 mb-4">
                    <div class="d-flex align-items-center gap-3 flex-wrap">

                        <div class="package-icon">
                            <i class="fas fa-suitcase-rolling"></i>
                        </div>

                        <div class="flex-grow-1">
                            <small class="text-success fw-bold">
                                PAKET YANG DIPILIH
                            </small>

                            <h5 class="fw-bold mt-1 mb-1">
                                {{ $package->name }}
                            </h5>

                            <p class="text-muted small mb-0">
                                <i class="far fa-clock me-1"></i>
                                {{ $package->duration_days }} Hari
                                {{ $package->duration_nights }} Malam
                            </p>
                        </div>

                    </div>

                    <hr style="border-color: #ccfbf1;">

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <small class="text-muted">
                                Harga Paket
                            </small>

                            <div class="package-price">
                                Rp {{ number_format($package->price, 0, ',', '.') }}
                                <small class="text-muted fs-6 fw-normal">/ orang</small>
                            </div>
                        </div>

                        @if($package->quota)
                            <div class="text-end">
                                <small class="text-muted d-block">
                                    Kuota Tersedia
                                </small>

                                <strong class="text-success">
                                    {{ $package->quota }} Peserta
                                </strong>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Form -->
                <div class="booking-form-card">
                    <div class="p-4 p-lg-5">

                        <div class="form-section-title">
                            <div class="form-section-icon">
                                <i class="fas fa-clipboard-list"></i>
                            </div>

                            Informasi Pemesanan
                        </div>

                        <form action="{{ route('wisatawan.bookings.store', $package->slug) }}"
                              method="POST">
                            @csrf

                            <!-- Nama Pemesan -->
                            <div class="mb-4">
                                <label class="form-label">
                                    Nama Pemesan
                                </label>

                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"
                                          style="border-radius: 11px 0 0 11px;">
                                        <i class="fas fa-user text-success"></i>
                                    </span>

                                    <input type="text"
                                           class="form-control border-start-0"
                                           style="border-radius: 0 11px 11px 0;"
                                           value="{{ auth()->user()->name }}"
                                           disabled>
                                </div>

                                <div class="form-hint">
                                    Nama pemesan diambil dari akun yang sedang digunakan.
                                </div>
                            </div>

                            <!-- Jumlah Peserta -->
                            <div class="mb-4">
                                <label class="form-label">
                                    Jumlah Peserta
                                    <span class="text-danger">*</span>
                                </label>

                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"
                                          style="border-radius: 11px 0 0 11px;">
                                        <i class="fas fa-users text-success"></i>
                                    </span>

                                    <input type="number"
                                           name="participants"
                                           class="form-control border-start-0 @error('participants') is-invalid @enderror"
                                           style="border-radius: 0 11px 11px 0;"
                                           min="1"
                                           max="{{ $package->quota }}"
                                           value="{{ old('participants', 1) }}"
                                           required>
                                </div>

                                @error('participants')
                                    <div class="text-danger small mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror

                                @if($package->quota)
                                    <div class="form-hint">
                                        Maksimal {{ $package->quota }} peserta untuk paket ini.
                                    </div>
                                @endif
                            </div>

                            <!-- Tanggal Keberangkatan -->
                            <div class="mb-4">
                                <label class="form-label">
                                    Tanggal Keberangkatan
                                    <span class="text-danger">*</span>
                                </label>

                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"
                                          style="border-radius: 11px 0 0 11px;">
                                        <i class="far fa-calendar-alt text-success"></i>
                                    </span>

                                    <input type="date"
                                           name="departure_date"
                                           class="form-control border-start-0 @error('departure_date') is-invalid @enderror"
                                           style="border-radius: 0 11px 11px 0;"
                                           min="{{ now()->toDateString() }}"
                                           value="{{ old('departure_date') }}"
                                           required>
                                </div>

                                @error('departure_date')
                                    <div class="text-danger small mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Catatan -->
                            <div class="mb-4">
                                <label class="form-label">
                                    Catatan Tambahan
                                    <span class="text-muted fw-normal">(Opsional)</span>
                                </label>

                                <textarea name="notes"
                                          class="form-control @error('notes') is-invalid @enderror"
                                          rows="4"
                                          placeholder="Tuliskan permintaan atau informasi tambahan jika ada...">{{ old('notes') }}</textarea>

                                @error('notes')
                                    <div class="text-danger small mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Informasi Harga -->
                            <div class="booking-notice mb-4">
                                <div class="d-flex gap-3">
                                    <i class="fas fa-info-circle fa-lg mt-1"></i>

                                    <div>
                                        <strong>Informasi Pemesanan</strong>

                                        <p class="mb-0 mt-1">
                                            Total harga akan dihitung berdasarkan
                                            harga paket dikalikan jumlah peserta.
                                            Pemesanan akan menunggu konfirmasi dari admin.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Tombol -->
                            <button type="submit"
                                    class="btn btn-success booking-submit text-white w-100">
                                <i class="fas fa-paper-plane me-2"></i>
                                Kirim Pemesanan
                            </button>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

@endsection
