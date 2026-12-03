
@extends('layouts.appadmin')

@section('page-title', 'Detail Penugasan')

@section('content')

@php
    $pengaduan = $penugasan->pengaduan;

    $status = $pengaduan->status ?? '';

    $statusLabel = [
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'diproses' => 'Sedang Diproses',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ][$status] ?? ucfirst(str_replace('_', ' ', $status));

    $statusClass = [
        'menunggu_verifikasi' => 'status-menunggu',
        'diproses' => 'status-diproses',
        'selesai' => 'status-selesai',
        'ditolak' => 'status-ditolak',
    ][$status] ?? 'status-lain';
@endphp

<style>
    .pd-page {
        padding: 10px 0 35px;
        color: #334155;
    }

    .pd-page * { box-sizing: border-box; }

    .pd-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .pd-heading h3 {
        color: #172554;
        font-size: 25px;
        font-weight: 800;
        margin: 0 0 7px;
    }

    .pd-heading p {
        color: #64748b;
        font-size: 14px;
        margin: 0;
    }

    .pd-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 9px;
        background: #f1f5f9;
        color: #475569;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        transition: .2s;
    }

    .pd-back:hover {
        background: #e2e8f0;
        color: #172554;
    }

    .pd-hero {
        padding: 25px;
        border-radius: 16px;
        color: #fff;
        background: linear-gradient(120deg, #172554, #1d4ed8);
        margin-bottom: 22px;
        box-shadow: 0 8px 22px rgba(29,78,216,.12);
    }

    .pd-hero-label {
        color: #bfdbfe;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .7px;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .pd-hero-ticket {
        font-size: 23px;
        font-weight: 800;
        margin-bottom: 7px;
        overflow-wrap: anywhere;
    }

    .pd-hero-title {
        color: #dbeafe;
        font-size: 14px;
        margin: 0;
    }

    .pd-hero-status {
        display: inline-block;
        margin-top: 15px;
        padding: 7px 13px;
        border-radius: 30px;
        background: rgba(255,255,255,.16);
        border: 1px solid rgba(255,255,255,.25);
        color: #fff;
        font-size: 11px;
        font-weight: 800;
    }

    .pd-grid {
        display: grid;
        grid-template-columns: 1.25fr .75fr;
        gap: 20px;
        align-items: start;
    }

    .pd-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 15px;
        margin-bottom: 20px;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(15,23,42,.035);
    }

    .pd-card-header {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 18px 21px;
        border-bottom: 1px solid #e2e8f0;
    }

    .pd-card-header i {
        color: #2563eb;
        font-size: 17px;
    }

    .pd-card-header h5 {
        color: #172554;
        font-size: 15px;
        font-weight: 800;
        margin: 0;
    }

    .pd-card-body { padding: 22px; }

    .pd-item { margin-bottom: 19px; }
    .pd-item:last-child { margin-bottom: 0; }

    .pd-label {
        color: #94a3b8;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .5px;
        margin-bottom: 7px;
    }

    .pd-value {
        color: #334155;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .pd-divider {
        border: 0;
        border-top: 1px solid #f1f5f9;
        margin: 18px 0;
    }

    .pd-note {
        padding: 16px;
        border: 1px solid #e2e8f0;
        border-radius: 11px;
        background: #f8fafc;
        color: #334155;
        font-size: 13px;
        line-height: 1.8;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .pd-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
    }

    .pd-status::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .status-menunggu { background: #fef3c7; color: #b45309; }
    .status-diproses { background: #dbeafe; color: #1d4ed8; }
    .status-selesai { background: #dcfce7; color: #15803d; }
    .status-ditolak { background: #fee2e2; color: #b91c1c; }
    .status-lain { background: #f1f5f9; color: #475569; }

    .pd-person {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .pd-avatar {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 19px;
    }

    .pd-person-name {
        color: #172554;
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 3px;
    }

    .pd-person-role {
        color: #94a3b8;
        font-size: 11px;
    }

    .pd-info {
        padding: 15px;
        border: 1px solid #dbeafe;
        border-radius: 11px;
        background: #eff6ff;
        color: #1e40af;
        font-size: 12px;
        line-height: 1.7;
    }

    @media(max-width: 850px) {
        .pd-grid { grid-template-columns: 1fr; }
    }

    @media(max-width: 576px) {
        .pd-heading h3 { font-size: 21px; }
        .pd-hero { padding: 20px; }
        .pd-card-body { padding: 17px; }
    }
</style>

<div class="pd-page">

    {{-- HEADER --}}
    <div class="pd-heading">
        <div>
            <h3>Detail Penugasan</h3>
            <p>Informasi lengkap pemberian dan penerimaan tugas penanganan pengaduan.</p>
        </div>

        <a href="{{ route('admin.penugasan.index') }}" class="pd-back">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- HEADER PENGADUAN --}}
    <div class="pd-hero">
        <div class="pd-hero-label">Nomor Tiket Pengaduan</div>

        <div class="pd-hero-ticket">
            {{ $pengaduan->nomor_tiket ?? '-' }}
        </div>

        <p class="pd-hero-title">
            {{ $pengaduan->judul ?? 'Pengaduan tidak tersedia' }}
        </p>

        <div class="pd-hero-status">
            {{ $statusLabel ?: 'Status tidak tersedia' }}
        </div>
    </div>

    <div class="pd-grid">

        {{-- KOLOM KIRI --}}
        <div>

            {{-- INFORMASI PENUGASAN --}}
            <div class="pd-card">
                <div class="pd-card-header">
                    <i class="bi bi-clipboard-check"></i>
                    <h5>Informasi Penugasan</h5>
                </div>

                <div class="pd-card-body">

                    <div class="pd-item">
                        <div class="pd-label">ID Penugasan</div>
                        <div class="pd-value">
                            #{{ $penugasan->idpenugasan }}
                        </div>
                    </div>

                    <div class="pd-item">
                        <div class="pd-label">Tanggal Penugasan</div>
                        <div class="pd-value">
                            {{ $penugasan->tanggalpenugasan ? $penugasan->tanggalpenugasan->format('d F Y, H:i') . ' WIB' : '-' }}
                        </div>
                    </div>

                    <div class="pd-item">
                        <div class="pd-label">Catatan Penugasan</div>
                        <div class="pd-note">
                            {{ $penugasan->catatan ?: 'Tidak ada catatan penugasan.' }}
                        </div>
                    </div>

                    <hr class="pd-divider">

                    <div class="pd-item">
                        <div class="pd-label">Status Pengaduan Saat Ini</div>
                        <div class="pd-value">
                            <span class="pd-status {{ $statusClass }}">
                                {{ $statusLabel ?: 'Tidak tersedia' }}
                            </span>
                        </div>
                    </div>

                </div>
            </div>

            {{-- INFORMASI PENGADUAN --}}
            <div class="pd-card">
                <div class="pd-card-header">
                    <i class="bi bi-file-earmark-text"></i>
                    <h5>Informasi Pengaduan</h5>
                </div>

                <div class="pd-card-body">

                    <div class="pd-item">
                        <div class="pd-label">Judul Pengaduan</div>
                        <div class="pd-value">
                            {{ $pengaduan->judul ?? '-' }}
                        </div>
                    </div>

                    <div class="pd-item">
                        <div class="pd-label">Nomor Tiket</div>
                        <div class="pd-value">
                            {{ $pengaduan->nomor_tiket ?? '-' }}
                        </div>
                    </div>

                    <div class="pd-item">
                        <div class="pd-label">Kategori</div>
                        <div class="pd-value">
                            {{ $pengaduan->kategori->namakategori ?? '-' }}
                        </div>
                    </div>

                    <div class="pd-item">
                        <div class="pd-label">Isi Pengaduan</div>
                        <div class="pd-note">
                            {{ $pengaduan->isi ?? 'Tidak ada isi pengaduan.' }}
                        </div>
                    </div>

                    <div class="pd-item">
                        <div class="pd-label">Tanggal Pengaduan</div>
                        <div class="pd-value">
                            {{ $pengaduan->tanggal ? $pengaduan->tanggal->format('d F Y') : '-' }}
                        </div>
                    </div>

                    <div class="pd-item">
                        <div class="pd-label">Tanggal Kejadian</div>
                        <div class="pd-value">
                            {{ $pengaduan->tanggalkejadian ? $pengaduan->tanggalkejadian->format('d F Y') : '-' }}
                        </div>
                    </div>

                    <div class="pd-item">
                        <div class="pd-label">Lokasi Kejadian</div>
                        <div class="pd-value">
                            {{ $pengaduan->lokasikejadian ?? '-' }}
                        </div>
                    </div>

                </div>
            </div>

        </div>

        {{-- KOLOM KANAN --}}
        <div>

            {{-- PETUGAS PENERIMA --}}
            <div class="pd-card">
                <div class="pd-card-header">
                    <i class="bi bi-person-check"></i>
                    <h5>Petugas Penerima Tugas</h5>
                </div>

                <div class="pd-card-body">

                    <div class="pd-person">
                        <div class="pd-avatar">
                            <i class="bi bi-person-badge"></i>
                        </div>

                        <div>
                            <div class="pd-person-name">
                                {{ $penugasan->petugas->nama ?? 'Petugas tidak tersedia' }}
                            </div>
                            <div class="pd-person-role">
                                Petugas penanganan pengaduan
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- ADMIN PEMBERI --}}
            <div class="pd-card">
                <div class="pd-card-header">
                    <i class="bi bi-person-gear"></i>
                    <h5>Admin Pemberi Tugas</h5>
                </div>

                <div class="pd-card-body">

                    <div class="pd-person">
                        <div class="pd-avatar" style="background:#f0fdf4;color:#15803d;">
                            <i class="bi bi-shield-check"></i>
                        </div>

                        <div>
                            <div class="pd-person-name">
                                {{ $penugasan->pemberi->nama ?? 'Admin tidak tersedia' }}
                            </div>
                            <div class="pd-person-role">
                                Administrator
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- INFORMASI PENGADU --}}
            <div class="pd-card">
                <div class="pd-card-header">
                    <i class="bi bi-person-vcard"></i>
                    <h5>Informasi Pengadu</h5>
                </div>

                <div class="pd-card-body">

                    <div class="pd-item">
                        <div class="pd-label">Nama Pengadu</div>
                        <div class="pd-value">
                            {{ $pengaduan->pengadu->nama ?? '-' }}
                        </div>
                    </div>

                    <div class="pd-item">
                        <div class="pd-label">NIK</div>
                        <div class="pd-value">
                            {{ $pengaduan->pengadu->nik ?? '-' }}
                        </div>
                    </div>

                    <div class="pd-item">
                        <div class="pd-label">Nomor HP</div>
                        <div class="pd-value">
                            {{ $pengaduan->pengadu->nohp ?? '-' }}
                        </div>
                    </div>

                    <div class="pd-item">
                        <div class="pd-label">Alamat</div>
                        <div class="pd-value">
                            {{ $pengaduan->pengadu->alamat ?? '-' }}
                        </div>
                    </div>

                </div>
            </div>

            {{-- INFORMASI PMI --}}
            @if($pengaduan->pmi)
                <div class="pd-card">
                    <div class="pd-card-header">
                        <i class="bi bi-person-workspace"></i>
                        <h5>Informasi PMI</h5>
                    </div>

                    <div class="pd-card-body">

                        <div class="pd-item">
                            <div class="pd-label">Nama PMI</div>
                            <div class="pd-value">
                                {{ $pengaduan->pmi->nama ?? '-' }}
                            </div>
                        </div>

                        <div class="pd-item">
                            <div class="pd-label">NIK</div>
                            <div class="pd-value">
                                {{ $pengaduan->pmi->nik ?? '-' }}
                            </div>
                        </div>

                        <div class="pd-item">
                            <div class="pd-label">Alamat Kerja</div>
                            <div class="pd-value">
                                {{ $pengaduan->pmi->alamatkerja ?? '-' }}
                            </div>
                        </div>

                    </div>
                </div>
            @endif

            {{-- KETERANGAN --}}
            <div class="pd-info">
                <i class="bi bi-info-circle me-1"></i>
                Halaman ini digunakan untuk melihat catatan penugasan. Pemberian dan pengelolaan tugas dilakukan melalui proses penugasan pada halaman detail pengaduan.
            </div>

        </div>

    </div>

</div>

@endsection
