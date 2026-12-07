@extends('layout.admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Edit Artikel</h3>
            <p class="text-muted mb-0">Perbarui informasi artikel Pokémon Store.</p>
        </div>

        <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.articles.update', $article->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul Artikel</label>
                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ old('title', $article->title) }}">

                    @error('title')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Isi Artikel</label>
                    <textarea name="content"
                              rows="7"
                              class="form-control">{{ old('content', $article->content) }}</textarea>

                    @error('content')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Gambar Saat Ini</label>

                    @if($article->image)
                        <div class="mb-2">
                            <img src="{{ asset('images/articles/' . $article->image) }}"
                                 alt="Gambar artikel"
                                 style="width: 160px; height: 120px; object-fit: cover;"
                                 class="rounded">
                        </div>
                    @else
                        <p class="text-muted">Belum ada gambar.</p>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Ganti Gambar (Opsional)</label>
                    <input type="file"
                           name="image"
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

                <div class="mb-4">
                    <label class="form-label fw-semibold">Status Artikel</label>
                    <select name="status" class="form-select">
                        <option value="draft"
                            {{ old('status', $article->status) == 'draft' ? 'selected' : '' }}>
                            Draft
                        </option>

                        <option value="published"
                            {{ old('status', $article->status) == 'published' ? 'selected' : '' }}>
                            Published
                        </option>
                    </select>

                    @error('status')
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