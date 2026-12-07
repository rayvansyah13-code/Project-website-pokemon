@extends('layout.admin')

@section('title', 'Dashboard Admin | Pokémon Store')

@section('content')

<div class="mb-4">
    <h2 class="fw-bold">Dashboard</h2>
    <p class="text-muted">
        Selamat datang di panel administrasi Pokémon Store.
    </p>
</div>

<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">

    {{-- Total Produk --}}
    <div class="col">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="text-primary mb-3">
                    <i class="fs-2">📦</i>
                </div>
                <p class="text-muted mb-1">Total Produk</p>
                <h2 class="fw-bold mb-0">{{ $totalProduk }}</h2>
            </div>
        </div>
    </div>

    {{-- Total Artikel --}}
    <div class="col">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="mb-3">
                    <i class="fs-2">📰</i>
                </div>
                <p class="text-muted mb-1">Total Artikel</p>
                <h2 class="fw-bold mb-0">{{ $totalArtikel }}</h2>
            </div>
        </div>
    </div>

    {{-- Total Galeri --}}
    <div class="col">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="mb-3">
                    <i class="fs-2">🖼️</i>
                </div>
                <p class="text-muted mb-1">Total Galeri</p>
                <h2 class="fw-bold mb-0">{{ $totalGaleri }}</h2>
            </div>
        </div>
    </div>

    {{-- Total Profil Perusahaan --}}
    <div class="col">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="mb-3">
                    <i class="fs-2">🏢</i>
                </div>
                <p class="text-muted mb-1">Profil Perusahaan</p>
                <h2 class="fw-bold mb-0">{{ $totalProfil }}</h2>
            </div>
        </div>
    </div>

    {{-- Total Admin --}}
    <div class="col">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="mb-3">
                    <i class="fs-2">👤</i>
                </div>
                <p class="text-muted mb-1">Total Admin</p>
                <h2 class="fw-bold mb-0">{{ $totalAdmin }}</h2>
            </div>
        </div>
    </div>

</div>

<div class="card border-0 shadow-sm mt-4">
    <div class="card-body p-4">
        <h5 class="fw-bold">Selamat Datang, Admin!</h5>
        <p class="text-muted mb-0">
            Kelola produk, artikel, galeri, dan profil perusahaan
            Pokémon Store melalui menu di sebelah kiri.
        </p>
    </div>
</div>

@endsection