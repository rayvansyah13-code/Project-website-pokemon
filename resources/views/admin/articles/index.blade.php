@extends('layout.admin')

@section('title', 'Kelola Artikel | Pokémon Store')

@section('content')

<div class="container-fluid px-0">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Artikel / Berita</h3>
        <p class="text-muted mb-0">Kelola artikel atau berita Pokémon Store.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-3">

        <div style="width: 280px; max-width: 100%;">
            <label for="articleSearch" class="form-label mb-1">Search</label>
            <input
                type="text"
                id="articleSearch"
                class="form-control"
                placeholder="Cari artikel..."
            >
        </div>

        <a href="{{ route('admin.articles.create') }}" class="btn btn-primary">
            + Tambah Artikel
        </a>

    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table id="articleTable"
                       class="table table-hover align-middle mb-0"
                       style="width: 100%; table-layout: fixed;">

                    <thead class="table-light">
                        <tr>
                            <th style="width: 6%;">No</th>
                            <th style="width: 16%;">Gambar</th>
                            <th style="width: 32%;">Judul Artikel</th>
                            <th style="width: 16%;">Status</th>
                            <th style="width: 15%;">Tanggal</th>
                            <th style="width: 15%;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($articles as $article)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    @if($article->image)
                                        <img
                                            src="{{ asset('images/articles/' . $article->image) }}"
                                            alt="{{ $article->title }}"
                                            style="width: 85px; height: 85px; object-fit: contain; border-radius: 8px;"
                                        >
                                    @else
                                        <span class="text-muted">Tidak ada gambar</span>
                                    @endif
                                </td>

                                <td style="white-space: normal; overflow-wrap: anywhere; line-height: 1.6;">
                                    {{ $article->title }}
                                </td>

                                <td>
                                    @if($article->status == 'published')
                                        <span class="badge bg-success">Published</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Draft</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $article->created_at->format('d/m/Y') }}
                                </td>

                                <td>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="{{ route('admin.articles.edit', $article->id) }}"
                                           class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.articles.destroy', $article->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada artikel.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">
        <div id="articleInfo" class="text-muted small"></div>
        <div id="articlePagination"></div>
    </div>

</div>

@endsection

@push('scripts')
<script>
$(document).ready(function () {

    const table = $('#articleTable').DataTable({
        pageLength: 5,
        lengthChange: false,
        searching: true,
        ordering: true,
        info: false,
        paging: true,
        autoWidth: false,
        dom: 't',

        language: {
            emptyTable: 'Belum ada artikel.',
            zeroRecords: 'Artikel tidak ditemukan.'
        },

        columnDefs: [
            { orderable: false, targets: [0, 1, 5] }
        ],

        drawCallback: function () {
            const api = this.api();
            const info = api.page.info();

            $('#articleInfo').text(
                info.recordsDisplay === 0
                    ? 'Tidak ada data'
                    : 'Menampilkan ' + (info.start + 1) + '–' +
                      info.end + ' dari ' + info.recordsDisplay + ' artikel'
            );

            let pagination = '';

            pagination += `
                <button class="btn btn-sm btn-outline-secondary me-1"
                    id="articlePrev"
                    ${info.page === 0 ? 'disabled' : ''}>
                    Previous
                </button>
            `;

            for (let i = 0; i < info.pages; i++) {
                pagination += `
                    <button class="btn btn-sm ${info.page === i ? 'btn-primary' : 'btn-outline-secondary'} me-1 article-page"
                        data-page="${i}">
                        ${i + 1}
                    </button>
                `;
            }

            pagination += `
                <button class="btn btn-sm btn-outline-secondary"
                    id="articleNext"
                    ${info.page >= info.pages - 1 ? 'disabled' : ''}>
                    Next
                </button>
            `;

            $('#articlePagination').html(pagination);

            $('#articlePrev').on('click', function () {
                api.page('previous').draw('page');
            });

            $('#articleNext').on('click', function () {
                api.page('next').draw('page');
            });

            $('.article-page').on('click', function () {
                api.page(parseInt($(this).data('page'))).draw('page');
            });
        }
    });

    $('#articleSearch').on('keyup', function () {
        table.search(this.value).draw();
    });

});
</script>
@endpush