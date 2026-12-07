@extends('layout.admin')

@section('title', 'Kelola Galeri | Pokémon Store')

@section('content')

<div class="container-fluid px-0">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Galeri</h3>
        <p class="text-muted mb-0">Kelola koleksi foto Pokémon Store.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-3">

        <div style="width: 280px; max-width: 100%;">
            <label for="gallerySearch" class="form-label mb-1">Search</label>
            <input
                type="search"
                id="gallerySearch"
                class="form-control"
                placeholder="Cari foto galeri..."
            >
        </div>

        <a href="{{ route('admin.galleries.create') }}" class="btn btn-primary">
            + Tambah Foto
        </a>

    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table id="galleryTable"
                       class="table table-hover align-middle mb-0"
                       style="width: 100%; table-layout: fixed;">

                    <thead class="table-light">
                        <tr>
                            <th style="width: 6%;">No</th>
                            <th style="width: 14%;">Foto</th>
                            <th style="width: 17%;">Judul</th>
                            <th style="width: 35%;">Deskripsi</th>
                            <th style="width: 13%;">Tanggal</th>
                            <th style="width: 15%;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($galleries as $gallery)
                            <tr>
                                <td></td>

                                <td>
                                    @if($gallery->image)
                                        <img
                                            src="{{ asset('images/galleries/' . $gallery->image) }}"
                                            alt="{{ $gallery->title }}"
                                            style="width: 75px; height: 75px; object-fit: contain; border-radius: 8px;"
                                        >
                                    @else
                                        <span class="text-muted">Tidak ada foto</span>
                                    @endif
                                </td>

                                <td style="white-space: normal; overflow-wrap: anywhere;">
                                    {{ $gallery->title }}
                                </td>

                                <td style="white-space: normal; overflow-wrap: anywhere; line-height: 1.6;">
                                    {{ $gallery->description ?: '-' }}
                                </td>

                                <td>
                                    {{ $gallery->created_at->format('d/m/Y') }}
                                </td>

                                <td>
                                    <div class="d-flex flex-wrap gap-2">

                                        <a href="{{ route('admin.galleries.edit', $gallery->id) }}"
                                           class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.galleries.destroy', $gallery->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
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

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">
        <div id="galleryInfo" class="text-muted small"></div>
        <div id="galleryPagination"></div>
    </div>

</div>

@endsection

@push('scripts')
<script>
$(document).ready(function () {

    if ($.fn.DataTable.isDataTable('#galleryTable')) {
        $('#galleryTable').DataTable().destroy();
    }

    const table = $('#galleryTable').DataTable({
        pageLength: 5,
        lengthChange: false,
        ordering: true,
        searching: true,
        paging: true,
        info: false,
        autoWidth: false,
        dom: 't',

        language: {
            emptyTable: 'Belum ada foto galeri.',
            zeroRecords: 'Data galeri tidak ditemukan.'
        },

        columnDefs: [
            {
                searchable: false,
                orderable: false,
                targets: [0, 1, 5]
            }
        ],

        order: [],

        drawCallback: function () {
            const api = this.api();
            const info = api.page.info();

            // Nomor urut otomatis
            api.column(0, { page: 'current' }).nodes().each(function (cell, i) {
                cell.innerHTML = info.start + i + 1;
            });

            // Informasi jumlah galeri
            $('#galleryInfo').text(
                info.recordsDisplay === 0
                    ? 'Tidak ada data'
                    : 'Menampilkan ' + (info.start + 1) +
                      ' sampai ' + info.end +
                      ' dari ' + info.recordsDisplay + ' foto'
            );

            // Pagination custom
            let pagination = '';

            pagination += `
                <button type="button"
                    class="btn btn-sm btn-outline-secondary me-1"
                    id="galleryPrev"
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
                    id="galleryNext"
                    ${info.page >= info.pages - 1 ? 'disabled' : ''}>
                    Next
                </button>
            `;

            $('#galleryPagination').html(pagination);
        }
    });

    // Search galeri
    $('#gallerySearch').on('input search', function () {
        table.search(this.value).draw();
    });

    // Pindah halaman
    $('#galleryPagination').on('click', '[data-page]', function () {
        table.page(Number($(this).data('page'))).draw('page');
    });

    // Previous
    $('#galleryPagination').on('click', '#galleryPrev', function () {
        table.page('previous').draw('page');
    });

    // Next
    $('#galleryPagination').on('click', '#galleryNext', function () {
        table.page('next').draw('page');
    });

});
</script>
@endpush