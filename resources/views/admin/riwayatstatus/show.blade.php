
@extends('layouts.appadmin')

@section('title', 'Detail Riwayat Status - Pengaduan P4MI')
@section('page-title', 'Detail Riwayat Status')

@section('content')

<style>
    .history-detail {
        padding-bottom: 30px;
        color: #334155;
    }

    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    .detail-header h2 {
        font-size: 22px;
        font-weight: 750;
        color: #0f172a;
        margin-bottom: 5px;
    }

    .detail-header p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    .detail-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 15px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        color: #334155;
        text-decoration: none;
        background: #fff;
        font-size: 13px;
        font-weight: 650;
    }

    .detail-back:hover {
        background: #f8fafc;
        color: #2563eb;
    }

    .detail-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .detail-card-header {
        padding: 17px 20px;
        border-bottom: 1px solid #e2e8f0;
        background: #fff;
    }

    .detail-card-header h5 {
        font-size: 15px;
        font-weight: 750;
        color: #0f172a;
        margin: 0;
    }

    .detail-card-body {
        padding: 20px;
    }

    .detail-label {
        font-size: 11px;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: .4px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .detail-value {
        font-size: 13px;
        font-weight: 600;
        color: #1e293b;
        overflow-wrap: anywhere;
    }

    .detail-item {
        margin-bottom: 20px;
    }

    .detail-item:last-child {
        margin-bottom: 0;
    }

    .status-badge {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 750;
    }

    .status-menunggu_verifikasi {
        background: #fff7ed;
        color: #c2410c;
    }

    .status-diproses {
        background: #eff6ff;
        color: #1d4ed8;
    }

    .status-selesai {
        background: #dcfce7;
        color: #15803d;
    }

    .status-ditolak {
        background: #fee2e2;
        color: #b91c1c;
    }

    .status-lain {
        background: #f1f5f9;
        color: #475569;
    }

    .status-flow {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 18px;
        flex-wrap: wrap;
        padding: 25px 10px;
        background: #f8fafc;
        border-radius: 12px;
    }

    .status-flow-item {
        text-align: center;
        min-width: 130px;
    }

    .status-flow-item small {
        display: block;
        color: #64748b;
        font-size: 11px;
        margin-bottom: 9px;
    }

    .status-flow-arrow {
        color: #94a3b8;
        font-size: 21px;
    }

    .detail-note {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px;
        font-size: 13px;
        color: #475569;
        line-height: 1.7;
        white-space: pre-line;
    }

    @media(max-width: 768px) {
        .detail-header h2 {
            font-size: 19px;
        }

        .detail-card-body {
            padding: 16px;
        }

        .status-flow {
            gap: 10px;
        }

        .status-flow-item {
            min-width: 110px;
        }
    }
</style>

@php
    $statusLabel = [
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ];

    $statusLama = $riwayatstatus->statuslama;
    $statusBaru = $riwayatstatus->statusbaru;

    $classLama = isset($statusLabel[$statusLama ?? ''])
        ? 'status-' . $statusLama
        : 'status-lain';

    $classBaru = isset($statusLabel[$statusBaru ?? ''])
        ? 'status-' . $statusBaru
        : 'status-lain';

    $pengaduan = $riwayatstatus->pengaduan;
    $pmi = $pengaduan?->pmi;
@endphp

<div class="history-detail">

    {{-- HEADER --}}
    <div class="detail-header">
        <div>
            <h2>Detail Riwayat Status</h2>
            <p>Informasi lengkap perubahan status pengaduan.</p>
        </div>

        <a href="{{ route('admin.riwayatstatus.index') }}" class="detail-back">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- ALUR PERUBAHAN STATUS --}}
    <div class="detail-card">
        <div class="detail-card-header">
            <h5><i class="bi bi-arrow-left-right me-2 text-primary"></i>Perubahan Status</h5>
        </div>

        <div class="detail-card-body">

            <div class="status-flow">

                <div class="status-flow-item">
                    <small>Status Sebelumnya</small>

                    @if($statusLama)
                        <span class="status-badge {{ $classLama }}">
                            {{ $statusLabel[$statusLama] ?? ucwords(str_replace('_', ' ', $statusLama)) }}
                        </span>
                    @else
                        <span class="status-badge status-lain">Status Awal</span>
                    @endif
                </div>

                <div class="status-flow-arrow">
                    <i class="bi bi-arrow-right"></i>
                </div>

                <div class="status-flow-item">
                    <small>Status Terbaru</small>
                    <span class="status-badge {{ $classBaru }}">
                        {{ $statusLabel[$statusBaru] ?? ucwords(str_replace('_', ' ', $statusBaru ?? '-')) }}
                    </span>
                </div>

            </div>

            <div class="row mt-4 g-4">

                <div class="col-md-4">
                    <div class="detail-label">ID Riwayat</div>
                    <div class="detail-value">#{{ $riwayatstatus->idriwayatstatus }}</div>
                </div>

                <div class="col-md-4">
                    <div class="detail-label">Tanggal Perubahan</div>
                    <div class="detail-value">
                        {{ $riwayatstatus->created_at?->format('d F Y') ?? '—' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="detail-label">Waktu Perubahan</div>
                    <div class="detail-value">
                        {{ $riwayatstatus->created_at?->format('H:i') ?? '—' }} WIB
                    </div>
                </div>

            </div>

        </div>
    </div>

    {{-- INFORMASI PENGADUAN --}}
    <div class="detail-card">
        <div class="detail-card-header">
            <h5><i class="bi bi-file-earmark-text me-2 text-primary"></i>Informasi Pengaduan</h5>
        </div>

        <div class="detail-card-body">

            @if($pengaduan)

                <div class="row g-4">

                    <div class="col-md-6">
                        <div class="detail-item">
                            <div class="detail-label">Nomor Tiket</div>
                            <div class="detail-value">
                                {{ $pengaduan->nomor_tiket ?? '—' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-item">
                            <div class="detail-label">Judul Pengaduan</div>
                            <div class="detail-value">
                                {{ $pengaduan->judul ?? '—' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-item">
                            <div class="detail-label">Kategori</div>
                            <div class="detail-value">
                                {{ $pengaduan->kategori->namakategori ?? '—' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-item">
                            <div class="detail-label">Tanggal Pengaduan</div>
                            <div class="detail-value">
                                {{ $pengaduan->tanggal?->format('d F Y') ?? '—' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-item">
                            <div class="detail-label">Tanggal Kejadian</div>
                            <div class="detail-value">
                                {{ $pengaduan->tanggalkejadian?->format('d F Y') ?? '—' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-item">
                            <div class="detail-label">Lokasi Kejadian</div>
                            <div class="detail-value">
                                {{ $pengaduan->lokasikejadian ?? '—' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="detail-item">
                            <div class="detail-label">Isi Pengaduan</div>
                            <div class="detail-note">
                                {{ $pengaduan->isi ?? 'Tidak ada isi pengaduan.' }}
                            </div>
                        </div>
                    </div>

                </div>

            @else
                <div class="text-muted small">
                    Data pengaduan sudah tidak tersedia.
                </div>
            @endif

        </div>
    </div>

    {{-- INFORMASI PENGADU --}}
    <div class="detail-card">
        <div class="detail-card-header">
            <h5><i class="bi bi-person me-2 text-primary"></i>Informasi Pengadu</h5>
        </div>

        <div class="detail-card-body">

            @if($pengaduan?->pengadu)

                <div class="row g-4">

                    <div class="col-md-6">
                        <div class="detail-label">Nama Pengadu</div>
                        <div class="detail-value">
                            {{ $pengaduan->pengadu->nama ?? '—' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-label">NIK</div>
                        <div class="detail-value">
                            {{ $pengaduan->pengadu->nik ?? '—' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-label">Nomor HP</div>
                        <div class="detail-value">
                            {{ $pengaduan->pengadu->nohp ?? '—' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-label">Alamat</div>
                        <div class="detail-value">
                            {{ $pengaduan->pengadu->alamat ?? '—' }}
                        </div>
                    </div>

                </div>

            @else
                <div class="text-muted small">
                    Data pengadu tidak tersedia.
                </div>
            @endif

        </div>
    </div>

    {{-- INFORMASI PMI --}}
    <div class="detail-card">
        <div class="detail-card-header">
            <h5><i class="bi bi-person-vcard me-2 text-primary"></i>Informasi PMI</h5>
        </div>

        <div class="detail-card-body">

            @if($pmi)

                <div class="row g-4">

                    <div class="col-md-6">
                        <div class="detail-item">
                            <div class="detail-label">Nama PMI</div>
                            <div class="detail-value">{{ $pmi->nama ?? '—' }}</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-item">
                            <div class="detail-label">NIK / Identitas</div>
                            <div class="detail-value">{{ $pmi->nik ?? '—' }}</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-item">
                            <div class="detail-label">Negara Penempatan</div>
                            <div class="detail-value">
                                {{ $pmi->negara->namnegara ?? '—' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-item">
                            <div class="detail-label">Perusahaan</div>
                            <div class="detail-value">
                                {{ $pmi->perusahaan->namaperusahaan ?? '—' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-item">
                            <div class="detail-label">Nomor HP</div>
                            <div class="detail-value">{{ $pmi->nohp ?? '—' }}</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-item">
                            <div class="detail-label">Status PMI</div>
                            <div class="detail-value">{{ $pmi->statuspmi ?? '—' }}</div>
                        </div>
                    </div>

                </div>

            @else
                <div class="text-muted small">
                    Pengaduan ini tidak terhubung dengan data PMI.
                </div>
            @endif

        </div>
    </div>

    {{-- PETUGAS YANG MELAKUKAN PERUBAHAN --}}
    <div class="detail-card">
        <div class="detail-card-header">
            <h5><i class="bi bi-person-badge me-2 text-primary"></i>Pelaksana Perubahan Status</h5>
        </div>

        <div class="detail-card-body">

            @if($riwayatstatus->petugas)

                <div class="row g-4">

                    <div class="col-md-6">
                        <div class="detail-label">Nama Petugas / Admin</div>
                        <div class="detail-value">
                            {{ $riwayatstatus->petugas->nama ?? '—' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-label">Username</div>
                        <div class="detail-value">
                            {{ $riwayatstatus->petugas->username ?? '—' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-label">Role</div>
                        <div class="detail-value">
                            {{ ucfirst($riwayatstatus->petugas->role ?? '—') }}
                        </div>
                    </div>

                </div>

            @else

                <div class="detail-note">
                    Perubahan status ini tidak memiliki data pengguna yang tercatat.
                    Kemungkinan perubahan dilakukan oleh sistem atau akun pengguna sudah dihapus.
                </div>

            @endif

        </div>
    </div>

    {{-- KETERANGAN --}}
    <div class="detail-card">
        <div class="detail-card-header">
            <h5><i class="bi bi-chat-left-text me-2 text-primary"></i>Keterangan Perubahan</h5>
        </div>

        <div class="detail-card-body">
            <div class="detail-note">
                {{ $riwayatstatus->keterangan ?: 'Tidak ada keterangan tambahan.' }}
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end">
        <a href="{{ route('admin.riwayatstatus.index') }}" class="detail-back">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Riwayat Status
        </a>
    </div>

</div>

@endsection
