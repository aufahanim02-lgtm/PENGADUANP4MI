
@extends('layouts.appadmin')

@section('page-title', 'Data Tindak Lanjut')

@section('content')

<style>
    .tl-page {
        padding: 10px 0 35px;
        color: #334155;
    }

    .tl-page * {
        box-sizing: border-box;
    }

    /* HEADER */
    .tl-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .tl-heading h3 {
        color: #172554;
        font-size: 25px;
        font-weight: 800;
        margin: 0 0 7px;
    }

    .tl-heading p {
        color: #64748b;
        margin: 0;
        font-size: 14px;
    }

    .tl-heading-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 13px;
        font-size: 23px;
        flex-shrink: 0;
    }

    /* ALERT */
    .tl-alert {
        padding: 13px 16px;
        border-radius: 11px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    /* STATISTIK */
    .tl-stat-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 25px;
    }

    .tl-stat {
        position: relative;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 15px;
        padding: 20px;
        min-height: 125px;
        box-shadow: 0 4px 15px rgba(15, 23, 42, .035);
        transition: .2s ease;
    }

    .tl-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, .07);
    }

    .tl-stat-icon {
        position: absolute;
        top: 19px;
        right: 19px;
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 19px;
    }

    .tl-stat-label {
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 12px;
        padding-right: 45px;
    }

    .tl-stat-number {
        color: #172554;
        font-size: 29px;
        font-weight: 800;
        line-height: 1.2;
    }

    .tl-stat-description {
        color: #94a3b8;
        font-size: 11px;
        margin-top: 7px;
    }

    /* CARD TABEL */
    .tl-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, .035);
        overflow: hidden;
    }

    .tl-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 21px 23px;
        border-bottom: 1px solid #e2e8f0;
    }

    .tl-card-header h5 {
        color: #172554;
        font-weight: 800;
        margin: 0 0 5px;
        font-size: 16px;
    }

    .tl-card-header p {
        color: #64748b;
        font-size: 12px;
        margin: 0;
    }

    .tl-total-label {
        background: #eff6ff;
        color: #1d4ed8;
        padding: 7px 11px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* FILTER */
    .tl-filter {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 18px 23px;
        border-bottom: 1px solid #f1f5f9;
        flex-wrap: wrap;
    }

    .tl-search {
        position: relative;
        flex: 1;
        min-width: 230px;
    }

    .tl-search i {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 15px;
    }

    .tl-filter input,
    .tl-filter select {
        min-height: 43px;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        padding: 9px 12px;
        outline: none;
        font-size: 12px;
        color: #334155;
        background: #fff;
        transition: .2s;
    }

    .tl-filter input {
        width: 100%;
        padding-left: 38px;
    }

    .tl-filter select {
        min-width: 155px;
        cursor: pointer;
    }

    .tl-filter input:focus,
    .tl-filter select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .09);
    }

    .tl-btn {
        min-height: 42px;
        border: 0;
        border-radius: 9px;
        padding: 10px 16px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        cursor: pointer;
        transition: .2s;
        white-space: nowrap;
    }

    .tl-btn-primary {
        background: #1d4ed8;
        color: #fff;
    }

    .tl-btn-primary:hover {
        background: #1e40af;
        color: #fff;
    }

    .tl-btn-reset {
        background: #f1f5f9;
        color: #475569;
    }

    .tl-btn-reset:hover {
        background: #e2e8f0;
        color: #172554;
    }

    /* INFORMASI HASIL */
    .tl-result-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 14px 23px;
        color: #64748b;
        font-size: 12px;
    }

    .tl-result-info strong {
        color: #172554;
    }

    /* TABEL */
    .tl-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .tl-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1050px;
    }

    .tl-table th {
        background: #f8fafc;
        color: #64748b;
        padding: 14px 16px;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .55px;
        font-weight: 800;
        text-align: left;
        white-space: nowrap;
        border-top: 1px solid #f1f5f9;
    }

    .tl-table td {
        padding: 16px;
        border-top: 1px solid #f1f5f9;
        color: #334155;
        font-size: 12px;
        vertical-align: middle;
    }

    .tl-table tbody tr {
        transition: background .15s;
    }

    .tl-table tbody tr:hover {
        background: #f8fafc;
    }

    .tl-number {
        color: #94a3b8;
        font-weight: 700;
    }

    .tl-ticket {
        color: #1d4ed8;
        font-weight: 800;
        margin-bottom: 5px;
        white-space: nowrap;
    }

    .tl-main-text {
        color: #172554;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .tl-sub-text {
        color: #94a3b8;
        font-size: 11px;
        line-height: 1.5;
    }

    .tl-description {
        max-width: 210px;
        color: #64748b;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .tl-date {
        white-space: nowrap;
        color: #475569;
        font-weight: 600;
    }

    /* STATUS */
    .tl-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .tl-status::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .tl-diproses {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .tl-selesai {
        background: #dcfce7;
        color: #15803d;
    }

    .tl-ditolak {
        background: #fee2e2;
        color: #b91c1c;
    }

    .tl-status-lain {
        background: #f1f5f9;
        color: #475569;
    }

    /* AKSI */
    .tl-action {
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
        transition: .2s;
        white-space: nowrap;
    }

    .tl-action:hover {
        background: #1d4ed8;
        color: white;
    }

    /* EMPTY */
    .tl-empty {
        text-align: center;
        padding: 55px 20px !important;
        color: #94a3b8 !important;
    }

    .tl-empty i {
        display: block;
        font-size: 35px;
        color: #cbd5e1;
        margin-bottom: 12px;
    }

    .tl-empty strong {
        display: block;
        color: #475569;
        font-size: 14px;
        margin-bottom: 5px;
    }

    /* PAGINATION */
    .tl-pagination {
        padding: 18px 23px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: flex-end;
    }

    .tl-pagination nav {
        margin: 0;
    }

    .tl-pagination p {
        margin-bottom: 0;
    }

    /* RESPONSIVE */
    @media(max-width: 1000px) {
        .tl-stat-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 650px) {
        .tl-heading h3 {
            font-size: 21px;
        }

        .tl-stat-grid {
            gap: 10px;
        }

        .tl-stat {
            padding: 16px;
            min-height: 115px;
        }

        .tl-stat-number {
            font-size: 25px;
        }

        .tl-stat-icon {
            width: 36px;
            height: 36px;
            top: 15px;
            right: 15px;
        }

        .tl-card-header {
            padding: 17px;
        }

        .tl-filter {
            padding: 15px;
        }

        .tl-search {
            flex-basis: 100%;
        }

        .tl-filter select {
            flex: 1;
            min-width: 0;
        }

        .tl-result-info {
            padding: 13px 16px;
        }

        .tl-pagination {
            padding: 15px;
        }
    }

    @media(max-width: 400px) {
        .tl-stat-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="tl-page">

    {{-- HEADER --}}
    <div class="tl-heading">
        <div>
            <h3>Data Tindak Lanjut</h3>
            <p>Pantau dan lihat seluruh riwayat penanganan pengaduan PMI.</p>
        </div>

        <div class="tl-heading-icon">
            <i class="bi bi-clipboard2-check"></i>
        </div>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="tl-alert alert alert-success">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="tl-alert alert alert-danger">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="tl-stat-grid">

        <div class="tl-stat">
            <div class="tl-stat-icon" style="background:#dbeafe;color:#1d4ed8;">
                <i class="bi bi-clock-history"></i>
            </div>

            <div class="tl-stat-label">Total Tindak Lanjut</div>
            <div class="tl-stat-number">{{ $jumlahTindaklanjut }}</div>
            <div class="tl-stat-description">Seluruh riwayat penanganan</div>
        </div>

        <div class="tl-stat">
            <div class="tl-stat-icon" style="background:#e0f2fe;color:#0284c7;">
                <i class="bi bi-arrow-repeat"></i>
            </div>

            <div class="tl-stat-label">Sedang Diproses</div>
            <div class="tl-stat-number">{{ $jumlahDiproses }}</div>
            <div class="tl-stat-description">Penanganan masih berlangsung</div>
        </div>

        <div class="tl-stat">
            <div class="tl-stat-icon" style="background:#dcfce7;color:#16a34a;">
                <i class="bi bi-check-circle"></i>
            </div>

            <div class="tl-stat-label">Selesai</div>
            <div class="tl-stat-number">{{ $jumlahSelesai }}</div>
            <div class="tl-stat-description">Penanganan telah diselesaikan</div>
        </div>

        <div class="tl-stat">
            <div class="tl-stat-icon" style="background:#fee2e2;color:#dc2626;">
                <i class="bi bi-x-circle"></i>
            </div>

            <div class="tl-stat-label">Ditolak</div>
            <div class="tl-stat-number">{{ $jumlahDitolak }}</div>
            <div class="tl-stat-description">Penanganan berstatus ditolak</div>
        </div>

    </div>

    {{-- TABEL --}}
    <div class="tl-card">

        <div class="tl-card-header">
            <div>
                <h5>Riwayat Tindak Lanjut Pengaduan</h5>
                <p>Daftar tindakan penanganan yang dilakukan oleh petugas.</p>
            </div>

            <span class="tl-total-label">
                <i class="bi bi-database me-1"></i>
                {{ number_format($jumlahTindaklanjut, 0, ',', '.') }} Data
            </span>
        </div>

        {{-- PENCARIAN DAN FILTER --}}
        <form action="{{ route('admin.tindaklanjut.index') }}"
              method="GET"
              class="tl-filter">

            <div class="tl-search">
                <i class="bi bi-search"></i>

                <input
                    type="text"
                    name="cari"
                    placeholder="Cari tiket, judul, pengadu, atau petugas..."
                    value="{{ request('cari') }}"
                >
            </div>

            <select name="status">
                <option value="">Semua Status</option>

                <option value="diproses" {{ request('status') === 'diproses' ? 'selected' : '' }}>
                    Sedang Diproses
                </option>

                <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>
                    Selesai
                </option>

                <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>
                    Ditolak
                </option>
            </select>

            <button type="submit" class="tl-btn tl-btn-primary">
                <i class="bi bi-search"></i>
                Cari
            </button>

            <a href="{{ route('admin.tindaklanjut.index') }}" class="tl-btn tl-btn-reset">
                <i class="bi bi-arrow-counterclockwise"></i>
                Reset
            </a>

        </form>

        {{-- INFORMASI HASIL --}}
        <div class="tl-result-info">
            <div>
                Menampilkan
                <strong>{{ $data->firstItem() ?? 0 }}–{{ $data->lastItem() ?? 0 }}</strong>
                dari
                <strong>{{ $data->total() }}</strong>
                data
            </div>

            @if(request('cari') || request('status'))
                <div>
                    <i class="bi bi-funnel"></i>
                    Filter aktif
                </div>
            @endif
        </div>

        {{-- TABEL DATA --}}
        <div class="tl-table-wrap">

            <table class="tl-table">

                <thead>
                    <tr>
                        <th width="55">No</th>
                        <th>Informasi Pengaduan</th>
                        <th>Nama Pengadu</th>
                        <th>Petugas</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($data as $item)

                        <tr>

                            <td>
                                <span class="tl-number">
                                    {{ $data->firstItem() + $loop->index }}
                                </span>
                            </td>

                            <td>
                                <div class="tl-ticket">
                                    {{ $item->pengaduan->nomor_tiket ?? '-' }}
                                </div>

                                <div class="tl-sub-text">
                                    {{ $item->pengaduan->judul ?? 'Pengaduan tidak tersedia' }}
                                </div>
                            </td>

                            <td>
                                <div class="tl-main-text">
                                    {{ $item->pengaduan->pengadu->nama ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <div class="tl-main-text">
                                    {{ $item->petugas->nama ?? 'Belum ditentukan' }}
                                </div>
                            </td>

                            <td>
                                <div class="tl-description">
                                    {{ \Illuminate\Support\Str::limit($item->keterangan ?: 'Tidak ada keterangan', 65) }}
                                </div>
                            </td>

                            <td>
                                @if($item->status === 'diproses')
                                    <span class="tl-status tl-diproses">
                                        Diproses
                                    </span>
                                @elseif($item->status === 'selesai')
                                    <span class="tl-status tl-selesai">
                                        Selesai
                                    </span>
                                @elseif($item->status === 'ditolak')
                                    <span class="tl-status tl-ditolak">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="tl-status tl-status-lain">
                                        {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="tl-date">
                                    {{ $item->tanggal ? $item->tanggal->format('d/m/Y') : '-' }}
                                </div>
                            </td>

                            <td>
                                <a
                                    href="{{ route('admin.tindaklanjut.show', $item->idtindaklanjut) }}"
                                    class="tl-action"
                                >
                                    <i class="bi bi-eye"></i>
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="tl-empty">
                                <i class="bi bi-folder2-open"></i>

                                <strong>
                                    @if(request('cari') || request('status'))
                                        Data tidak ditemukan
                                    @else
                                        Belum Ada Data Tindak Lanjut
                                    @endif
                                </strong>

                                <span>
                                    @if(request('cari') || request('status'))
                                        Coba ubah kata pencarian atau filter status.
                                    @else
                                        Belum terdapat riwayat penanganan pengaduan.
                                    @endif
                                </span>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($data->hasPages())
            <div class="tl-pagination">
                {{ $data->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
