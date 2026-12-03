@extends('layouts.appadmin')

@section('title', 'Log Aktivitas - Pengaduan P4MI')
@section('page-title', 'Log Aktivitas')

@section('content')

<style>
    .log-page {
        color: #334155;
        padding-bottom: 30px;
    }

    .log-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .log-header h3 {
        font-size: 22px;
        font-weight: 750;
        color: #0f172a;
        margin-bottom: 5px;
    }

    .log-header p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    .log-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 22px;
    }

    .log-stat {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 13px;
        padding: 19px;
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    .log-stat-icon {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .log-stat-icon.blue {
        background: #eff6ff;
        color: #2563eb;
    }

    .log-stat-icon.green {
        background: #ecfdf5;
        color: #059669;
    }

    .log-stat-icon.purple {
        background: #f5f3ff;
        color: #7c3aed;
    }

    .log-stat small {
        display: block;
        color: #64748b;
        font-size: 12px;
        margin-bottom: 4px;
    }

    .log-stat strong {
        display: block;
        color: #0f172a;
        font-size: 22px;
        font-weight: 750;
    }

    .log-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .log-card-header {
        padding: 17px 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .log-card-header h5 {
        margin: 0;
        color: #0f172a;
        font-size: 15px;
        font-weight: 700;
    }

    .log-filter {
        padding: 20px;
    }

    .log-filter label {
        display: block;
        color: #475569;
        font-size: 12px;
        font-weight: 650;
        margin-bottom: 7px;
    }

    .log-filter .form-control,
    .log-filter .form-select {
        min-height: 42px;
        border-radius: 8px;
        border-color: #cbd5e1;
        font-size: 13px;
    }

    .log-filter .form-control:focus,
    .log-filter .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
    }

    .log-table-wrap {
        overflow-x: auto;
    }

    .log-table {
        width: 100%;
        min-width: 950px;
        border-collapse: collapse;
    }

    .log-table thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 14px 15px;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }

    .log-table tbody td {
        padding: 14px 15px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 12px;
        vertical-align: middle;
    }

    .log-table tbody tr:hover {
        background: #f8fafc;
    }

    .log-user {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .log-avatar {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: #eff6ff;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 750;
        flex-shrink: 0;
    }

    .log-user strong {
        display: block;
        color: #1e293b;
        font-size: 12px;
    }

    .log-user small {
        display: block;
        color: #94a3b8;
        font-size: 11px;
        margin-top: 3px;
    }

    .log-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 6px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .log-module {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 6px;
        background: #f1f5f9;
        color: #475569;
        font-size: 10px;
        font-weight: 700;
    }

    .log-description {
        max-width: 230px;
        color: #64748b;
        line-height: 1.5;
    }

    .log-ip {
        color: #475569;
        font-family: monospace;
        font-size: 11px;
    }

    .log-date {
        color: #475569;
        white-space: nowrap;
        font-size: 11px;
    }

    .log-detail-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 7px;
        background: #eff6ff;
        color: #2563eb;
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .log-detail-btn:hover {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .log-empty {
        text-align: center;
        padding: 45px 20px !important;
        color: #94a3b8;
    }

    .log-empty i {
        display: block;
        font-size: 32px;
        margin-bottom: 10px;
    }

    .log-pagination {
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .log-pagination small {
        color: #64748b;
        font-size: 12px;
    }

    .log-pagination .pagination {
        margin: 0;
    }

    @media (max-width: 768px) {
        .log-stats {
            grid-template-columns: 1fr;
        }

        .log-header h3 {
            font-size: 19px;
        }

        .log-filter {
            padding: 15px;
        }
    }
</style>

<div class="log-page">

    {{-- HEADER --}}
    <div class="log-header">
        <div>
            <h3>Log Aktivitas</h3>
            <p>
                Pantau dan periksa seluruh aktivitas pengguna
                dalam sistem Pengaduan P4MI.
            </p>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="log-stats">

        <div class="log-stat">
            <div class="log-stat-icon blue">
                <i class="bi bi-journal-text"></i>
            </div>
            <div>
                <small>Total Log Aktivitas</small>
                <strong>{{ number_format($totalLog) }}</strong>
            </div>
        </div>

        <div class="log-stat">
            <div class="log-stat-icon green">
                <i class="bi bi-calendar-check"></i>
            </div>
            <div>
                <small>Aktivitas Hari Ini</small>
                <strong>{{ number_format($totalHariIni) }}</strong>
            </div>
        </div>

        <div class="log-stat">
            <div class="log-stat-icon purple">
                <i class="bi bi-people"></i>
            </div>
            <div>
                <small>Pengguna Tercatat</small>
                <strong>{{ number_format($totalPengguna) }}</strong>
            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="log-card">

        <div class="log-card-header">
            <h5>
                <i class="bi bi-funnel me-2"></i>
                Filter dan Pencarian Log
            </h5>
        </div>

        <div class="log-filter">

            <form action="{{ route('admin.logaktivitas.index') }}" method="GET">

                <div class="row g-3">

                    <div class="col-lg-3 col-md-6">
                        <label for="cari">Pencarian</label>
                        <input
                            type="text"
                            name="cari"
                            id="cari"
                            class="form-control"
                            placeholder="Nama, aktivitas, IP..."
                            value="{{ request('cari') }}">
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label for="aktivitas">Jenis Aktivitas</label>
                        <select name="aktivitas" id="aktivitas" class="form-select">
                            <option value="">Semua Aktivitas</option>

                            @foreach($daftarAktivitas as $aktivitas)
                            <option
                                value="{{ $aktivitas }}"
                                {{ request('aktivitas') == $aktivitas ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_', ' ', $aktivitas)) }}
                            </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label for="modul">Modul</label>
                        <select name="modul" id="modul" class="form-select">
                            <option value="">Semua Modul</option>

                            @foreach($daftarModul as $modul)
                            <option
                                value="{{ $modul }}"
                                {{ request('modul') == $modul ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_', ' ', $modul)) }}
                            </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-search me-1"></i>
                            Cari
                        </button>

                        <a
                            href="{{ route('admin.logaktivitas.index') }}"
                            class="btn btn-light border"
                            title="Reset filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- TABEL LOG --}}
    <div class="log-card">

        <div class="log-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5>
                <i class="bi bi-list-ul me-2"></i>
                Daftar Riwayat Aktivitas
            </h5>

            <span class="text-muted" style="font-size:12px;">
                {{ $logaktivitas->total() }} data ditemukan
            </span>
        </div>

        <div class="log-table-wrap">

            <table class="log-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pengguna</th>
                        <th>Aktivitas</th>
                        <th>Modul</th>
                        <th>Deskripsi</th>
                        <th>Alamat IP</th>
                        <th>Waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($logaktivitas as $index => $item)

                    <tr>

                        <td class="text-muted">
                            {{ $logaktivitas->firstItem() + $index }}
                        </td>

                        <td>
                            <div class="log-user">

                                <div class="log-avatar">
                                    {{ strtoupper(substr($item->user->nama ?? 'S', 0, 1)) }}
                                </div>

                                <div>
                                    <strong>
                                        {{ $item->user->nama ?? 'Sistem / Tidak diketahui' }}
                                    </strong>

                                    <small>
                                        {{ $item->user->username ?? 'Pengguna tidak tersedia' }}
                                    </small>
                                </div>

                            </div>
                        </td>

                        <td>
                            <span class="log-badge">
                                {{ ucfirst(str_replace('_', ' ', $item->aktivitas ?? '-')) }}
                            </span>
                        </td>

                        <td>
                            <span class="log-module">
                                {{ ucfirst(str_replace('_', ' ', $item->modul ?? '-')) }}
                            </span>
                        </td>

                        <td>
                            <div class="log-description">
                                {{ \Illuminate\Support\Str::limit($item->deskripsi ?? '-', 75) }}
                            </div>
                        </td>

                        <td>
                            <span class="log-ip">
                                {{ $item->ip ?? '-' }}
                            </span>
                        </td>

                        <td>
                            <div class="log-date">
                                {{ $item->created_at?->format('d/m/Y') ?? '-' }}
                                <br>
                                <span class="text-muted">
                                    {{ $item->created_at?->format('H:i:s') ?? '' }}
                                </span>
                            </div>
                        </td>

                        <td>
                            <a
                                href="{{ route('admin.logaktivitas.show', $item->idlogaktivitas) }}"
                                class="log-detail-btn">
                                <i class="bi bi-eye"></i>
                                Detail
                            </a>
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="8" class="log-empty">
                            <i class="bi bi-journal-x"></i>
                            <strong>Tidak ada log aktivitas</strong>
                            <div class="mt-1">
                                Belum terdapat aktivitas yang sesuai dengan pencarian.
                            </div>
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($logaktivitas->hasPages())
        <div class="log-pagination">

            <small>
                Menampilkan
                {{ $logaktivitas->firstItem() ?? 0 }}
                sampai
                {{ $logaktivitas->lastItem() ?? 0 }}
                dari
                {{ $logaktivitas->total() }} data
            </small>

            {{ $logaktivitas->links() }}

        </div>
        @endif

    </div>

</div>

@endsection