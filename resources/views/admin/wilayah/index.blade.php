@extends('layouts.appadmin')

@section('page-title', 'Data Wilayah')

@section('content')

<style>
    .wilayah-page {
        padding: 8px 0 32px;
        color: #334155;
    }

    .wilayah-page * {
        box-sizing: border-box;
    }

    .wilayah-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 24px;
    }

    .wilayah-heading h3 {
        color: #172554;
        font-size: 25px;
        font-weight: 800;
        margin: 0 0 6px;
    }

    .wilayah-heading p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    .btn-tambah {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 17px;
        background: #2563eb;
        color: #fff;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s;
    }

    .btn-tambah:hover {
        background: #1d4ed8;
        color: #fff;
        transform: translateY(-1px);
    }

    /* STATISTIK */

    .wilayah-stat {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 13px;
        padding: 21px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
    }

    .stat-label {
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .stat-number {
        color: #172554;
        font-size: 29px;
        font-weight: 800;
    }

    .stat-description {
        color: #94a3b8;
        font-size: 11px;
        margin-top: 5px;
    }

    .stat-icon {
        width: 47px;
        height: 47px;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #dbeafe;
        color: #2563eb;
        border-radius: 12px;
        font-size: 21px;
    }

    /* CARD */

    .wilayah-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
    }

    .wilayah-card-header {
        padding: 21px 23px;
        border-bottom: 1px solid #e2e8f0;
    }

    .card-heading {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .card-heading-icon {
        width: 39px;
        height: 39px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 10px;
        font-size: 18px;
    }

    .card-heading h5 {
        color: #172554;
        font-size: 15px;
        font-weight: 800;
        margin: 0 0 4px;
    }

    .card-heading p {
        color: #94a3b8;
        font-size: 11px;
        margin: 0;
    }

    /* PENCARIAN */

    .filter-form {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 19px;
    }

    .search-box {
        position: relative;
        flex: 1;
        max-width: 430px;
        min-width: 220px;
    }

    .search-box i {
        position: absolute;
        top: 50%;
        left: 13px;
        transform: translateY(-50%);
        color: #94a3b8;
    }

    .search-box input {
        width: 100%;
        min-height: 41px;
        padding: 9px 12px 9px 37px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 12px;
        outline: none;
    }

    .search-box input:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .10);
    }

    .btn-filter,
    .btn-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 41px;
        padding: 9px 16px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s;
    }

    .btn-filter {
        color: #fff;
        background: #2563eb;
        border: 1px solid #2563eb;
    }

    .btn-filter:hover {
        color: #fff;
        background: #1d4ed8;
    }

    .btn-reset {
        color: #64748b;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
    }

    .btn-reset:hover {
        color: #334155;
        background: #f1f5f9;
    }

    /* TABEL */

    .table-responsive {
        padding: 0 20px;
    }

    .wilayah-table {
        min-width: 720px;
        margin: 0;
    }

    .wilayah-table thead th {
        padding: 15px 12px;
        color: #64748b;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .5px;
        white-space: nowrap;
    }

    .wilayah-table tbody td {
        padding: 15px 12px;
        color: #475569;
        font-size: 12px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
    }

    .wilayah-table tbody tr:last-child td {
        border-bottom: none;
    }

    .wilayah-table tbody tr:hover {
        background: #f8fbff;
    }

    .number-cell {
        color: #94a3b8 !important;
        font-weight: 700;
    }

    .wilayah-name {
        color: #172554;
        font-weight: 700;
    }

    .wilayah-date {
        color: #64748b;
        font-size: 11px;
    }

    .action-group {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .action-group form {
        margin: 0;
    }

    .btn-action {
        width: 33px;
        height: 33px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        cursor: pointer;
        transition: .2s;
    }

    .btn-action:hover {
        transform: translateY(-2px);
    }

    .btn-show {
        color: #2563eb;
        background: #dbeafe;
    }

    .btn-edit {
        color: #b45309;
        background: #fef3c7;
    }

    .btn-delete {
        color: #dc2626;
        background: #fee2e2;
    }

    /* DATA KOSONG */

    .empty-data {
        padding: 45px 15px !important;
        text-align: center;
        color: #94a3b8 !important;
    }

    .empty-data i {
        color: #cbd5e1;
        font-size: 35px;
        display: block;
        margin-bottom: 10px;
    }

    .empty-data strong {
        display: block;
        color: #475569;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .empty-data span {
        font-size: 11px;
    }

    /* PAGINATION */

    .table-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        padding: 17px 23px;
        border-top: 1px solid #e2e8f0;
    }

    .table-info {
        color: #94a3b8;
        font-size: 11px;
    }

    .table-footer .pagination {
        margin: 0;
    }

    .table-footer .page-link {
        color: #475569;
        border-color: #e2e8f0;
        font-size: 11px;
    }

    .table-footer .page-item.active .page-link {
        color: #fff;
        background: #2563eb;
        border-color: #2563eb;
    }

    /* RESPONSIVE */

    @media(max-width: 768px) {
        .wilayah-heading h3 {
            font-size: 22px;
        }

        .wilayah-card-header {
            padding: 17px;
        }

        .table-responsive {
            padding: 0 12px;
        }

        .table-footer {
            padding: 15px 17px;
        }
    }

    @media(max-width: 576px) {
        .wilayah-heading {
            align-items: stretch;
        }

        .btn-tambah {
            width: 100%;
            justify-content: center;
        }

        .search-box {
            min-width: 100%;
            max-width: 100%;
        }

        .btn-filter,
        .btn-reset {
            flex: 1;
        }
    }
</style>

<div class="wilayah-page">

    {{-- HEADER --}}
    <div class="wilayah-heading">
        <div>
            <h3>Data Wilayah</h3>
            <p>
                Kelola data provinsi, kabupaten, dan kecamatan
                yang terdaftar dalam sistem.
            </p>
        </div>

        <a href="{{ route('admin.wilayah.create') }}" class="btn-tambah">
            <i class="bi bi-plus-circle"></i>
            Tambah Wilayah
        </a>
    </div>

    {{-- PESAN SUKSES --}}
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}

        <button type="button"
            class="btn-close"
            data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- PESAN ERROR --}}
    @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-circle-fill me-2"></i>
        {{ session('error') }}

        <button type="button"
            class="btn-close"
            data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- VALIDASI --}}
    @if ($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali data berikut:</strong>

        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4 col-sm-6">
            <div class="wilayah-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Wilayah</div>

                        <div class="stat-number">
                            {{ number_format($totalWilayah ?? 0, 0, ',', '.') }}
                        </div>

                        <div class="stat-description">
                            Jumlah seluruh wilayah terdaftar
                        </div>
                    </div>

                    <div class="stat-icon">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- CARD TABEL --}}
    <div class="wilayah-card">

        <div class="wilayah-card-header">

            <div class="card-heading">
                <div class="card-heading-icon">
                    <i class="bi bi-map-fill"></i>
                </div>

                <div>
                    <h5>Daftar Data Wilayah</h5>
                    <p>Data administratif wilayah yang tersimpan.</p>
                </div>
            </div>

            {{-- PENCARIAN --}}
            <form action="{{ route('admin.wilayah.index') }}"
                method="GET"
                class="filter-form">

                <div class="search-box">
                    <i class="bi bi-search"></i>

                    <input type="text"
                        name="cari"
                        placeholder="Cari provinsi, kabupaten, atau kecamatan..."
                        value="{{ request('cari') }}">
                </div>

                <button type="submit" class="btn-filter">
                    <i class="bi bi-search"></i>
                    Cari
                </button>

                <a href="{{ route('admin.wilayah.index') }}"
                    class="btn-reset">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    Reset
                </a>
            </form>
        </div>

        {{-- TABEL --}}
        <div class="table-responsive">

            <table class="table table-hover wilayah-table">

                <thead>
                    <tr>
                        <th width="55">No.</th>
                        <th>Provinsi</th>
                        <th>Kabupaten</th>
                        <th>Kecamatan</th>
                        <th>Tanggal Dibuat</th>
                        <th width="125">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($data as $item)

                    <tr>
                        <td class="number-cell">
                            {{ $data->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <div class="wilayah-name">
                                {{ $item->provinsi }}
                            </div>
                        </td>

                        <td>
                            {{ $item->kabupaten }}
                        </td>

                        <td>
                            {{ $item->kecamatan }}
                        </td>

                        <td>
                            <div class="wilayah-date">
                                <i class="bi bi-calendar3 me-1"></i>

                                {{ $item->created_at
                                        ? $item->created_at->format('d/m/Y')
                                        : '-' }}
                            </div>
                        </td>

                        <td>
                            <div class="action-group">

                                {{-- DETAIL --}}
                                <a href="{{ route('admin.wilayah.show', $item->idwilayah) }}"
                                    class="btn-action btn-show"
                                    title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>

                                {{-- EDIT --}}
                                <a href="{{ route('admin.wilayah.edit', $item->idwilayah) }}"
                                    class="btn-action btn-edit"
                                    title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                {{-- HAPUS --}}
                                <form action="{{ route('admin.wilayah.destroy', $item->idwilayah) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus wilayah ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="btn-action btn-delete"
                                        title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="6" class="empty-data">

                            <i class="bi bi-inbox"></i>

                            <strong>
                                @if (request('cari'))
                                Data wilayah tidak ditemukan.
                                @else
                                Belum ada data wilayah.
                                @endif
                            </strong>

                            <span>
                                @if (request('cari'))
                                Silakan gunakan kata kunci pencarian lainnya.
                                @else
                                Tambahkan data wilayah melalui tombol Tambah Wilayah.
                                @endif
                            </span>

                        </td>
                    </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="table-footer">

            <div class="table-info">
                Menampilkan
                <strong>{{ $data->firstItem() ?? 0 }}</strong>
                sampai
                <strong>{{ $data->lastItem() ?? 0 }}</strong>
                dari
                <strong>{{ $data->total() }}</strong>
                data wilayah
            </div>

            <div>
                {{ $data->links() }}
            </div>

        </div>

    </div>

</div>

@endsection