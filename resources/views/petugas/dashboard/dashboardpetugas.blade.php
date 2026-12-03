@extends('layouts.appetugas')

@section('page-title', 'Dashboard Petugas')

@section('content')

<style>
    .petugas-dashboard {
        padding: 5px 0 30px;
        color: #334155;
    }

    .petugas-dashboard * {
        box-sizing: border-box;
    }

    /* HEADER */
    .dashboard-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    .dashboard-header h3 {
        margin: 0 0 6px;
        color: #1e3a8a;
        font-size: 24px;
        font-weight: 800;
    }

    .dashboard-header p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
        line-height: 1.6;
    }

    .dashboard-date {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        border: 1px solid #dbeafe;
        border-radius: 10px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 12px;
        font-weight: 700;
    }

    /* WELCOME */
    .welcome-card {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        overflow: hidden;
        padding: 28px;
        margin-bottom: 28px;
        border: 1px solid #bfdbfe;
        border-radius: 16px;
        background: linear-gradient(115deg, #1e3a8a, #2563eb 65%, #60a5fa);
        color: #fff;
        box-shadow: 0 8px 22px rgba(37, 99, 235, .12);
    }

    .welcome-card::after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        right: 65px;
        top: -135px;
        border: 30px solid rgba(255, 255, 255, .07);
        border-radius: 50%;
    }

    .welcome-content {
        position: relative;
        z-index: 2;
        max-width: 650px;
    }

    .welcome-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
        color: #dbeafe;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .7px;
        text-transform: uppercase;
    }

    .welcome-card h4 {
        margin: 0 0 9px;
        color: #fff;
        font-size: 22px;
        font-weight: 800;
        line-height: 1.4;
    }

    .welcome-card p {
        max-width: 590px;
        margin: 0;
        color: #eff6ff;
        font-size: 13px;
        line-height: 1.8;
    }

    .welcome-icon {
        position: relative;
        z-index: 2;
        display: flex;
        width: 88px;
        height: 88px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255, 255, 255, .25);
        border-radius: 23px;
        background: rgba(255, 255, 255, .15);
        color: #fff;
        font-size: 38px;
    }

    /* SECTION */
    .section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 15px;
    }

    .section-heading h5 {
        margin: 0 0 5px;
        color: #1e3a8a;
        font-size: 16px;
        font-weight: 800;
    }

    .section-heading p {
        margin: 0;
        color: #94a3b8;
        font-size: 12px;
    }

    /* STATISTICS */
    .stat-link {
        display: block;
        height: 100%;
        color: inherit;
        text-decoration: none;
    }

    .stat-card {
        position: relative;
        height: 100%;
        min-height: 150px;
        padding: 19px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        border-radius: 13px;
        background: #fff;
        transition: .25s ease;
    }

    .stat-link:hover .stat-card {
        border-color: #93c5fd;
        box-shadow: 0 8px 22px rgba(37, 99, 235, .09);
        transform: translateY(-3px);
    }

    .stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
    }

    .stat-icon {
        display: flex;
        width: 43px;
        height: 43px;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 18px;
    }

    .stat-blue {
        background: #eff6ff;
        color: #2563eb;
    }

    .stat-yellow {
        background: #fefce8;
        color: #ca8a04;
    }

    .stat-green {
        background: #ecfdf5;
        color: #059669;
    }

    .stat-red {
        background: #fef2f2;
        color: #dc2626;
    }

    .stat-purple {
        background: #f5f3ff;
        color: #7c3aed;
    }

    .stat-number {
        margin-bottom: 5px;
        color: #1e3a8a;
        font-size: 28px;
        font-weight: 800;
        line-height: 1.2;
    }

    .stat-label {
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
    }

    .stat-hint {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-top: 12px;
        color: #2563eb;
        font-size: 10px;
        font-weight: 700;
    }

    /* PANEL */
    .dashboard-panel {
        margin-top: 27px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .025);
    }

    .panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 17px 20px;
        border-bottom: 1px solid #e2e8f0;
        background: #f8fbff;
    }

    .panel-title {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .panel-icon {
        display: flex;
        width: 39px;
        height: 39px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 16px;
    }

    .panel-title h5 {
        margin: 0 0 4px;
        color: #1e3a8a;
        font-size: 14px;
        font-weight: 800;
    }

    .panel-title p {
        margin: 0;
        color: #94a3b8;
        font-size: 11px;
    }

    .panel-body {
        padding: 0;
    }

    /* TABLE */
    .dashboard-table {
        min-width: 650px;
        margin: 0;
        border-collapse: collapse;
    }

    .dashboard-table thead th {
        padding: 14px 17px;
        border-bottom: 1px solid #dbeafe;
        background: #eff6ff;
        color: #475569;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .5px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .dashboard-table tbody td {
        padding: 15px 17px;
        border-bottom: 1px solid #f1f5f9;
        color: #475569;
        font-size: 12px;
        vertical-align: middle;
    }

    .dashboard-table tbody tr:last-child td {
        border-bottom: none;
    }

    .dashboard-table tbody tr:hover {
        background: #f8fbff;
    }

    .table-number {
        color: #94a3b8;
        font-weight: 700;
    }

    .ticket-number {
        color: #2563eb;
        font-size: 12px;
        font-weight: 800;
    }

    .complaint-title {
        max-width: 270px;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .complaint-link {
        color: inherit;
        text-decoration: none;
    }

    .complaint-link:hover .complaint-title {
        color: #2563eb;
        text-decoration: underline;
    }

    .date-text {
        color: #64748b;
        white-space: nowrap;
    }

    /* STATUS */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .status-menunggu_verifikasi {
        background: #fefce8;
        color: #a16207;
    }

    .status-diproses {
        background: #eff6ff;
        color: #1d4ed8;
    }

    .status-selesai {
        background: #ecfdf5;
        color: #047857;
    }

    .status-ditolak {
        background: #fef2f2;
        color: #b91c1c;
    }

    .status-default {
        background: #f1f5f9;
        color: #64748b;
    }

    /* EMPTY */
    .empty-data {
        padding: 45px 15px !important;
        color: #94a3b8 !important;
        text-align: center;
    }

    .empty-data i {
        display: block;
        margin-bottom: 12px;
        color: #bfdbfe;
        font-size: 32px;
    }

    .empty-data strong {
        display: block;
        margin-bottom: 5px;
        color: #475569;
        font-size: 13px;
    }

    .empty-data span {
        font-size: 11px;
    }

    /* ACTIVITY */
    .activity-link {
        display: block;
        height: 100%;
        color: inherit;
        text-decoration: none;
    }

    .activity-card {
        display: flex;
        align-items: center;
        gap: 13px;
        height: 100%;
        min-height: 82px;
        padding: 16px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #fff;
        transition: .2s ease;
    }

    .activity-link:hover .activity-card {
        border-color: #93c5fd;
        background: #f8fbff;
        box-shadow: 0 5px 15px rgba(37, 99, 235, .07);
        transform: translateY(-2px);
    }

    .activity-icon {
        display: flex;
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 17px;
    }

    .activity-info span {
        display: block;
        margin-bottom: 5px;
        color: #64748b;
        font-size: 11px;
    }

    .activity-info strong {
        color: #1e3a8a;
        font-size: 20px;
        font-weight: 800;
    }

    @media(max-width: 768px) {
        .dashboard-header h3 {
            font-size: 21px;
        }

        .welcome-card {
            padding: 22px;
        }

        .welcome-card h4 {
            font-size: 19px;
        }

        .welcome-icon {
            width: 68px;
            height: 68px;
            border-radius: 17px;
            font-size: 28px;
        }

        .stat-card {
            padding: 16px;
        }

        .stat-number {
            font-size: 25px;
        }

        .panel-header {
            padding: 15px;
        }
    }

    @media(max-width: 480px) {
        .dashboard-date {
            width: 100%;
            justify-content: center;
        }

        .welcome-icon {
            display: none;
        }

        .welcome-card p {
            font-size: 12px;
        }

        .stat-label {
            font-size: 11px;
        }
    }
</style>


<div class="petugas-dashboard">

    {{-- HEADER --}}
    <div class="dashboard-header">
        <div>
            <h3>Dashboard Petugas</h3>
            <p>Ringkasan informasi dan aktivitas penanganan pengaduan.</p>
        </div>

        <div class="dashboard-date">
            <i class="fa-regular fa-calendar-days"></i>
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>


    {{-- WELCOME --}}
    <div class="welcome-card">
        <div class="welcome-content">

            <div class="welcome-label">
                <i class="fa-solid fa-shield-halved"></i>
                Portal Petugas P4MI
            </div>

            <h4>
                Selamat Datang, {{ auth('user')->user()->nama ?? 'Petugas' }}!
            </h4>

            <p>
                Kelola pengaduan yang menjadi tanggung jawab Anda,
                lakukan verifikasi, dan pantau proses tindak lanjut
                untuk memastikan setiap laporan ditangani dengan baik.
            </p>

        </div>

        <div class="welcome-icon">
            <i class="fa-solid fa-user-shield"></i>
        </div>
    </div>


    {{-- RINGKASAN --}}
    <div class="section-heading">
        <div>
            <h5>Ringkasan Pengaduan</h5>
            <p>Statistik pengaduan berdasarkan status penanganan.</p>
        </div>
    </div>


    {{-- TUJUH KARTU STATISTIK --}}
    <div class="row g-3">

        <div class="col-6 col-md-4 col-xl-3">
            <a href="{{ route('petugas.pengaduan.index') }}" class="stat-link">
                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon stat-blue">
                            <i class="fa-solid fa-file-lines"></i>
                        </div>
                    </div>
                    <div class="stat-number">{{ $jumlahPengaduan ?? 0 }}</div>
                    <div class="stat-label">Total Pengaduan</div>
                    <span class="stat-hint">Lihat pengaduan <i class="fa-solid fa-arrow-right"></i></span>
                </div>
            </a>
        </div>

        <div class="col-6 col-md-4 col-xl-3">
            <a href="{{ route('petugas.pengaduan.index') }}" class="stat-link">
                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon stat-yellow">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                    </div>
                    <div class="stat-number">{{ $jumlahMenunggu ?? 0 }}</div>
                    <div class="stat-label">Menunggu Verifikasi</div>
                    <span class="stat-hint">Lihat pengaduan <i class="fa-solid fa-arrow-right"></i></span>
                </div>
            </a>
        </div>

        <div class="col-6 col-md-4 col-xl-3">
            <a href="{{ route('petugas.pengaduan.index') }}" class="stat-link">
                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon stat-blue">
                            <i class="fa-solid fa-spinner"></i>
                        </div>
                    </div>
                    <div class="stat-number">{{ $jumlahDiproses ?? 0 }}</div>
                    <div class="stat-label">Sedang Diproses</div>
                    <span class="stat-hint">Lihat pengaduan <i class="fa-solid fa-arrow-right"></i></span>
                </div>
            </a>
        </div>

        <div class="col-6 col-md-4 col-xl-3">
            <a href="{{ route('petugas.pengaduan.index') }}" class="stat-link">
                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon stat-green">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                    </div>
                    <div class="stat-number">{{ $jumlahSelesai ?? 0 }}</div>
                    <div class="stat-label">Pengaduan Selesai</div>
                    <span class="stat-hint">Lihat pengaduan <i class="fa-solid fa-arrow-right"></i></span>
                </div>
            </a>
        </div>

        <div class="col-6 col-md-4 col-xl-3">
            <a href="{{ route('petugas.pengaduan.index') }}" class="stat-link">
                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon stat-red">
                            <i class="fa-solid fa-circle-xmark"></i>
                        </div>
                    </div>
                    <div class="stat-number">{{ $jumlahDitolak ?? 0 }}</div>
                    <div class="stat-label">Pengaduan Ditolak</div>
                    <span class="stat-hint">Lihat pengaduan <i class="fa-solid fa-arrow-right"></i></span>
                </div>
            </a>
        </div>

        <div class="col-6 col-md-4 col-xl-3">
            <a href="{{ route('petugas.pengaduan.index') }}" class="stat-link">
                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon stat-purple">
                            <i class="fa-solid fa-clipboard-list"></i>
                        </div>
                    </div>
                    <div class="stat-number">{{ $jumlahTindaklanjut ?? 0 }}</div>
                    <div class="stat-label">Total Tindak Lanjut</div>
                    <span class="stat-hint">Lihat pengaduan <i class="fa-solid fa-arrow-right"></i></span>
                </div>
            </a>
        </div>

        <div class="col-6 col-md-4 col-xl-3">
            <a href="{{ route('petugas.pengaduan.index') }}" class="stat-link">
                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon stat-green">
                            <i class="fa-solid fa-list-check"></i>
                        </div>
                    </div>
                    <div class="stat-number">{{ $jumlahPenugasan ?? 0 }}</div>
                    <div class="stat-label">Total Penugasan</div>
                    <span class="stat-hint">Lihat pengaduan <i class="fa-solid fa-arrow-right"></i></span>
                </div>
            </a>
        </div>

    </div>


    {{-- PENGADUAN TERBARU --}}
    <div class="dashboard-panel">

        <div class="panel-header">
            <div class="panel-title">
                <div class="panel-icon">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>

                <div>
                    <h5>Pengaduan Terbaru</h5>
                    <p>Daftar pengaduan terbaru yang ditangani petugas.</p>
                </div>
            </div>
        </div>

        <div class="panel-body">
            <div class="table-responsive">

                <table class="table dashboard-table align-middle">
                    <thead>
                        <tr>
                            <th width="55">No.</th>
                            <th>Nomor Tiket</th>
                            <th>Judul Pengaduan</th>
                            <th>Tanggal Masuk</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pengaduanTerbaru ?? [] as $item)

                        @php
                        $status = strtolower($item->status ?? '');

                        $statusLabel = [
                        'menunggu_verifikasi' => 'Menunggu Verifikasi',
                        'diproses' => 'Sedang Diproses',
                        'selesai' => 'Selesai',
                        'ditolak' => 'Ditolak',
                        ][$status] ?? ucfirst(str_replace('_', ' ', $status));

                        $statusClass = in_array($status, [
                        'menunggu_verifikasi',
                        'diproses',
                        'selesai',
                        'ditolak'
                        ]) ? 'status-' . $status : 'status-default';
                        @endphp

                        <tr>
                            <td>
                                <span class="table-number">{{ $loop->iteration }}</span>
                            </td>

                            <td>
                                <a href="{{ route('petugas.pengaduan.show', $item->idpengaduan) }}"
                                    class="complaint-link">
                                    <span class="ticket-number">
                                        {{ $item->nomor_tiket ?? '-' }}
                                    </span>
                                </a>
                            </td>

                            <td>
                                <a href="{{ route('petugas.pengaduan.show', $item->idpengaduan) }}"
                                    class="complaint-link">
                                    <div class="complaint-title">
                                        {{ $item->judul ?? '-' }}
                                    </div>
                                </a>
                            </td>

                            <td>
                                <span class="date-text">
                                    {{ $item->created_at
                                            ? \Carbon\Carbon::parse($item->created_at)->format('d-m-Y')
                                            : '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="status-badge {{ $statusClass }}">
                                    {{ $statusLabel ?: '-' }}
                                </span>
                            </td>
                        </tr>

                        @empty
                        <tr>
                            <td colspan="5" class="empty-data">
                                <i class="fa-regular fa-folder-open"></i>
                                <strong>Belum Ada Pengaduan</strong>
                                <span>
                                    Data pengaduan yang ditugaskan akan ditampilkan di sini.
                                </span>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>


    {{-- AKTIVITAS PETUGAS --}}
    <div class="dashboard-panel">

        <div class="panel-header">
            <div class="panel-title">
                <div class="panel-icon">
                    <i class="fa-solid fa-chart-column"></i>
                </div>

                <div>
                    <h5>Aktivitas Penanganan</h5>
                    <p>Ringkasan aktivitas petugas dalam menangani laporan.</p>
                </div>
            </div>
        </div>

        <div class="panel-body" style="padding: 17px;">
            <div class="row g-3">

                <div class="col-md-4">
                    <a href="{{ route('petugas.pengaduan.index') }}" class="activity-link">
                        <div class="activity-card">
                            <div class="activity-icon">
                                <i class="fa-solid fa-clipboard-check"></i>
                            </div>

                            <div class="activity-info">
                                <span>Total Tindak Lanjut</span>
                                <strong>{{ $jumlahTindaklanjut ?? 0 }}</strong>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-4">
                    <a href="{{ route('petugas.pengaduan.index') }}" class="activity-link">
                        <div class="activity-card">
                            <div class="activity-icon">
                                <i class="fa-solid fa-list-check"></i>
                            </div>

                            <div class="activity-info">
                                <span>Total Penugasan</span>
                                <strong>{{ $jumlahPenugasan ?? 0 }}</strong>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-4">
                    <a href="{{ route('petugas.pengaduan.index') }}" class="activity-link">
                        <div class="activity-card">
                            <div class="activity-icon">
                                <i class="fa-solid fa-spinner"></i>
                            </div>

                            <div class="activity-info">
                                <span>Pengaduan Diproses</span>
                                <strong>{{ $jumlahDiproses ?? 0 }}</strong>
                            </div>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </div>

</div>

@endsection