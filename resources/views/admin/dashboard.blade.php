@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Admin')

@section('content')

<div class="row g-4">

    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body">
                <div class="text-secondary small">Total Destinasi</div>
                <h3 class="fw-bold mt-2">0</h3>
                <i class="fa-solid fa-map-location-dot text-success"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body">
                <div class="text-secondary small">Paket Wisata</div>
                <h3 class="fw-bold mt-2">0</h3>
                <i class="fa-solid fa-suitcase text-primary"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body">
                <div class="text-secondary small">Wisatawan</div>
                <h3 class="fw-bold mt-2">0</h3>
                <i class="fa-solid fa-users text-warning"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body">
                <div class="text-secondary small">Pemesanan</div>
                <h3 class="fw-bold mt-2">0</h3>
                <i class="fa-solid fa-calendar-check text-danger"></i>
            </div>
        </div>
    </div>

</div>

<div class="card border-0 shadow-sm mt-4 rounded-3">
    <div class="card-body p-4">
        <h5 class="fw-bold">Selamat Datang, Administrator!</h5>
        <p class="text-secondary mb-0">
            Selamat datang di Dashboard Sistem Informasi Pariwisata.
            Kelola destinasi, paket wisata, dan pemesanan melalui menu navigasi.
        </p>
    </div>
</div>

@endsection