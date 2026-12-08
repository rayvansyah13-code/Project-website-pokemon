@extends('layout.admin')

@section('title', 'Profil Perusahaan | Pokémon Store')

@section('content')

<div class="container-fluid px-0">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Profil Perusahaan</h3>
        <p class="text-muted mb-0">Kelola informasi perusahaan Pokémon Store.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            Periksa kembali data yang dimasukkan.
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-3">

        <div style="width: 280px; max-width: 100%;">
            <label for="companySearch" class="form-label mb-1">Search</label>
            <input
                type="search"
                id="companySearch"
                class="form-control"
                placeholder="Cari profil perusahaan..."
            >
        </div>

        <a href="{{ route('admin.company-profile.create') }}" class="btn btn-primary">
            + Tambah Profil
        </a>

    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table id="companyTable"
                       class="table table-hover align-middle mb-0"
                       style="width: 100%; min-width: 1500px;">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Logo</th>
                            <th>Nama Perusahaan</th>
                            <th>Tagline</th>
                            <th>Tentang Perusahaan</th>
                            <th>Visi</th>
                            <th>Misi</th>
                            <th>Alamat</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($companies as $company)
                            <tr>
                                <td></td>

                                <td>
                                    @if($company->logo)
                                       <img 
                                       src="{{ route('company.logo', ['filename' => basename($company->logo)]) }}"
                                       alt="Logo {{ $company->company_name }}"
                                       style="width: 90px; height: 90px; object-fit: contain;"
                                       >
                                    @else
                                        <span class="text-muted">Tidak ada logo</span>
                                    @endif
                                </td>

                                <td style="white-space: normal;">
                                    {{ $company->company_name }}
                                </td>

                                <td style="white-space: normal;">
                                    {{ $company->tagline ?: '-' }}
                                </td>

                                <td style="white-space: normal;">
                                    {{ $company->about ?: '-' }}
                                </td>

                                <td style="white-space: normal;">
                                    {{ $company->vision ?: '-' }}
                                </td>

                                <td style="white-space: normal;">
                                    {{ $company->mission ?: '-' }}
                                </td>

                                <td style="white-space: normal;">
                                    {{ $company->address ?: '-' }}
                                </td>

                                <td>{{ $company->email ?: '-' }}</td>

                                <td>{{ $company->phone ?: '-' }}</td>

                                <td>
                                    <div class="d-flex flex-wrap gap-2">

                                        <a href="{{ route('admin.company-profile.edit', $company->id) }}"
                                           class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.company-profile.destroy', $company->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus profil perusahaan ini?')">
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
        <div id="companyInfo" class="text-muted small"></div>
        <div id="companyPagination"></div>
    </div>

</div>

@endsection

@push('scripts')
<script>
$(document).ready(function () {

    if ($.fn.DataTable.isDataTable('#companyTable')) {
        $('#companyTable').DataTable().destroy();
    }

    const table = $('#companyTable').DataTable({
        pageLength: 5,
        lengthChange: false,
        ordering: true,
        searching: true,
        paging: true,
        info: false,
        autoWidth: false,
        dom: 't',
        scrollX: true,

        language: {
            emptyTable: 'Belum ada data profil perusahaan.',
            zeroRecords: 'Data perusahaan tidak ditemukan.'
        },

        columnDefs: [
            {
                searchable: false,
                orderable: false,
                targets: [0, 1, 10]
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

            // Informasi jumlah perusahaan
            $('#companyInfo').text(
                info.recordsDisplay === 0
                    ? 'Tidak ada data'
                    : 'Menampilkan ' + (info.start + 1) +
                      ' sampai ' + info.end +
                      ' dari ' + info.recordsDisplay + ' perusahaan'
            );

            // Pagination custom
            let pagination = '';

            pagination += `
                <button type="button"
                    class="btn btn-sm btn-outline-secondary me-1"
                    id="companyPrev"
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
                    id="companyNext"
                    ${info.page >= info.pages - 1 ? 'disabled' : ''}>
                    Next
                </button>
            `;

            $('#companyPagination').html(pagination);
        }
    });

    // Pencarian profil perusahaan
    $('#companySearch').on('input search', function () {
        table.search(this.value).draw();
    });

    // Pindah halaman
    $('#companyPagination').on('click', '[data-page]', function () {
        table.page(Number($(this).data('page'))).draw('page');
    });

    // Previous
    $('#companyPagination').on('click', '#companyPrev', function () {
        table.page('previous').draw('page');
    });

    // Next
    $('#companyPagination').on('click', '#companyNext', function () {
        table.page('next').draw('page');
    });

});
</script>
@endpush