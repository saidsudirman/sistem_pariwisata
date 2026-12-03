@extends('layouts.app')

@section('title', 'Dashboard Wisatawan')

@section('content')

<div class="container py-5">

    <div class="bg-white rounded-4 shadow-sm p-4 mb-4">
        <h3 class="fw-bold">
            Selamat Datang, {{ auth()->user()->name }}!
        </h3>

        <p class="text-secondary mb-0">
            Temukan destinasi dan paket wisata menarik untuk perjalanan Anda.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="card-body">
                    <i class="fa-solid fa-map-location-dot fs-1 text-success mb-3"></i>
                    <h5 class="fw-bold">Destinasi Wisata</h5>
                    <p class="text-secondary">
                        Jelajahi berbagai destinasi wisata menarik.
                    </p>
                    <a href="#" class="btn btn-primary-custom">
                        Lihat Destinasi
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="card-body">
                    <i class="fa-solid fa-suitcase-rolling fs-1 text-success mb-3"></i>
                    <h5 class="fw-bold">Paket Wisata</h5>
                    <p class="text-secondary">
                        Temukan paket perjalanan sesuai kebutuhan Anda.
                    </p>
                    <a href="#" class="btn btn-primary-custom">
                        Lihat Paket
                    </a>
                </div>
            </div>
        </div>

    </div>

    <form action="{{ route('logout') }}" method="POST" class="mt-4">
        @csrf
        <button class="btn btn-outline-danger">
            <i class="fa-solid fa-right-from-bracket me-2"></i>
            Logout
        </button>
    </form>

</div>

@endsection