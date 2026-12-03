@extends('layouts.appetugas')

@section('page-title', 'Detail Tindak Lanjut')

@section('content')

<style>
    .detail-page {
        padding: 12px 0 35px;
        color: #334155;
    }

    .detail-page * {
        box-sizing: border-box;
    }

    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 23px;
    }

    .heading-left {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .heading-icon {
        width: 52px;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        color: white;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        font-size: 21px;
        box-shadow: 0 5px 14px rgba(37, 99, 235, .2);
    }

    .detail-header h2 {
        margin: 0 0 5px;
        color: #0f172a;
        font-size: 23px;
        font-weight: 800;
    }

    .detail-header p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 9px;
        color: #475569;
        background: white;
        border: 1px solid #dbe3ee;
        text-decoration: none;
        font-size: 12px;
        font-weight: 750;
        transition: .2s;
    }

    .btn-back:hover {
        background: #f1f5f9;
        color: #1e293b;
    }

    .detail-card {
        background: white;
        border: 1px solid #e5eaf1;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(15, 23, 42, .035);
        margin-bottom: 20px;
    }

    .card-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 19px 22px;
        border-bottom: 1px solid #edf0f5;
    }

    .card-heading-icon {
        width: 37px;
        height: 37px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eff6ff;
        color: #2563eb;
    }

    .card-heading h3 {
        margin: 0 0 3px;
        color: #0f172a;
        font-size: 14px;
        font-weight: 800;
    }

    .card-heading p {
        margin: 0;
        color: #94a3b8;
        font-size: 11px;
    }

    .detail-body {
        padding: 23px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    .info-item small {
        display: block;
        margin-bottom: 7px;
        color: #94a3b8;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .6px;
    }

    .info-item strong {
        display: block;
        color: #334155;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .info-item strong i {
        color: #2563eb;
        margin-right: 6px;
    }

    .ticket-value {
        color: #2563eb !important;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .status-diproses {
        color: #1d4ed8;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
    }

    .status-selesai {
        color: #15803d;
        background: #ecfdf5;
        border: 1px solid #bbf7d0;
    }

    .status-default {
        color: #475569;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
    }

    .description-box {
        padding: 17px 19px;
        border-radius: 11px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #475569;
        font-size: 13px;
        line-height: 1.9;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .description-label {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 11px;
        color: #334155;
        font-size: 12px;
        font-weight: 800;
    }

    .description-label i {
        color: #2563eb;
    }

    .ticket-box {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px;
        border-radius: 11px;
        background: #f8fbff;
        border: 1px solid #dbeafe;
    }

    .ticket-icon {
        width: 39px;
        height: 39px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: #dbeafe;
        color: #2563eb;
    }

    .ticket-box small {
        display: block;
        margin-bottom: 4px;
        color: #64748b;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .ticket-box strong {
        color: #1e40af;
        font-size: 13px;
    }

    .detail-footer {
        display: flex;
        justify-content: flex-end;
        padding: 16px 22px;
        background: #f8fafc;
        border-top: 1px solid #edf0f5;
    }

    @media(max-width:600px) {
        .detail-header h2 {
            font-size: 20px;
        }

        .info-grid {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .detail-body {
            padding: 17px;
        }

        .card-heading {
            padding: 16px;
        }
    }
</style>

<div class="detail-page">

    {{-- HEADER --}}
    <div class="detail-header">

        <div class="heading-left">
            <div class="heading-icon">
                <i class="fas fa-file-alt"></i>
            </div>

            <div>
                <h2>Detail Tindak Lanjut</h2>
                <p>Informasi lengkap catatan penanganan pengaduan.</p>
            </div>
        </div>

        <a href="{{ route('petugas.pengaduan.tindaklanjut.index', $pengaduan->idpengaduan) }}"
            class="btn-back">
            <i class="fas fa-arrow-left"></i>
            Kembali ke Riwayat
        </a>

    </div>

    {{-- INFORMASI PENGADUAN --}}
    <div class="detail-card">

        <div class="card-heading">
            <div class="card-heading-icon">
                <i class="fas fa-folder-open"></i>
            </div>
            <div>
                <h3>Informasi Pengaduan</h3>
                <p>Data pengaduan yang sedang ditangani.</p>
            </div>
        </div>

        <div class="detail-body">

            <div class="info-grid">

                <div class="info-item">
                    <small>Nomor Tiket</small>
                    <strong class="ticket-value">
                        <i class="fas fa-ticket-alt"></i>
                        {{ $pengaduan->nomor_tiket ?? '-' }}
                    </strong>
                </div>

                <div class="info-item">
                    <small>Judul Pengaduan</small>
                    <strong>
                        <i class="fas fa-file-alt"></i>
                        {{ $pengaduan->judul }}
                    </strong>
                </div>

                <div class="info-item">
                    <small>Status Pengaduan</small>
                    <strong>
                        @if($pengaduan->status === 'diproses')
                        <span class="status-badge status-diproses">
                            <i class="fas fa-spinner"></i> Diproses
                        </span>
                        @elseif($pengaduan->status === 'selesai')
                        <span class="status-badge status-selesai">
                            <i class="fas fa-check-circle"></i> Selesai
                        </span>
                        @else
                        <span class="status-badge status-default">
                            {{ ucfirst(str_replace('_', ' ', $pengaduan->status)) }}
                        </span>
                        @endif
                    </strong>
                </div>

                <div class="info-item">
                    <small>Nama Pengadu</small>
                    <strong>
                        <i class="fas fa-user"></i>
                        {{ $pengaduan->pengadu->nama ?? '-' }}
                    </strong>
                </div>

            </div>

        </div>
    </div>

    {{-- DETAIL CATATAN --}}
    <div class="detail-card">

        <div class="card-heading">
            <div class="card-heading-icon">
                <i class="fas fa-clipboard-check"></i>
            </div>
            <div>
                <h3>Informasi Tindak Lanjut</h3>
                <p>Rincian kegiatan yang telah dicatat oleh Petugas.</p>
            </div>
        </div>

        <div class="detail-body">

            <div class="info-grid" style="margin-bottom:25px;">

                <div class="info-item">
                    <small>Tanggal Tindak Lanjut</small>
                    <strong>
                        <i class="far fa-calendar-alt"></i>
                        {{ \Carbon\Carbon::parse($tindaklanjut->tanggal)->format('d F Y') }}
                    </strong>
                </div>

                <div class="info-item">
                    <small>Petugas Penanggung Jawab</small>
                    <strong>
                        <i class="fas fa-user-tie"></i>
                        {{ $tindaklanjut->petugas->nama ?? '-' }}
                    </strong>
                </div>

                <div class="info-item">
                    <small>Status Tindak Lanjut</small>
                    <strong>
                        @if($tindaklanjut->status === 'diproses')
                        <span class="status-badge status-diproses">
                            <i class="fas fa-spinner"></i> Diproses
                        </span>
                        @elseif($tindaklanjut->status === 'selesai')
                        <span class="status-badge status-selesai">
                            <i class="fas fa-check-circle"></i> Selesai
                        </span>
                        @else
                        <span class="status-badge status-default">
                            {{ ucfirst(str_replace('_', ' ', $tindaklanjut->status)) }}
                        </span>
                        @endif
                    </strong>
                </div>

                <div class="info-item">
                    <small>Terakhir Diperbarui</small>
                    <strong>
                        <i class="far fa-clock"></i>
                        {{ $tindaklanjut->updated_at
                            ? $tindaklanjut->updated_at->format('d-m-Y H:i')
                            : '-' }}
                    </strong>
                </div>

            </div>

            <div class="description-label">
                <i class="fas fa-align-left"></i>
                Keterangan Penanganan
            </div>

            <div class="description-box">{{ $tindaklanjut->keterangan }}</div>

        </div>

        <div class="detail-footer">
            <a href="{{ route('petugas.pengaduan.tindaklanjut.index', $pengaduan->idpengaduan) }}"
                class="btn-back">
                <i class="fas fa-list"></i>
                Lihat Semua Riwayat
            </a>
        </div>

    </div>

</div>

@endsection