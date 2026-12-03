@extends('layouts.appetugas')

@section('page-title', 'Data Pengaduan')

@section('content')

<style>
    .pengaduan-page {
        padding: 10px 0 30px;
    }

    /* HEADER */
    .pengaduan-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 24px;
    }

    .pengaduan-heading h3 {
        color: #172b4d;
        font-weight: 750;
        font-size: 25px;
        margin: 0 0 6px;
    }

    .pengaduan-heading p {
        color: #718096;
        font-size: 13px;
        margin: 0;
    }

    /* STATISTIK */
    .statistik-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 24px;
    }

    .stat-card {
        background: #fff;
        border: 1px solid #e8edf4;
        border-radius: 14px;
        padding: 18px;
        min-width: 0;
        box-shadow: 0 4px 14px rgba(20, 40, 80, .04);
        transition: all .25s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 22px rgba(20, 40, 80, .09);
    }

    .stat-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .stat-card h4 {
        color: #172b4d;
        font-size: 27px;
        font-weight: 800;
        margin: 0 0 6px;
    }

    .stat-card p {
        color: #718096;
        font-size: 12px;
        font-weight: 600;
        margin: 0;
        line-height: 1.5;
    }

    .stat-icon {
        width: 45px;
        height: 45px;
        min-width: 45px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .stat-icon svg {
        width: 23px;
        height: 23px;
    }

    .stat-total .stat-icon {
        background: #eaf2ff;
        color: #2563eb;
    }

    .stat-waiting .stat-icon {
        background: #fff6df;
        color: #d69e00;
    }

    .stat-process .stat-icon {
        background: #e8f3ff;
        color: #1672c4;
    }

    .stat-done .stat-icon {
        background: #e6f8ef;
        color: #15945b;
    }

    .stat-rejected .stat-icon {
        background: #ffeded;
        color: #dc3545;
    }

    /* FILTER */
    .filter-card,
    .table-card {
        background: #fff;
        border: 1px solid #e8edf4;
        border-radius: 13px;
        box-shadow: 0 3px 12px rgba(20, 40, 80, .035);
    }

    .filter-card {
        padding: 18px;
        margin-bottom: 20px;
    }

    .filter-title {
        color: #263b5a;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 13px;
    }

    .filter-card .form-control,
    .filter-card .form-select {
        min-height: 42px;
        border-radius: 8px;
        border-color: #dce3ed;
        font-size: 13px;
    }

    .filter-card .form-control:focus,
    .filter-card .form-select:focus {
        border-color: #4c8bf5;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
    }

    .btn-filter {
        background: #2563eb;
        color: #fff;
        border: none;
        border-radius: 8px;
        min-height: 42px;
        padding: 0 18px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-filter:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .btn-reset {
        background: #f1f5f9;
        color: #475569;
        border-radius: 8px;
        min-height: 42px;
        padding: 9px 15px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn-reset:hover {
        background: #e2e8f0;
        color: #1e293b;
    }

    /* TABEL */
    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding: 18px 20px;
        border-bottom: 1px solid #edf0f5;
    }

    .table-header h5 {
        color: #172b4d;
        font-size: 15px;
        font-weight: 750;
        margin: 0;
    }

    .table-header span {
        color: #8793a5;
        font-size: 12px;
    }

    .table-responsive {
        border-radius: 0 0 13px 13px;
    }

    .table-pengaduan {
        margin: 0;
        white-space: nowrap;
    }

    .table-pengaduan thead th {
        background: #f8fafd;
        color: #64748b;
        font-size: 11px;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 14px 16px;
        border-bottom: 1px solid #e8edf4;
    }

    .table-pengaduan tbody td {
        padding: 15px 16px;
        vertical-align: middle;
        color: #475569;
        font-size: 12px;
        border-bottom: 1px solid #f0f2f6;
    }

    .table-pengaduan tbody tr:last-child td {
        border-bottom: none;
    }

    .table-pengaduan tbody tr:hover {
        background: #f9fbff;
    }

    .ticket-number {
        color: #2563eb;
        font-size: 11px;
        font-weight: 750;
        margin-bottom: 5px;
    }

    .complaint-title {
        color: #263b5a;
        font-weight: 700;
        font-size: 12px;
        max-width: 230px;
        white-space: normal;
        line-height: 1.5;
    }

    .complainant-name {
        color: #334155;
        font-weight: 650;
        margin-bottom: 4px;
    }

    .sub-text {
        color: #94a3b8;
        font-size: 11px;
    }

    /* STATUS */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 750;
    }

    .status-menunggu {
        background: #fff6df;
        color: #a87500;
    }

    .status-diproses {
        background: #e8f3ff;
        color: #1768b0;
    }

    .status-selesai {
        background: #e6f8ef;
        color: #12804e;
    }

    .status-ditolak {
        background: #ffeded;
        color: #c53030;
    }

    /* TOMBOL DETAIL */
    .btn-detail {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 12px;
        background: #edf4ff;
        color: #2563eb;
        border-radius: 7px;
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
        transition: .2s;
    }

    .btn-detail:hover {
        background: #2563eb;
        color: #fff;
    }

    /* DATA KOSONG */
    .empty-state {
        padding: 55px 20px !important;
        text-align: center;
        white-space: normal;
    }

    .empty-icon {
        width: 65px;
        height: 65px;
        margin: 0 auto 15px;
        background: #f1f5f9;
        color: #94a3b8;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .empty-icon svg {
        width: 30px;
        height: 30px;
    }

    .empty-state h6 {
        color: #334155;
        font-weight: 750;
        margin-bottom: 6px;
    }

    .empty-state p {
        color: #94a3b8;
        font-size: 12px;
        margin: 0;
    }

    /* PAGINATION */
    .pagination {
        margin: 0;
    }

    .pagination .page-link {
        color: #2563eb;
        border-radius: 6px;
        margin: 0 2px;
        font-size: 12px;
    }

    .pagination .active .page-link {
        background: #2563eb;
        border-color: #2563eb;
        color: #fff;
    }

    .pagination-info {
        color: #94a3b8;
        font-size: 12px;
    }

    /* RESPONSIVE */
    @media(max-width: 1100px) {
        .statistik-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media(max-width: 650px) {
        .statistik-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .stat-card {
            padding: 13px;
        }

        .stat-card h4 {
            font-size: 23px;
        }

        .stat-icon {
            width: 38px;
            height: 38px;
            min-width: 38px;
        }

        .pengaduan-heading h3 {
            font-size: 21px;
        }

        .table-header {
            padding: 15px;
        }
    }
</style>

<div class="pengaduan-page">

    {{-- HEADER --}}
    <div class="pengaduan-heading">
        <div>
            <h3>Data Pengaduan</h3>
            <p>
                Kelola, periksa, dan verifikasi pengaduan
                yang ditugaskan kepada Anda.
            </p>
        </div>
    </div>

    {{-- ALERT --}}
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

    {{-- STATISTIK --}}
    <div class="statistik-grid">

        {{-- TOTAL --}}
        <div class="stat-card stat-total">
            <div class="stat-content">
                <div>
                    <h4>{{ $totalPengaduan }}</h4>
                    <p>Total Pengaduan</p>
                </div>
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <path d="M14 2v6h6M8 13h8M8 17h8" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- MENUNGGU --}}
        <div class="stat-card stat-waiting">
            <div class="stat-content">
                <div>
                    <h4>{{ $totalMenunggu }}</h4>
                    <p>Menunggu Verifikasi</p>
                </div>
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- DIPROSES --}}
        <div class="stat-card stat-process">
            <div class="stat-content">
                <div>
                    <h4>{{ $totalDiproses }}</h4>
                    <p>Sedang Diproses</p>
                </div>
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 7v5h-5" />
                        <path d="M4 17v-5h5" />
                        <path d="M5.6 9A7 7 0 0 1 17 5l3 2" />
                        <path d="M18.4 15A7 7 0 0 1 7 19l-3-2" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- SELESAI --}}
        <div class="stat-card stat-done">
            <div class="stat-content">
                <div>
                    <h4>{{ $totalSelesai }}</h4>
                    <p>Pengaduan Selesai</p>
                </div>
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9" />
                        <path d="m8 12 3 3 5-6" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- DITOLAK --}}
        <div class="stat-card stat-rejected">
            <div class="stat-content">
                <div>
                    <h4>{{ $totalDitolak }}</h4>
                    <p>Pengaduan Ditolak</p>
                </div>
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9" />
                        <path d="m9 9 6 6m0-6-6 6" />
                    </svg>
                </div>
            </div>
        </div>

    </div>


    {{-- FILTER DAN PENCARIAN --}}
    <div class="filter-card">

        <div class="d-flex align-items-center gap-2 mb-3">
            <div style="width:38px;height:38px;background:#eaf2ff;color:#2563eb;border-radius:10px;display:flex;align-items:center;justify-content:center;">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8" />
                    <path d="m21 21-4.35-4.35" />
                </svg>
            </div>

            <div>
                <div style="font-size:15px;font-weight:750;color:#172b4d;">
                    Cari Pengaduan
                </div>
                <div style="font-size:12px;color:#94a3b8;">
                    Temukan data pengaduan berdasarkan kata kunci dan status.
                </div>
            </div>
        </div>

        <form action="{{ route('petugas.pengaduan.index') }}" method="GET">
            <div class="row g-3 align-items-end">

                {{-- PENCARIAN --}}
                <div class="col-lg-6 col-md-6">
                    <label class="form-label fw-semibold"
                        style="font-size:12px;color:#475569;">
                        Kata Kunci Pencarian
                    </label>

                    <div class="position-relative">
                        <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#94a3b8;display:flex;">
                            <svg width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round">
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.35-4.35" />
                            </svg>
                        </span>

                        <input
                            type="search"
                            name="cari"
                            class="form-control"
                            style="height:46px;padding-left:43px;border-radius:9px;"
                            placeholder="Cari nomor tiket, judul, atau nama pengadu..."
                            value="{{ request('cari') }}">
                    </div>
                </div>

                {{-- FILTER STATUS --}}
                <div class="col-lg-3 col-md-3">
                    <label class="form-label fw-semibold"
                        style="font-size:12px;color:#475569;">
                        Filter Status
                    </label>

                    <select
                        name="status"
                        class="form-select"
                        style="height:46px;border-radius:9px;">
                        <option value="">Semua Status</option>

                        <option value="menunggu_verifikasi"
                            {{ request('status') == 'menunggu_verifikasi' ? 'selected' : '' }}>
                            Menunggu Verifikasi
                        </option>

                        <option value="diproses"
                            {{ request('status') == 'diproses' ? 'selected' : '' }}>
                            Sedang Diproses
                        </option>

                        <option value="selesai"
                            {{ request('status') == 'selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>

                        <option value="ditolak"
                            {{ request('status') == 'ditolak' ? 'selected' : '' }}>
                            Ditolak
                        </option>
                    </select>
                </div>

                {{-- TOMBOL --}}
                <div class="col-lg-3 col-md-3">
                    <div class="d-flex gap-2">
                        <button type="submit"
                            class="btn-filter flex-grow-1 d-flex align-items-center justify-content-center gap-2"
                            style="height:46px;">
                            <svg width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round">
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.35-4.35" />
                            </svg>
                            Cari
                        </button>

                        <a href="{{ route('petugas.pengaduan.index') }}"
                            class="btn-reset d-flex align-items-center justify-content-center gap-2"
                            style="height:46px;padding:0 14px;"
                            title="Reset pencarian">
                            <svg width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                                <path d="M3 3v5h5" />
                            </svg>
                            Reset
                        </a>
                    </div>
                </div>

            </div>
        </form>

        {{-- INFORMASI PENCARIAN --}}
        @if(request()->filled('cari') || request()->filled('status'))
        <div class="mt-3 pt-3 border-top d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div style="font-size:12px;color:#64748b;">
                <span style="color:#2563eb;font-weight:700;">Hasil filter:</span>

                @if(request()->filled('cari'))
                Kata kunci
                <strong>"{{ request('cari') }}"</strong>
                @endif

                @if(request()->filled('status'))
                <span class="ms-1">
                    Status:
                    <strong>{{ ucwords(str_replace('_', ' ', request('status'))) }}</strong>
                </span>
                @endif
            </div>

            <a href="{{ route('petugas.pengaduan.index') }}"
                style="font-size:12px;color:#2563eb;text-decoration:none;font-weight:650;">
                Hapus semua filter
            </a>
        </div>
        @endif

    </div>


    {{-- TABEL PENGADUAN --}}
    <div class="table-card">

        <div class="table-header">
            <h5>Daftar Pengaduan</h5>

            <span>
                Menampilkan {{ $pengaduan->count() }}
                dari {{ $pengaduan->total() }} data
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-pengaduan align-middle">

                <thead>
                    <tr>
                        <th width="55">No.</th>
                        <th>Nomor Tiket / Pengaduan</th>
                        <th>Nama Pengadu</th>
                        <th>Nama PMI</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th width="110" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($pengaduan as $item)
                    <tr>
                        <td>
                            {{ $pengaduan->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <div class="ticket-number">
                                {{ $item->nomor_tiket ?? 'Belum ada nomor tiket' }}
                            </div>
                            <div class="complaint-title">
                                {{ $item->judul }}
                            </div>
                        </td>

                        <td>
                            <div class="complainant-name">
                                {{ $item->pengadu->nama ?? '-' }}
                            </div>
                            <div class="sub-text">
                                {{ $item->pengadu->nohp ?? '-' }}
                            </div>
                        </td>

                        <td>
                            {{ $item->pmi->nama ?? '-' }}
                        </td>

                        <td>
                            {{ $item->kategori->namakategori ?? '-' }}
                        </td>

                        <td>
                            {{ $item->tanggal
                                    ? \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y')
                                    : '-' }}
                        </td>

                        <td>
                            @if($item->status === 'menunggu_verifikasi')
                            <span class="status-badge status-menunggu">
                                Menunggu
                            </span>
                            @elseif($item->status === 'diproses')
                            <span class="status-badge status-diproses">
                                Diproses
                            </span>
                            @elseif($item->status === 'selesai')
                            <span class="status-badge status-selesai">
                                Selesai
                            </span>
                            @elseif($item->status === 'ditolak')
                            <span class="status-badge status-ditolak">
                                Ditolak
                            </span>
                            @else
                            <span class="status-badge status-menunggu">
                                {{ ucfirst($item->status) }}
                            </span>
                            @endif
                        </td>

                        <td class="text-center">
                            <a
                                href="{{ route('petugas.pengaduan.show', $item->idpengaduan) }}"
                                class="btn-detail"
                                title="Lihat Detail">
                                Detail
                            </a>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="8" class="empty-state">
                            <div class="empty-icon">
                                <svg viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.7"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 7h6l2 2h10v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                    <path d="M3 7V5a2 2 0 0 1 2-2h4l2 2" />
                                </svg>
                            </div>

                            <h6>Belum Ada Data Pengaduan</h6>

                            <p>
                                @if(request()->filled('cari') || request()->filled('status'))
                                Tidak ditemukan pengaduan yang sesuai dengan pencarian atau filter.
                                @else
                                Belum ada pengaduan yang ditugaskan kepada Anda.
                                @endif
                            </p>
                        </td>
                    </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($pengaduan->hasPages())
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-3 border-top">

            <div class="pagination-info">
                Menampilkan {{ $pengaduan->firstItem() ?? 0 }}
                sampai {{ $pengaduan->lastItem() ?? 0 }}
                dari {{ $pengaduan->total() }} pengaduan
            </div>

            <div>
                {{ $pengaduan->links() }}
            </div>

        </div>
        @endif

    </div>

</div>

@endsection