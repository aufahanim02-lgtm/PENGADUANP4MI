
@extends('layouts.appadmin')

@section('page-title', 'Detail Data Negara')

@section('content')

<style>
    .negara-detail-page {
        padding: 10px 0 30px;
    }

    .detail-heading {
        margin-bottom: 24px;
    }

    .detail-heading h3 {
        color: #172554;
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .detail-heading p {
        color: #64748b;
        margin: 0;
    }

    .detail-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(15, 23, 42, .05);
    }

    .detail-top {
        display: flex;
        align-items: center;
        gap: 15px;
        padding-bottom: 22px;
        border-bottom: 1px solid #e2e8f0;
    }

    .detail-top-icon {
        width: 55px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #dbeafe;
        color: #1d4ed8;
        border-radius: 14px;
        font-size: 25px;
    }

    .detail-top h5 {
        color: #172554;
        font-weight: 800;
        margin: 0 0 5px;
    }

    .detail-top p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    .detail-item {
        padding: 18px 0;
        border-bottom: 1px solid #e2e8f0;
    }

    .detail-label {
        color: #64748b;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .detail-value {
        color: #172554;
        font-size: 15px;
        font-weight: 600;
        word-break: break-word;
    }

    .detail-icon {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 9px;
        margin-right: 9px;
    }

    .status-aktif,
    .status-nonaktif {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 800;
    }

    .status-aktif {
        background: #dcfce7;
        color: #15803d;
    }

    .status-nonaktif {
        background: #fee2e2;
        color: #b91c1c;
    }

    .relation-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 17px;
        height: 100%;
    }

    .relation-card .relation-label {
        color: #64748b;
        font-size: 12px;
        margin-bottom: 7px;
    }

    .relation-card .relation-value {
        color: #172554;
        font-size: 23px;
        font-weight: 800;
    }

    .btn-edit {
        background: #2563eb;
        color: white;
        border-radius: 9px;
        padding: 11px 20px;
        font-weight: 700;
        text-decoration: none;
    }

    .btn-edit:hover {
        background: #1d4ed8;
        color: white;
    }

    .btn-kembali {
        background: #f1f5f9;
        color: #334155;
        border-radius: 9px;
        padding: 11px 20px;
        font-weight: 700;
        text-decoration: none;
    }

    .btn-kembali:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    @media(max-width: 576px) {
        .detail-card {
            padding: 20px;
        }

        .detail-heading h3 {
            font-size: 22px;
        }
    }
</style>

<div class="negara-detail-page">

    <div class="detail-heading">
        <h3>Detail Data Negara</h3>
        <p>Informasi lengkap negara yang tersimpan di dalam sistem.</p>
    </div>

    <div class="detail-card">

        <div class="detail-top">
            <div class="detail-top-icon">
                <i class="bi bi-globe2"></i>
            </div>

            <div>
                <h5>{{ $negara->namnegara }}</h5>
                <p>Informasi negara tujuan penempatan PMI</p>
            </div>
        </div>

        {{-- INFORMASI UTAMA --}}
        <div class="row">

            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">ID Negara</div>
                    <div class="detail-value">
                        <span class="detail-icon">
                            <i class="bi bi-hash"></i>
                        </span>
                        {{ $negara->idnegara }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">Nama Negara</div>
                    <div class="detail-value">
                        <span class="detail-icon">
                            <i class="bi bi-globe"></i>
                        </span>
                        {{ $negara->namnegara }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">Kode ISO 2</div>
                    <div class="detail-value">
                        @if($negara->kodeiso2)
                            <span class="detail-icon">
                                <i class="bi bi-upc-scan"></i>
                            </span>
                            {{ $negara->kodeiso2 }}
                        @else
                            <span class="text-muted">Belum diisi</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">Status Negara</div>
                    <div class="detail-value">
                        @if($negara->aktif)
                            <span class="status-aktif">
                                <i class="bi bi-check-circle me-1"></i>
                                Aktif
                            </span>
                        @else
                            <span class="status-nonaktif">
                                <i class="bi bi-x-circle me-1"></i>
                                Tidak Aktif
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">Tanggal Dibuat</div>
                    <div class="detail-value">
                        <span class="detail-icon">
                            <i class="bi bi-calendar-plus"></i>
                        </span>
                        {{ $negara->created_at?->format('d-m-Y H:i') ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">Terakhir Diperbarui</div>
                    <div class="detail-value">
                        <span class="detail-icon">
                            <i class="bi bi-clock-history"></i>
                        </span>
                        {{ $negara->updated_at?->format('d-m-Y H:i') ?? '-' }}
                    </div>
                </div>
            </div>

        </div>

        {{-- RELASI DATA --}}
        <hr class="my-4">

        <h6 class="fw-bold text-dark mb-3">
            <i class="bi bi-bar-chart-line me-2 text-primary"></i>
            Data Terkait
        </h6>

        <div class="row g-3">

            <div class="col-md-6">
                <div class="relation-card">
                    <div class="relation-label">
                        <i class="bi bi-people me-1"></i>
                        Jumlah PMI
                    </div>

                    <div class="relation-value">
                        {{ $negara->pmi->count() }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="relation-card">
                    <div class="relation-label">
                        <i class="bi bi-building me-1"></i>
                        Jumlah Perusahaan
                    </div>

                    <div class="relation-value">
                        {{ $negara->perusahaan->count() }}
                    </div>
                </div>
            </div>

        </div>

        <hr class="my-4">

        <div class="d-flex justify-content-end gap-2 flex-wrap">

            <a href="{{ route('admin.negara.index') }}" class="btn-kembali">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>

            <a href="{{ route('admin.negara.edit', $negara->idnegara) }}" class="btn-edit">
                <i class="bi bi-pencil-square me-1"></i>
                Edit Negara
            </a>

        </div>

    </div>

</div>

@endsection
