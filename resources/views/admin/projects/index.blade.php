@extends('layout.admin')

@section('title', 'Kelola Produk | Pokémon Store')

@section('content')

{{-- JUDUL DAN KONTROL --}}
<div class="mb-4">
    <h2 class="fw-bold">Kelola Produk</h2>
    <p class="text-muted mb-3">Daftar produk Pokémon Store.</p>

    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3">

        {{-- SEARCH DI KIRI --}}
        <div>
            <label for="customSearch" class="form-label mb-1">Search</label>
            <input
                type="search"
                id="customSearch"
                class="form-control"
                placeholder="Cari produk..."
                style="width: 280px; max-width: 100%;"
            >
        </div>

        {{-- TOMBOL DI KANAN --}}
        <div class="d-flex gap-2">
            <a href="{{ route('admin.projects.export-pdf') }}" class="btn btn-danger">
                <i class="bi bi-file-earmark-pdf"></i> Cetak PDF
            </a>

            <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">
                + Tambah Produk
            </a>
        </div>

    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

{{-- TABEL PRODUK --}}
<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table id="produkTable"
                   class="table table-hover align-middle mb-0"
                   style="width: 100%; table-layout: fixed;">

                <thead class="table-light">
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th style="width: 14%;">Gambar</th>
                        <th style="width: 20%;">Nama Produk</th>
                        <th style="width: 13%;">Harga</th>
                        <th style="width: 8%;">Stok</th>
                        <th style="width: 12%;">Status</th>
                        <th style="width: 18%;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($projects as $project)
                    <tr>
                        <td></td>

                        <td>
                            @if($project->image)
                                <img
                                    src="{{ asset('images/' . $project->image) }}"
                                    alt="{{ $project->title }}"
                                    style="width: 85px; height: 85px; object-fit: contain; border-radius: 8px;"
                                >
                            @else
                                -
                            @endif
                        </td>

                        <td style="white-space: normal; overflow-wrap: anywhere;">
                            {{ $project->title }}
                        </td>

                        <td data-order="{{ $project->price }}">
                            Rp {{ number_format($project->price, 0, ',', '.') }}
                        </td>

                        <td>{{ $project->stock }}</td>

                        <td>
                            @if($project->stock > 0)
                                <span class="badge bg-success">Tersedia</span>
                            @else
                                <span class="badge bg-danger">Stok Habis</span>
                            @endif
                        </td>

                        <td>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('admin.projects.edit', $project->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('admin.projects.destroy', $project->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    </div>
</div>

{{-- PAGINATION DI LUAR CARD --}}
<div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
    <div id="customInfo" class="text-muted small"></div>
    <div id="customPagination"></div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function () {

    let table = $('#produkTable').DataTable({
        pageLength: 5,
        lengthChange: false,
        ordering: true,
        searching: true,
        paging: true,

        // Hanya menampilkan tabel
        dom: 't',

        language: {
            zeroRecords: "Data produk tidak ditemukan",
            emptyTable: "Belum ada produk"
        },

        columnDefs: [
            {
                searchable: false,
                orderable: false,
                targets: [0, 1, 6]
            }
        ],

        order: [],

        drawCallback: function () {
            let api = this.api();
            let info = api.page.info();

            // Nomor urut otomatis
            api.column(0, { page: 'current' }).nodes().each(function (cell, i) {
                cell.innerHTML = info.start + i + 1;
            });

            // Informasi jumlah produk
            $('#customInfo').text(
                'Menampilkan ' +
                (info.recordsDisplay === 0 ? 0 : info.start + 1) +
                ' sampai ' +
                info.end +
                ' dari ' +
                info.recordsDisplay +
                ' produk'
            );

            // Pagination custom
            let pagination = '';

            pagination += `
                <button type="button"
                    class="btn btn-sm btn-outline-secondary me-1"
                    id="prevPage"
                    ${info.page === 0 ? 'disabled' : ''}>
                    Previous
                </button>
            `;

            for (let i = 0; i < info.pages; i++) {
                pagination += `
                    <button type="button"
                        class="btn btn-sm me-1 ${i === info.page ? 'btn-primary' : 'btn-outline-secondary'}"
                        data-page="${i}">
                        ${i + 1}
                    </button>
                `;
            }

            pagination += `
                <button type="button"
                    class="btn btn-sm btn-outline-secondary"
                    id="nextPage"
                    ${info.page >= info.pages - 1 ? 'disabled' : ''}>
                    Next
                </button>
            `;

            $('#customPagination').html(pagination);
        }
    });

    // Search custom
    $('#customSearch').on('keyup search', function () {
        table.search(this.value).draw();
    });

    // Pindah halaman
    $('#customPagination').on('click', '[data-page]', function () {
        table.page(Number($(this).data('page'))).draw('page');
    });

    // Previous
    $('#customPagination').on('click', '#prevPage', function () {
        table.page('previous').draw('page');
    });

    // Next
    $('#customPagination').on('click', '#nextPage', function () {
        table.page('next').draw('page');
    });

});
</script>
@endpush