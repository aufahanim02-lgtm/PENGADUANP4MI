@extends('layouts.appadmin')

@section('page-title', 'Detail Data Wilayah')

@section('content')

<style>
    .wilayah-detail-page {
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

    .detail-item {
        padding: 17px 0;
        border-bottom: 1px solid #e2e8f0;
    }

    .detail-label {
        color: #64748b;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .detail-value {
        color: #172554;
        font-size: 15px;
        font-weight: 600;
        word-break: break-word;
    }

    .detail-icon {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 10px;
        margin-right: 10px;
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

    .detail-top {
        display: flex;
        align-items: center;
        gap: 13px;
        padding-bottom: 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .detail-top-icon {
        width: 52px;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #dbeafe;
        color: #1d4ed8;
        border-radius: 14px;
        font-size: 23px;
    }

    .detail-top h5 {
        color: #172554;
        font-weight: 800;
        margin: 0 0 4px;
    }

    .detail-top p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    @media (max-width: 576px) {
        .detail-card {
            padding: 20px;
        }

        .detail-heading h3 {
            font-size: 22px;
        }
    }
</style>

<div class="wilayah-detail-page">

    <div class="detail-heading">
        <h3>Detail Data Wilayah</h3>
        <p>Informasi wilayah yang tersimpan di dalam sistem.</p>
    </div>

    <div class="detail-card">

        <div class="detail-top">
            <div class="detail-top-icon">
                <i class="bi bi-geo-alt"></i>
            </div>

            <div>
                <h5>Informasi Wilayah</h5>
                <p>Data administrasi wilayah</p>
            </div>
        </div>

        <div class="row">

            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">ID Wilayah</div>
                    <div class="detail-value">
                        <span class="detail-icon">
                            <i class="bi bi-hash"></i>
                        </span>
                        {{ $wilayah->idwilayah }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">Provinsi</div>
                    <div class="detail-value">
                        <span class="detail-icon">
                            <i class="bi bi-map"></i>
                        </span>
                        {{ $wilayah->provinsi }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">Kabupaten/Kota</div>
                    <div class="detail-value">
                        <span class="detail-icon">
                            <i class="bi bi-buildings"></i>
                        </span>
                        {{ $wilayah->kabupaten }}
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="detail-item">
                    <div class="detail-label">Kecamatan</div>
                    <div class="detail-value">
                        <span class="detail-icon">
                            <i class="bi bi-geo"></i>
                        </span>
                        {{ $wilayah->kecamatan }}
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
                        {{ $wilayah->created_at?->format('d-m-Y H:i') ?? '-' }}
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
                        {{ $wilayah->updated_at?->format('d-m-Y H:i') ?? '-' }}
                    </div>
                </div>
            </div>

        </div>

        <hr class="my-4">

        <div class="d-flex justify-content-end gap-2 flex-wrap">

            <a href="{{ route('admin.wilayah.index') }}" class="btn-kembali">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>

            <a href="{{ route('admin.wilayah.edit', $wilayah->idwilayah) }}" class="btn-edit">
                <i class="bi bi-pencil-square me-1"></i>
                Edit Wilayah
            </a>

        </div>

    </div>

</div>

@endsection