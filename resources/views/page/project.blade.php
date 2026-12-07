@extends('layout.app')

@section('title', 'Katalog Pokémon')
@section('content')

<div class="container mt-5 mb-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold">Koleksi Booster Pack Pokemon</h2>
        <p class="text-muted">
            Temukan booster pack Pokemon favoritmu.
        </p>
    </div>

    <div class="row row-cols-1 row-cols-md-5 g-4">
        @forelse ($projects as $project)
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <img
                        src="{{ asset('images/' . $project->image) }}"
                        class="card-img-top"
                        alt="{{ $project->title }}"
                        style="height: 200px; object-fit: contain;"
                    >

                    <div class="card-body d-flex flex-column">
                        <h6 class="fw-bold">
                            {{ $project->title }}
                        </h6>

                        <p class="text-muted small">
                            {{ $project->description }}
                        </p>

                        <h5 class="text-danger fw-bold mt-auto">
                            Rp{{ number_format($project->price, 0, ',', '.') }}
                        </h5>

                        <p class="small mb-3">
                            Stok: {{ $project->stock }} pack
                        </p>

                        <a
                            href="{{ route('project.show', $project->id) }}"
                            class="btn btn-primary w-100"
                        >
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <p>Belum ada produk booster pack.</p>
            </div>
        @endforelse
    </div>

    {{-- Navigasi halaman --}}
    <div class="d-flex justify-content-center gap-4 mt-4">
        @if ($projects->onFirstPage())
            <span class="text-muted">Previous</span>
        @else
            <a href="{{ $projects->previousPageUrl() }}">Previous</a>
        @endif

        @if ($projects->hasMorePages())
            <a href="{{ $projects->nextPageUrl() }}">Next</a>
        @else
            <span class="text-muted">Next</span>
        @endif
    </div>
</div>

@endsection