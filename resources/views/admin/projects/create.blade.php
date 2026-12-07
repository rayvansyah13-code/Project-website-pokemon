@extends('layout.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Tambah Produk</h3>
            <p class="text-muted mb-0">Tambahkan produk baru ke Pokémon Store.</p>
        </div>

        <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.projects.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Produk</label>
                    <input type="text" name="title"
                           class="form-control"
                           value="{{ old('title') }}"
                           placeholder="Masukkan nama produk">

                    @error('title')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="description" rows="4"
                              class="form-control"
                              placeholder="Masukkan deskripsi produk">{{ old('description') }}</textarea>

                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Teknologi</label>
                    <input type="text" name="teknologi"
                           class="form-control"
                           value="{{ old('teknologi') }}"
                           placeholder="Contoh: Pokémon TCG">

                    @error('teknologi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Harga (Rp)</label>
                        <input type="number" name="price"
                               class="form-control"
                               value="{{ old('price') }}"
                               min="0" placeholder="Contoh: 50000">

                        @error('price')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Stok</label>
                        <input type="number" name="stock"
                               class="form-control"
                               value="{{ old('stock') }}"
                               min="0" placeholder="Masukkan jumlah stok">

                        @error('stock')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Status Produk</label>
                    <select name="status" class="form-select">
                        <option value="">Pilih Status</option>
                        <option value="Tersedia" {{ old('status') == 'Tersedia' ? 'selected' : '' }}>
                            Tersedia
                        </option>
                        <option value="Habis" {{ old('status') == 'Habis' ? 'selected' : '' }}>
                            Habis
                        </option>
                    </select>

                    @error('status')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Gambar Produk</label>
                    <input type="file" name="image"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,.webp">

                    <small class="text-muted">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </small>

                    @error('image')
                        <br>
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary px-4">
                    Simpan Produk
                </button>

            </form>
        </div>
    </div>
</div>
@endsection