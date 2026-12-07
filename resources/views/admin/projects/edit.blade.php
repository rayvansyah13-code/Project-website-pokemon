@extends('layout.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Edit Produk</h3>
            <p class="text-muted mb-0">Perbarui informasi produk Pokémon Store.</p>
        </div>

        <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.projects.update', $project->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Produk</label>
                    <input type="text" name="title"
                           class="form-control"
                           value="{{ old('title', $project->title) }}">

                    @error('title')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="description" rows="4"
                              class="form-control">{{ old('description', $project->description) }}</textarea>

                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Teknologi</label>
                    <input type="text" name="teknologi"
                           class="form-control"
                           value="{{ old('teknologi', $project->teknologi) }}">

                    @error('teknologi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Harga (Rp)</label>
                        <input type="number" name="price"
                               class="form-control"
                               min="0"
                               value="{{ old('price', $project->price) }}">

                        @error('price')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Stok</label>
                        <input type="number" name="stock"
                               class="form-control"
                               min="0"
                               value="{{ old('stock', $project->stock) }}">

                        @error('stock')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Status Produk</label>
                    <select name="status" class="form-select">
                        <option value="Tersedia"
                            {{ old('status', $project->status) == 'Tersedia' ? 'selected' : '' }}>
                            Tersedia
                        </option>
                        <option value="Habis"
                            {{ old('status', $project->status) == 'Habis' ? 'selected' : '' }}>
                            Habis
                        </option>
                    </select>

                    @error('status')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Gambar Saat Ini</label>
                    <div>
                        <img src="{{ asset('images/' . $project->image) }}"
                             alt="Gambar {{ $project->title }}"
                             style="width: 150px; height: 120px; object-fit: cover;"
                             class="rounded">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Ganti Gambar (Opsional)</label>
                    <input type="file" name="image"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,.webp">

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti gambar. Maksimal 2 MB.
                    </small>

                    @error('image')
                        <br>
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary px-4">
                    Simpan Perubahan
                </button>

            </form>
        </div>
    </div>
</div>
@endsection