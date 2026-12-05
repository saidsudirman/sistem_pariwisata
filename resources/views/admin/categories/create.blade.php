
@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <a href="{{ route('admin.categories.index') }}"
           class="text-decoration-none text-success">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali ke Kategori
        </a>

        <h4 class="fw-bold mt-3 mb-1">Tambah Kategori Wisata</h4>
        <p class="text-muted mb-0">
            Masukkan informasi kategori wisata baru.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.categories.store') }}"
                  method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Kategori
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}"
                           placeholder="Contoh: Wisata Alam"
                           required>

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Deskripsi
                    </label>

                    <textarea name="description"
                              rows="4"
                              class="form-control @error('description') is-invalid @enderror"
                              placeholder="Masukkan deskripsi kategori">{{ old('description') }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-2"></i>
                        Simpan Kategori
                    </button>

                    <a href="{{ route('admin.categories.index') }}"
                       class="btn btn-secondary">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
