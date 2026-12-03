@extends('layouts.apppengadu')

@section('title', 'Dashboard Pengadu')
@section('page-title', 'Dashboard Pengadu')

@section('content')

<style>
    .dashboard-pengadu {
        padding: 8px 0 30px;
        color: #243b35;
    }

    .welcome-card {
        position: relative;
        overflow: hidden;
        padding: 30px;
        border-radius: 20px;
        background: linear-gradient(120deg, #145c49, #168568);
        color: white;
        margin-bottom: 25px;
        box-shadow: 0 10px 25px rgba(20, 92, 73, .13);
    }

    .welcome-card::after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        right: -65px;
        top: -100px;
        border: 35px solid rgba(255, 255, 255, .08);
        border-radius: 50%;
    }

    .welcome-content {
        position: relative;
        z-index: 1;
    }

    .welcome-card .welcome-label {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.5px;
        opacity: .8;
        margin-bottom: 10px;
    }

    .welcome-card h2 {
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 9px;
    }

    .welcome-card p {
        max-width: 600px;
        font-size: 14px;
        line-height: 1.7;
        opacity: .9;
        margin-bottom: 20px;
    }

    .welcome-button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 17px;
        background: white;
        color: #145c49;
        border-radius: 10px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        transition: .2s;
    }

    .welcome-button:hover {
        background: #e8f5ef;
        color: #104a3b;
        transform: translateY(-2px);
    }

    .section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin: 28px 0 16px;
    }

    .section-heading h5 {
        font-size: 16px;
        font-weight: 800;
        margin: 0;
        color: #203c32;
    }

    .section-heading p {
        color: #82918b;
        font-size: 12px;
        margin: 5px 0 0;
    }

    .stat-card {
        display: flex;
        align-items: center;
        gap: 15px;
        height: 100%;
        padding: 20px;
        background: #fff;
        border: 1px solid #eaf0ed;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(24, 60, 45, .035);
        transition: .2s;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(24, 60, 45, .08);
    }

    .stat-icon {
        width: 49px;
        height: 49px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        font-size: 21px;
    }

    .stat-info small {
        display: block;
        color: #84928c;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .stat-info h3 {
        font-size: 24px;
        font-weight: 800;
        margin: 0;
        color: #263d34;
    }

    .stat-total .stat-icon {
        background: #e5f4ed;
        color: #16805e;
    }

    .stat-waiting .stat-icon {
        background: #fff4dc;
        color: #d28b16;
    }

    .stat-process .stat-icon {
        background: #e5efff;
        color: #3976cf;
    }

    .stat-done .stat-icon {
        background: #e1f6e9;
        color: #239451;
    }

    .stat-rejected .stat-icon {
        background: #ffebeb;
        color: #dc4c4c;
    }

    .stat-pmi .stat-icon {
        background: #f0eaff;
        color: #8158c9;
    }

    .stat-notification .stat-icon {
        background: #fff0e6;
        color: #e47b35;
    }

    .content-card {
        background: white;
        border: 1px solid #eaf0ed;
        border-radius: 17px;
        padding: 20px;
        height: 100%;
        box-shadow: 0 4px 15px rgba(24, 60, 45, .035);
    }

    .complaint-list {
        display: flex;
        flex-direction: column;
    }

    .complaint-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 16px 0;
        border-bottom: 1px solid #edf1ef;
    }

    .complaint-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .complaint-main {
        min-width: 0;
    }

    .complaint-main h6 {
        font-size: 14px;
        font-weight: 700;
        color: #294237;
        margin: 0 0 7px;
        overflow-wrap: anywhere;
    }

    .complaint-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        color: #89958f;
        font-size: 11px;
    }

    .complaint-meta i {
        margin-right: 4px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 7px 10px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-menunggu {
        background: #fff4dc;
        color: #ad7412;
    }

    .status-diproses {
        background: #e6efff;
        color: #326cc1;
    }

    .status-selesai {
        background: #e2f6e9;
        color: #21834a;
    }

    .status-ditolak {
        background: #ffebeb;
        color: #cf4141;
    }

    .complaint-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #16805e;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .complaint-link:hover {
        color: #105a43;
    }

    .quick-menu {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 14px;
        border: 1px solid #edf1ef;
        border-radius: 12px;
        text-decoration: none;
        color: #30463c;
        transition: .2s;
        margin-bottom: 11px;
    }

    .quick-menu:last-child {
        margin-bottom: 0;
    }

    .quick-menu:hover {
        background: #f4faf6;
        border-color: #b8dfca;
        color: #167653;
        transform: translateX(3px);
    }

    .quick-icon {
        width: 41px;
        height: 41px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: #e7f5ed;
        color: #16805e;
        font-size: 18px;
    }

    .quick-text {
        flex: 1;
    }

    .quick-text strong {
        display: block;
        font-size: 12px;
        margin-bottom: 4px;
    }

    .quick-text small {
        display: block;
        font-size: 10px;
        color: #89958f;
    }

    .quick-arrow {
        color: #a0aea7;
        font-size: 14px;
    }

    .empty-state {
        padding: 35px 15px;
        text-align: center;
    }

    .empty-state i {
        font-size: 38px;
        color: #b6cfc1;
    }

    .empty-state h6 {
        margin: 12px 0 6px;
        font-size: 14px;
        font-weight: 700;
        color: #40574b;
    }

    .empty-state p {
        font-size: 12px;
        color: #89958f;
        margin-bottom: 15px;
    }

    .empty-button {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 14px;
        background: #16805e;
        color: white;
        border-radius: 9px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
    }

    .empty-button:hover {
        background: #105a43;
        color: white;
    }

    .notification-info {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px;
        background: #f2faf5;
        border: 1px solid #e0f0e6;
        border-radius: 12px;
        margin-top: 16px;
    }

    .notification-info i {
        font-size: 22px;
        color: #16805e;
    }

    .notification-info strong {
        display: block;
        color: #315344;
        font-size: 12px;
    }

    .notification-info small {
        display: block;
        color: #84928a;
        font-size: 11px;
        margin-top: 4px;
    }

    @media(max-width: 768px) {
        .welcome-card {
            padding: 23px 20px;
        }

        .welcome-card h2 {
            font-size: 21px;
        }

        .stat-card {
            padding: 15px;
            gap: 11px;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            font-size: 18px;
        }

        .stat-info h3 {
            font-size: 21px;
        }

        .content-card {
            padding: 16px;
        }

        .complaint-item {
            align-items: flex-start;
            flex-direction: column;
            gap: 10px;
        }
    }
</style>

<div class="dashboard-pengadu">

    {{-- SAMBUTAN --}}
    <div class="welcome-card">
        <div class="welcome-content">
            <div class="welcome-label">
                PORTAL PENGADUAN P4MI
            </div>

            <h2>
                Halo, {{ auth('pengadu')->user()->nama ?? 'Pengadu' }}!
            </h2>

            <p>
                Selamat datang di Portal Pengaduan P4MI.
                Pantau pengaduan, kelola data PMI, dan dapatkan
                informasi terbaru mengenai proses penanganan pengaduan Anda.
            </p>

            <a href="{{ route('pengadu.pengaduan.create') }}"
                class="welcome-button">
                <i class="bi bi-plus-circle"></i>
                Buat Pengaduan
            </a>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="section-heading">
        <div>
            <h5>Ringkasan Pengaduan</h5>
            <p>Informasi perkembangan pengaduan Anda</p>
        </div>
    </div>

    <div class="row g-3">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card stat-total">
                <div class="stat-icon">
                    <i class="bi bi-clipboard-data"></i>
                </div>
                <div class="stat-info">
                    <small>Total Pengaduan</small>
                    <h3>{{ $jumlahPengaduan }}</h3>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card stat-waiting">
                <div class="stat-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div class="stat-info">
                    <small>Menunggu Verifikasi</small>
                    <h3>{{ $jumlahMenunggu }}</h3>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card stat-process">
                <div class="stat-icon">
                    <i class="bi bi-arrow-repeat"></i>
                </div>
                <div class="stat-info">
                    <small>Sedang Diproses</small>
                    <h3>{{ $jumlahDiproses }}</h3>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card stat-done">
                <div class="stat-icon">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div class="stat-info">
                    <small>Pengaduan Selesai</small>
                    <h3>{{ $jumlahSelesai }}</h3>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card stat-rejected">
                <div class="stat-icon">
                    <i class="bi bi-x-circle"></i>
                </div>
                <div class="stat-info">
                    <small>Pengaduan Ditolak</small>
                    <h3>{{ $jumlahDitolak }}</h3>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card stat-pmi">
                <div class="stat-icon">
                    <i class="bi bi-people"></i>
                </div>
                <div class="stat-info">
                    <small>Data PMI</small>
                    <h3>{{ $jumlahPmi }}</h3>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card stat-notification">
                <div class="stat-icon">
                    <i class="bi bi-bell"></i>
                </div>
                <div class="stat-info">
                    <small>Belum Dibaca</small>
                    <h3>{{ $jumlahBelumDibaca }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- PENGADUAN TERBARU DAN MENU CEPAT --}}
    <div class="row g-3 mt-2">

        {{-- DAFTAR PENGADUAN --}}
        <div class="col-12 col-xl-8">
            <div class="content-card">

                <div class="section-heading mt-0">
                    <div>
                        <h5>Pengaduan Terbaru</h5>
                        <p>Lima pengaduan terakhir yang Anda buat</p>
                    </div>

                    <a href="{{ route('pengadu.pengaduan.index') }}"
                        class="complaint-link">
                        Lihat Semua
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                @forelse($pengaduanTerbaru as $item)

                <div class="complaint-list">
                    <div class="complaint-item">

                        <div class="complaint-main">
                            <h6>{{ $item->judul }}</h6>

                            <div class="complaint-meta">
                                <span>
                                    <i class="bi bi-ticket-perforated"></i>
                                    {{ $item->nomor_tiket ?? 'Belum tersedia' }}
                                </span>

                                <span>
                                    <i class="bi bi-calendar3"></i>
                                    {{ $item->created_at?->format('d M Y') ?? '-' }}
                                </span>

                                <span>
                                    <i class="bi bi-tag"></i>
                                    {{ $item->kategori->namakategori ?? 'Tanpa kategori' }}
                                </span>
                            </div>
                        </div>

                        <div>
                            @php
                            $status = $item->status;

                            $statusClass = match ($status) {
                            'menunggu_verifikasi' => 'status-menunggu',
                            'diproses' => 'status-diproses',
                            'selesai' => 'status-selesai',
                            'ditolak' => 'status-ditolak',
                            default => 'status-menunggu',
                            };

                            $statusLabel = match ($status) {
                            'menunggu_verifikasi' => 'Menunggu Verifikasi',
                            'diproses' => 'Sedang Diproses',
                            'selesai' => 'Selesai',
                            'ditolak' => 'Ditolak',
                            default => ucfirst(str_replace('_', ' ', $status)),
                            };
                            @endphp

                            <span class="status-badge {{ $statusClass }}">
                                <i class="bi bi-circle-fill"
                                    style="font-size:6px"></i>
                                {{ $statusLabel }}
                            </span>
                        </div>

                        <a href="{{ route('pengadu.pengaduan.show', $item->idpengaduan) }}"
                            class="complaint-link">
                            Detail
                            <i class="bi bi-chevron-right"></i>
                        </a>

                    </div>
                </div>

                @empty

                <div class="empty-state">
                    <i class="bi bi-clipboard-x"></i>

                    <h6>Belum Ada Pengaduan</h6>

                    <p>
                        Anda belum memiliki data pengaduan.
                        Silakan buat pengaduan jika membutuhkan bantuan.
                    </p>

                    <a href="{{ route('pengadu.pengaduan.create') }}"
                        class="empty-button">
                        <i class="bi bi-plus-circle"></i>
                        Buat Pengaduan
                    </a>
                </div>

                @endforelse

            </div>
        </div>

        {{-- MENU CEPAT --}}
        <div class="col-12 col-xl-4">
            <div class="content-card">

                <div class="section-heading mt-0">
                    <div>
                        <h5>Akses Cepat</h5>
                        <p>Pilih layanan yang ingin Anda gunakan</p>
                    </div>
                </div>

                <a href="{{ route('pengadu.pengaduan.create') }}"
                    class="quick-menu">
                    <div class="quick-icon">
                        <i class="bi bi-file-earmark-plus"></i>
                    </div>
                    <div class="quick-text">
                        <strong>Buat Pengaduan</strong>
                        <small>Sampaikan permasalahan Anda</small>
                    </div>
                    <i class="bi bi-chevron-right quick-arrow"></i>
                </a>

                <a href="{{ route('pengadu.pengaduan.index') }}"
                    class="quick-menu">
                    <div class="quick-icon">
                        <i class="bi bi-folder2-open"></i>
                    </div>
                    <div class="quick-text">
                        <strong>Pengaduan Saya</strong>
                        <small>Lihat dan pantau pengaduan</small>
                    </div>
                    <i class="bi bi-chevron-right quick-arrow"></i>
                </a>

                <a href="{{ route('pengadu.pmi.index') }}"
                    class="quick-menu">
                    <div class="quick-icon">
                        <i class="bi bi-person-vcard"></i>
                    </div>
                    <div class="quick-text">
                        <strong>Data PMI</strong>
                        <small>Kelola informasi PMI</small>
                    </div>
                    <i class="bi bi-chevron-right quick-arrow"></i>
                </a>

                <a href="{{ route('pengadu.notifikasi.index') }}"
                    class="quick-menu">
                    <div class="quick-icon">
                        <i class="bi bi-bell"></i>
                    </div>
                    <div class="quick-text">
                        <strong>Notifikasi</strong>
                        <small>{{ $jumlahBelumDibaca }} notifikasi belum dibaca</small>
                    </div>
                    <i class="bi bi-chevron-right quick-arrow"></i>
                </a>

                <a href="{{ route('pengadu.profil.edit') }}"
                    class="quick-menu">
                    <div class="quick-icon">
                        <i class="bi bi-person-gear"></i>
                    </div>
                    <div class="quick-text">
                        <strong>Profil Saya</strong>
                        <small>Perbarui informasi akun</small>
                    </div>
                    <i class="bi bi-chevron-right quick-arrow"></i>
                </a>

                <div class="notification-info">
                    <i class="bi bi-shield-check"></i>
                    <div>
                        <strong>Informasi Akun</strong>
                        <small>
                            Jaga kerahasiaan username dan password
                            akun Anda.
                        </small>
                    </div>
                </div>

            </div>
        </div>

    </div>

</div>

@endsection