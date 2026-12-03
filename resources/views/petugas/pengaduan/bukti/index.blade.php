@extends('layouts.appetugas')

@section('page-title', 'Dokumentasi Penanganan')

@section('content')

<style>
    .bukti-page {
        padding: 12px 0 35px;
        color: #1e293b;
    }

    .bukti-page * {
        box-sizing: border-box;
    }

    .bukti-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #64748b;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 22px;
        transition: .2s;
    }

    .bukti-back:hover {
        color: #1d4ed8;
        transform: translateX(-3px);
    }

    .bukti-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 18px;
        margin-bottom: 25px;
    }

    .bukti-heading h2 {
        font-size: 25px;
        font-weight: 800;
        letter-spacing: -.5px;
        color: #172554;
        margin: 0 0 7px;
    }

    .bukti-heading p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    .bukti-heading-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 43px;
        height: 43px;
        border-radius: 12px;
        background: #dbeafe;
        color: #1d4ed8;
        font-size: 21px;
        margin-right: 12px;
        flex-shrink: 0;
    }

    .bukti-title-wrap {
        display: flex;
        align-items: center;
    }

    .btn-add {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 12px 19px;
        border-radius: 9px;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #fff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        box-shadow: 0 5px 12px rgba(37, 99, 235, .18);
        transition: .2s;
    }

    .btn-add:hover {
        color: #fff;
        background: linear-gradient(135deg, #1d4ed8, #1e40af);
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(37, 99, 235, .23);
    }

    .bukti-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 14px 17px;
        border-radius: 10px;
        margin-bottom: 18px;
        font-size: 13px;
        border: 1px solid transparent;
    }

    .bukti-alert.success {
        background: #f0fdf4;
        border-color: #bbf7d0;
        color: #166534;
    }

    .bukti-alert.danger {
        background: #fef2f2;
        border-color: #fecaca;
        color: #991b1b;
    }

    .bukti-alert ul {
        margin: 7px 0 0;
        padding-left: 18px;
    }

    .bukti-card {
        background: #fff;
        border: 1px solid #e5eaf2;
        border-radius: 14px;
        margin-bottom: 22px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(15, 23, 42, .035);
    }

    .card-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 19px 22px;
        border-bottom: 1px solid #edf1f6;
    }

    .card-heading h3 {
        font-size: 15px;
        font-weight: 800;
        color: #1e293b;
        margin: 0 0 5px;
    }

    .card-heading p {
        color: #94a3b8;
        font-size: 12px;
        margin: 0;
    }

    .card-heading-icon {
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
        padding: 22px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px 35px;
    }

    .info-item span {
        display: block;
        color: #94a3b8;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .45px;
        margin-bottom: 7px;
    }

    .info-item strong {
        display: block;
        color: #334155;
        font-size: 13px;
        font-weight: 700;
        overflow-wrap: anywhere;
        line-height: 1.6;
    }

    .ticket-number {
        color: #1d4ed8 !important;
    }

    .status-text {
        display: inline-flex;
        align-items: center;
        padding: 6px 11px;
        border-radius: 30px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 11px;
        font-weight: 800;
    }

    .table-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 28px;
        height: 25px;
        padding: 0 8px;
        border-radius: 20px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 11px;
        font-weight: 800;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .bukti-table {
        width: 100%;
        min-width: 950px;
        border-collapse: collapse;
    }

    .bukti-table thead th {
        padding: 15px 17px;
        background: #f8fafc;
        color: #64748b;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .55px;
        text-align: left;
        white-space: nowrap;
        border-bottom: 1px solid #edf1f6;
    }

    .bukti-table tbody td {
        padding: 15px 17px;
        border-bottom: 1px solid #f1f5f9;
        color: #475569;
        font-size: 12px;
        vertical-align: middle;
    }

    .bukti-table tbody tr {
        transition: background .2s;
    }

    .bukti-table tbody tr:hover {
        background: #f8fbff;
    }

    .bukti-table tbody tr:last-child td {
        border-bottom: none;
    }

    .number-cell {
        color: #94a3b8 !important;
        font-weight: 700;
        width: 55px;
    }

    .file-info {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 200px;
    }

    .file-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 11px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 10px;
        font-weight: 900;
        border: 1px solid #dbeafe;
    }

    .file-icon.pdf {
        background: #fef2f2;
        color: #dc2626;
        border-color: #fecaca;
    }

    .file-icon.doc {
        background: #eff6ff;
        color: #2563eb;
    }

    .file-icon.image {
        background: #f0fdf4;
        color: #16a34a;
        border-color: #bbf7d0;
    }

    .file-name {
        color: #1e293b;
        font-size: 12px;
        font-weight: 800;
        overflow-wrap: anywhere;
        max-width: 220px;
    }

    .file-subtitle {
        color: #94a3b8;
        font-size: 10px;
        margin-top: 4px;
    }

    .type-badge {
        display: inline-flex;
        padding: 5px 9px;
        border-radius: 6px;
        background: #f1f5f9;
        color: #475569;
        font-size: 10px;
        font-weight: 800;
    }

    .file-size {
        color: #64748b;
        white-space: nowrap;
        font-weight: 600;
    }

    .description-cell {
        max-width: 190px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .date-cell {
        white-space: nowrap;
        color: #64748b;
        font-size: 11px;
    }

    .action-group {
        display: flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        min-height: 31px;
        padding: 7px 10px;
        border: 1px solid transparent;
        border-radius: 7px;
        text-decoration: none;
        font-size: 10px;
        font-weight: 800;
        cursor: pointer;
        transition: .2s;
        white-space: nowrap;
    }

    .btn-detail {
        background: #eff6ff;
        color: #1d4ed8;
        border-color: #dbeafe;
    }

    .btn-edit {
        background: #fffbeb;
        color: #b45309;
        border-color: #fde68a;
    }

    .btn-delete {
        background: #fef2f2;
        color: #dc2626;
        border-color: #fecaca;
    }

    .btn-detail:hover {
        background: #dbeafe;
        color: #1e40af;
    }

    .btn-edit:hover {
        background: #fef3c7;
        color: #92400e;
    }

    .btn-delete:hover {
        background: #fee2e2;
        color: #991b1b;
    }

    .action-group form {
        margin: 0;
    }

    .empty-state {
        padding: 55px 20px !important;
        text-align: center;
    }

    .empty-icon {
        width: 62px;
        height: 62px;
        margin: 0 auto 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 18px;
        background: #eff6ff;
        color: #3b82f6;
        font-size: 26px;
    }

    .empty-state strong {
        display: block;
        color: #334155;
        font-size: 14px;
        margin-bottom: 6px;
    }

    .empty-state span {
        color: #94a3b8;
        font-size: 12px;
    }

    .empty-add {
        display: inline-flex;
        margin-top: 15px;
        color: #2563eb;
        text-decoration: none;
        font-size: 12px;
        font-weight: 800;
    }

    .empty-add:hover {
        color: #1e40af;
        text-decoration: underline;
    }

    .pagination-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        padding: 17px 21px;
        border-top: 1px solid #edf1f6;
    }

    .pagination-info {
        color: #94a3b8;
        font-size: 11px;
    }

    .pagination-wrapper nav {
        margin-left: auto;
    }

    .pagination-wrapper nav p {
        font-size: 11px;
    }

    .pagination-wrapper .pagination {
        margin-bottom: 0;
    }

    @media(max-width: 768px) {
        .bukti-heading {
            align-items: flex-start;
        }

        .bukti-heading h2 {
            font-size: 21px;
        }

        .card-body {
            padding: 18px;
        }

        .card-heading {
            padding: 17px 18px;
        }
    }

    @media(max-width: 576px) {
        .bukti-page {
            padding-top: 5px;
        }

        .bukti-heading {
            flex-direction: column;
            align-items: stretch;
        }

        .bukti-title-wrap {
            align-items: flex-start;
        }

        .bukti-heading-icon {
            width: 39px;
            height: 39px;
            margin-right: 10px;
        }

        .btn-add {
            width: 100%;
        }

        .info-grid {
            grid-template-columns: 1fr;
            gap: 17px;
        }

        .pagination-wrapper {
            align-items: flex-start;
            flex-direction: column;
        }

        .pagination-wrapper nav {
            margin-left: 0;
            width: 100%;
            overflow-x: auto;
        }
    }
</style>

<div class="bukti-page">

    {{-- KEMBALI --}}
    <a href="{{ route('petugas.pengaduan.show', $pengaduan->idpengaduan) }}"
        class="bukti-back">
        <span>←</span>
        Kembali ke Detail Pengaduan
    </a>

    {{-- HEADING --}}
    <div class="bukti-heading">
        <div class="bukti-title-wrap">
            <div class="bukti-heading-icon">▤</div>
            <div>
                <h2>Dokumentasi Penanganan</h2>
                <p>Kelola foto dan dokumen kegiatan penanganan pengaduan.</p>
            </div>
        </div>

        <a href="{{ route('petugas.pengaduan.bukti.create', $pengaduan->idpengaduan) }}"
            class="btn-add">
            <span>＋</span>
            Tambah Dokumentasi
        </a>
    </div>

    {{-- PESAN SUKSES --}}
    @if(session('success'))
    <div class="bukti-alert success">
        <span>✓</span>
        <div>{{ session('success') }}</div>
    </div>
    @endif

    {{-- PESAN ERROR --}}
    @if(session('error'))
    <div class="bukti-alert danger">
        <span>!</span>
        <div>{{ session('error') }}</div>
    </div>
    @endif

    {{-- VALIDASI --}}
    @if($errors->any())
    <div class="bukti-alert danger">
        <span>!</span>
        <div>
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    {{-- INFORMASI PENGADUAN --}}
    <div class="bukti-card">

        <div class="card-heading">
            <div>
                <h3>Informasi Pengaduan</h3>
                <p>Informasi laporan yang sedang kamu tangani.</p>
            </div>

            <div class="card-heading-icon">▣</div>
        </div>

        <div class="card-body">
            <div class="info-grid">

                <div class="info-item">
                    <span>Nomor Tiket</span>
                    <strong class="ticket-number">
                        {{ $pengaduan->nomor_tiket ?? '-' }}
                    </strong>
                </div>

                <div class="info-item">
                    <span>Judul Pengaduan</span>
                    <strong>
                        {{ $pengaduan->judul ?? '-' }}
                    </strong>
                </div>

                <div class="info-item">
                    <span>Nama Pengadu</span>
                    <strong>
                        {{ $pengaduan->pengadu->nama ?? '-' }}
                    </strong>
                </div>

                <div class="info-item">
                    <span>Status Pengaduan</span>
                    <strong>
                        <span class="status-text">
                            {{ ucwords(str_replace('_', ' ', $pengaduan->status ?? '-')) }}
                        </span>
                    </strong>
                </div>

            </div>
        </div>
    </div>

    {{-- DAFTAR DOKUMENTASI --}}
    <div class="bukti-card">

        <div class="card-heading">
            <div>
                <h3>Daftar Dokumentasi Petugas</h3>
                <p>Foto dan dokumen kegiatan penanganan pengaduan.</p>
            </div>

            <span class="table-count">
                {{ $bukti->total() }} File
            </span>
        </div>

        <div class="table-responsive">
            <table class="bukti-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama File</th>
                        <th>Jenis File</th>
                        <th>Ukuran</th>
                        <th>Keterangan</th>
                        <th>Tanggal Unggah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($bukti as $item)

                    @php
                    $ekstensi = strtolower(pathinfo($item->namafile ?? '', PATHINFO_EXTENSION));

                    $kelasFile = match($ekstensi) {
                    'pdf' => 'pdf',
                    'doc', 'docx' => 'doc',
                    'jpg', 'jpeg', 'png' => 'image',
                    default => '',
                    };

                    $ukuran = $item->ukuranfile
                    ? ($item->ukuranfile >= 1048576
                    ? number_format($item->ukuranfile / 1048576, 2) . ' MB'
                    : number_format($item->ukuranfile / 1024, 2) . ' KB')
                    : '-';
                    @endphp

                    <tr>
                        <td class="number-cell">
                            {{ $bukti->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <div class="file-info">
                                <div class="file-icon {{ $kelasFile }}">
                                    {{ $ekstensi ? strtoupper($ekstensi) : 'FILE' }}
                                </div>

                                <div>
                                    <div class="file-name">
                                        {{ $item->namafile ?? 'Tanpa Nama' }}
                                    </div>

                                    <div class="file-subtitle">
                                        Dokumentasi Penanganan
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td>
                            <span class="type-badge">
                                {{ $ekstensi ? strtoupper($ekstensi) : '-' }}
                            </span>
                        </td>

                        <td>
                            <span class="file-size">
                                {{ $ukuran }}
                            </span>
                        </td>

                        <td>
                            <div class="description-cell">
                                {{ $item->keterangan ?: 'Tidak ada keterangan' }}
                            </div>
                        </td>

                        <td>
                            <div class="date-cell">
                                {{ $item->created_at ? $item->created_at->format('d/m/Y') : '-' }}
                                <br>
                                {{ $item->created_at ? $item->created_at->format('H:i') . ' WIB' : '' }}
                            </div>
                        </td>

                        <td>
                            <div class="action-group">

                                <a href="{{ route('petugas.pengaduan.bukti.show', [$pengaduan->idpengaduan, $item->idbukti]) }}"
                                    class="btn-action btn-detail">
                                    Detail
                                </a>

                                <a href="{{ route('petugas.pengaduan.bukti.edit', [$pengaduan->idpengaduan, $item->idbukti]) }}"
                                    class="btn-action btn-edit">
                                    Edit
                                </a>

                                <form action="{{ route('petugas.pengaduan.bukti.destroy', [$pengaduan->idpengaduan, $item->idbukti]) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus dokumentasi ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-action btn-delete">
                                        Hapus
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="7" class="empty-state">

                            <div class="empty-icon">▤</div>

                            <strong>Belum Ada Dokumentasi</strong>

                            <span>
                                Belum ada foto atau dokumen kegiatan penanganan yang diunggah.
                            </span>

                            <br>

                            <a href="{{ route('petugas.pengaduan.bukti.create', $pengaduan->idpengaduan) }}"
                                class="empty-add">
                                ＋ Tambahkan dokumentasi pertama
                            </a>

                        </td>
                    </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        @if($bukti->hasPages())
        <div class="pagination-wrapper">

            <div class="pagination-info">
                Menampilkan
                <strong>{{ $bukti->firstItem() ?? 0 }}</strong>
                sampai
                <strong>{{ $bukti->lastItem() ?? 0 }}</strong>
                dari
                <strong>{{ $bukti->total() }}</strong>
                dokumentasi
            </div>

            <div>
                {{ $bukti->links() }}
            </div>

        </div>
        @endif

    </div>

</div>

@endsection