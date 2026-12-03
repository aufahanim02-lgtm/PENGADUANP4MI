@extends('layouts.appetugas')

@section('page-title', 'Data Tindak Lanjut')

@section('content')

<style>
    .tindak-page {
        padding: 12px 0 35px;
        color: #334155;
    }

    .tindak-page * {
        box-sizing: border-box;
    }

    /* HEADER */
    .tindak-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 18px;
        margin-bottom: 25px;
    }

    .tindak-title {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .tindak-title-icon {
        width: 53px;
        height: 53px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #fff;
        border-radius: 15px;
        font-size: 22px;
        box-shadow: 0 6px 15px rgba(37, 99, 235, .2);
    }

    .tindak-title h2 {
        margin: 0 0 5px;
        color: #0f172a;
        font-size: 24px;
        font-weight: 800;
        letter-spacing: -.5px;
    }

    .tindak-title p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }

    .header-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
    }

    .btn-kembali,
    .btn-tambah {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 11px 16px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: all .2s ease;
    }

    .btn-kembali {
        background: #fff;
        color: #475569;
        border: 1px solid #dbe3ee;
    }

    .btn-kembali:hover {
        background: #f1f5f9;
        color: #1e293b;
        transform: translateY(-2px);
    }

    .btn-tambah {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #fff;
        border: 1px solid #2563eb;
        box-shadow: 0 4px 10px rgba(37, 99, 235, .17);
    }

    .btn-tambah:hover {
        background: #1e40af;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(37, 99, 235, .25);
    }

    /* ALERT */
    .alert-custom {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 14px 17px;
        border-radius: 11px;
        margin-bottom: 20px;
        font-size: 13px;
        border: none;
    }

    /* INFORMASI PENGADUAN */
    .info-card {
        position: relative;
        background: #fff;
        border: 1px solid #e5eaf1;
        border-radius: 15px;
        padding: 22px;
        margin-bottom: 22px;
        box-shadow: 0 4px 15px rgba(15, 23, 42, .035);
        overflow: hidden;
    }

    .info-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: linear-gradient(180deg, #2563eb, #60a5fa);
    }

    .info-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 21px;
        color: #1e40af;
        font-size: 15px;
        font-weight: 800;
    }

    .info-heading i {
        width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 15px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
    }

    .info-item small {
        display: block;
        margin-bottom: 7px;
        color: #94a3b8;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .7px;
    }

    .info-item strong {
        display: block;
        color: #334155;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .ticket-value {
        color: #2563eb !important;
        letter-spacing: .3px;
    }

    /* STATUS */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 11px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .status-diproses {
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }

    .status-selesai {
        background: #ecfdf5;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }

    .status-default {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
    }

    /* TABLE CARD */
    .table-card {
        background: #fff;
        border: 1px solid #e5eaf1;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(15, 23, 42, .035);
    }

    .table-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding: 20px 22px;
        border-bottom: 1px solid #edf0f5;
    }

    .table-heading-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .table-heading-icon {
        width: 39px;
        height: 39px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 11px;
        font-size: 17px;
    }

    .table-heading h3 {
        margin: 0 0 4px;
        color: #0f172a;
        font-size: 14px;
        font-weight: 800;
    }

    .table-heading p {
        margin: 0;
        color: #94a3b8;
        font-size: 11px;
    }

    .total-data {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        background: #f1f5f9;
        color: #475569;
        border-radius: 9px;
        font-size: 11px;
        font-weight: 750;
    }

    .total-data i {
        color: #2563eb;
    }

    /* TABLE */
    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .tindak-table {
        width: 100%;
        min-width: 900px;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .tindak-table thead th {
        padding: 15px 16px;
        background: #f8fafc;
        color: #64748b;
        border-bottom: 1px solid #e5eaf1;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .6px;
        white-space: nowrap;
    }

    .tindak-table tbody td {
        padding: 16px;
        color: #475569;
        border-bottom: 1px solid #f1f5f9;
        font-size: 12px;
        vertical-align: middle;
    }

    .tindak-table tbody tr {
        transition: background .2s ease;
    }

    .tindak-table tbody tr:hover {
        background: #f8fbff;
    }

    .tindak-table tbody tr:last-child td {
        border-bottom: none;
    }

    .nomor-data {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 29px;
        height: 29px;
        border-radius: 8px;
        background: #eff6ff;
        color: #2563eb;
        font-weight: 800;
        font-size: 11px;
    }

    .tanggal-data {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #475569;
        font-weight: 650;
        white-space: nowrap;
    }

    .tanggal-data i {
        color: #94a3b8;
    }

    .keterangan-data {
        max-width: 270px;
        line-height: 1.7;
        color: #475569;
    }

    .petugas-data {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #334155;
        font-weight: 700;
    }

    .petugas-avatar {
        width: 29px;
        height: 29px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 50%;
        font-size: 11px;
    }

    /* TOMBOL AKSI IKON + TULISAN */
    .aksi-group {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
    }

    .aksi-group form {
        margin: 0;
    }

    .btn-aksi {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 35px;
        padding: 7px 11px;
        border-radius: 8px;
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
        font-family: inherit;
        font-size: 11px;
        font-weight: 750;
        white-space: nowrap;
        transition: all .2s ease;
    }

    .btn-aksi i {
        font-size: 12px;
    }

    /* DETAIL - BIRU */
    .btn-detail {
        background: #eff6ff;
        color: #1d4ed8;
        border-color: #bfdbfe;
    }

    .btn-detail:hover {
        background: #2563eb;
        color: #fff;
        border-color: #2563eb;
        transform: translateY(-2px);
    }

    /* EDIT - ORANYE */
    .btn-edit {
        background: #fffbeb;
        color: #b45309;
        border-color: #fde68a;
    }

    .btn-edit:hover {
        background: #d97706;
        color: #fff;
        border-color: #d97706;
        transform: translateY(-2px);
    }

    /* HAPUS - MERAH */
    .btn-hapus {
        background: #fef2f2;
        color: #dc2626;
        border-color: #fecaca;
    }

    .btn-hapus:hover {
        background: #dc2626;
        color: #fff;
        border-color: #dc2626;
        transform: translateY(-2px);
    }

    /* EMPTY STATE */
    .empty-state {
        padding: 60px 20px !important;
        text-align: center;
    }

    .empty-icon {
        width: 65px;
        height: 65px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        border-radius: 19px;
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        color: #2563eb;
        font-size: 27px;
    }

    .empty-state strong {
        display: block;
        color: #334155;
        font-size: 14px;
        margin-bottom: 7px;
    }

    .empty-state p {
        margin: 0;
        color: #94a3b8;
        font-size: 12px;
    }

    /* PAGINATION */
    .pagination-wrapper {
        padding: 17px 22px;
        border-top: 1px solid #edf0f5;
    }

    .pagination-wrapper nav {
        display: flex;
        justify-content: flex-end;
    }

    .pagination-wrapper p {
        font-size: 12px;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .tindak-title h2 {
            font-size: 21px;
        }

        .info-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .tindak-header {
            align-items: flex-start;
        }

        .header-actions {
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .info-grid {
            grid-template-columns: 1fr;
            gap: 17px;
        }

        .info-card {
            padding: 18px;
        }

        .header-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .btn-kembali,
        .btn-tambah {
            padding: 10px;
            font-size: 11px;
        }

        .table-heading {
            padding: 16px;
        }

        .table-heading h3 {
            font-size: 13px;
        }

        .btn-aksi {
            padding: 7px 9px;
            font-size: 10px;
        }
    }
</style>

<div class="tindak-page">

    {{-- HEADER --}}
    <div class="tindak-header">

        <div class="tindak-title">
            <div class="tindak-title-icon">
                <i class="fas fa-clipboard-check"></i>
            </div>

            <div>
                <h2>Data Tindak Lanjut</h2>
                <p>Kelola catatan dan perkembangan penanganan pengaduan.</p>
            </div>
        </div>

        <div class="header-actions">

            <a href="{{ route('petugas.pengaduan.show', $pengaduan->idpengaduan) }}"
                class="btn-kembali">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>

            @if($pengaduan->status === 'diproses')
            <a href="{{ route('petugas.pengaduan.tindaklanjut.create', $pengaduan->idpengaduan) }}"
                class="btn-tambah">
                <i class="fas fa-plus-circle"></i>
                Tambah Tindak Lanjut
            </a>
            @endif

        </div>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
    <div class="alert alert-success alert-custom">
        <i class="fas fa-check-circle fa-lg"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-custom">
        <i class="fas fa-exclamation-circle fa-lg"></i>
        <span>{{ session('error') }}</span>
    </div>
    @endif

    {{-- INFORMASI PENGADUAN --}}
    <div class="info-card">

        <div class="info-heading">
            <i class="fas fa-file-alt"></i>
            Informasi Pengaduan
        </div>

        <div class="info-grid">

            <div class="info-item">
                <small>Nomor Tiket</small>
                <strong class="ticket-value">
                    <i class="fas fa-ticket-alt me-1"></i>
                    {{ $pengaduan->nomor_tiket ?? '-' }}
                </strong>
            </div>

            <div class="info-item">
                <small>Judul Pengaduan</small>
                <strong>
                    <i class="fas fa-heading me-1 text-primary"></i>
                    {{ $pengaduan->judul }}
                </strong>
            </div>

            <div class="info-item">
                <small>Status Pengaduan</small>
                <strong>
                    @if($pengaduan->status === 'diproses')
                    <span class="status-badge status-diproses">
                        <i class="fas fa-spinner"></i>
                        Diproses
                    </span>
                    @elseif($pengaduan->status === 'selesai')
                    <span class="status-badge status-selesai">
                        <i class="fas fa-check-circle"></i>
                        Selesai
                    </span>
                    @else
                    <span class="status-badge status-default">
                        <i class="fas fa-info-circle"></i>
                        {{ ucfirst(str_replace('_', ' ', $pengaduan->status)) }}
                    </span>
                    @endif
                </strong>
            </div>

        </div>
    </div>

    {{-- TABEL TINDAK LANJUT --}}
    <div class="table-card">

        <div class="table-heading">

            <div class="table-heading-left">
                <div class="table-heading-icon">
                    <i class="fas fa-history"></i>
                </div>

                <div>
                    <h3>Riwayat Tindak Lanjut</h3>
                    <p>Daftar aktivitas penanganan pengaduan</p>
                </div>
            </div>

            <div class="total-data">
                <i class="fas fa-database"></i>
                Total: {{ $tindaklanjut->total() }} data
            </div>

        </div>

        <div class="table-responsive">

            <table class="tindak-table">

                <thead>
                    <tr>
                        <th width="65">No.</th>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th>Petugas</th>
                        <th>Status</th>
                        <th width="230">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($tindaklanjut as $item)

                    <tr>

                        <td>
                            <span class="nomor-data">
                                {{ $tindaklanjut->firstItem() + $loop->index }}
                            </span>
                        </td>

                        <td>
                            <span class="tanggal-data">
                                <i class="far fa-calendar-alt"></i>
                                {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                            </span>
                        </td>

                        <td>
                            <div class="keterangan-data">
                                {{ \Illuminate\Support\Str::limit($item->keterangan, 100) }}
                            </div>
                        </td>

                        <td>
                            <span class="petugas-data">
                                <span class="petugas-avatar">
                                    <i class="fas fa-user"></i>
                                </span>
                                {{ $item->petugas->nama ?? '-' }}
                            </span>
                        </td>

                        <td>
                            @if($item->status === 'diproses')
                            <span class="status-badge status-diproses">
                                <i class="fas fa-spinner"></i>
                                Diproses
                            </span>
                            @elseif($item->status === 'selesai')
                            <span class="status-badge status-selesai">
                                <i class="fas fa-check-circle"></i>
                                Selesai
                            </span>
                            @else
                            <span class="status-badge status-default">
                                {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                            </span>
                            @endif
                        </td>

                        {{-- AKSI --}}
                        <td>
                            <div class="aksi-group">

                                {{-- DETAIL --}}
                                <a href="{{ route('petugas.pengaduan.tindaklanjut.show', [
                                            $pengaduan->idpengaduan,
                                            $item->idtindaklanjut
                                        ]) }}"
                                    class="btn-aksi btn-detail"
                                    title="Melihat detail tindak lanjut">

                                    <i class="fas fa-eye"></i>
                                    <span>Detail</span>
                                </a>

                                @if($pengaduan->status === 'diproses')

                                {{-- EDIT --}}
                                <a href="{{ route('petugas.pengaduan.tindaklanjut.edit', [
                                                $pengaduan->idpengaduan,
                                                $item->idtindaklanjut
                                            ]) }}"
                                    class="btn-aksi btn-edit"
                                    title="Mengubah tindak lanjut">

                                    <i class="fas fa-edit"></i>
                                    <span>Edit</span>
                                </a>

                                {{-- HAPUS --}}
                                <form action="{{ route('petugas.pengaduan.tindaklanjut.destroy', [
                                                $pengaduan->idpengaduan,
                                                $item->idtindaklanjut
                                            ]) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus tindak lanjut ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="btn-aksi btn-hapus"
                                        title="Menghapus tindak lanjut">

                                        <i class="fas fa-trash-alt"></i>
                                        <span>Hapus</span>
                                    </button>

                                </form>

                                @endif

                            </div>
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="6" class="empty-state">

                            <div class="empty-icon">
                                <i class="fas fa-clipboard-list"></i>
                            </div>

                            <strong>Belum Ada Tindak Lanjut</strong>

                            <p>
                                Belum terdapat catatan tindak lanjut
                                untuk pengaduan ini.
                            </p>

                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($tindaklanjut->hasPages())
        <div class="pagination-wrapper">
            {{ $tindaklanjut->links() }}
        </div>
        @endif

    </div>

</div>

@endsection