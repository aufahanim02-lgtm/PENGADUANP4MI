
@extends('layouts.appetugas')

@section('page-title', 'Detail Dokumentasi')

@section('content')

@php
    use Illuminate\Support\Facades\Storage;

    $extension = strtolower(pathinfo($bukti->namafile ?? '', PATHINFO_EXTENSION));

    $fileExists = $bukti->pathfile
        && Storage::disk('public')->exists($bukti->pathfile);

    $fileUrl = $fileExists
        ? asset('storage/' . $bukti->pathfile)
        : null;

    $isImage = in_array($extension, ['jpg', 'jpeg', 'png']);
    $isPdf = $extension === 'pdf';

    $fileSize = $bukti->ukuranfile
        ? ($bukti->ukuranfile >= 1048576
            ? number_format($bukti->ukuranfile / 1048576, 2) . ' MB'
            : number_format($bukti->ukuranfile / 1024, 2) . ' KB')
        : '-';
@endphp

<style>
    .detail-page {
        padding: 10px 0 35px;
        color: #1e293b;
    }

    .detail-page * {
        box-sizing: border-box;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #64748b;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 22px;
        transition: .2s;
    }

    .back-link:hover {
        color: #2563eb;
        transform: translateX(-3px);
    }

    .page-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 24px;
    }

    .heading-icon {
        width: 47px;
        height: 47px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: #dbeafe;
        color: #2563eb;
        font-size: 22px;
        flex-shrink: 0;
    }

    .page-heading h2 {
        font-size: 24px;
        font-weight: 800;
        color: #172554;
        margin: 0 0 5px;
    }

    .page-heading p {
        font-size: 13px;
        color: #64748b;
        margin: 0;
    }

    .detail-card {
        background: #fff;
        border: 1px solid #e5eaf2;
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 22px;
        box-shadow: 0 4px 15px rgba(15, 23, 42, .035);
    }

    .card-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 19px 22px;
        border-bottom: 1px solid #edf1f6;
    }

    .card-heading h3 {
        color: #1e293b;
        font-size: 15px;
        font-weight: 800;
        margin: 0 0 5px;
    }

    .card-heading p {
        color: #94a3b8;
        font-size: 12px;
        margin: 0;
    }

    .card-icon {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 18px;
        flex-shrink: 0;
    }

    .card-body {
        padding: 23px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 23px 35px;
    }

    .detail-item span {
        display: block;
        color: #94a3b8;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .45px;
        margin-bottom: 7px;
    }

    .detail-item strong {
        display: block;
        color: #334155;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .ticket-text {
        color: #2563eb !important;
    }

    .description-box {
        margin-top: 23px;
        padding: 16px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #f8fafc;
    }

    .description-box p {
        color: #475569;
        font-size: 13px;
        line-height: 1.8;
        margin: 7px 0 0;
        white-space: pre-line;
    }

    .file-type {
        display: inline-flex;
        align-items: center;
        padding: 6px 11px;
        background: #eff6ff;
        color: #1d4ed8;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 800;
    }

    .file-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 800;
    }

    .file-status.available {
        color: #15803d;
        background: #f0fdf4;
    }

    .file-status.missing {
        color: #b91c1c;
        background: #fef2f2;
    }

    .action-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 23px;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 11px 16px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .btn-primary {
        color: #fff;
        background: #2563eb;
    }

    .btn-primary:hover {
        background: #1d4ed8;
        color: #fff;
        transform: translateY(-1px);
    }

    .btn-secondary {
        color: #475569;
        background: #f1f5f9;
        border-color: #e2e8f0;
    }

    .btn-secondary:hover {
        background: #e2e8f0;
        color: #1e293b;
    }

    .btn-edit {
        color: #92400e;
        background: #fffbeb;
        border-color: #fde68a;
    }

    .btn-edit:hover {
        background: #fef3c7;
        color: #78350f;
    }

    .preview-area {
        min-height: 300px;
        padding: 20px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .preview-image {
        display: block;
        max-width: 100%;
        max-height: 650px;
        object-fit: contain;
        border-radius: 8px;
    }

    .preview-pdf {
        width: 100%;
        height: 650px;
        border: none;
        border-radius: 8px;
        background: #fff;
    }

    .preview-empty {
        max-width: 430px;
        text-align: center;
        color: #64748b;
        font-size: 13px;
        line-height: 1.7;
    }

    .preview-empty-icon {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 14px;
        border-radius: 17px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 25px;
    }

    .preview-empty strong {
        display: block;
        color: #334155;
        font-size: 14px;
        margin-bottom: 6px;
    }

    .file-warning {
        padding: 13px 16px;
        margin-bottom: 18px;
        background: #fff7ed;
        border: 1px solid #fed7aa;
        border-radius: 9px;
        color: #9a3412;
        font-size: 12px;
        line-height: 1.7;
    }

    @media(max-width: 650px) {
        .detail-grid {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .card-body {
            padding: 17px;
        }

        .card-heading {
            padding: 17px;
        }

        .page-heading h2 {
            font-size: 21px;
        }

        .preview-pdf {
            height: 450px;
        }

        .action-buttons {
            flex-direction: column;
        }

        .action-buttons .btn {
            width: 100%;
        }
    }
</style>

<div class="detail-page">

    {{-- KEMBALI --}}
    <a href="{{ route('petugas.pengaduan.bukti.index', $pengaduan->idpengaduan) }}"
       class="back-link">
        ← Kembali ke Daftar Dokumentasi
    </a>

    {{-- HEADING --}}
    <div class="page-heading">
        <div class="heading-icon">▤</div>
        <div>
            <h2>Detail Dokumentasi</h2>
            <p>Informasi lengkap file dokumentasi penanganan pengaduan.</p>
        </div>
    </div>

    {{-- PERINGATAN FILE --}}
    @if(!$fileExists)
        <div class="file-warning">
            <strong>File tidak ditemukan!</strong><br>
            Data dokumentasi masih tersedia, tetapi file fisiknya tidak ditemukan
            di penyimpanan. Periksa folder storage/app/public/bukti-pengaduan
            dan symbolic link public/storage.
        </div>
    @endif

    {{-- INFORMASI FILE --}}
    <div class="detail-card">

        <div class="card-heading">
            <div>
                <h3>Informasi File Dokumentasi</h3>
                <p>Data file dokumentasi penanganan pengaduan.</p>
            </div>
            <div class="card-icon">▣</div>
        </div>

        <div class="card-body">

            <div class="detail-grid">

                <div class="detail-item">
                    <span>Nama File</span>
                    <strong>{{ $bukti->namafile ?: '-' }}</strong>
                </div>

                <div class="detail-item">
                    <span>Jenis File</span>
                    <strong>
                        <span class="file-type">
                            {{ $extension ? strtoupper($extension) : 'FILE' }}
                        </span>
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Ukuran File</span>
                    <strong>{{ $fileSize }}</strong>
                </div>

                <div class="detail-item">
                    <span>Tanggal Unggah</span>
                    <strong>
                        {{ $bukti->created_at ? $bukti->created_at->format('d F Y, H:i') . ' WIB' : '-' }}
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Nomor Tiket Pengaduan</span>
                    <strong class="ticket-text">
                        {{ $pengaduan->nomor_tiket ?? '-' }}
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Status File</span>
                    <strong>
                        @if($fileExists)
                            <span class="file-status available">✓ File tersedia</span>
                        @else
                            <span class="file-status missing">! File tidak ditemukan</span>
                        @endif
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Nama Pengadu</span>
                    <strong>{{ $pengaduan->pengadu->nama ?? '-' }}</strong>
                </div>

                <div class="detail-item">
                    <span>Judul Pengaduan</span>
                    <strong>{{ $pengaduan->judul ?? '-' }}</strong>
                </div>

            </div>

            <div class="description-box">
                <div class="detail-item">
                    <span>Keterangan Dokumentasi</span>
                </div>

                <p>{{ $bukti->keterangan ?: 'Tidak ada keterangan dokumentasi.' }}</p>
            </div>

            {{-- TOMBOL AKSI --}}
            <div class="action-buttons">

                @if($fileExists)
                    <a href="{{ $fileUrl }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn btn-primary">
                        ↗ Buka File
                    </a>

                    <a href="{{ $fileUrl }}"
                       download="{{ $bukti->namafile }}"
                       class="btn btn-secondary">
                        ↓ Unduh File
                    </a>
                @endif

                <a href="{{ route('petugas.pengaduan.bukti.edit', [$pengaduan->idpengaduan, $bukti->idbukti]) }}"
                   class="btn btn-edit">
                    ✎ Edit Dokumentasi
                </a>

                <a href="{{ route('petugas.pengaduan.bukti.index', $pengaduan->idpengaduan) }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </div>

        </div>
    </div>

    {{-- PREVIEW --}}
    <div class="detail-card">

        <div class="card-heading">
            <div>
                <h3>Pratinjau Dokumentasi</h3>
                <p>Melihat isi file dokumentasi yang telah diunggah.</p>
            </div>
            <div class="card-icon">◉</div>
        </div>

        <div class="card-body">

            <div class="preview-area">

                @if(!$fileExists)

                    <div class="preview-empty">
                        <div class="preview-empty-icon">!</div>
                        <strong>File Tidak Ditemukan</strong>
                        File tidak tersedia pada penyimpanan. Silakan periksa kembali file yang diunggah.
                    </div>

                @elseif($isImage)

                    <img src="{{ $fileUrl }}"
                         alt="Dokumentasi Penanganan"
                         class="preview-image">

                @elseif($isPdf)

                    <iframe src="{{ $fileUrl }}"
                            class="preview-pdf"
                            title="Pratinjau PDF">
                    </iframe>

                @else

                    <div class="preview-empty">
                        <div class="preview-empty-icon">▤</div>
                        <strong>Pratinjau Tidak Tersedia</strong>
                        Format file ini tidak dapat ditampilkan langsung.
                        Silakan gunakan tombol Unduh File untuk melihat isinya.
                    </div>

                @endif

            </div>

        </div>
    </div>

</div>

@endsection
