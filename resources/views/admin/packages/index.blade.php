
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Paket Wisata</h4>
            <p class="text-muted mb-0">
                Kelola informasi dan paket perjalanan wisata.
            </p>
        </div>

        <a href="{{ route('admin.packages.create') }}"
           class="btn btn-success mt-3 mt-md-0">
            <i class="fas fa-plus me-2"></i>Tambah Paket Wisata
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Tabel Paket --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">Daftar Paket Wisata</h6>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No.</th>
                            <th>Nama Paket</th>
                            <th>Destinasi</th>
                            <th>Durasi</th>
                            <th>Harga</th>
                            <th>Pemesanan</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($packages as $package)
                            <tr>
                                <td class="ps-3">
                                    {{ $packages->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $package->name }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $package->slug }}
                                    </small>
                                </td>

                                <td>
                                    @forelse($package->destinations as $destination)
                                        <span class="badge bg-light text-dark border mb-1">
                                            {{ $destination->name }}
                                        </span>
                                    @empty
                                        <span class="text-muted small">
                                            Belum ada destinasi
                                        </span>
                                    @endforelse
                                </td>

                                <td>
                                    {{ $package->duration_days }} Hari
                                    {{ $package->duration_nights }} Malam
                                </td>

                                <td class="fw-semibold text-success">
                                    Rp {{ number_format($package->price, 0, ',', '.') }}
                                </td>

                                <td>
                                    <span class="badge bg-info-subtle text-info">
                                        {{ $package->bookings_count }}
                                    </span>
                                </td>

                                <td>
                                    @if($package->status === 'aktif')
                                        <span class="badge bg-success-subtle text-success">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('admin.packages.edit', $package->id) }}"
                                           class="btn btn-sm btn-outline-warning"
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('admin.packages.destroy', $package->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus paket wisata ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="fas fa-suitcase-rolling fa-3x text-muted mb-3"></i>
                                    <h6 class="fw-semibold">Belum Ada Paket Wisata</h6>
                                    <p class="text-muted mb-3">
                                        Silakan tambahkan paket wisata terlebih dahulu.
                                    </p>

                                    <a href="{{ route('admin.packages.create') }}"
                                       class="btn btn-success btn-sm">
                                        <i class="fas fa-plus me-2"></i>Tambah Paket
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($packages->hasPages())
            <div class="card-footer bg-white">
                {{ $packages->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
