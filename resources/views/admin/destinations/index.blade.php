
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Destinasi Wisata</h4>
            <p class="text-muted mb-0">Kelola informasi destinasi wisata.</p>
        </div>

        <a href="{{ route('admin.destinations.create') }}" class="btn btn-success">
            <i class="fas fa-plus me-2"></i>Tambah Destinasi
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">Daftar Destinasi Wisata</h6>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Destinasi</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Harga Tiket</th>
                            <th>Foto</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($destinations as $destination)
                            <tr>
                                <td>{{ $destinations->firstItem() + $loop->index }}</td>

                                <td class="fw-semibold">
                                    {{ $destination->name }}
                                </td>

                                <td>
                                    {{ $destination->category->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $destination->city }}, {{ $destination->province }}
                                </td>

                                <td>
                                    Rp {{ number_format($destination->ticket_price, 0, ',', '.') }}
                                </td>

                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ $destination->images_count }} Foto
                                    </span>
                                </td>

                                <td>
                                    @if($destination->status === 'aktif')
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.destinations.edit', $destination->id) }}"
                                           class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('admin.destinations.destroy', $destination->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus destinasi ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="fas fa-map-marked-alt fa-3x text-muted mb-3"></i>
                                    <p class="text-muted mb-0">
                                        Belum ada destinasi wisata.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $destinations->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
