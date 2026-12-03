@extends('layouts.appadmin')

@section('page-title', 'Data Perusahaan')

@section('content')
<style>
    .perusahaan-page {
        padding: 10px 0 30px;
        color: #334155;
    }

    .perusahaan-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    .perusahaan-heading h2 {
        font-size: 23px;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 5px;
    }

    .perusahaan-heading p {
        color: #64748b;
        margin: 0;
        font-size: 13px;
    }

    .btn-primary-custom {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 9px;
        background: #2563eb;
        color: #fff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-primary-custom:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 20px;
    }

    .stat-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 13px;
        padding: 18px;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        font-size: 19px;
        background: #eff6ff;
        color: #2563eb;
    }

    .stat-card small {
        display: block;
        color: #64748b;
        font-size: 12px;
        margin-bottom: 4px;
    }

    .stat-card strong {
        color: #0f172a;
        font-size: 22px;
    }

    .content-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 13px;
        overflow: hidden;
    }

    .card-toolbar {
        padding: 17px 19px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .card-toolbar h5 {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
    }

    .search-form {
        display: flex;
        gap: 8px;
    }

    .search-form input {
        width: 240px;
        max-width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 8px 11px;
        font-size: 13px;
        outline: none;
    }

    .search-form input:focus {
        border-color: #3b82f6;
    }

    .search-form button,
    .search-form a {
        border: 0;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 13px;
        text-decoration: none;
    }

    .search-form button {
        background: #2563eb;
        color: #fff;
    }

    .search-form a {
        background: #f1f5f9;
        color: #475569;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .perusahaan-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .perusahaan-table th {
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 13px 15px;
        text-align: left;
        white-space: nowrap;
    }

    .perusahaan-table td {
        padding: 14px 15px;
        border-top: 1px solid #f1f5f9;
        font-size: 13px;
        vertical-align: middle;
    }

    .perusahaan-table tbody tr:hover {
        background: #f8fafc;
    }

    .company-name {
        color: #0f172a;
        font-weight: 650;
    }

    .muted {
        color: #64748b;
    }

    .status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .status.active {
        background: #dcfce7;
        color: #15803d;
    }

    .status.inactive {
        background: #fee2e2;
        color: #b91c1c;
    }

    .action-group {
        display: flex;
        gap: 6px;
    }

    .action-btn {
        width: 31px;
        height: 31px;
        display: grid;
        place-items: center;
        border-radius: 7px;
        text-decoration: none;
        border: 0;
        cursor: pointer;
    }

    .action-show {
        background: #eff6ff;
        color: #2563eb;
    }

    .action-edit {
        background: #fef3c7;
        color: #b45309;
    }

    .action-delete {
        background: #fee2e2;
        color: #dc2626;
    }

    .empty-state {
        text-align: center;
        padding: 38px 15px !important;
        color: #64748b;
    }

    .pagination-wrap {
        padding: 15px 18px;
    }

    .alert {
        border-radius: 9px;
        font-size: 13px;
    }

    @media(max-width:700px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .search-form {
            width: 100%;
        }

        .search-form input {
            flex: 1;
            width: 100%;
        }
    }
</style>

<div class="perusahaan-page">
    <div class="perusahaan-heading">
        <div>
            <h2>Data Perusahaan</h2>
            <p>Kelola informasi perusahaan berdasarkan negara penempatan PMI.</p>
        </div>
        <a href="{{ route('admin.perusahaan.create') }}" class="btn-primary-custom">
            <i class="bi bi-plus-lg"></i> Tambah Perusahaan
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-buildings"></i></div>
            <div><small>Total Perusahaan</small><strong>{{ number_format($jumlahPerusahaan ?? 0) }}</strong></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#dcfce7;color:#16a34a"><i class="bi bi-check-circle"></i></div>
            <div><small>Perusahaan Aktif</small><strong>{{ number_format($jumlahAktif ?? 0) }}</strong></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#fee2e2;color:#dc2626"><i class="bi bi-pause-circle"></i></div>
            <div><small>Perusahaan Nonaktif</small><strong>{{ number_format($jumlahNonaktif ?? 0) }}</strong></div>
        </div>
    </div>

    <div class="content-card">
        <div class="card-toolbar">
            <h5><i class="bi bi-list-ul me-2"></i>Daftar Perusahaan</h5>
            <form action="{{ route('admin.perusahaan.index') }}" method="GET" class="search-form">
                <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama atau negara...">
                <button type="submit"><i class="bi bi-search"></i></button>
                @if(request('cari'))
                <a href="{{ route('admin.perusahaan.index') }}">Reset</a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table class="perusahaan-table">
                <thead>
                    <tr>
                        <th width="55">No</th>
                        <th>Nama Perusahaan</th>
                        <th>Negara</th>
                        <th>No. HP</th>
                        <th>Email</th>
                        <th>Jumlah PMI</th>
                        <th>Status</th>
                        <th width="125">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($perusahaan as $item)
                    <tr>
                        <td>{{ $perusahaan->firstItem() + $loop->index }}</td>
                        <td><span class="company-name">{{ $item->namaperusahaan }}</span></td>
                        <td>{{ $item->negara->namnegara ?? '-' }}</td>
                        <td>{{ $item->nohp ?: '-' }}</td>
                        <td>{{ $item->email ?: '-' }}</td>
                        <td><span class="badge text-bg-primary">{{ $item->pmi_count ?? 0 }}</span></td>
                        <td>
                            @if($item->aktif)
                            <span class="status active">Aktif</span>
                            @else
                            <span class="status inactive">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-group">
                                <a href="{{ route('admin.perusahaan.show', $item->idperusahaan) }}" class="action-btn action-show" title="Detail"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('admin.perusahaan.edit', $item->idperusahaan) }}" class="action-btn action-edit" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                <form action="{{ route('admin.perusahaan.destroy', $item->idperusahaan) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus perusahaan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn action-delete" title="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="empty-state">
                            <i class="bi bi-building fs-2 d-block mb-2"></i>
                            Belum ada data perusahaan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            {{ $perusahaan->links() }}
        </div>
    </div>
</div>
@endsection