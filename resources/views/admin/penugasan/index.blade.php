
@extends('layouts.appadmin')

@section('page-title', 'Data Penugasan')

@section('content')

<style>
    .pn-page { padding: 10px 0 35px; color: #334155; }
    .pn-page * { box-sizing: border-box; }

    .pn-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .pn-heading h3 {
        color: #172554;
        font-size: 25px;
        font-weight: 800;
        margin: 0 0 7px;
    }

    .pn-heading p {
        color: #64748b;
        font-size: 14px;
        margin: 0;
    }

    .pn-heading-icon {
        width: 48px;
        height: 48px;
        border-radius: 13px;
        background: #eff6ff;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .pn-stat-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 25px;
    }

    .pn-stat {
        position: relative;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 15px;
        padding: 20px;
        min-height: 125px;
        box-shadow: 0 4px 15px rgba(15,23,42,.035);
        transition: .2s;
    }

    .pn-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(15,23,42,.07);
    }

    .pn-stat-icon {
        position: absolute;
        top: 19px;
        right: 19px;
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .pn-stat-label {
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 12px;
        padding-right: 48px;
    }

    .pn-stat-number {
        color: #172554;
        font-size: 29px;
        font-weight: 800;
        line-height: 1.2;
    }

    .pn-stat-desc {
        color: #94a3b8;
        font-size: 11px;
        margin-top: 7px;
    }

    .pn-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(15,23,42,.035);
        overflow: hidden;
    }

    .pn-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 21px 23px;
        border-bottom: 1px solid #e2e8f0;
    }

    .pn-card-header h5 {
        color: #172554;
        font-size: 16px;
        font-weight: 800;
        margin: 0 0 5px;
    }

    .pn-card-header p {
        color: #64748b;
        font-size: 12px;
        margin: 0;
    }

    .pn-total {
        background: #eff6ff;
        color: #1d4ed8;
        border-radius: 8px;
        padding: 7px 11px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .pn-filter {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 18px 23px;
        border-bottom: 1px solid #f1f5f9;
        flex-wrap: wrap;
    }

    .pn-search {
        position: relative;
        flex: 1;
        min-width: 230px;
    }

    .pn-search i {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }

    .pn-filter input {
        width: 100%;
        min-height: 43px;
        padding: 9px 12px 9px 38px;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        outline: none;
        color: #334155;
        font-size: 12px;
    }

    .pn-filter input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,.09);
    }

    .pn-btn {
        min-height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 16px;
        border: 0;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
        white-space: nowrap;
    }

    .pn-btn-primary {
        background: #1d4ed8;
        color: #fff;
    }

    .pn-btn-primary:hover {
        background: #1e40af;
        color: #fff;
    }

    .pn-btn-reset {
        background: #f1f5f9;
        color: #475569;
    }

    .pn-btn-reset:hover {
        background: #e2e8f0;
        color: #172554;
    }

    .pn-result {
        padding: 14px 23px;
        color: #64748b;
        font-size: 12px;
    }

    .pn-result strong { color: #172554; }

    .pn-table-wrap { width: 100%; overflow-x: auto; }

    .pn-table {
        width: 100%;
        min-width: 1050px;
        border-collapse: collapse;
    }

    .pn-table th {
        padding: 14px 16px;
        background: #f8fafc;
        color: #64748b;
        border-top: 1px solid #f1f5f9;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .5px;
        text-align: left;
        white-space: nowrap;
    }

    .pn-table td {
        padding: 16px;
        border-top: 1px solid #f1f5f9;
        color: #334155;
        font-size: 12px;
        vertical-align: middle;
    }

    .pn-table tbody tr:hover { background: #f8fafc; }

    .pn-number { color: #94a3b8; font-weight: 700; }

    .pn-ticket {
        color: #1d4ed8;
        font-weight: 800;
        margin-bottom: 5px;
        white-space: nowrap;
    }

    .pn-main {
        color: #172554;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .pn-sub {
        color: #94a3b8;
        font-size: 11px;
        line-height: 1.5;
    }

    .pn-date {
        white-space: nowrap;
        color: #475569;
        font-weight: 600;
    }

    .pn-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .pn-status::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .pn-menunggu { background: #fef3c7; color: #b45309; }
    .pn-diproses { background: #dbeafe; color: #1d4ed8; }
    .pn-selesai { background: #dcfce7; color: #15803d; }
    .pn-ditolak { background: #fee2e2; color: #b91c1c; }
    .pn-lain { background: #f1f5f9; color: #475569; }

    .pn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 12px;
        border-radius: 8px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
        transition: .2s;
    }

    .pn-action:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .pn-empty {
        text-align: center;
        padding: 55px 20px !important;
        color: #94a3b8 !important;
    }

    .pn-empty i {
        display: block;
        font-size: 35px;
        color: #cbd5e1;
        margin-bottom: 12px;
    }

    .pn-empty strong {
        display: block;
        color: #475569;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .pn-pagination {
        display: flex;
        justify-content: flex-end;
        padding: 18px 23px;
        border-top: 1px solid #e2e8f0;
    }

    @media(max-width: 850px) {
        .pn-stat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media(max-width: 600px) {
        .pn-heading h3 { font-size: 21px; }
        .pn-stat-grid { gap: 10px; }
        .pn-stat { padding: 16px; }
        .pn-stat-number { font-size: 25px; }
        .pn-card-header { padding: 17px; }
        .pn-filter { padding: 15px; }
        .pn-search { flex-basis: 100%; }
        .pn-result { padding: 13px 16px; }
        .pn-pagination { padding: 15px; }
    }

    @media(max-width: 390px) {
        .pn-stat-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="pn-page">

    {{-- HEADER --}}
    <div class="pn-heading">
        <div>
            <h3>Data Penugasan</h3>
            <p>Pantau pembagian tugas petugas dalam menangani pengaduan PMI.</p>
        </div>

        <div class="pn-heading-icon">
            <i class="bi bi-person-check"></i>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="pn-stat-grid">

        <div class="pn-stat">
            <div class="pn-stat-icon" style="background:#dbeafe;color:#1d4ed8;">
                <i class="bi bi-clipboard-check"></i>
            </div>
            <div class="pn-stat-label">Total Penugasan</div>
            <div class="pn-stat-number">{{ number_format($totalPenugasan, 0, ',', '.') }}</div>
            <div class="pn-stat-desc">Seluruh catatan penugasan</div>
        </div>

        <div class="pn-stat">
            <div class="pn-stat-icon" style="background:#dcfce7;color:#15803d;">
                <i class="bi bi-people"></i>
            </div>
            <div class="pn-stat-label">Petugas Ditugaskan</div>
            <div class="pn-stat-number">{{ number_format($totalPetugas, 0, ',', '.') }}</div>
            <div class="pn-stat-desc">Petugas unik yang menerima tugas</div>
        </div>

        <div class="pn-stat">
            <div class="pn-stat-icon" style="background:#fef3c7;color:#b45309;">
                <i class="bi bi-file-earmark-text"></i>
            </div>
            <div class="pn-stat-label">Pengaduan Ditugaskan</div>
            <div class="pn-stat-number">{{ number_format($totalPengaduan, 0, ',', '.') }}</div>
            <div class="pn-stat-desc">Pengaduan unik yang pernah ditugaskan</div>
        </div>

    </div>

    {{-- TABEL PENUGASAN --}}
    <div class="pn-card">

        <div class="pn-card-header">
            <div>
                <h5>Riwayat Penugasan Petugas</h5>
                <p>Daftar pengaduan dan petugas yang menerima penugasan.</p>
            </div>

            <span class="pn-total">
                <i class="bi bi-database me-1"></i>
                {{ number_format($totalPenugasan, 0, ',', '.') }} Data
            </span>
        </div>

        {{-- PENCARIAN --}}
        <form action="{{ route('admin.penugasan.index') }}" method="GET" class="pn-filter">

            <div class="pn-search">
                <i class="bi bi-search"></i>
                <input
                    type="text"
                    name="cari"
                    placeholder="Cari nomor tiket, judul, petugas, atau admin..."
                    value="{{ request('cari') }}"
                >
            </div>

            <button type="submit" class="pn-btn pn-btn-primary">
                <i class="bi bi-search"></i>
                Cari
            </button>

            <a href="{{ route('admin.penugasan.index') }}" class="pn-btn pn-btn-reset">
                <i class="bi bi-arrow-counterclockwise"></i>
                Reset
            </a>

        </form>

        {{-- INFORMASI HASIL --}}
        <div class="pn-result">
            Menampilkan
            <strong>{{ $penugasan->firstItem() ?? 0 }}–{{ $penugasan->lastItem() ?? 0 }}</strong>
            dari
            <strong>{{ $penugasan->total() }}</strong>
            data penugasan
        </div>

        {{-- TABEL --}}
        <div class="pn-table-wrap">
            <table class="pn-table">

                <thead>
                    <tr>
                        <th width="55">No</th>
                        <th>Informasi Pengaduan</th>
                        <th>Nama Pengadu</th>
                        <th>Petugas Penerima</th>
                        <th>Admin Pemberi</th>
                        <th>Status Pengaduan</th>
                        <th>Tanggal Penugasan</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($penugasan as $item)
                        @php
                            $status = $item->pengaduan->status ?? '';

                            $statusLabel = [
                                'menunggu_verifikasi' => 'Menunggu Verifikasi',
                                'diproses' => 'Diproses',
                                'selesai' => 'Selesai',
                                'ditolak' => 'Ditolak',
                            ][$status] ?? ucfirst(str_replace('_', ' ', $status));
                        @endphp

                        <tr>
                            <td>
                                <span class="pn-number">
                                    {{ $penugasan->firstItem() + $loop->index }}
                                </span>
                            </td>

                            <td>
                                <div class="pn-ticket">
                                    {{ $item->pengaduan->nomor_tiket ?? '-' }}
                                </div>
                                <div class="pn-sub">
                                    {{ $item->pengaduan->judul ?? 'Pengaduan tidak tersedia' }}
                                </div>
                            </td>

                            <td>
                                <div class="pn-main">
                                    {{ $item->pengaduan->pengadu->nama ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <div class="pn-main">
                                    {{ $item->petugas->nama ?? 'Petugas tidak tersedia' }}
                                </div>
                            </td>

                            <td>
                                <div class="pn-main">
                                    {{ $item->pemberi->nama ?? 'Admin tidak tersedia' }}
                                </div>
                            </td>

                            <td>
                                @if($status === 'menunggu_verifikasi')
                                    <span class="pn-status pn-menunggu">{{ $statusLabel }}</span>
                                @elseif($status === 'diproses')
                                    <span class="pn-status pn-diproses">{{ $statusLabel }}</span>
                                @elseif($status === 'selesai')
                                    <span class="pn-status pn-selesai">{{ $statusLabel }}</span>
                                @elseif($status === 'ditolak')
                                    <span class="pn-status pn-ditolak">{{ $statusLabel }}</span>
                                @else
                                    <span class="pn-status pn-lain">{{ $statusLabel ?: 'Tidak tersedia' }}</span>
                                @endif
                            </td>

                            <td>
                                <div class="pn-date">
                                    {{ $item->tanggalpenugasan ? $item->tanggalpenugasan->format('d/m/Y H:i') : '-' }}
                                </div>
                                <div class="pn-sub">Waktu penugasan</div>
                            </td>

                            <td>
                                <a
                                    href="{{ route('admin.penugasan.show', $item->idpenugasan) }}"
                                    class="pn-action"
                                >
                                    <i class="bi bi-eye"></i>
                                    Detail
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="pn-empty">
                                <i class="bi bi-folder2-open"></i>
                                <strong>
                                    {{ request('cari') ? 'Data penugasan tidak ditemukan' : 'Belum Ada Data Penugasan' }}
                                </strong>
                                <span>
                                    {{ request('cari') ? 'Coba gunakan kata pencarian yang berbeda.' : 'Belum ada pengaduan yang tercatat dalam penugasan.' }}
                                </span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        @if($penugasan->hasPages())
            <div class="pn-pagination">
                {{ $penugasan->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
