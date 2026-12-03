@extends('layouts.apppengadu')

@section('page-title', 'Detail Bukti Pengaduan')

@section('content')

<style>
    .bukti-detail-page {
        padding: 10px 0 30px;
    }

    .detail-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 24px;
    }

    .detail-heading h2 {
        color: #14532d;
        font-size: 25px;
        font-weight: 750;
        margin: 0 0 6px;
    }

    .detail-heading p {
        color: #64748b;
        margin: 0;
        font-size: 14px;
    }

    .detail-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 5px 18px rgba(15, 23, 42, .05);
        margin-bottom: 20px;
    }

    .card-title {
        color: #14532d;
        font-size: 17px;
        font-weight: 750;
        margin-bottom: 20px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .detail-item {
        min-width: 0;
    }

    .detail-label {
        display: block;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 7px;
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    .detail-value {
        color: #1e293b;
        font-size: 14px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .file-box {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 18px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 13px;
        margin-top: 15px;
    }

    .file-icon {
        width: 52px;
        height: 52px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #dcfce7;
        border-radius: 12px;
        color: #15803d;
        font-size: 25px;
    }

    .file-info {
        min-width: 0;
    }

    .file-info strong {
        display: block;
        color: #14532d;
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    .file-info small {
        display: block;
        color: #64748b;
        margin-top: 5px;
    }

    .description-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 15px;
        color: #334155;
        font-size: 14px;
        line-height: 1.7;
        min-height: 55px;
        overflow-wrap: anywhere;
    }

    .action-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 24px;
    }

    .btn-bukti {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 17px;
        border-radius: 9px;
        text-decoration: none;
        border: none;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .btn-back {
        background: #e2e8f0;
        color: #334155;
    }

    .btn-download {
        background: #15803d;
        color: #fff;
    }

    .btn-edit {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .btn-bukti:hover {
        opacity: .88;
        transform: translateY(-1px);
    }

    @media (max-width: 600px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }

        .detail-card {
            padding: 18px;
        }

        .file-box {
            align-items: flex-start;
        }
    }
</style>

<div class="bukti-detail-page">

    <div class="detail-heading">
        <div>
            <h2>Detail Bukti Pengaduan</h2>
            <p>Informasi lengkap dokumen atau file bukti pengaduan Anda.</p>
        </div>

        <a href="{{ route('pengadu.pengaduan.bukti.index', $pengaduan->idpengaduan) }}"
            class="btn-bukti btn-back">
            ← Kembali
        </a>
    </div>

    <div class="detail-card">

        <div class="card-title">Informasi Pengaduan</div>

        <div class="detail-grid">
            <div class="detail-item">
                <span class="detail-label">Nomor Tiket</span>
                <div class="detail-value">
                    {{ $pengaduan->nomor_tiket ?? '-' }}
                </div>
            </div>

            <div class="detail-item">
                <span class="detail-label">Judul Pengaduan</span>
                <div class="detail-value">
                    {{ $pengaduan->judul ?? '-' }}
                </div>
            </div>
        </div>

    </div>

    <div class="detail-card">

        <div class="card-title">Informasi File Bukti</div>

        <div class="detail-grid">

            <div class="detail-item">
                <span class="detail-label">Nama File</span>
                <div class="detail-value">
                    {{ $bukti->namafile }}
                </div>
            </div>

            <div class="detail-item">
                <span class="detail-label">Jenis File</span>
                <div class="detail-value">
                    {{ strtoupper($bukti->jenisfile ?? '-') }}
                </div>
            </div>

            <div class="detail-item">
                <span class="detail-label">Ukuran File</span>
                <div class="detail-value">
                    @if($bukti->ukuranfile)
                    {{ number_format($bukti->ukuranfile / 1024, 2) }} KB
                    @else
                    -
                    @endif
                </div>
            </div>

            <div class="detail-item">
                <span class="detail-label">Tanggal Unggah</span>
                <div class="detail-value">
                    {{ $bukti->created_at ? $bukti->created_at->format('d-m-Y H:i') : '-' }}
                </div>
            </div>

        </div>

        <div style="margin-top: 22px;">
            <span class="detail-label">Keterangan Bukti</span>

            <div class="description-box">
                {{ $bukti->keterangan ?: 'Tidak ada keterangan untuk file ini.' }}
            </div>
        </div>

        <div class="file-box">
            <div class="file-icon">📎</div>

            <div class="file-info">
                <strong>{{ $bukti->namafile }}</strong>
                <small>File bukti pengaduan tersimpan di sistem.</small>
            </div>
        </div>

        <div class="action-buttons">

            <a href="{{ route('pengadu.pengaduan.bukti.download', [
                    'idpengaduan' => $pengaduan->idpengaduan,
                    'idbukti' => $bukti->idbukti
                ]) }}"
                class="btn-bukti btn-download">
                ↓ Unduh File
            </a>

            <a href="{{ route('pengadu.pengaduan.bukti.edit', [
                    'idpengaduan' => $pengaduan->idpengaduan,
                    'idbukti' => $bukti->idbukti
                ]) }}"
                class="btn-bukti btn-edit">
                ✎ Edit Bukti
            </a>

            <a href="{{ route('pengadu.pengaduan.bukti.index', $pengaduan->idpengaduan) }}"
                class="btn-bukti btn-back">
                Kembali ke Daftar Bukti
            </a>

        </div>

    </div>

</div>

@endsection