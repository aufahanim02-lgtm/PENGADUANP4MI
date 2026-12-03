
@extends('layouts.apppengadu')

@section('title', 'Detail Pengaduan')

@section('content')

<style>
    .detail-page {
        padding: 10px 0 35px;
    }

    .detail-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .detail-heading h2 {
        color: #14532d;
        font-size: 23px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .detail-heading p {
        color: #64748b;
        font-size: 12px;
        margin: 0;
    }

    .detail-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 17px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 5px 20px rgba(15, 23, 42, .035);
    }

    .detail-card h5 {
        color: #14532d;
        font-size: 15px;
        font-weight: 800;
        padding-bottom: 15px;
        border-bottom: 1px solid #e2e8f0;
        margin-bottom: 20px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .detail-item small {
        display: block;
        color: #94a3b8;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
        margin-bottom: 7px;
    }

    .detail-item strong {
        display: block;
        color: #334155;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .detail-description {
        color: #475569;
        font-size: 12px;
        line-height: 1.9;
        white-space: pre-line;
    }

    .status-badge {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
        background: #f1f5f9;
        color: #475569;
    }

    .status-menunggu_verifikasi {
        background: #fef3c7;
        color: #92400e;
    }

    .status-diproses {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .status-selesai {
        background: #dcfce7;
        color: #166534;
    }

    .status-ditolak {
        background: #fee2e2;
        color: #b91c1c;
    }

    .detail-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 22px;
    }

    .btn-detail {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 17px;
        border-radius: 9px;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        border: none;
    }

    .btn-back {
        background: #f1f5f9;
        color: #475569;
    }

    .btn-edit {
        background: #15803d;
        color: white;
    }

    .btn-back:hover {
        background: #e2e8f0;
        color: #334155;
    }

    .btn-edit:hover {
        background: #166534;
        color: white;
    }

    @media(max-width: 576px) {
        .detail-card {
            padding: 18px;
        }

        .detail-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .detail-heading h2 {
            font-size: 20px;
        }
    }
</style>

@php
    $status = $pengaduan->status ?? 'menunggu_verifikasi';

    $statusLabel = [
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'diproses' => 'Sedang Diproses',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ];

    $bolehEdit = $status === 'menunggu_verifikasi';
@endphp

<div class="detail-page">

    {{-- HEADER --}}
    <div class="detail-heading">
        <div>
            <h2>Detail Pengaduan</h2>
            <p>Informasi lengkap laporan pengaduan yang telah disampaikan.</p>
        </div>

        <span class="status-badge status-{{ $status }}">
            {{ $statusLabel[$status] ?? ucfirst(str_replace('_', ' ', $status)) }}
        </span>
    </div>

    {{-- INFORMASI PENGADUAN --}}
    <div class="detail-card">
        <h5>📋 Informasi Pengaduan</h5>

        <div class="detail-grid">

            <div class="detail-item">
                <small>Nomor Tiket</small>
                <strong>{{ $pengaduan->nomor_tiket ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Tanggal Pengaduan</small>
                <strong>
                    {{ $pengaduan->tanggal ? \Carbon\Carbon::parse($pengaduan->tanggal)->format('d-m-Y') : '-' }}
                </strong>
            </div>

            <div class="detail-item">
                <small>Judul Pengaduan</small>
                <strong>{{ $pengaduan->judul ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Status Pengaduan</small>
                <strong>
                    {{ $statusLabel[$status] ?? ucfirst(str_replace('_', ' ', $status)) }}
                </strong>
            </div>

            <div class="detail-item">
                <small>Tanggal Kejadian</small>
                <strong>
                    {{ $pengaduan->tanggalkejadian
                        ? \Carbon\Carbon::parse($pengaduan->tanggalkejadian)->format('d-m-Y')
                        : '-' }}
                </strong>
            </div>

            <div class="detail-item">
                <small>Lokasi Kejadian</small>
                <strong>{{ $pengaduan->lokasikejadian ?? '-' }}</strong>
            </div>

        </div>
    </div>

    {{-- DATA PMI --}}
    <div class="detail-card">
        <h5>👤 Data Pekerja Migran Indonesia</h5>

        <div class="detail-grid">

            <div class="detail-item">
                <small>Nama PMI</small>
                <strong>{{ $pengaduan->pmi->nama ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>NIK PMI</small>
                <strong>{{ $pengaduan->pmi->nik ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Nomor HP PMI</small>
                <strong>{{ $pengaduan->pmi->nohp ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Negara Tujuan</small>
                <strong>
                    {{ $pengaduan->pmi?->negara?->namnegara ?? '-' }}
                </strong>
            </div>

        </div>
    </div>

    {{-- KRONOLOGI --}}
    <div class="detail-card">
        <h5>📝 Kronologi Pengaduan</h5>

        <div class="detail-description">
            {{ $pengaduan->isi ?? 'Belum ada kronologi pengaduan.' }}
        </div>
    </div>

    {{-- CATATAN PENOLAKAN --}}
    @if($status === 'ditolak' && $pengaduan->catatanpenolakan)
        <div class="detail-card">
            <h5>⚠️ Catatan Penolakan</h5>

            <div class="detail-description">
                {{ $pengaduan->catatanpenolakan }}
            </div>
        </div>
    @endif

    {{-- TINDAKAN --}}
    <div class="detail-card">
        <h5>Pengelolaan Pengaduan</h5>

        <p class="detail-description">
            @if($status === 'menunggu_verifikasi')
                Pengaduan Anda sedang menunggu pemeriksaan petugas.
                Anda masih dapat memperbarui informasi laporan.
            @elseif($status === 'diproses')
                Pengaduan Anda sedang dalam proses penanganan petugas.
            @elseif($status === 'selesai')
                Pengaduan Anda telah selesai ditangani.
            @elseif($status === 'ditolak')
                Pengaduan Anda ditolak. Silakan periksa catatan penolakan
                untuk mengetahui informasi lebih lanjut.
            @endif
        </p>

        <div class="detail-actions">

            <a href="{{ route('pengadu.pengaduan.index') }}"
                class="btn-detail btn-back">
                ← Kembali ke Daftar
            </a>

            @if($bolehEdit)
                <a href="{{ route('pengadu.pengaduan.edit', $pengaduan->getKey()) }}"
                    class="btn-detail btn-edit">
                    ✏️ Ubah Pengaduan
                </a>
            @endif

        </div>
    </div>

</div>

@endsection