@extends('layouts.appadmin')

@section('title', 'Dashboard Admin - Pengaduan P4MI')

@section('page-title', 'Dashboard Admin')

@section('content')

<div class="welcome">
    <div>
        <h2>
            Selamat datang,
            {{ auth('user')->user()->nama ?? 'Administrator' }} 👋
        </h2>

        <p>
            Pantau dan kelola seluruh data Pengaduan P4MI melalui
            dashboard administrator.
        </p>
    </div>
</div>


{{-- =========================================================
     STATISTIK UTAMA
========================================================= --}}

<div class="section-heading">
    <h3>Ringkasan Data</h3>
    <span>Tekan kartu untuk melihat data</span>
</div>

<div class="stats-grid">

    <a href="{{ route('admin.pengadu.index') }}" class="stat-card">
        <div class="stat-info">
            <span>Total Pengadu</span>
            <h3>{{ $jumlahPengadu }}</h3>
            <small>Lihat data pengadu</small>
        </div>
        <div class="stat-icon">👤</div>
    </a>


    <a href="{{ route('admin.pengaduan.index') }}" class="stat-card">
        <div class="stat-info">
            <span>Total Pengaduan</span>
            <h3>{{ $jumlahPengaduan }}</h3>
            <small>Lihat semua pengaduan</small>
        </div>
        <div class="stat-icon">📋</div>
    </a>


    <a href="{{ route('admin.pengaduan.index', ['status' => 'diproses']) }}"
        class="stat-card">
        <div class="stat-info">
            <span>Sedang Diproses</span>
            <h3>{{ $jumlahDiproses }}</h3>
            <small>Lihat pengaduan diproses</small>
        </div>
        <div class="stat-icon">⚙️</div>
    </a>


    <a href="{{ route('admin.pengaduan.index', ['status' => 'selesai']) }}"
        class="stat-card">
        <div class="stat-info">
            <span>Pengaduan Selesai</span>
            <h3>{{ $jumlahSelesai }}</h3>
            <small>Lihat pengaduan selesai</small>
        </div>
        <div class="stat-icon">✓</div>
    </a>

</div>


{{-- =========================================================
     STATUS PENGADUAN DAN DATA TERBARU
========================================================= --}}

<div class="dashboard-grid">

    {{-- PENGADUAN TERBARU --}}

    <div class="card">

        <div class="card-header">
            <h3>Pengaduan Terbaru</h3>

            <a href="{{ route('admin.pengaduan.index') }}"
                class="header-link">
                Lihat Semua →
            </a>
        </div>

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>Nomor Tiket</th>
                        <th>Pengadu</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Detail</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($pengaduanTerbaru as $item)

                    <tr>
                        <td>
                            <strong>
                                {{ $item->nomor_tiket ?? '-' }}
                            </strong>
                        </td>

                        <td>
                            {{ $item->pengadu->nama ?? '-' }}
                        </td>

                        <td>
                            {{ \Illuminate\Support\Str::limit($item->judul, 30) }}
                        </td>

                        <td>
                            {{ $item->kategori->namakategori ?? '-' }}
                        </td>

                        <td>
                            @php
                            $statusClass = match($item->status) {
                            'menunggu_verifikasi' => 'status-menunggu',
                            'diproses' => 'status-diproses',
                            'selesai' => 'status-selesai',
                            'ditolak' => 'status-ditolak',
                            default => 'status-default',
                            };

                            $statusLabel = match($item->status) {
                            'menunggu_verifikasi' => 'Menunggu Verifikasi',
                            'diproses' => 'Diproses',
                            'selesai' => 'Selesai',
                            'ditolak' => 'Ditolak',
                            default => ucfirst($item->status),
                            };
                            @endphp

                            <span class="status {{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>
                        </td>

                        <td>
                            <a href="{{ route('admin.pengaduan.show', $item->idpengaduan) }}"
                                class="detail-link">
                                Detail
                            </a>
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada pengaduan.
                        </td>
                    </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

    </div>


    {{-- RINGKASAN STATUS --}}

    <div class="card">

        <div class="card-header">
            <h3>Status Pengaduan</h3>
        </div>

        <div class="status-summary">

            @php
            $total = max($jumlahPengaduan, 1);

            $statusData = [
            [
            'nama' => 'Menunggu Verifikasi',
            'jumlah' => $jumlahMenunggu,
            'route' => route('admin.pengaduan.index', [
            'status' => 'menunggu_verifikasi'
            ]),
            'class' => 'progress-menunggu',
            ],
            [
            'nama' => 'Diproses',
            'jumlah' => $jumlahDiproses,
            'route' => route('admin.pengaduan.index', [
            'status' => 'diproses'
            ]),
            'class' => 'progress-diproses',
            ],
            [
            'nama' => 'Selesai',
            'jumlah' => $jumlahSelesai,
            'route' => route('admin.pengaduan.index', [
            'status' => 'selesai'
            ]),
            'class' => 'progress-selesai',
            ],
            [
            'nama' => 'Ditolak',
            'jumlah' => $jumlahDitolak,
            'route' => route('admin.pengaduan.index', [
            'status' => 'ditolak'
            ]),
            'class' => 'progress-ditolak',
            ],
            ];
            @endphp

            @foreach ($statusData as $status)

            <a href="{{ $status['route'] }}" class="status-item">

                <div class="status-item-header">
                    <span>{{ $status['nama'] }}</span>

                    <strong>{{ $status['jumlah'] }}</strong>
                </div>

                <div class="progress">
                    <div class="progress-bar {{ $status['class'] }}"
                        style="width: {{ ($status['jumlah'] / $total) * 100 }}%">
                    </div>
                </div>

            </a>

            @endforeach

        </div>

    </div>

</div>


{{-- =========================================================
     DATA MASTER
========================================================= --}}

<div class="section-heading section-heading-space">
    <h3>Data Master</h3>
    <span>Akses langsung ke pengelolaan data</span>
</div>

<div class="master-grid">

    <a href="{{ route('admin.user.index') }}" class="master-card">
        <div class="master-icon">👥</div>
        <div>
            <h4>Data User</h4>
            <strong>{{ $jumlahUser }}</strong>
            <small>Admin dan Petugas</small>
        </div>
        <span class="master-arrow">→</span>
    </a>


    <a href="{{ route('admin.pengadu.index') }}" class="master-card">
        <div class="master-icon">👤</div>
        <div>
            <h4>Data Pengadu</h4>
            <strong>{{ $jumlahPengadu }}</strong>
            <small>Pengguna layanan</small>
        </div>
        <span class="master-arrow">→</span>
    </a>


    <a href="{{ route('admin.pmi.index') }}" class="master-card">
        <div class="master-icon">🧳</div>
        <div>
            <h4>Data PMI</h4>
            <strong>{{ $jumlahPmi }}</strong>
            <small>Pekerja migran Indonesia</small>
        </div>
        <span class="master-arrow">→</span>
    </a>


    <a href="{{ route('admin.kategori.index') }}" class="master-card">
        <div class="master-icon">🗂️</div>
        <div>
            <h4>Data Kategori</h4>
            <strong>{{ $jumlahKategori }}</strong>
            <small>Kategori pengaduan</small>
        </div>
        <span class="master-arrow">→</span>
    </a>


    <a href="{{ route('admin.wilayah.index') }}" class="master-card">
        <div class="master-icon">📍</div>
        <div>
            <h4>Data Wilayah</h4>
            <strong>{{ $jumlahWilayah }}</strong>
            <small>Wilayah Indonesia</small>
        </div>
        <span class="master-arrow">→</span>
    </a>


    <a href="{{ route('admin.negara.index') }}" class="master-card">
        <div class="master-icon">🌍</div>
        <div>
            <h4>Data Negara</h4>
            <strong>{{ $jumlahNegara }}</strong>
            <small>Negara penempatan</small>
        </div>
        <span class="master-arrow">→</span>
    </a>


    <a href="{{ route('admin.perusahaan.index') }}" class="master-card">
        <div class="master-icon">🏢</div>
        <div>
            <h4>Data Perusahaan</h4>
            <strong>{{ $jumlahPerusahaan }}</strong>
            <small>Perusahaan penempatan</small>
        </div>
        <span class="master-arrow">→</span>
    </a>


    <a href="{{ route('admin.penugasan.index') }}" class="master-card">
        <div class="master-icon">📌</div>
        <div>
            <h4>Data Penugasan</h4>
            <strong>Lihat</strong>
            <small>Penugasan Petugas</small>
        </div>
        <span class="master-arrow">→</span>
    </a>


    <a href="{{ route('admin.riwayatstatus.index') }}" class="master-card">
        <div class="master-icon">🕘</div>
        <div>
            <h4>Riwayat Status</h4>
            <strong>Lihat</strong>
            <small>Perubahan status pengaduan</small>
        </div>
        <span class="master-arrow">→</span>
    </a>


    <a href="{{ route('admin.tindaklanjut.index') }}" class="master-card">
        <div class="master-icon">📝</div>
        <div>
            <h4>Tindak Lanjut</h4>
            <strong>Lihat</strong>
            <small>Catatan penanganan</small>
        </div>
        <span class="master-arrow">→</span>
    </a>


    <a href="{{ route('admin.laporan.index') }}" class="master-card">
        <div class="master-icon">📊</div>
        <div>
            <h4>Laporan</h4>
            <strong>Lihat</strong>
            <small>Laporan pengaduan</small>
        </div>
        <span class="master-arrow">→</span>
    </a>


    <a href="{{ route('admin.logaktivitas.index') }}" class="master-card">
        <div class="master-icon">📜</div>
        <div>
            <h4>Log Aktivitas</h4>
            <strong>Lihat</strong>
            <small>Aktivitas Administrator dan Petugas</small>
        </div>
        <span class="master-arrow">→</span>
    </a>

</div>


{{-- =========================================================
     KATEGORI PENGADUAN
========================================================= --}}

<div class="card category-card">

    <div class="card-header">
        <h3>Pengaduan Berdasarkan Kategori</h3>

        <a href="{{ route('admin.kategori.index') }}" class="header-link">
            Kelola Kategori →
        </a>
    </div>

    <div class="category-list">

        @forelse ($kategori as $item)

        <div class="category-item">

            <span>{{ $item->namakategori }}</span>

            <span class="category-count">
                {{ $item->pengaduan_count }} Pengaduan
            </span>

        </div>

        @empty

        <div class="empty">
            Belum ada data kategori pengaduan.
        </div>

        @endforelse

    </div>

</div>


<style>
    .welcome {
        background: linear-gradient(135deg, #0d6efd, #185abc);
        color: white;
        border-radius: 16px;
        padding: 25px 28px;
        margin-bottom: 25px;
    }

    .welcome h2 {
        font-size: 22px;
        margin-bottom: 6px;
    }

    .welcome p {
        font-size: 13px;
        opacity: .9;
        margin-bottom: 0;
    }

    .section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
    }

    .section-heading h3 {
        font-size: 16px;
        margin: 0;
        color: #172033;
    }

    .section-heading span {
        color: #8490a3;
        font-size: 11px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: white;
        border: 1px solid #e7ebf2;
        border-radius: 14px;
        padding: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        text-decoration: none;
        color: inherit;
        transition: .2s;
    }

    .stat-card:hover {
        border-color: #0d6efd;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(13, 110, 253, .08);
        color: inherit;
    }

    .stat-info span {
        display: block;
        color: #7b8494;
        font-size: 12px;
        margin-bottom: 7px;
    }

    .stat-info h3 {
        font-size: 27px;
        color: #172033;
        margin: 0 0 5px;
    }

    .stat-info small {
        color: #0d6efd;
        font-size: 10px;
    }

    .stat-icon {
        width: 45px;
        height: 45px;
        flex-shrink: 0;
        border-radius: 12px;
        background: #eaf2ff;
        color: #0d6efd;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 20px;
    }

    .card {
        background: white;
        border: 1px solid #e7ebf2;
        border-radius: 14px;
        overflow: hidden;
    }

    .card-header {
        padding: 19px 20px;
        border-bottom: 1px solid #edf0f5;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .card-header h3 {
        font-size: 15px;
        margin: 0;
    }

    .header-link,
    .detail-link {
        color: #0d6efd;
        text-decoration: none;
        font-size: 11px;
        font-weight: 600;
    }

    .header-link:hover,
    .detail-link:hover {
        text-decoration: underline;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        background: #f8fafc;
        color: #718096;
        font-size: 11px;
        text-align: left;
        padding: 12px 15px;
        white-space: nowrap;
    }

    td {
        padding: 14px 15px;
        border-top: 1px solid #edf0f5;
        font-size: 12px;
        color: #4b5565;
    }

    td strong {
        color: #172033;
    }

    .empty {
        text-align: center;
        padding: 35px;
        color: #8a94a6;
    }

    .status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 50px;
        font-size: 10px;
        font-weight: bold;
        white-space: nowrap;
    }

    .status-menunggu {
        background: #fff4d6;
        color: #9a6700;
    }

    .status-diproses {
        background: #e9f5ff;
        color: #087990;
    }

    .status-selesai {
        background: #e8f7ef;
        color: #198754;
    }

    .status-ditolak {
        background: #fdecec;
        color: #dc3545;
    }

    .status-default {
        background: #edf0f5;
        color: #64748b;
    }

    .status-summary {
        padding: 20px;
    }

    .status-item {
        display: block;
        margin-bottom: 20px;
        text-decoration: none;
        color: inherit;
    }

    .status-item:last-child {
        margin-bottom: 0;
    }

    .status-item-header {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        margin-bottom: 7px;
    }

    .status-item-header strong {
        color: #172033;
    }

    .progress {
        height: 7px;
        background: #edf0f5;
        border-radius: 20px;
        overflow: hidden;
    }

    .progress-bar {
        height: 100%;
        border-radius: 20px;
        transition: width .3s;
    }

    .progress-menunggu {
        background: #e6a700;
    }

    .progress-diproses {
        background: #0d6efd;
    }

    .progress-selesai {
        background: #198754;
    }

    .progress-ditolak {
        background: #dc3545;
    }

    .status-item:hover .status-item-header span {
        color: #0d6efd;
    }

    .section-heading-space {
        margin-top: 28px;
    }

    .master-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }

    .master-card {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 17px;
        border: 1px solid #e7ebf2;
        background: white;
        border-radius: 13px;
        text-decoration: none;
        color: inherit;
        transition: .2s;
    }

    .master-card:hover {
        border-color: #0d6efd;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(13, 110, 253, .07);
        color: inherit;
    }

    .master-icon {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        background: #eaf2ff;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .master-card h4 {
        font-size: 12px;
        margin: 0 0 4px;
        color: #526075;
    }

    .master-card strong {
        display: block;
        font-size: 19px;
        color: #172033;
    }

    .master-card small {
        display: block;
        color: #8490a3;
        font-size: 10px;
        margin-top: 3px;
    }

    .master-arrow {
        margin-left: auto;
        color: #0d6efd;
        font-size: 19px;
    }

    .category-card {
        margin-top: 22px;
    }

    .category-list {
        padding: 20px;
    }

    .category-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 11px 0;
        border-bottom: 1px solid #edf0f5;
        font-size: 12px;
    }

    .category-item:last-child {
        border-bottom: none;
    }

    .category-count {
        background: #eaf2ff;
        color: #0d6efd;
        padding: 4px 8px;
        border-radius: 20px;
        font-weight: bold;
        white-space: nowrap;
    }

    @media (max-width: 1100px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .dashboard-grid {
            grid-template-columns: 1fr;
        }

        .master-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {

        .stats-grid,
        .master-grid {
            grid-template-columns: 1fr;
        }

        .welcome {
            padding: 20px;
        }

        .welcome h2 {
            font-size: 19px;
        }

        .section-heading {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

@endsection