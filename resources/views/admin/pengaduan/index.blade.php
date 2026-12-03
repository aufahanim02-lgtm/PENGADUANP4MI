
@extends('layouts.appadmin')

@section('title', 'Data Pengaduan - Pengaduan P4MI')

@section('page-title', 'Data Pengaduan')

@section('content')

@php
    $statusAktif = request('status');

    $daftarStatus = [
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ];

    $statusClass = [
        'menunggu_verifikasi' => 'waiting',
        'diproses' => 'process',
        'selesai' => 'done',
        'ditolak' => 'rejected',
    ];
@endphp

<div class="pengaduan-page">

    <div class="stat-grid">

        <div class="stat-card total">
            <div class="stat-top">
                <span>Total Pengaduan</span>
                <div class="stat-icon blue">📋</div>
            </div>
            <h3>{{ $jumlahPengaduan }}</h3>
            <small>Seluruh laporan masuk</small>
        </div>

        <div class="stat-card waiting">
            <div class="stat-top">
                <span>Menunggu Verifikasi</span>
                <div class="stat-icon yellow">⏳</div>
            </div>
            <h3>{{ $jumlahMenunggu }}</h3>
            <small>Menunggu pemeriksaan</small>
        </div>

        <div class="stat-card process">
            <div class="stat-top">
                <span>Sedang Diproses</span>
                <div class="stat-icon cyan">⚙️</div>
            </div>
            <h3>{{ $jumlahDiproses }}</h3>
            <small>Sedang ditangani petugas</small>
        </div>

        <div class="stat-card done">
            <div class="stat-top">
                <span>Pengaduan Selesai</span>
                <div class="stat-icon green">✓</div>
            </div>
            <h3>{{ $jumlahSelesai }}</h3>
            <small>Penanganan telah selesai</small>
        </div>

        <div class="stat-card rejected">
            <div class="stat-top">
                <span>Pengaduan Ditolak</span>
                <div class="stat-icon red">✕</div>
            </div>
            <h3>{{ $jumlahDitolak }}</h3>
            <small>Laporan tidak dapat diproses</small>
        </div>

    </div>

    {{-- DAFTAR PENGADUAN --}}
    <div class="content-card">

        <div class="content-card-header">

            <div class="header-information">
                <div>
                    <h3>Daftar Seluruh Pengaduan</h3>
                    <p>
                        Cari laporan, periksa status, dan buka detail
                        pengaduan untuk melakukan penugasan.
                    </p>
                </div>

                <span class="total-label">
                    {{ $data->total() }} Data
                </span>
            </div>

            {{-- PENCARIAN DAN FILTER --}}
            <form
                action="{{ route('admin.pengaduan.index') }}"
                method="GET"
                class="filter-area">

                <div class="search-input">
                    <span>⌕</span>
                    <input
                        type="text"
                        name="cari"
                        value="{{ request('cari') }}"
                        placeholder="Cari nomor tiket, judul, atau nama pengadu...">
                </div>

                <select name="status">
                    <option value="">Semua Status</option>

                    @foreach ($daftarStatus as $value => $label)
                        <option
                            value="{{ $value }}"
                            {{ $statusAktif === $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn-filter">
                    <span>⌕</span> Cari
                </button>

                @if(request()->filled('cari') || request()->filled('status'))
                    <a
                        href="{{ route('admin.pengaduan.index') }}"
                        class="btn-reset">
                        Reset
                    </a>
                @endif

            </form>

        </div>

        {{-- TABEL --}}
        <div class="table-responsive">

            <table class="pengaduan-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Tiket</th>
                        <th>Pengadu</th>
                        <th>Judul Pengaduan</th>
                        <th>Kategori</th>
                        <th>Petugas</th>
                        <th>Status</th>
                        <th>Tanggal Masuk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($data as $key => $item)

                        @php
                            $status = $item->status ?? '';

                            $label = $daftarStatus[$status]
                                ?? ucfirst(str_replace('_', ' ', $status));

                            $badgeClass = $statusClass[$status] ?? 'default';
                        @endphp

                        <tr>

                            <td>
                                {{ $data->firstItem() + $key }}
                            </td>

                            <td>
                                <span class="ticket-number">
                                    {{ $item->nomor_tiket ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <div class="person-name">
                                    {{ $item->pengadu->nama ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <div class="complaint-title">
                                    {{ \Illuminate\Support\Str::limit($item->judul, 45) }}
                                </div>
                            </td>

                            <td>
                                {{ $item->kategori->namakategori ?? '-' }}
                            </td>

                            <td>
                                @if($item->petugas)
                                    <span class="officer-name">
                                        {{ $item->petugas->nama }}
                                    </span>
                                @else
                                    <span class="not-assigned">
                                        Belum ditugaskan
                                    </span>
                                @endif
                            </td>

                            <td>
                                <span class="status-badge {{ $badgeClass }}">
                                    {{ $label }}
                                </span>
                            </td>

                            <td>
                                <span class="date-text">
                                    {{ $item->created_at
                                        ? $item->created_at->format('d-m-Y')
                                        : '-' }}
                                </span>
                            </td>

                            <td>
                                <a
                                    href="{{ route('admin.pengaduan.show', $item->idpengaduan) }}"
                                    class="btn-detail">
                                    Detail <span>→</span>
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9">
                                <div class="empty-data">
                                    <div class="empty-icon">📂</div>

                                    <h4>Data pengaduan tidak ditemukan</h4>

                                    <p>
                                        Belum ada laporan yang sesuai dengan
                                        pencarian atau filter yang dipilih.
                                    </p>

                                    @if(request()->filled('cari') || request()->filled('status'))
                                        <a href="{{ route('admin.pengaduan.index') }}">
                                            Tampilkan semua pengaduan
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($data->hasPages())
            <div class="pagination-area">
                <div class="pagination-information">
                    Menampilkan
                    <strong>{{ $data->firstItem() ?? 0 }}</strong>
                    sampai
                    <strong>{{ $data->lastItem() ?? 0 }}</strong>
                    dari
                    <strong>{{ $data->total() }}</strong>
                    pengaduan
                </div>

                <div class="pagination-links">
                    {{ $data->links() }}
                </div>
            </div>
        @endif

    </div>

</div>

<style>
    .pengaduan-page {
        padding: 5px 0 30px;
    }

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .page-heading h2 {
        color: #172033;
        font-size: 23px;
        font-weight: 750;
        margin: 0 0 7px;
    }

    .page-heading p,
    .section-title p {
        color: #8490a3;
        font-size: 13px;
        margin: 0;
    }

    .section-title {
        margin-bottom: 15px;
    }

    .section-title h3 {
        color: #172033;
        font-size: 16px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .stat-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: #fff;
        border: 1px solid #e7ebf2;
        border-radius: 13px;
        padding: 17px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .03);
        min-width: 0;
    }

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
    }

    .stat-top > span {
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
    }

    .stat-card h3 {
        color: #172033;
        font-size: 27px;
        font-weight: 800;
        margin: 0 0 5px;
    }

    .stat-card small {
        color: #8490a3;
        font-size: 10px;
    }

    .stat-card.total {
        border-left: 4px solid #2563eb;
    }

    .stat-card.waiting {
        border-left: 4px solid #e6a700;
    }

    .stat-card.process {
        border-left: 4px solid #0891b2;
    }

    .stat-card.done {
        border-left: 4px solid #16a34a;
    }

    .stat-card.rejected {
        border-left: 4px solid #dc2626;
    }

    .stat-icon {
        width: 35px;
        height: 35px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 10px;
        font-size: 15px;
        flex-shrink: 0;
    }

    .stat-icon.blue {
        background: #eff6ff;
        color: #2563eb;
    }

    .stat-icon.yellow {
        background: #fef3c7;
        color: #a16207;
    }

    .stat-icon.cyan {
        background: #e0f2fe;
        color: #087990;
    }

    .stat-icon.green {
        background: #dcfce7;
        color: #15803d;
    }

    .stat-icon.red {
        background: #fee2e2;
        color: #dc2626;
    }

    .content-card {
        background: #fff;
        border: 1px solid #e7ebf2;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .03);
    }

    .content-card-header {
        padding: 20px;
        border-bottom: 1px solid #edf0f5;
    }

    .header-information {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .header-information h3 {
        color: #172033;
        font-size: 15px;
        font-weight: 750;
        margin: 0 0 5px;
    }

    .header-information p {
        color: #8490a3;
        font-size: 12px;
        margin: 0;
    }

    .total-label {
        background: #eff6ff;
        color: #1d4ed8;
        border-radius: 20px;
        padding: 7px 12px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .filter-area {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 18px;
    }

    .search-input {
        flex: 1;
        min-width: 230px;
        display: flex;
        align-items: center;
        border: 1px solid #dce2eb;
        border-radius: 8px;
        padding: 0 12px;
        min-height: 42px;
    }

    .search-input span {
        color: #8490a3;
        font-size: 21px;
        margin-right: 8px;
    }

    .search-input input {
        border: 0;
        outline: none;
        width: 100%;
        min-width: 0;
        color: #334155;
        font-size: 12px;
        background: transparent;
    }

    .filter-area select {
        min-height: 42px;
        min-width: 175px;
        border: 1px solid #dce2eb;
        border-radius: 8px;
        padding: 8px 12px;
        color: #334155;
        background: white;
        font-size: 12px;
        outline: none;
    }

    .search-input:focus-within,
    .filter-area select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .08);
    }

    .btn-filter,
    .btn-reset {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 5px;
        min-height: 42px;
        border: 0;
        border-radius: 8px;
        padding: 9px 16px;
        font-size: 12px;
        font-weight: 650;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-filter {
        background: #1d4ed8;
        color: white;
    }

    .btn-filter:hover {
        background: #1e40af;
        color: white;
    }

    .btn-reset {
        background: #f1f5f9;
        color: #475569;
    }

    .btn-reset:hover {
        background: #e2e8f0;
        color: #172033;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .pengaduan-table {
        width: 100%;
        min-width: 1050px;
        border-collapse: collapse;
    }

    .pengaduan-table th {
        background: #f8fafc;
        color: #64748b;
        font-size: 10px;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: .35px;
        text-align: left;
        padding: 14px 15px;
        white-space: nowrap;
    }

    .pengaduan-table td {
        padding: 14px 15px;
        border-top: 1px solid #edf0f5;
        color: #475569;
        font-size: 12px;
        vertical-align: middle;
    }

    .pengaduan-table tbody tr:hover {
        background: #fafcff;
    }

    .ticket-number {
        color: #1d4ed8;
        font-weight: 750;
        white-space: nowrap;
    }

    .person-name {
        color: #172033;
        font-weight: 650;
        min-width: 110px;
    }

    .complaint-title {
        color: #334155;
        font-weight: 600;
        min-width: 150px;
        max-width: 220px;
    }

    .officer-name {
        color: #334155;
        font-weight: 600;
        white-space: nowrap;
    }

    .not-assigned {
        color: #b45309;
        background: #fffbeb;
        border-radius: 6px;
        padding: 5px 8px;
        font-size: 10px;
        white-space: nowrap;
    }

    .date-text {
        white-space: nowrap;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    .status-badge.waiting {
        background: #fef3c7;
        color: #92400e;
    }

    .status-badge.process {
        background: #e0f2fe;
        color: #075985;
    }

    .status-badge.done {
        background: #dcfce7;
        color: #166534;
    }

    .status-badge.rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    .status-badge.default {
        background: #f1f5f9;
        color: #475569;
    }

    .btn-detail {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #eff6ff;
        color: #1d4ed8;
        padding: 7px 11px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        transition: .2s;
    }

    .btn-detail:hover {
        background: #1d4ed8;
        color: white;
    }

    .empty-data {
        padding: 45px 20px !important;
        text-align: center;
    }

    .empty-icon {
        font-size: 30px;
        margin-bottom: 10px;
    }

    .empty-data h4 {
        color: #334155;
        font-size: 14px;
        margin: 0 0 6px;
    }

    .empty-data p {
        color: #8490a3;
        font-size: 12px;
        margin: 0 0 12px;
    }

    .empty-data a {
        color: #2563eb;
        font-size: 12px;
        font-weight: 650;
        text-decoration: none;
    }

    .pagination-area {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding: 16px 20px;
        border-top: 1px solid #edf0f5;
    }

    .pagination-information {
        color: #8490a3;
        font-size: 11px;
    }

    .pagination-information strong {
        color: #334155;
    }

    .pagination-links nav {
        margin: 0;
    }

    .pagination-links p {
        margin: 0;
    }

    @media (max-width: 1200px) {
        .stat-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 900px) {
        .stat-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .stat-grid {
            grid-template-columns: 1fr;
        }

        .page-heading h2 {
            font-size: 20px;
        }

        .content-card-header {
            padding: 16px;
        }

        .header-information {
            align-items: flex-start;
        }

        .filter-area {
            flex-direction: column;
        }

        .search-input,
        .filter-area select,
        .btn-filter,
        .btn-reset {
            width: 100%;
        }

        .pagination-area {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

@endsection
