@extends('layout.admin')

@section('title', 'Edit Profil Perusahaan | Pokémon Store')

@section('content')

<div class="container-fluid px-0">

    {{-- JUDUL --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Edit Profil Perusahaan</h3>
        <p class="text-muted mb-0">Perbarui informasi perusahaan Pokémon Store.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.company-profile.update', $company->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <h5 class="fw-bold mb-3">Informasi Perusahaan</h5>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Perusahaan</label>
                    <input type="text"
                           name="company_name"
                           class="form-control"
                           value="{{ old('company_name', $company->company_name) }}"
                           required>
                    @error('company_name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Tagline</label>
                    <input type="text"
                           name="tagline"
                           class="form-control"
                           value="{{ old('tagline', $company->tagline) }}">
                    @error('tagline')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Tentang Perusahaan</label>
                    <textarea name="about"
                              class="form-control"
                              rows="4">{{ old('about', $company->about) }}</textarea>
                    @error('about')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <hr class="my-4">

                <h5 class="fw-bold mb-3">Visi dan Misi</h5>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Visi</label>
                    <textarea name="vision"
                              class="form-control"
                              rows="3">{{ old('vision', $company->vision) }}</textarea>
                    @error('vision')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Misi</label>
                    <textarea name="mission"
                              class="form-control"
                              rows="3">{{ old('mission', $company->mission) }}</textarea>
                    @error('mission')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <hr class="my-4">

                <h5 class="fw-bold mb-3">Informasi Kontak</h5>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat</label>
                    <input type="text"
                           name="address"
                           class="form-control"
                           value="{{ old('address', $company->address) }}">
                    @error('address')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nomor Telepon</label>
                    <input type="text"
                           name="phone"
                           class="form-control"
                           value="{{ old('phone', $company->phone) }}">
                    @error('phone')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email', $company->email) }}">
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <hr class="my-4">

                <h5 class="fw-bold mb-3">Logo Perusahaan</h5>

                <div class="mb-4">
                    @if($company->logo)
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Logo Saat Ini</label>
                            <div>
                                <img src="{{ route('company.logo', ['filename' => basename($company->logo)]) }}"
                                alt="Logo Perusahaan"
                                style="width: 120px; height: 120px; object-fit: contain;"
                                class="border rounded p-2">
                            </div>
                        </div>
                    @endif

                    <label class="form-label fw-semibold">Ganti Logo</label>
                    <input type="file"
                           name="logo"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,.webp">

                    <small class="text-muted">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </small>

                    @error('logo')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                </div>

                {{-- TOMBOL --}}
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.company-profile.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection