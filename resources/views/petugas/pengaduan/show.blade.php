@extends('layouts.appetugas')

@section('page-title', 'Detail Pengaduan')

@section('content')

<style>
    .detail-page {
        padding: 10px 0 30px;
    }

    .detail-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    .detail-heading h3 {
        color: #172b4d;
        font-size: 24px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .detail-heading p {
        color: #718096;
        font-size: 13px;
        margin: 0;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 15px;
        background: #fff;
        border: 1px solid #dce3ed;
        color: #475569;
        border-radius: 8px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
    }

    .btn-back:hover {
        background: #f1f5f9;
        color: #1e293b;
    }

    .detail-card {
        background: #fff;
        border: 1px solid #e8edf4;
        border-radius: 13px;
        box-shadow: 0 3px 12px rgba(20, 40, 80, .035);
        margin-bottom: 20px;
        overflow: hidden;
    }

    .card-heading {
        padding: 17px 20px;
        border-bottom: 1px solid #edf0f5;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .heading-icon {
        width: 35px;
        height: 35px;
        border-radius: 9px;
        background: #eaf2ff;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .heading-icon svg {
        width: 18px;
        height: 18px;
    }

    .card-heading h5 {
        color: #172b4d;
        font-size: 14px;
        font-weight: 750;
        margin: 0;
    }

    .card-body-custom {
        padding: 20px;
    }

    .ticket-panel {
        background: linear-gradient(120deg, #eff6ff, #f8fbff);
        border: 1px solid #dbeafe;
        border-radius: 12px;
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 20px;
    }

    .ticket-label {
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
        margin-bottom: 6px;
    }

    .ticket-number {
        color: #1d4ed8;
        font-size: 19px;
        font-weight: 850;
        letter-spacing: .3px;
    }

    .ticket-date {
        color: #64748b;
        font-size: 12px;
        margin-top: 5px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 8px 13px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 750;
    }

    .status-menunggu {
        color: #a87500;
        background: #fff6df;
    }

    .status-diproses {
        color: #1768b0;
        background: #e8f3ff;
    }

    .status-selesai {
        color: #12804e;
        background: #e6f8ef;
    }

    .status-ditolak {
        color: #c53030;
        background: #ffeded;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px 25px;
    }

    .info-item {
        min-width: 0;
    }

    .info-label {
        color: #94a3b8;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .35px;
        margin-bottom: 6px;
    }

    .info-value {
        color: #334155;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .info-full {
        grid-column: 1 / -1;
    }

    .description-box {
        background: #f8fafc;
        border: 1px solid #edf0f5;
        border-radius: 9px;
        padding: 15px;
        color: #475569;
        font-size: 13px;
        line-height: 1.8;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .rejection-box {
        background: #fff5f5;
        border: 1px solid #fecaca;
        border-radius: 9px;
        padding: 15px;
        color: #b91c1c;
        font-size: 13px;
        line-height: 1.7;
    }

    .action-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 14px;
        border: none;
        border-radius: 8px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        transition: .2s;
        cursor: pointer;
    }

    .btn-action svg {
        width: 16px;
        height: 16px;
    }

    .btn-blue {
        background: #2563eb;
        color: #fff;
    }

    .btn-blue:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .btn-green {
        background: #e6f8ef;
        color: #12804e;
    }

    .btn-green:hover {
        background: #12804e;
        color: #fff;
    }

    .btn-orange {
        background: #fff6df;
        color: #a87500;
    }

    .btn-orange:hover {
        background: #e6a700;
        color: #fff;
    }

    .btn-red {
        background: #ffeded;
        color: #c53030;
    }

    .btn-red:hover {
        background: #dc3545;
        color: #fff;
    }

    .btn-light-action {
        background: #f1f5f9;
        color: #475569;
    }

    .btn-light-action:hover {
        background: #e2e8f0;
        color: #1e293b;
    }

    .evidence-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .evidence-item {
        border: 1px solid #e8edf4;
        border-radius: 10px;
        padding: 13px;
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .evidence-icon {
        width: 40px;
        height: 40px;
        min-width: 40px;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .evidence-icon svg {
        width: 20px;
        height: 20px;
    }

    .evidence-name {
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .evidence-meta {
        color: #94a3b8;
        font-size: 10px;
        margin-top: 4px;
    }

    .evidence-link {
        color: #2563eb;
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .evidence-link:hover {
        text-decoration: underline;
    }

    .timeline {
        position: relative;
        padding-left: 23px;
    }

    .timeline-item {
        position: relative;
        padding: 0 0 22px 17px;
        border-left: 2px solid #e2e8f0;
    }

    .timeline-item:last-child {
        border-left-color: transparent;
        padding-bottom: 0;
    }

    .timeline-dot {
        position: absolute;
        left: -7px;
        top: 2px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #2563eb;
        border: 2px solid #fff;
        box-shadow: 0 0 0 2px #bfdbfe;
    }

    .timeline-title {
        color: #334155;
        font-size: 12px;
        font-weight: 750;
        margin-bottom: 4px;
    }

    .timeline-description {
        color: #64748b;
        font-size: 12px;
        line-height: 1.6;
    }

    .timeline-date {
        color: #94a3b8;
        font-size: 10px;
        margin-top: 5px;
    }

    .empty-message {
        color: #94a3b8;
        font-size: 12px;
        text-align: center;
        padding: 25px 10px;
    }

    .verification-form {
        display: none;
        border-top: 1px solid #edf0f5;
        margin-top: 18px;
        padding-top: 18px;
    }

    .verification-form.active {
        display: block;
    }

    .verification-form label {
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        margin-bottom: 7px;
    }

    .verification-form .form-control {
        border-radius: 8px;
        font-size: 13px;
    }

    .verification-form .form-control:focus {
        border-color: #4c8bf5;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
    }

    @media(max-width: 768px) {

        .info-grid,
        .evidence-list {
            grid-template-columns: 1fr;
        }

        .detail-heading h3 {
            font-size: 21px;
        }

        .card-body-custom {
            padding: 16px;
        }

        .ticket-number {
            font-size: 16px;
        }
    }
</style>

@php
$formatStatus = [
'menunggu_verifikasi' => 'Menunggu Verifikasi',
'diproses' => 'Sedang Diproses',
'selesai' => 'Selesai',
'ditolak' => 'Ditolak',
];

$statusClass = [
'menunggu_verifikasi' => 'status-menunggu',
'diproses' => 'status-diproses',
'selesai' => 'status-selesai',
'ditolak' => 'status-ditolak',
];

$statusText = $formatStatus[$pengaduan->status] ?? ucfirst($pengaduan->status);
$statusStyle = $statusClass[$pengaduan->status] ?? 'status-menunggu';
@endphp

<div class="detail-page">

    <div class="detail-heading">
        <div>
            <h3>Detail Pengaduan</h3>
            <p>Informasi lengkap pengaduan dan proses penanganannya.</p>
        </div>

        <a href="{{ route('petugas.pengaduan.index') }}" class="btn-back">
            <svg width="16" height="16" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="m15 18-6-6 6-6" />
                <path d="M9 12h12" />
            </svg>
            Kembali
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show small">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show small">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger small">
        <strong>Terjadi kesalahan:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- NOMOR TIKET DAN STATUS --}}
    <div class="ticket-panel">
        <div>
            <div class="ticket-label">Nomor Tiket Pengaduan</div>
            <div class="ticket-number">{{ $pengaduan->nomor_tiket ?? '-' }}</div>
            <div class="ticket-date">
                Dikirim pada:
                {{ $pengaduan->created_at?->format('d F Y, H:i') ?? '-' }}
            </div>
        </div>

        <div>
            <div class="ticket-label">Status Pengaduan</div>
            <span class="status-badge {{ $statusStyle }}">{{ $statusText }}</span>
        </div>
    </div>

    {{-- AKSI PETUGAS --}}
    <div class="detail-card">
        <div class="card-heading">
            <div class="heading-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 8v4l3 2" />
                    <circle cx="12" cy="12" r="9" />
                </svg>
            </div>
            <h5>Aksi Penanganan</h5>
        </div>

        <div class="card-body-custom">
            <div class="action-grid">

                {{-- VERIFIKASI --}}
                @if($pengaduan->status === 'menunggu_verifikasi')
                <button type="button" class="btn-action btn-blue"
                    onclick="tampilkanFormVerifikasi('diproses')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m5 12 4 4L19 6" />
                    </svg>
                    Terima Pengaduan
                </button>

                <button type="button" class="btn-action btn-red"
                    onclick="tampilkanFormVerifikasi('ditolak')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9" />
                        <path d="m9 9 6 6m0-6-6 6" />
                    </svg>
                    Tolak Pengaduan
                </button>
                @endif

                {{-- KELOLA BUKTI --}}
                <a href="{{ route('petugas.pengaduan.bukti.index', $pengaduan->idpengaduan) }}"
                    class="btn-action btn-orange">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                        <path d="m7 10 5-5 5 5" />
                        <path d="M12 5v12" />
                    </svg>
                    Kelola Bukti
                </a>

                {{-- TAMBAH TINDAK LANJUT --}}
                @if($pengaduan->status === 'diproses')
                <a href="{{ route('petugas.pengaduan.tindaklanjut.create', $pengaduan->idpengaduan) }}"
                    class="btn-action btn-green">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 11l3 3L22 4" />
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                    </svg>
                    Tambah Tindak Lanjut
                </a>
                @endif

                {{-- STATUS SELESAI --}}
                @if($pengaduan->status === 'selesai')
                <span class="btn-action btn-green" style="cursor:default;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m5 12 4 4L19 6" />
                    </svg>
                    Pengaduan Telah Selesai
                </span>
                @endif

                {{-- STATUS DITOLAK --}}
                @if($pengaduan->status === 'ditolak')
                <span class="btn-action btn-red" style="cursor:default;">
                    Pengaduan Ditolak
                </span>
                @endif

            </div>

            {{-- FORM VERIFIKASI --}}
            @if($pengaduan->status === 'menunggu_verifikasi')
            <div class="verification-form" id="formVerifikasi">
                <form action="{{ route('petugas.pengaduan.verifikasi', $pengaduan->idpengaduan) }}"
                    method="POST" id="formVerifikasiPengaduan">
                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="status" id="statusVerifikasi">

                    <div class="mb-3" id="catatanPenolakan" style="display:none;">
                        <label for="catatanpenolakan">Alasan Penolakan</label>
                        <textarea name="catatanpenolakan" id="catatanpenolakan"
                            class="form-control" rows="4" maxlength="2000"
                            placeholder="Jelaskan alasan pengaduan ditolak...">{{ old('catatanpenolakan') }}</textarea>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn-action btn-blue"
                            id="tombolKirimVerifikasi">
                            Simpan Verifikasi
                        </button>

                        <button type="button" class="btn-action btn-light-action"
                            onclick="tutupFormVerifikasi()">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
            @endif
        </div>
    </div>

    {{-- DATA PENGADU --}}
    <div class="detail-card">
        <div class="card-heading">
            <div class="heading-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="4" />
                    <path d="M5 21v-2a7 7 0 0 1 14 0v2" />
                </svg>
            </div>
            <h5>Informasi Pengadu</h5>
        </div>

        <div class="card-body-custom">
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Nama Lengkap</div>
                    <div class="info-value">{{ $pengaduan->pengadu->nama ?? '-' }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">NIK</div>
                    <div class="info-value">{{ $pengaduan->pengadu->nik ?? '-' }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Nomor HP</div>
                    <div class="info-value">{{ $pengaduan->pengadu->nohp ?? '-' }}</div>
                </div>

                <div class="info-item info-full">
                    <div class="info-label">Alamat</div>
                    <div class="info-value">{{ $pengaduan->pengadu->alamat ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- DATA PMI --}}
    <div class="detail-card">
        <div class="card-heading">
            <div class="heading-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 21h18" />
                    <path d="M5 21V7l8-4v18" />
                    <path d="M19 21V11l-6-4" />
                    <path d="M9 9v.01M9 12v.01M9 15v.01M9 18v.01" />
                </svg>
            </div>
            <h5>Informasi Pekerja Migran Indonesia (PMI)</h5>
        </div>

        <div class="card-body-custom">
            @if($pengaduan->pmi)
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Nama PMI</div>
                    <div class="info-value">{{ $pengaduan->pmi->nama }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">NIK</div>
                    <div class="info-value">{{ $pengaduan->pmi->nik ?? '-' }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Jenis Kelamin</div>
                    <div class="info-value">{{ $pengaduan->pmi->jeniskelamin ?? '-' }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Tanggal Lahir</div>
                    <div class="info-value">
                        {{ $pengaduan->pmi->tanggallahir
                                ? \Carbon\Carbon::parse($pengaduan->pmi->tanggallahir)->format('d-m-Y')
                                : '-' }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Nomor HP PMI</div>
                    <div class="info-value">{{ $pengaduan->pmi->nohp ?? '-' }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Status PMI</div>
                    <div class="info-value">{{ $pengaduan->pmi->statuspmi ?? '-' }}</div>
                </div>

                <div class="info-item info-full">
                    <div class="info-label">Alamat PMI</div>
                    <div class="info-value">{{ $pengaduan->pmi->alamat ?? '-' }}</div>
                </div>

                <div class="info-item info-full">
                    <div class="info-label">Alamat Kerja</div>
                    <div class="info-value">{{ $pengaduan->pmi->alamatkerja ?? '-' }}</div>
                </div>
            </div>
            @else
            <div class="empty-message">
                Pengadu tidak menghubungkan data PMI pada pengaduan ini.
            </div>
            @endif
        </div>
    </div>

    {{-- DETAIL PENGADUAN --}}
    <div class="detail-card">
        <div class="card-heading">
            <div class="heading-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <path d="M14 2v6h6M8 13h8M8 17h8" />
                </svg>
            </div>
            <h5>Informasi Pengaduan</h5>
        </div>

        <div class="card-body-custom">
            <div class="info-grid">
                <div class="info-item info-full">
                    <div class="info-label">Judul Pengaduan</div>
                    <div class="info-value">{{ $pengaduan->judul }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Kategori</div>
                    <div class="info-value">{{ $pengaduan->kategori->namakategori ?? '-' }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Tanggal Pengaduan</div>
                    <div class="info-value">
                        {{ $pengaduan->tanggal
                            ? \Carbon\Carbon::parse($pengaduan->tanggal)->format('d-m-Y')
                            : '-' }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Tanggal Kejadian</div>
                    <div class="info-value">
                        {{ $pengaduan->tanggalkejadian
                            ? \Carbon\Carbon::parse($pengaduan->tanggalkejadian)->format('d-m-Y')
                            : '-' }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Wilayah</div>
                    <div class="info-value">
                        @if($pengaduan->wilayah)
                        {{ $pengaduan->wilayah->kecamatan ?? '' }}
                        {{ $pengaduan->wilayah->kabupaten ?? '' }}
                        {{ $pengaduan->wilayah->provinsi ?? '' }}
                        @else
                        -
                        @endif
                    </div>
                </div>

                <div class="info-item info-full">
                    <div class="info-label">Lokasi Kejadian</div>
                    <div class="info-value">{{ $pengaduan->lokasikejadian ?? '-' }}</div>
                </div>

                <div class="info-item info-full">
                    <div class="info-label">Isi / Kronologi Pengaduan</div>
                    <div class="description-box">{{ $pengaduan->isi }}</div>
                </div>

                @if($pengaduan->catatanpenolakan)
                <div class="info-item info-full">
                    <div class="info-label">Catatan Penolakan</div>
                    <div class="rejection-box">{{ $pengaduan->catatanpenolakan }}</div>
                </div>
                @endif

                <div class="info-item info-full">
                    <div class="info-label">Petugas Penanggung Jawab</div>
                    <div class="info-value">
                        {{ $pengaduan->petugas->nama ?? 'Belum ditentukan' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- BUKTI PENGADUAN --}}
    <div class="detail-card">
        <div class="card-heading">
            <div class="heading-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="18" height="18" rx="2" />
                    <circle cx="8.5" cy="8.5" r="1.5" />
                    <path d="m21 15-5-5L5 21" />
                </svg>
            </div>
            <h5>Bukti Pendukung Pengaduan</h5>
        </div>

        <div class="card-body-custom">
            @if($pengaduan->bukti->count())
            <div class="evidence-list">
                @foreach($pengaduan->bukti as $bukti)
                <div class="evidence-item">
                    <div class="evidence-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <path d="M14 2v6h6" />
                        </svg>
                    </div>

                    <div class="flex-grow-1" style="min-width:0;">
                        <div class="evidence-name">{{ $bukti->namafile }}</div>

                        <div class="evidence-meta">
                            {{ $bukti->jenisfile ?? 'File' }}
                            @if($bukti->ukuranfile)
                            · {{ number_format($bukti->ukuranfile / 1024, 1) }} KB
                            @endif
                        </div>

                        @if($bukti->keterangan)
                        <div class="evidence-meta">{{ $bukti->keterangan }}</div>
                        @endif
                    </div>

                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($bukti->pathfile) }}"
                        target="_blank" rel="noopener" class="evidence-link">
                        Lihat File
                    </a>
                </div>
                @endforeach
            </div>
            @else
            <div class="empty-message">Belum ada bukti pendukung yang diunggah.</div>
            @endif

            <div class="mt-3">
                <a href="{{ route('petugas.pengaduan.bukti.index', $pengaduan->idpengaduan) }}"
                    class="btn-action btn-light-action">
                    Kelola Semua Bukti
                </a>
            </div>
        </div>
    </div>

    {{-- RIWAYAT TINDAK LANJUT --}}
    <div class="detail-card">
        <div class="card-heading">
            <div class="heading-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                    <path d="M3 3v5h5" />
                    <path d="M12 7v5l4 2" />
                </svg>
            </div>
            <h5>Riwayat Tindak Lanjut</h5>
        </div>

        <div class="card-body-custom">
            @if($pengaduan->tindaklanjut->count())
            <div class="timeline">
                @foreach($pengaduan->tindaklanjut->sortByDesc('tanggal') as $tindaklanjut)
                <div class="timeline-item">
                    <div class="timeline-dot"></div>

                    <div class="timeline-title">
                        {{ $tindaklanjut->status === 'selesai'
                                    ? 'Pengaduan Selesai'
                                    : 'Tindak Lanjut Pengaduan' }}
                    </div>

                    <div class="timeline-description">
                        {{ $tindaklanjut->keterangan }}
                    </div>

                    <div class="timeline-date">
                        {{ $tindaklanjut->tanggal
                                    ? \Carbon\Carbon::parse($tindaklanjut->tanggal)->format('d-m-Y')
                                    : '-' }}
                        · Petugas: {{ $tindaklanjut->petugas->nama ?? '-' }}
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="empty-message">Belum ada catatan tindak lanjut.</div>
            @endif
        </div>
    </div>

    {{-- RIWAYAT STATUS --}}
    <div class="detail-card">
        <div class="card-heading">
            <div class="heading-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 4v6h6" />
                    <path d="M20 20v-6h-6" />
                    <path d="M5.6 15A7 7 0 0 0 18 18.4L20 14" />
                    <path d="M18.4 9A7 7 0 0 0 6 5.6L4 10" />
                </svg>
            </div>
            <h5>Riwayat Perubahan Status</h5>
        </div>

        <div class="card-body-custom">
            @if($pengaduan->riwayatstatus->count())
            <div class="timeline">
                @foreach($pengaduan->riwayatstatus->sortByDesc('created_at') as $riwayat)
                <div class="timeline-item">
                    <div class="timeline-dot"></div>

                    <div class="timeline-title">
                        {{ $formatStatus[$riwayat->statusbaru] ?? ucfirst($riwayat->statusbaru ?? '-') }}
                    </div>

                    <div class="timeline-description">
                        {{ $riwayat->keterangan ?? 'Tidak ada keterangan.' }}
                    </div>

                    <div class="timeline-date">
                        {{ $riwayat->created_at?->format('d-m-Y H:i') ?? '-' }}
                        · {{ $riwayat->petugas->nama ?? 'Sistem / Pengadu' }}
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="empty-message">Belum ada riwayat perubahan status.</div>
            @endif
        </div>
    </div>

</div>

<script>
    function tampilkanFormVerifikasi(status) {
        const form = document.getElementById('formVerifikasi');
        const inputStatus = document.getElementById('statusVerifikasi');
        const catatan = document.getElementById('catatanPenolakan');
        const textarea = document.getElementById('catatanpenolakan');
        const tombol = document.getElementById('tombolKirimVerifikasi');

        if (!form || !inputStatus) return;

        inputStatus.value = status;

        if (status === 'ditolak') {
            catatan.style.display = 'block';
            textarea.required = true;
            tombol.className = 'btn-action btn-red';
            tombol.textContent = 'Konfirmasi Penolakan';
        } else {
            catatan.style.display = 'none';
            textarea.required = false;
            textarea.value = '';
            tombol.className = 'btn-action btn-blue';
            tombol.textContent = 'Terima dan Proses Pengaduan';
        }

        form.classList.add('active');
        form.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    }

    function tutupFormVerifikasi() {
        const form = document.getElementById('formVerifikasi');
        if (form) form.classList.remove('active');
    }
</script>

@endsection