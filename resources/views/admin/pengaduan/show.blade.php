
@extends('layouts.appadmin')

@section('title', 'Detail Pengaduan - Pengaduan P4MI')

@section('page-title', 'Detail Pengaduan')

@section('content')

@php
    $status = $pengaduan->status ?? '';

    $daftarStatus = [
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'diproses' => 'Sedang Diproses',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ];

    $statusClass = [
        'menunggu_verifikasi' => 'waiting',
        'diproses' => 'process',
        'selesai' => 'done',
        'ditolak' => 'rejected',
    ];

    $labelStatus = $daftarStatus[$status]
        ?? ucfirst(str_replace('_', ' ', $status));

    $classStatus = $statusClass[$status] ?? 'default';

    $tidakBisaDitugaskan = in_array($status, ['selesai', 'ditolak']);
@endphp

<div class="detail-page">

    {{-- HEADER --}}
    <div class="detail-header">
        <div>
            <h2>Detail Pengaduan</h2>
            <p>
                Informasi lengkap laporan, identitas pengadu,
                data PMI, dan proses penanganan.
            </p>
        </div>

        <a href="{{ route('admin.pengaduan.index') }}" class="btn-back">
            ← Kembali ke Daftar
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- RINGKASAN TIKET --}}
    <div class="ticket-card">
        <div>
            <span class="ticket-label">Nomor Tiket Pengaduan</span>
            <h3>{{ $pengaduan->nomor_tiket ?? '-' }}</h3>
            <small>
                Diterima:
                {{ $pengaduan->created_at?->format('d F Y, H:i') ?? '-' }}
            </small>
        </div>

        <div class="ticket-status">
            <span>Status Pengaduan</span>
            <strong class="status-badge {{ $classStatus }}">
                {{ $labelStatus }}
            </strong>
        </div>
    </div>

    {{-- INFORMASI PENGADUAN --}}
    <div class="detail-section">

        <div class="section-heading">
            <div class="section-icon">01</div>
            <div>
                <h5>Informasi Pengaduan</h5>
                <p>Informasi utama laporan yang disampaikan.</p>
            </div>
        </div>

        <div class="section-body">
            <div class="detail-grid">

                <div class="detail-item full-width">
                    <span class="detail-label">Judul Pengaduan</span>
                    <p class="detail-value">
                        {{ $pengaduan->judul ?? '-' }}
                    </p>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Kategori Pengaduan</span>
                    <p class="detail-value">
                        {{ $pengaduan->kategori->namakategori ?? '-' }}
                    </p>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Tanggal Laporan</span>
                    <p class="detail-value">
                        {{ $pengaduan->tanggal
                            ? \Carbon\Carbon::parse($pengaduan->tanggal)->format('d F Y')
                            : '-' }}
                    </p>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Tanggal Kejadian</span>
                    <p class="detail-value">
                        {{ $pengaduan->tanggalkejadian
                            ? \Carbon\Carbon::parse($pengaduan->tanggalkejadian)->format('d F Y')
                            : '-' }}
                    </p>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Lokasi Kejadian</span>
                    <p class="detail-value">
                        {{ $pengaduan->lokasikejadian ?? '-' }}
                    </p>
                </div>

                <div class="detail-item full-width">
                    <span class="detail-label">Isi / Kronologi Pengaduan</span>
                    <div class="description-box">
                        {{ $pengaduan->isi ?? '-' }}
                    </div>
                </div>

                @if($pengaduan->catatanpenolakan)
                    <div class="detail-item full-width">
                        <span class="detail-label">Catatan Penolakan</span>
                        <div class="warning-box">
                            {{ $pengaduan->catatanpenolakan }}
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>

    {{-- IDENTITAS PENGADU --}}
    <div class="detail-section">

        <div class="section-heading">
            <div class="section-icon">02</div>
            <div>
                <h5>Identitas Pengadu</h5>
                <p>Data pengguna yang mengirimkan laporan.</p>
            </div>
        </div>

        <div class="section-body">

            @if($pengaduan->pengadu)

                <div class="detail-grid">

                    <div class="detail-item">
                        <span class="detail-label">Nama Lengkap</span>
                        <p class="detail-value">
                            {{ $pengaduan->pengadu->nama ?? '-' }}
                        </p>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">NIK</span>
                        <p class="detail-value">
                            {{ $pengaduan->pengadu->nik ?? '-' }}
                        </p>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Nomor HP</span>
                        <p class="detail-value">
                            {{ $pengaduan->pengadu->nohp ?? '-' }}
                        </p>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Username</span>
                        <p class="detail-value">
                            {{ $pengaduan->pengadu->username ?? '-' }}
                        </p>
                    </div>

                    <div class="detail-item full-width">
                        <span class="detail-label">Alamat</span>
                        <p class="detail-value">
                            {{ $pengaduan->pengadu->alamat ?? '-' }}
                        </p>
                    </div>

                </div>

            @else

                <div class="empty-message">
                    Data pengadu tidak tersedia.
                </div>

            @endif

        </div>
    </div>

    {{-- DATA PMI --}}
    <div class="detail-section">

        <div class="section-heading">
            <div class="section-icon">03</div>
            <div>
                <h5>Informasi Pekerja Migran Indonesia</h5>
                <p>Data PMI yang berkaitan dengan pengaduan.</p>
            </div>
        </div>

        <div class="section-body">

            @if($pengaduan->pmi)

                <div class="detail-grid">

                    <div class="detail-item">
                        <span class="detail-label">Nama PMI</span>
                        <p class="detail-value">
                            {{ $pengaduan->pmi->nama ?? '-' }}
                        </p>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">NIK PMI</span>
                        <p class="detail-value">
                            {{ $pengaduan->pmi->nik ?? '-' }}
                        </p>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Jenis Kelamin</span>
                        <p class="detail-value">
                            {{ $pengaduan->pmi->jeniskelamin ?? '-' }}
                        </p>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Tanggal Lahir</span>
                        <p class="detail-value">
                            {{ $pengaduan->pmi->tanggallahir
                                ? \Carbon\Carbon::parse($pengaduan->pmi->tanggallahir)->format('d F Y')
                                : '-' }}
                        </p>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Negara Penempatan</span>
                        <p class="detail-value">
                            {{ $pengaduan->pmi->negara->namnegara ?? '-' }}
                        </p>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Perusahaan</span>
                        <p class="detail-value">
                            {{ $pengaduan->pmi->perusahaan->namaperusahaan ?? '-' }}
                        </p>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Nomor HP PMI</span>
                        <p class="detail-value">
                            {{ $pengaduan->pmi->nohp ?? '-' }}
                        </p>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Status PMI</span>
                        <p class="detail-value">
                            {{ ucfirst($pengaduan->pmi->statuspmi ?? '-') }}
                        </p>
                    </div>

                    <div class="detail-item full-width">
                        <span class="detail-label">Alamat PMI</span>
                        <p class="detail-value">
                            {{ $pengaduan->pmi->alamat ?? '-' }}
                        </p>
                    </div>

                    <div class="detail-item full-width">
                        <span class="detail-label">Alamat Kerja</span>
                        <p class="detail-value">
                            {{ $pengaduan->pmi->alamatkerja ?? '-' }}
                        </p>
                    </div>

                </div>

            @else

                <div class="empty-message">
                    Tidak ada data PMI yang terhubung dengan pengaduan ini.
                </div>

            @endif

        </div>
    </div>

    {{-- BUKTI PENGADUAN --}}
    <div class="detail-section">

        <div class="section-heading">
            <div class="section-icon">04</div>
            <div>
                <h5>Bukti Pengaduan</h5>
                <p>Dokumen atau file pendukung laporan.</p>
            </div>
        </div>

        <div class="section-body">

            @if($pengaduan->bukti->isNotEmpty())

                <div class="record-list">

                    @foreach($pengaduan->bukti as $bukti)

                        <div class="record-item">

                            <div class="record-item-title">
                                {{ $bukti->namafile ?? 'File Bukti' }}
                            </div>

                            <div class="record-item-info">
                                Jenis file: {{ $bukti->jenisfile ?? '-' }}
                                <br>
                                Ukuran file:
                                {{ $bukti->ukuranfile
                                    ? number_format($bukti->ukuranfile / 1024, 2) . ' KB'
                                    : '-' }}
                                <br>
                                Keterangan: {{ $bukti->keterangan ?? '-' }}
                            </div>

                            @if($bukti->pathfile)
                                <a
                                    href="{{ asset('storage/' . $bukti->pathfile) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="btn-file">
                                    Lihat / Unduh Bukti →
                                </a>
                            @endif

                        </div>

                    @endforeach

                </div>

            @else

                <div class="empty-message">
                    Belum ada bukti yang dilampirkan pada pengaduan ini.
                </div>

            @endif

        </div>
    </div>

    {{-- PENUGASAN PETUGAS --}}
    <div class="detail-section">

        <div class="section-heading">
            <div class="section-icon">05</div>
            <div>
                <h5>Penugasan Petugas</h5>
                <p>Petugas yang bertanggung jawab menangani laporan.</p>
            </div>
        </div>

        <div class="section-body">

            <div class="current-officer">
                <span class="detail-label">Petugas Saat Ini</span>

                @if($pengaduan->petugas)
                    <strong>{{ $pengaduan->petugas->nama }}</strong>
                    <span>{{ $pengaduan->petugas->username }}</span>
                @else
                    <strong class="not-assigned">
                        Belum ada petugas yang ditugaskan
                    </strong>
                @endif
            </div>

            @if(!$tidakBisaDitugaskan)

                @if($petugas->isNotEmpty())

                    <form
                        action="{{ route('admin.pengaduan.tugaskan', $pengaduan->idpengaduan) }}"
                        method="POST"
                        class="assignment-form">

                        @csrf

                        <div class="form-group">
                            <label for="iduser">Pilih Petugas</label>

                            <select name="iduser" id="iduser" required>
                                <option value="">-- Pilih Petugas --</option>

                                @foreach($petugas as $item)
                                    <option
                                        value="{{ $item->iduser }}"
                                        {{ (string) old('iduser', $pengaduan->iduser) === (string) $item->iduser ? 'selected' : '' }}>
                                        {{ $item->nama }} ({{ $item->username }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="catatan">Catatan Penugasan (Opsional)</label>

                            <textarea
                                name="catatan"
                                id="catatan"
                                rows="3"
                                placeholder="Tambahkan catatan untuk petugas...">{{ old('catatan') }}</textarea>
                        </div>

                        <button type="submit" class="btn-assign">
                            Tugaskan Pengaduan
                        </button>

                    </form>

                @else

                    <div class="empty-message">
                        Belum ada akun petugas aktif. Silakan tambahkan akun
                        petugas melalui menu Data User.
                    </div>

                @endif

            @else

                <div class="info-message">
                    Pengaduan dengan status {{ $labelStatus }} tidak dapat
                    ditugaskan kembali.
                </div>

            @endif

            {{-- RIWAYAT PENUGASAN --}}
            <div class="subsection">
                <h6>Riwayat Penugasan</h6>

                @if($pengaduan->penugasan->isNotEmpty())

                    <div class="record-list">

                        @foreach($pengaduan->penugasan as $penugasan)

                            <div class="record-item">
                                <div class="record-item-title">
                                    {{ $penugasan->petugas->nama ?? 'Petugas tidak tersedia' }}
                                </div>

                                <div class="record-item-info">
                                    Diberikan oleh:
                                    {{ $penugasan->pemberi->nama ?? '-' }}
                                    <br>
                                    Tanggal:
                                    {{ $penugasan->tanggalpenugasan
                                        ? \Carbon\Carbon::parse($penugasan->tanggalpenugasan)->format('d F Y, H:i')
                                        : '-' }}
                                    <br>
                                    Catatan: {{ $penugasan->catatan ?? '-' }}
                                </div>
                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="empty-message">
                        Belum ada riwayat penugasan.
                    </div>

                @endif
            </div>

        </div>
    </div>

    {{-- RIWAYAT TINDAK LANJUT --}}
    <div class="detail-section">

        <div class="section-heading">
            <div class="section-icon">06</div>
            <div>
                <h5>Riwayat Tindak Lanjut</h5>
                <p>Catatan proses penanganan laporan oleh petugas.</p>
            </div>
        </div>

        <div class="section-body">

            @if($pengaduan->tindaklanjut->isNotEmpty())

                <div class="record-list">

                    @foreach($pengaduan->tindaklanjut as $riwayat)

                        <div class="record-item">

                            <div class="record-item-title">
                                {{ $daftarStatus[$riwayat->status] ?? ucfirst(str_replace('_', ' ', $riwayat->status ?? 'Tindak Lanjut')) }}
                            </div>

                            <div class="record-item-info">
                                {{ $riwayat->keterangan ?? '-' }}
                                <br><br>
                                Petugas:
                                {{ $riwayat->petugas->nama ?? '-' }}
                                <br>
                                Tanggal:
                                {{ $riwayat->tanggal
                                    ? \Carbon\Carbon::parse($riwayat->tanggal)->format('d F Y')
                                    : '-' }}
                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="empty-message">
                    Belum ada riwayat tindak lanjut untuk pengaduan ini.
                </div>

            @endif

        </div>
    </div>

    {{-- RIWAYAT PERUBAHAN STATUS --}}
    <div class="detail-section">

        <div class="section-heading">
            <div class="section-icon">07</div>
            <div>
                <h5>Riwayat Perubahan Status</h5>
                <p>Catatan perubahan status pengaduan di dalam sistem.</p>
            </div>
        </div>

        <div class="section-body">

            @if($pengaduan->riwayatstatus->isNotEmpty())

                <div class="record-list">

                    @foreach($pengaduan->riwayatstatus as $riwayat)

                        <div class="record-item">

                            <div class="record-item-title">
                                {{ $daftarStatus[$riwayat->statusbaru] ?? ucfirst(str_replace('_', ' ', $riwayat->statusbaru ?? '-')) }}
                            </div>

                            <div class="record-item-info">
                                Status sebelumnya:
                                {{ $daftarStatus[$riwayat->statuslama] ?? ucfirst(str_replace('_', ' ', $riwayat->statuslama ?? 'Belum ada')) }}
                                <br>
                                Status terbaru:
                                {{ $daftarStatus[$riwayat->statusbaru] ?? ucfirst(str_replace('_', ' ', $riwayat->statusbaru ?? '-')) }}
                                <br>
                                Petugas:
                                {{ $riwayat->petugas->nama ?? '-' }}
                                <br>
                                Keterangan:
                                {{ $riwayat->keterangan ?? '-' }}
                                <br>
                                Waktu:
                                {{ $riwayat->created_at?->format('d F Y, H:i') ?? '-' }}
                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="empty-message">
                    Belum ada riwayat perubahan status.
                </div>

            @endif

        </div>
    </div>

    {{-- TOMBOL KEMBALI --}}
    <div class="bottom-action">
        <a href="{{ route('admin.pengaduan.index') }}" class="btn-back">
            ← Kembali ke Daftar Pengaduan
        </a>
    </div>

</div>

<style>
    .detail-page {
        padding: 8px 0 35px;
        color: #334155;
    }

    .detail-page * {
        box-sizing: border-box;
    }

    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .detail-header h2 {
        font-size: 23px;
        font-weight: 800;
        color: #172554;
        margin: 0 0 6px;
    }

    .detail-header p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 16px;
        border-radius: 9px;
        background: #fff;
        border: 1px solid #e2e8f0;
        color: #334155;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        transition: .2s;
    }

    .btn-back:hover {
        background: #f1f5f9;
        color: #1d4ed8;
    }

    .alert-success,
    .alert-error,
    .info-message {
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 18px;
        font-size: 13px;
        line-height: 1.7;
    }

    .alert-success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .alert-error ul {
        margin: 7px 0 0;
        padding-left: 20px;
    }

    .info-message {
        background: #eff6ff;
        color: #1e40af;
        border: 1px solid #bfdbfe;
        margin-top: 15px;
        margin-bottom: 0;
    }

    .ticket-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
        padding: 23px 25px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 22px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
    }

    .ticket-label,
    .ticket-status > span {
        display: block;
        color: #64748b;
        font-size: 12px;
        margin-bottom: 7px;
    }

    .ticket-card h3 {
        color: #172554;
        font-size: 21px;
        font-weight: 800;
        margin: 0 0 6px;
        overflow-wrap: anywhere;
    }

    .ticket-card small {
        color: #94a3b8;
        font-size: 11px;
    }

    .ticket-status {
        text-align: right;
    }

    .status-badge {
        display: inline-block;
        padding: 8px 14px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-badge.waiting {
        background: #fef3c7;
        color: #92400e;
    }

    .status-badge.process {
        background: #e0f2fe;
        color: #075985;
    }

    .status-badge.done {
        background: #dcfce7;
        color: #166534;
    }

    .status-badge.rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    .status-badge.default {
        background: #f1f5f9;
        color: #475569;
    }

    .detail-section {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 13px;
        margin-bottom: 20px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
    }

    .section-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 17px 21px;
        border-bottom: 1px solid #edf1f5;
    }

    .section-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        flex-shrink: 0;
        border-radius: 9px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 13px;
        font-weight: 800;
    }

    .section-heading h5 {
        color: #172554;
        font-size: 14px;
        font-weight: 800;
        margin: 0 0 3px;
    }

    .section-heading p {
        color: #94a3b8;
        font-size: 11px;
        margin: 0;
    }

    .section-body {
        padding: 22px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px 28px;
    }

    .detail-item {
        min-width: 0;
    }

    .detail-item.full-width {
        grid-column: 1 / -1;
    }

    .detail-label {
        display: block;
        color: #94a3b8;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .45px;
        margin-bottom: 7px;
    }

    .detail-value {
        color: #1e293b;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.6;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .description-box,
    .warning-box {
        padding: 15px 17px;
        border-radius: 9px;
        font-size: 13px;
        line-height: 1.8;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .description-box {
        background: #f8fafc;
        border: 1px solid #e8edf3;
        color: #475569;
    }

    .warning-box {
        background: #fff7ed;
        border: 1px solid #fed7aa;
        color: #9a3412;
    }

    .record-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .record-item {
        padding: 16px;
        border: 1px solid #e8edf3;
        border-radius: 10px;
        background: #fff;
    }

    .record-item-title {
        color: #172554;
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 7px;
        overflow-wrap: anywhere;
    }

    .record-item-info {
        color: #64748b;
        font-size: 12px;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .btn-file {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 12px;
        padding: 8px 12px;
        background: #eff6ff;
        color: #1d4ed8;
        border-radius: 7px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
    }

    .btn-file:hover {
        background: #dbeafe;
        color: #1e40af;
    }

    .empty-message {
        padding: 22px 15px;
        border: 1px dashed #cbd5e1;
        border-radius: 9px;
        background: #f8fafc;
        color: #94a3b8;
        font-size: 13px;
        text-align: center;
    }

    .current-officer {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
        margin-bottom: 20px;
    }

    .current-officer strong {
        color: #172554;
        font-size: 14px;
    }

    .current-officer > span:last-child {
        color: #64748b;
        font-size: 12px;
    }

    .not-assigned {
        color: #b45309 !important;
    }

    .assignment-form {
        padding: 18px;
        background: #f8fafc;
        border: 1px solid #e8edf3;
        border-radius: 10px;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .form-group select,
    .form-group textarea {
        display: block;
        width: 100%;
        padding: 11px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #fff;
        color: #334155;
        font-size: 13px;
        outline: none;
    }

    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .08);
    }

    .form-group textarea {
        resize: vertical;
    }

    .btn-assign {
        padding: 11px 18px;
        border: 0;
        border-radius: 8px;
        background: #1d4ed8;
        color: white;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-assign:hover {
        background: #1e40af;
    }

    .subsection {
        margin-top: 25px;
    }

    .subsection h6 {
        color: #172554;
        font-size: 13px;
        font-weight: 800;
        margin: 0 0 13px;
    }

    .bottom-action {
        display: flex;
        justify-content: flex-end;
        margin-top: 22px;
    }

    @media (max-width: 650px) {
        .detail-header {
            align-items: flex-start;
        }

        .ticket-card {
            padding: 18px;
        }

        .ticket-card h3 {
            font-size: 17px;
        }

        .ticket-status {
            text-align: left;
        }

        .section-body {
            padding: 17px;
        }

        .section-heading {
            padding: 15px 17px;
        }

        .detail-grid {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .detail-item.full-width {
            grid-column: auto;
        }

        .bottom-action {
            justify-content: stretch;
        }

        .bottom-action .btn-back {
            justify-content: center;
            width: 100%;
        }
    }
</style>

@endsection
