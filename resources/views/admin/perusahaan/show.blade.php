@extends('layouts.appadmin')

@section('page-title', 'Detail Perusahaan')

@section('content')
<style>
    .detail-page {
        max-width: 950px;
        margin: 10px auto 35px;
        color: #334155;
    }

    .detail-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 22px;
    }

    .detail-heading h2 {
        font-size: 23px;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 5px;
    }

    .detail-heading p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    .detail-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
    }

    .detail-card-header {
        padding: 18px 22px;
        border-bottom: 1px solid #e2e8f0;
        font-weight: 700;
        color: #0f172a;
    }

    .detail-body {
        padding: 23px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .detail-item {
        padding-bottom: 13px;
        border-bottom: 1px solid #f1f5f9;
    }

    .detail-item small {
        display: block;
        color: #64748b;
        font-size: 11px;
        margin-bottom: 6px;
    }

    .detail-item strong {
        display: block;
        color: #0f172a;
        font-size: 14px;
        font-weight: 650;
        overflow-wrap: anywhere;
    }

    .detail-item.full {
        grid-column: 1/-1;
    }

    .status {
        display: inline-block;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .active {
        background: #dcfce7;
        color: #15803d;
    }

    .inactive {
        background: #fee2e2;
        color: #b91c1c;
    }

    .detail-footer {
        padding: 17px 22px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-detail {
        border-radius: 8px;
        padding: 9px 15px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-back {
        background: #f1f5f9;
        color: #475569;
    }

    .btn-edit {
        background: #2563eb;
        color: #fff;
    }

    .btn-edit:hover {
        background: #1d4ed8;
        color: #fff;
    }

    @media(max-width:600px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }

        .detail-item.full {
            grid-column: auto;
        }
    }
</style>

<div class="detail-page">
    <div class="detail-heading">
        <div>
            <h2>Detail Perusahaan</h2>
            <p>Informasi lengkap perusahaan yang terdaftar dalam sistem.</p>
        </div>
        <span class="text-muted small">ID: #{{ $perusahaan->idperusahaan }}</span>
    </div>

    <div class="detail-card">
        <div class="detail-card-header"><i class="bi bi-building me-2"></i>Informasi Perusahaan</div>

        <div class="detail-body">
            <div class="detail-grid">
                <div class="detail-item">
                    <small>ID Perusahaan</small>
                    <strong>{{ $perusahaan->idperusahaan }}</strong>
                </div>

                <div class="detail-item">
                    <small>Nama Negara</small>
                    <strong>{{ $perusahaan->negara->namnegara ?? '-' }}</strong>
                </div>

                <div class="detail-item full">
                    <small>Nama Perusahaan</small>
                    <strong>{{ $perusahaan->namaperusahaan }}</strong>
                </div>

                <div class="detail-item full">
                    <small>Alamat Perusahaan</small>
                    <strong style="font-weight:500;white-space:pre-line">{{ $perusahaan->alamat ?: 'Belum ada alamat' }}</strong>
                </div>

                <div class="detail-item">
                    <small>Nomor HP</small>
                    <strong>{{ $perusahaan->nohp ?: '-' }}</strong>
                </div>

                <div class="detail-item">
                    <small>Email</small>
                    <strong>{{ $perusahaan->email ?: '-' }}</strong>
                </div>

                <div class="detail-item">
                    <small>Status</small>
                    <strong>
                        @if($perusahaan->aktif)
                        <span class="status active">Aktif</span>
                        @else
                        <span class="status inactive">Nonaktif</span>
                        @endif
                    </strong>
                </div>

                <div class="detail-item">
                    <small>Jumlah PMI Terdaftar</small>
                    <strong>{{ $perusahaan->pmi->count() }} orang</strong>
                </div>

                <div class="detail-item">
                    <small>Tanggal Dibuat</small>
                    <strong>{{ $perusahaan->created_at ? $perusahaan->created_at->format('d-m-Y H:i') : '-' }}</strong>
                </div>

                <div class="detail-item">
                    <small>Terakhir Diperbarui</small>
                    <strong>{{ $perusahaan->updated_at ? $perusahaan->updated_at->format('d-m-Y H:i') : '-' }}</strong>
                </div>
            </div>
        </div>

        <div class="detail-footer">
            <a href="{{ route('admin.perusahaan.index') }}" class="btn-detail btn-back">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
            <a href="{{ route('admin.perusahaan.edit', $perusahaan->idperusahaan) }}" class="btn-detail btn-edit">
                <i class="bi bi-pencil-square me-1"></i> Edit Perusahaan
            </a>
        </div>
    </div>
</div>
@endsection