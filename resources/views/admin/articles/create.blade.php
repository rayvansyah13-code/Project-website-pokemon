@extends('layout.admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Tambah Artikel</h3>
            <p class="text-muted mb-0">Buat artikel atau berita baru Pokémon Store.</p>
        </div>

        <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.articles.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul Artikel</label>
                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ old('title') }}"
                           placeholder="Masukkan judul artikel">

                    @error('title')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Isi Artikel</label>
                    <textarea name="content"
                              rows="7"
                              class="form-control"
                              placeholder="Tuliskan isi artikel di sini...">{{ old('content') }}</textarea>

                    @error('content')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Gambar Artikel</label>
                    <input type="file"
                           name="image"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,.webp">

                    <small class="text-muted">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB. Gambar bersifat opsional.
                    </small>

                    @error('image')
                        <br>
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Status Artikel</label>
                    <select name="status" class="form-select">
                        <option value="">Pilih Status</option>
                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>
                            Draft
                        </option>
                        <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>
                            Published
                        </option>
                    </select>

                    @error('status')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary px-4">
                    Simpan Artikel
                </button>

            </form>

        </div>
    </div>
</div>
@endsection