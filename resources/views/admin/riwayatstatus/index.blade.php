@extends('layouts.appadmin')

@section('title', 'Riwayat Status - Pengaduan P4MI')
@section('page-title', 'Riwayat Status')

@section('content')

<style>
    .history-page {
        padding-bottom: 30px;
        color: #334155;
    }

    .history-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 24px;
    }

    .history-header h2 {
        font-size: 22px;
        font-weight: 750;
        color: #0f172a;
        margin-bottom: 5px;
    }

    .history-header p {
        color: #64748b;
        margin: 0;
        font-size: 13px;
    }

    .history-stat {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 19px;
        height: 100%;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .history-stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        flex-shrink: 0;
    }

    .history-stat small {
        color: #64748b;
        font-size: 12px;
    }

    .history-stat h3 {
        font-size: 23px;
        font-weight: 750;
        margin: 3px 0 0;
        color: #0f172a;
    }

    .history-panel {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
    }

    .history-panel-header {
        padding: 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .history-panel-header h5 {
        font-size: 16px;
        font-weight: 750;
        margin-bottom: 4px;
        color: #0f172a;
    }

    .history-panel-header p {
        margin: 0;
        font-size: 12px;
        color: #64748b;
    }

    .history-search {
        max-width: 360px;
    }

    .history-search .form-control {
        border-radius: 9px 0 0 9px;
        font-size: 13px;
        min-height: 40px;
    }

    .history-search .btn {
        border-radius: 0 9px 9px 0;
    }

    .history-table {
        min-width: 950px;
        margin-bottom: 0;
    }

    .history-table thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 14px 16px;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }

    .history-table tbody td {
        padding: 15px 16px;
        font-size: 13px;
        vertical-align: middle;
        border-color: #f1f5f9;
    }

    .history-ticket {
        font-weight: 700;
        color: #2563eb;
    }

    .history-title {
        font-weight: 650;
        color: #1e293b;
        max-width: 210px;
    }

    .history-person {
        font-weight: 600;
        color: #334155;
    }

    .history-muted {
        color: #94a3b8;
        font-size: 11px;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    .status-menunggu_verifikasi {
        background: #fff7ed;
        color: #c2410c;
    }

    .status-diproses {
        background: #eff6ff;
        color: #1d4ed8;
    }

    .status-selesai {
        background: #dcfce7;
        color: #15803d;
    }

    .status-ditolak {
        background: #fee2e2;
        color: #b91c1c;
    }

    .status-lain {
        background: #f1f5f9;
        color: #475569;
    }

    .history-action {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #2563eb;
        background: #eff6ff;
        text-decoration: none;
        transition: .2s;
    }

    .history-action:hover {
        background: #2563eb;
        color: #fff;
    }

    .history-empty {
        padding: 55px 20px !important;
        text-align: center;
        color: #64748b;
    }

    .history-empty i {
        font-size: 35px;
        color: #cbd5e1;
        display: block;
        margin-bottom: 12px;
    }

    .history-pagination {
        padding: 17px 20px;
        border-top: 1px solid #e2e8f0;
    }

    .history-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    @media(max-width: 768px) {
        .history-header h2 {
            font-size: 19px;
        }

        .history-search {
            max-width: 100%;
            width: 100%;
        }

        .history-pagination nav {
            justify-content: center;
        }
    }
</style>

@php
$statusLabel = [
'menunggu_verifikasi' => 'Menunggu Verifikasi',
'diproses' => 'Diproses',
'selesai' => 'Selesai',
'ditolak' => 'Ditolak',
];
@endphp

<div class="history-page">

    {{-- HEADER --}}
    <div class="history-header">
        <div>
            <h2>Riwayat Perubahan Status</h2>
            <p>Pantau seluruh perubahan status pengaduan yang tercatat dalam sistem.</p>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-12 col-md-4">
            <div class="history-stat">
                <div class="history-stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div>
                    <small>Total Riwayat</small>
                    <h3>{{ number_format($totalRiwayat ?? 0) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="history-stat">
                <div class="history-stat-icon bg-success-subtle text-success">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <div>
                    <small>Pengaduan Tercatat</small>
                    <h3>{{ number_format($totalPengaduan ?? 0) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="history-stat">
                <div class="history-stat-icon bg-warning-subtle text-warning">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <small>Petugas Tercatat</small>
                    <h3>{{ number_format($totalPetugas ?? 0) }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- TABEL RIWAYAT --}}
    <div class="history-panel">

        <div class="history-panel-header">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h5>Daftar Riwayat Status</h5>
                    <p>Informasi perubahan status pengaduan secara kronologis.</p>
                </div>

                <form action="{{ route('admin.riwayatstatus.index') }}"
                    method="GET"
                    class="history-search">

                    <div class="input-group">
                        <input
                            type="text"
                            name="cari"
                            class="form-control"
                            placeholder="Cari tiket, status, petugas..."
                            value="{{ request('cari') }}">

                        <button class="btn btn-primary" type="submit">
                            <i class="bi bi-search"></i>
                        </button>

                        @if(request('cari'))
                        <a href="{{ route('admin.riwayatstatus.index') }}"
                            class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg"></i>
                        </a>
                        @endif
                    </div>

                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table history-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pengaduan</th>
                        <th>Pengadu</th>
                        <th>Perubahan Status</th>
                        <th>Petugas</th>
                        <th>Waktu Perubahan</th>
                        <th class="text-center">Detail</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($riwayatstatus as $index => $item)

                    @php
                    $statusLama = $item->statuslama;
                    $statusBaru = $item->statusbaru;

                    $classLama = in_array($statusLama, array_keys($statusLabel ?? []))
                    ? 'status-' . $statusLama
                    : 'status-lain';

                    $classBaru = in_array($statusBaru, array_keys($statusLabel ?? []))
                    ? 'status-' . $statusBaru
                    : 'status-lain';
                    @endphp

                    <tr>
                        <td>
                            {{ $riwayatstatus->firstItem() + $index }}
                        </td>

                        <td>
                            <div class="history-ticket">
                                {{ $item->pengaduan->nomor_tiket ?? 'Tanpa Nomor Tiket' }}
                            </div>

                            <div class="history-title">
                                {{ $item->pengaduan->judul ?? 'Pengaduan tidak tersedia' }}
                            </div>
                        </td>

                        <td>
                            <div class="history-person">
                                {{ $item->pengaduan->pengadu->nama ?? 'Tidak diketahui' }}
                            </div>
                        </td>

                        <td>
                            <div class="mb-2">
                                <span class="history-muted">Sebelumnya</span><br>
                                @if($statusLama)
                                <span class="status-badge {{ $classLama }}">
                                    {{ $statusLabel[$statusLama] ?? ucwords(str_replace('_', ' ', $statusLama)) }}
                                </span>
                                @else
                                <span class="history-muted">Status awal</span>
                                @endif
                            </div>

                            <div>
                                <span class="history-muted">Menjadi</span><br>
                                <span class="status-badge {{ $classBaru }}">
                                    {{ $statusLabel[$statusBaru] ?? ucwords(str_replace('_', ' ', $statusBaru ?? '-')) }}
                                </span>
                            </div>
                        </td>

                        <td>
                            <div class="history-person">
                                {{ $item->petugas->nama ?? 'Sistem / Tidak diketahui' }}
                            </div>
                            <div class="history-muted">
                                {{ $item->petugas->role ?? '—' }}
                            </div>
                        </td>

                        <td>
                            <div class="history-person">
                                {{ $item->created_at?->format('d/m/Y') ?? '—' }}
                            </div>
                            <div class="history-muted">
                                {{ $item->created_at?->format('H:i') ?? '' }} WIB
                            </div>
                        </td>

                        <td class="text-center">
                            <a href="{{ route('admin.riwayatstatus.show', $item->idriwayatstatus) }}"
                                class="history-action"
                                title="Lihat Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="7" class="history-empty">
                            <i class="bi bi-clock-history"></i>
                            <strong class="d-block mb-1">Belum Ada Riwayat Status</strong>
                            <span>Data perubahan status pengaduan akan muncul di halaman ini.</span>
                        </td>
                    </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        @if($riwayatstatus->hasPages())
        <div class="history-pagination">
            {{ $riwayatstatus->links() }}
        </div>
        @endif

    </div>

</div>

@endsection