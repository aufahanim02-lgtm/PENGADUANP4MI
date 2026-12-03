@extends('layouts.appadmin')

@section('title', 'Detail Log Aktivitas - Pengaduan P4MI')
@section('page-title', 'Detail Log Aktivitas')

@section('content')

<style>
    .log-detail-page {
        color: #334155;
        padding-bottom: 30px;
    }

    .log-detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .log-detail-header h3 {
        color: #0f172a;
        font-size: 22px;
        font-weight: 750;
        margin-bottom: 5px;
    }

    .log-detail-header p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    .log-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 14px;
        background: #fff;
        color: #475569;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
    }

    .log-back:hover {
        background: #f8fafc;
        color: #1e293b;
    }

    .log-detail-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .log-detail-card-header {
        padding: 17px 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .log-detail-card-header h5 {
        color: #0f172a;
        font-size: 15px;
        font-weight: 750;
        margin: 0;
    }

    .log-detail-body {
        padding: 22px;
    }

    .log-summary {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 18px;
        border-radius: 11px;
        background: #eff6ff;
        margin-bottom: 22px;
    }

    .log-summary-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: #dbeafe;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .log-summary h4 {
        color: #1e40af;
        font-size: 16px;
        font-weight: 750;
        margin: 0 0 4px;
    }

    .log-summary p {
        color: #64748b;
        font-size: 12px;
        margin: 0;
    }

    .log-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .log-detail-item {
        min-width: 0;
        padding-bottom: 14px;
        border-bottom: 1px solid #f1f5f9;
    }

    .log-detail-item.full {
        grid-column: 1 / -1;
    }

    .log-detail-item label {
        display: block;
        color: #94a3b8;
        font-size: 11px;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: .4px;
        margin-bottom: 7px;
    }

    .log-detail-item strong {
        display: block;
        color: #334155;
        font-size: 13px;
        font-weight: 650;
        overflow-wrap: anywhere;
        line-height: 1.6;
    }

    .log-description-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 15px;
        color: #475569;
        font-size: 13px;
        line-height: 1.7;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .log-user-box {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 16px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
    }

    .log-user-avatar {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        background: #dbeafe;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        font-weight: 750;
        flex-shrink: 0;
    }

    .log-user-box strong {
        display: block;
        color: #1e293b;
        font-size: 13px;
    }

    .log-user-box small {
        display: block;
        color: #64748b;
        font-size: 11px;
        margin-top: 4px;
    }

    .log-technical {
        background: #f8fafc;
        border-radius: 9px;
        padding: 15px;
        border: 1px solid #e2e8f0;
    }

    .log-technical label {
        display: block;
        color: #94a3b8;
        font-size: 10px;
        font-weight: 750;
        text-transform: uppercase;
        margin-bottom: 6px;
    }

    .log-technical code {
        display: block;
        color: #475569;
        font-size: 11px;
        overflow-wrap: anywhere;
        white-space: pre-wrap;
    }

    @media (max-width: 768px) {
        .log-detail-grid {
            grid-template-columns: 1fr;
        }

        .log-detail-item.full {
            grid-column: auto;
        }

        .log-detail-body {
            padding: 16px;
        }

        .log-detail-header h3 {
            font-size: 19px;
        }
    }
</style>

<div class="log-detail-page">

    {{-- HEADER --}}
    <div class="log-detail-header">

        <div>
            <h3>Detail Log Aktivitas</h3>
            <p>
                Informasi lengkap aktivitas yang tercatat di dalam sistem.
            </p>
        </div>

        <a
            href="{{ route('admin.logaktivitas.index') }}"
            class="log-back">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

    </div>

    {{-- RINGKASAN --}}
    <div class="log-detail-card">

        <div class="log-detail-body">

            <div class="log-summary">

                <div class="log-summary-icon">
                    <i class="bi bi-journal-check"></i>
                </div>

                <div>
                    <h4>
                        {{ ucfirst(str_replace('_', ' ', $logaktivitas->aktivitas ?? 'Aktivitas')) }}
                    </h4>

                    <p>
                        Log aktivitas
                        #{{ $logaktivitas->idlogaktivitas }}
                        tercatat pada
                        {{ $logaktivitas->created_at?->format('d F Y, H:i:s') ?? '-' }}
                    </p>
                </div>

            </div>

            <div class="log-detail-grid">

                <div class="log-detail-item">
                    <label>ID Log Aktivitas</label>
                    <strong>
                        #{{ $logaktivitas->idlogaktivitas }}
                    </strong>
                </div>

                <div class="log-detail-item">
                    <label>Waktu Aktivitas</label>
                    <strong>
                        {{ $logaktivitas->created_at?->format('d F Y, H:i:s') ?? '-' }}
                    </strong>
                </div>

                <div class="log-detail-item">
                    <label>Jenis Aktivitas</label>
                    <strong>
                        {{ ucfirst(str_replace('_', ' ', $logaktivitas->aktivitas ?? '-')) }}
                    </strong>
                </div>

                <div class="log-detail-item">
                    <label>Modul</label>
                    <strong>
                        {{ ucfirst(str_replace('_', ' ', $logaktivitas->modul ?? '-')) }}
                    </strong>
                </div>

            </div>

        </div>

    </div>

    {{-- INFORMASI PENGGUNA --}}
    <div class="log-detail-card">

        <div class="log-detail-card-header">
            <h5>
                <i class="bi bi-person-circle me-2"></i>
                Informasi Pengguna
            </h5>
        </div>

        <div class="log-detail-body">

            <div class="log-user-box">

                <div class="log-user-avatar">
                    {{ strtoupper(substr($logaktivitas->user->nama ?? 'S', 0, 1)) }}
                </div>

                <div>
                    <strong>
                        {{ $logaktivitas->user->nama ?? 'Sistem / Pengguna tidak diketahui' }}
                    </strong>

                    <small>
                        {{ $logaktivitas->user->username ?? 'Akun tidak tersedia' }}
                    </small>
                </div>

            </div>

        </div>

    </div>

    {{-- DESKRIPSI AKTIVITAS --}}
    <div class="log-detail-card">

        <div class="log-detail-card-header">
            <h5>
                <i class="bi bi-card-text me-2"></i>
                Deskripsi Aktivitas
            </h5>
        </div>

        <div class="log-detail-body">

            <div class="log-description-box">
                {{ $logaktivitas->deskripsi ?: 'Tidak ada deskripsi aktivitas.' }}
            </div>

        </div>

    </div>

    {{-- INFORMASI TEKNIS --}}
    <div class="log-detail-card">

        <div class="log-detail-card-header">
            <h5>
                <i class="bi bi-pc-display me-2"></i>
                Informasi Teknis
            </h5>
        </div>

        <div class="log-detail-body">

            <div class="log-detail-grid">

                <div class="log-detail-item">
                    <label>Alamat IP</label>
                    <strong>
                        {{ $logaktivitas->ip ?? '-' }}
                    </strong>
                </div>

                <div class="log-detail-item">
                    <label>Waktu Pencatatan</label>
                    <strong>
                        {{ $logaktivitas->created_at?->format('d/m/Y H:i:s') ?? '-' }}
                    </strong>
                </div>

                <div class="log-detail-item full">
                    <label>User Agent / Browser</label>

                    <div class="log-technical">
                        <code>{{ $logaktivitas->user_agent ?? 'Informasi perangkat tidak tersedia.' }}</code>
                    </div>
                </div>

            </div>

        </div>

    </div>

</div>

@endsection