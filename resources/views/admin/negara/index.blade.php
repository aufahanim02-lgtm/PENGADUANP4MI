@extends('layouts.appadmin')

@section('page-title', 'Data Negara')

@section('content')

<style>
    .negara-page {
        padding: 10px 0 30px;
    }

    .negara-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .negara-heading h3 {
        color: #172554;
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .negara-heading p {
        color: #64748b;
        margin: 0;
    }

    .btn-tambah {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #2563eb;
        color: white;
        padding: 11px 18px;
        border-radius: 9px;
        text-decoration: none;
        font-weight: 700;
    }

    .btn-tambah:hover {
        background: #1d4ed8;
        color: white;
    }

    .stat-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        height: 100%;
        box-shadow: 0 4px 15px rgba(15, 23, 42, .04);
    }

    .stat-content {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 21px;
    }

    .icon-blue {
        background: #dbeafe;
        color: #2563eb;
    }

    .icon-green {
        background: #dcfce7;
        color: #15803d;
    }

    .icon-red {
        background: #fee2e2;
        color: #dc2626;
    }

    .stat-label {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 4px;
    }

    .stat-value {
        color: #172554;
        font-size: 23px;
        font-weight: 800;
        margin: 0;
    }

    .table-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(15, 23, 42, .04);
    }

    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        padding: 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .table-header h5 {
        color: #172554;
        font-weight: 800;
        margin: 0;
    }

    .search-form {
        display: flex;
        gap: 8px;
        width: 100%;
        max-width: 380px;
    }

    .search-form .form-control {
        border-radius: 8px;
        min-height: 42px;
    }

    .btn-cari {
        background: #2563eb;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 9px 15px;
    }

    .btn-reset {
        background: #f1f5f9;
        color: #475569;
        border-radius: 8px;
        padding: 9px 12px;
        text-decoration: none;
    }

    .table {
        margin: 0;
        vertical-align: middle;
        min-width: 850px;
    }

    .table thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 15px;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }

    .table tbody td {
        color: #334155;
        padding: 15px;
        border-color: #f1f5f9;
        font-size: 13px;
    }

    .negara-name {
        color: #172554;
        font-weight: 700;
    }

    .kode-badge {
        background: #eff6ff;
        color: #1d4ed8;
        border-radius: 7px;
        padding: 6px 10px;
        font-weight: 800;
        font-size: 12px;
    }

    .status-aktif,
    .status-nonaktif {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 800;
    }

    .status-aktif {
        background: #dcfce7;
        color: #15803d;
    }

    .status-nonaktif {
        background: #fee2e2;
        color: #b91c1c;
    }

    .action-group {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .btn-action {
        width: 33px;
        height: 33px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        text-decoration: none;
        border: none;
        font-size: 14px;
    }

    .btn-detail {
        background: #eff6ff;
        color: #2563eb;
    }

    .btn-edit {
        background: #fef3c7;
        color: #b45309;
    }

    .btn-hapus {
        background: #fee2e2;
        color: #dc2626;
    }

    .btn-action:hover {
        filter: brightness(.95);
    }

    .table-footer {
        padding: 17px 20px;
        border-top: 1px solid #e2e8f0;
    }

    .empty-state {
        padding: 45px 15px !important;
        text-align: center;
        color: #64748b !important;
    }

    .empty-state i {
        display: block;
        font-size: 35px;
        margin-bottom: 10px;
        color: #94a3b8;
    }

    .alert {
        border-radius: 10px;
    }

    @media (max-width: 576px) {
        .negara-heading h3 {
            font-size: 22px;
        }

        .search-form {
            max-width: 100%;
        }
    }
</style>

<div class="negara-page">

    {{-- HEADER --}}
    <div class="negara-heading">
        <div>
            <h3>Data Negara</h3>
            <p>Kelola informasi negara tujuan penempatan PMI.</p>
        </div>

        <a href="{{ route('admin.negara.create') }}" class="btn-tambah">
            <i class="bi bi-plus-circle"></i>
            Tambah Negara
        </a>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-circle me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-content">
                    <div class="stat-icon icon-blue">
                        <i class="bi bi-globe2"></i>
                    </div>
                    <div>
                        <div class="stat-label">Total Negara</div>
                        <h4 class="stat-value">{{ $jumlahNegara }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-content">
                    <div class="stat-icon icon-green">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div>
                        <div class="stat-label">Negara Aktif</div>
                        <h4 class="stat-value">{{ $jumlahAktif }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-content">
                    <div class="stat-icon icon-red">
                        <i class="bi bi-x-circle"></i>
                    </div>
                    <div>
                        <div class="stat-label">Negara Tidak Aktif</div>
                        <h4 class="stat-value">{{ $jumlahNonaktif }}</h4>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- TABEL --}}
    <div class="table-card">

        <div class="table-header">
            <h5>
                <i class="bi bi-list-ul me-2"></i>
                Daftar Negara
            </h5>

            <form action="{{ route('admin.negara.index') }}" method="GET" class="search-form">

                <input
                    type="text"
                    name="cari"
                    class="form-control"
                    placeholder="Cari nama negara atau kode ISO..."
                    value="{{ request('cari') }}">

                <button type="submit" class="btn-cari">
                    <i class="bi bi-search"></i>
                </button>

                @if(request('cari'))
                <a href="{{ route('admin.negara.index') }}" class="btn-reset" title="Reset pencarian">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
                @endif

            </form>
        </div>

        <div class="table-responsive">

            <table class="table">

                <thead>
                    <tr>
                        <th width="65">No.</th>
                        <th>Nama Negara</th>
                        <th>Kode ISO</th>
                        <th>Jumlah PMI</th>
                        <th>Perusahaan</th>
                        <th>Status</th>
                        <th width="125">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($negara as $item)

                    <tr>
                        <td>
                            {{ $negara->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <div class="negara-name">
                                <i class="bi bi-globe me-1 text-primary"></i>
                                {{ $item->namnegara }}
                            </div>
                        </td>

                        <td>
                            @if($item->kodeiso2)
                            <span class="kode-badge">
                                {{ $item->kodeiso2 }}
                            </span>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>

                        <td>
                            {{ $item->pmi_count }}
                        </td>

                        <td>
                            {{ $item->perusahaan_count }}
                        </td>

                        <td>
                            @if($item->aktif)
                            <span class="status-aktif">
                                <i class="bi bi-check-circle me-1"></i>
                                Aktif
                            </span>
                            @else
                            <span class="status-nonaktif">
                                <i class="bi bi-x-circle me-1"></i>
                                Tidak Aktif
                            </span>
                            @endif
                        </td>

                        <td>
                            <div class="action-group">

                                <a
                                    href="{{ route('admin.negara.show', $item->idnegara) }}"
                                    class="btn-action btn-detail"
                                    title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a
                                    href="{{ route('admin.negara.edit', $item->idnegara) }}"
                                    class="btn-action btn-edit"
                                    title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form
                                    action="{{ route('admin.negara.destroy', $item->idnegara) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus negara ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn-action btn-hapus"
                                        title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="7" class="empty-state">
                            <i class="bi bi-globe2"></i>

                            <strong>
                                Data negara belum tersedia
                            </strong>

                            <div class="mt-1">
                                @if(request('cari'))
                                Tidak ditemukan negara yang sesuai dengan pencarian.
                                @else
                                Silakan tambahkan data negara terlebih dahulu.
                                @endif
                            </div>
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="table-footer">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <small class="text-muted">
                    Menampilkan
                    {{ $negara->firstItem() ?? 0 }}
                    sampai
                    {{ $negara->lastItem() ?? 0 }}
                    dari
                    {{ $negara->total() }}
                    data negara
                </small>

                {{ $negara->links() }}

            </div>

        </div>

    </div>

</div>

@endsection