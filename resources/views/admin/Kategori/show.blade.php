@extends('layouts.appadmin')

@section('page-title', 'Detail Kategori')

@section('content')

<style>
    .kategori-page {
        padding: 10px 0 35px;
        color: #334155;
    }

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 24px;
    }

    .page-heading h3 {
        color: #172554;
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .page-heading p {
        color: #64748b;
        font-size: 14px;
        margin: 0;
    }

    .detail-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 3px 14px rgba(15, 23, 42, .04);
    }

    .detail-card-header {
        padding: 20px 25px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }

    .detail-card-header h5 {
        color: #172554;
        font-size: 16px;
        font-weight: 800;
        margin: 0;
    }

    .detail-card-body {
        padding: 28px;
    }

    .category-profile {
        text-align: center;
        padding: 10px 0 25px;
    }

    .category-icon {
        width: 76px;
        height: 76px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #dbeafe;
        color: #2563eb;
        border-radius: 19px;
        font-size: 32px;
        margin: 0 auto 16px;
    }

    .category-name {
        color: #172554;
        font-size: 23px;
        font-weight: 800;
        margin-bottom: 7px;
        overflow-wrap: anywhere;
    }

    .category-subtitle {
        color: #64748b;
        font-size: 13px;
    }

    .detail-divider {
        border: 0;
        border-top: 1px solid #e2e8f0;
        margin: 8px 0 27px;
    }

    .detail-item {
        margin-bottom: 24px;
    }

    .detail-label {
        display: block;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .5px;
        margin-bottom: 9px;
    }

    .detail-value {
        color: #1e293b;
        font-size: 14px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .description-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 17px;
        color: #334155;
        font-size: 14px;
        line-height: 1.7;
        min-height: 85px;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .badge-aktif,
    .badge-nonaktif {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .badge-aktif {
        color: #15803d;
        background: #dcfce7;
    }

    .badge-nonaktif {
        color: #b91c1c;
        background: #fee2e2;
    }

    .detail-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 25px;
        padding-top: 22px;
        border-top: 1px solid #e2e8f0;
    }

    .btn-detail {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 18px;
        border: none;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s;
    }

    .btn-back {
        color: #475569;
        background: #f1f5f9;
    }

    .btn-back:hover {
        color: #1e293b;
        background: #e2e8f0;
    }

    .btn-edit {
        color: #fff;
        background: #2563eb;
    }

    .btn-edit:hover {
        color: #fff;
        background: #1d4ed8;
    }

    @media(max-width: 576px) {
        .detail-card-body {
            padding: 18px;
        }

        .page-heading h3 {
            font-size: 21px;
        }

        .page-heading .btn-detail {
            width: 100%;
        }

        .detail-actions {
            flex-direction: column;
        }

        .detail-actions .btn-detail {
            width: 100%;
        }
    }
</style>

<div class="kategori-page">

    {{-- HEADER --}}
    <div class="page-heading">
        <div>
            <h3>Detail Kategori</h3>
            <p>Informasi lengkap kategori pengaduan P4MI.</p>
        </div>

        <a href="{{ route('admin.kategori.index') }}"
            class="btn-detail btn-back">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- DETAIL CARD --}}
    <div class="detail-card">

        <div class="detail-card-header">
            <h5>
                <i class="bi bi-tags me-2"></i>
                Informasi Kategori
            </h5>
        </div>

        <div class="detail-card-body">

            {{-- PROFIL KATEGORI --}}
            <div class="category-profile">

                <div class="category-icon">
                    <i class="bi bi-tag"></i>
                </div>

                <div class="category-name">
                    {{ $kategori->namakategori }}
                </div>

                <div class="category-subtitle">
                    Kategori Pengaduan P4MI
                </div>

            </div>

            <hr class="detail-divider">

            {{-- INFORMASI KATEGORI --}}
            <div class="row">

                <div class="col-md-6">
                    <div class="detail-item">
                        <span class="detail-label">ID Kategori</span>
                        <div class="detail-value">
                            #{{ $kategori->idkategori }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-item">
                        <span class="detail-label">Nama Kategori</span>
                        <div class="detail-value">
                            {{ $kategori->namakategori }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-item">
                        <span class="detail-label">Status Kategori</span>

                        <div class="detail-value">
                            @if ($kategori->aktif)
                            <span class="badge-aktif">
                                <i class="bi bi-check-circle"></i>
                                Aktif
                            </span>
                            @else
                            <span class="badge-nonaktif">
                                <i class="bi bi-x-circle"></i>
                                Nonaktif
                            </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-item">
                        <span class="detail-label">Jumlah Pengaduan</span>
                        <div class="detail-value">
                            {{ number_format($kategori->pengaduan_count ?? $kategori->pengaduan->count(), 0, ',', '.') }}
                            Pengaduan
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-item">
                        <span class="detail-label">Tanggal Dibuat</span>
                        <div class="detail-value">
                            {{ $kategori->created_at?->format('d-m-Y H:i') ?? '-' }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-item">
                        <span class="detail-label">Terakhir Diperbarui</span>
                        <div class="detail-value">
                            {{ $kategori->updated_at?->format('d-m-Y H:i') ?? '-' }}
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="detail-item">
                        <span class="detail-label">Keterangan Kategori</span>

                        <div class="description-box">
                            {{ $kategori->keterangan ?: 'Belum ada keterangan untuk kategori ini.' }}
                        </div>
                    </div>
                </div>

            </div>

            {{-- TOMBOL AKSI --}}
            <div class="detail-actions">

                <a href="{{ route('admin.kategori.index') }}"
                    class="btn-detail btn-back">
                    <i class="bi bi-arrow-left"></i>
                    Kembali ke Data Kategori
                </a>

                <a href="{{ route('admin.kategori.edit', $kategori->idkategori) }}"
                    class="btn-detail btn-edit">
                    <i class="bi bi-pencil-square"></i>
                    Edit Kategori
                </a>

            </div>

        </div>
    </div>

</div>

@endsection