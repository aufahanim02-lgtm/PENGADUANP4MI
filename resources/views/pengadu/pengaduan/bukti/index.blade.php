@extends('layouts.apppengadu')

@section('page-title', 'Bukti Pengaduan')

@section('content')

<style>
    .bukti-page {
        padding-bottom: 30px;
    }

    .bukti-header {
        background: linear-gradient(135deg, #14532d, #166534);
        color: white;
        padding: 25px;
        border-radius: 15px;
        margin-bottom: 24px;
    }

    .bukti-header h4 {
        font-weight: 700;
        margin-bottom: 8px;
    }

    .bukti-header p {
        margin: 0;
        opacity: .85;
    }

    .bukti-info {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 22px;
    }

    .bukti-info small {
        color: #64748b;
        display: block;
        margin-bottom: 5px;
    }

    .bukti-info strong {
        color: #1e293b;
        font-size: 14px;
    }

    .bukti-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        overflow: hidden;
    }

    .bukti-card-header {
        padding: 20px;
        border-bottom: 1px solid #e5e7eb;
    }

    .bukti-card-header h5 {
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    .bukti-table {
        min-width: 850px;
    }

    .bukti-table th {
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        text-transform: uppercase;
        white-space: nowrap;
        padding: 14px;
    }

    .bukti-table td {
        padding: 14px;
        vertical-align: middle;
        font-size: 13px;
    }

    .bukti-file {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .bukti-file-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #dcfce7;
        color: #166534;
        font-size: 20px;
        flex-shrink: 0;
    }

    .bukti-file-name {
        color: #1e293b;
        font-weight: 600;
        word-break: break-word;
    }

    .bukti-file-type {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 3px;
    }

    .bukti-action {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .bukti-action .btn {
        width: 34px;
        height: 34px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
    }

    .bukti-empty {
        padding: 50px 20px;
        text-align: center;
        color: #64748b;
    }

    .bukti-empty i {
        display: block;
        font-size: 48px;
        color: #94a3b8;
        margin-bottom: 12px;
    }

    .bukti-empty h6 {
        color: #1e293b;
        font-weight: 700;
    }

    .bukti-footer {
        padding: 16px 20px;
        border-top: 1px solid #e5e7eb;
    }

    @media (max-width: 768px) {
        .bukti-header {
            padding: 20px;
        }

        .bukti-card-header {
            flex-direction: column;
            align-items: stretch !important;
            gap: 12px;
        }
    }
</style>

<div class="container-fluid bukti-page">

    {{-- HEADER --}}
    <div class="bukti-header d-flex justify-content-between align-items-center flex-wrap gap-3">

        <div>
            <h4>
                <i class="bi bi-paperclip me-2"></i>
                Bukti Pengaduan
            </h4>

            <p>
                Kelola dokumen dan bukti pendukung pengaduan Anda.
            </p>
        </div>

        <a href="{{ route('pengadu.pengaduan.bukti.create', $pengaduan->idpengaduan) }}"
            class="btn btn-light fw-semibold">
            <i class="bi bi-cloud-arrow-up me-1"></i>
            Unggah Bukti
        </a>

    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}

        <button type="button"
            class="btn-close"
            data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-circle me-2"></i>
        {{ session('error') }}

        <button type="button"
            class="btn-close"
            data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- INFORMASI PENGADUAN --}}
    <div class="bukti-info">

        <div class="row g-3">

            <div class="col-md-4">
                <small>Nomor Tiket</small>
                <strong>
                    {{ $pengaduan->nomor_tiket ?? '-' }}
                </strong>
            </div>

            <div class="col-md-4">
                <small>Judul Pengaduan</small>
                <strong>
                    {{ $pengaduan->judul ?? '-' }}
                </strong>
            </div>

            <div class="col-md-4">
                <small>Status Pengaduan</small>

                @php
                $status = strtolower($pengaduan->status ?? '');

                $warna = match($status) {
                'menunggu_verifikasi', 'diajukan' => 'warning',
                'diverifikasi' => 'info',
                'diproses' => 'primary',
                'selesai' => 'success',
                'ditolak' => 'danger',
                default => 'secondary'
                };

                $label = match($status) {
                'menunggu_verifikasi', 'diajukan' => 'Menunggu Verifikasi',
                'diverifikasi' => 'Terverifikasi',
                'diproses' => 'Sedang Diproses',
                'selesai' => 'Selesai',
                'ditolak' => 'Ditolak',
                default => ucfirst($status ?: 'Belum Ada Status')
                };
                @endphp

                <div>
                    <span class="badge bg-{{ $warna }}">
                        {{ $label }}
                    </span>
                </div>
            </div>

        </div>

    </div>

    {{-- DAFTAR BUKTI --}}
    <div class="bukti-card">

        <div class="bukti-card-header d-flex justify-content-between align-items-center">

            <div>
                <h5>Daftar Dokumen Bukti</h5>

                <small class="text-muted">
                    Seluruh file bukti yang terhubung dengan pengaduan ini.
                </small>
            </div>

            <span class="badge bg-success">
                {{ $bukti->count() }} File
            </span>

        </div>

        <div class="table-responsive">

            <table class="table table-hover bukti-table mb-0">

                <thead>
                    <tr>
                        <th width="55">No</th>
                        <th>Nama File</th>
                        <th>Jenis File</th>
                        <th>Ukuran</th>
                        <th>Keterangan</th>
                        <th>Tanggal Upload</th>
                        <th class="text-center" width="140">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($bukti as $index => $item)

                    @php
                    $namaFile = strtolower($item->namafile ?? '');
                    $ekstensi = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

                    $ikon = match($ekstensi) {
                    'pdf' => 'bi-file-earmark-pdf',
                    'doc', 'docx' => 'bi-file-earmark-word',
                    'jpg', 'jpeg', 'png' => 'bi-file-earmark-image',
                    default => 'bi-file-earmark'
                    };

                    $ukuran = $item->ukuranfile
                    ? number_format($item->ukuranfile / 1024, 2) . ' KB'
                    : '-';
                    @endphp

                    <tr>

                        <td>
                            {{ $index + 1 }}
                        </td>

                        <td>
                            <div class="bukti-file">

                                <div class="bukti-file-icon">
                                    <i class="bi {{ $ikon }}"></i>
                                </div>

                                <div>
                                    <div class="bukti-file-name">
                                        {{ $item->namafile }}
                                    </div>

                                    <div class="bukti-file-type">
                                        {{ strtoupper($ekstensi ?: 'FILE') }}
                                    </div>
                                </div>

                            </div>
                        </td>

                        <td>
                            {{ $item->jenisfile ?? '-' }}
                        </td>

                        <td>
                            {{ $ukuran }}
                        </td>

                        <td>
                            {{ $item->keterangan ?: '-' }}
                        </td>

                        <td>
                            {{ $item->created_at
                                    ? $item->created_at->format('d/m/Y H:i')
                                    : '-' }}
                        </td>

                        {{-- AKSI --}}
                        <td>

                            <div class="bukti-action">

                                {{-- DETAIL --}}
                                <a href="{{ route('pengadu.pengaduan.bukti.show', [
                                            'idpengaduan' => $pengaduan->idpengaduan,
                                            'idbukti' => $item->idbukti
                                        ]) }}"
                                    class="btn btn-outline-info"
                                    title="Detail Bukti">
                                    <i class="bi bi-eye"></i>
                                </a>

                                {{-- EDIT --}}
                                <a href="{{ route('pengadu.pengaduan.bukti.edit', [
                                            'idpengaduan' => $pengaduan->idpengaduan,
                                            'idbukti' => $item->idbukti
                                        ]) }}"
                                    class="btn btn-outline-warning"
                                    title="Edit Bukti">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                {{-- HAPUS --}}
                                <form action="{{ route('pengadu.pengaduan.bukti.destroy', [
                                            'idpengaduan' => $pengaduan->idpengaduan,
                                            'idbukti' => $item->idbukti
                                        ]) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus bukti ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="btn btn-outline-danger"
                                        title="Hapus Bukti">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="7">

                            <div class="bukti-empty">

                                <i class="bi bi-folder2-open"></i>

                                <h6>
                                    Belum Ada Bukti Pengaduan
                                </h6>

                                <p class="mb-3">
                                    Anda belum mengunggah dokumen atau bukti pendukung.
                                </p>

                                <a href="{{ route('pengadu.pengaduan.bukti.create', $pengaduan->idpengaduan) }}"
                                    class="btn btn-success btn-sm">
                                    <i class="bi bi-cloud-arrow-up me-1"></i>
                                    Unggah Bukti Sekarang
                                </a>

                            </div>

                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- FOOTER --}}
        <div class="bukti-footer d-flex justify-content-between align-items-center flex-wrap gap-2">

            <small class="text-muted">
                Total {{ $bukti->count() }} dokumen bukti pengaduan.
            </small>

            <a href="{{ route('pengadu.pengaduan.show', $pengaduan->idpengaduan) }}"
                class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali ke Detail Pengaduan
            </a>

        </div>

    </div>

</div>

@endsection