@extends('layouts.appadmin')

@section('title', 'Laporan Pengaduan - P4MI')
@section('page-title', 'Laporan Pengaduan')

@section('content')

<style>
    .report-page {
        color: #334155;
        padding-bottom: 30px;
    }

    .report-heading {
        margin-bottom: 22px;
    }

    .report-heading h2 {
        font-size: 22px;
        font-weight: 750;
        color: #0f172a;
        margin-bottom: 5px;
    }

    .report-heading p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    .report-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        height: 100%;
        padding: 19px;
    }

    .report-stat {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .report-icon {
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 20px;
        flex-shrink: 0;
    }

    .report-stat small {
        color: #64748b;
        font-size: 12px;
    }

    .report-stat h3 {
        color: #0f172a;
        font-size: 23px;
        font-weight: 750;
        margin: 3px 0 0;
    }

    .report-panel {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .report-panel-header {
        padding: 19px 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .report-panel-header h5 {
        color: #0f172a;
        font-size: 15px;
        font-weight: 750;
        margin: 0 0 4px;
    }

    .report-panel-header p {
        color: #64748b;
        font-size: 12px;
        margin: 0;
    }

    .report-panel-body {
        padding: 20px;
    }

    .report-page .form-label {
        color: #475569;
        font-size: 12px;
        font-weight: 650;
    }

    .report-page .form-control,
    .report-page .form-select {
        min-height: 40px;
        border-radius: 8px;
        font-size: 13px;
    }

    .report-table {
        min-width: 950px;
        margin: 0;
    }

    .report-table thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .3px;
        padding: 14px;
        white-space: nowrap;
    }

    .report-table tbody td {
        padding: 14px;
        font-size: 13px;
        vertical-align: middle;
        border-color: #f1f5f9;
    }

    .report-status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    .st-menunggu_verifikasi {
        background: #fff7ed;
        color: #c2410c;
    }

    .st-diproses {
        background: #eff6ff;
        color: #1d4ed8;
    }

    .st-selesai {
        background: #dcfce7;
        color: #15803d;
    }

    .st-ditolak {
        background: #fee2e2;
        color: #b91c1c;
    }

    .st-lain {
        background: #f1f5f9;
        color: #475569;
    }

    .report-empty {
        padding: 45px 15px !important;
        text-align: center;
        color: #64748b;
    }

    .report-pagination {
        padding: 17px 20px;
        border-top: 1px solid #e2e8f0;
    }

    @media(max-width:768px) {
        .report-heading h2 {
            font-size: 19px;
        }

        .report-panel-body {
            padding: 15px;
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
@endphp

<div class="report-page">

    <div class="report-heading">
        <h2>Laporan Pengaduan</h2>
        <p>Rekapitulasi dan pemantauan data pengaduan berdasarkan periode dan kriteria tertentu.</p>
    </div>

    {{-- FILTER LAPORAN --}}
    <div class="report-panel">
        <div class="report-panel-header">
            <h5><i class="bi bi-funnel me-2 text-primary"></i>Filter Laporan</h5>
            <p>Tentukan kriteria untuk menampilkan laporan yang dibutuhkan.</p>
        </div>

        <div class="report-panel-body">
            <form action="{{ route('admin.laporan.index') }}" method="GET">
                <div class="row g-3">

                    <div class="col-12 col-md-6 col-lg-3">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" name="tanggalmulai" class="form-control"
                            value="{{ $validated['tanggalmulai'] ?? '' }}">
                    </div>

                    <div class="col-12 col-md-6 col-lg-3">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date" name="tanggalakhir" class="form-control"
                            value="{{ $validated['tanggalakhir'] ?? '' }}">
                    </div>

                    <div class="col-12 col-md-6 col-lg-2">
                        <label class="form-label">Kategori</label>
                        <select name="idkategori" class="form-select">
                            <option value="">Semua Kategori</option>
                            @foreach($kategori as $item)
                            <option value="{{ $item->idkategori }}"
                                @selected(($validated['idkategori'] ?? '' )==$item->idkategori)>
                                {{ $item->namakategori }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-6 col-lg-2">
                        <label class="form-label">Wilayah</label>
                        <select name="idwilayah" class="form-select">
                            <option value="">Semua Wilayah</option>
                            @foreach($wilayah as $item)
                            <option value="{{ $item->idwilayah }}"
                                @selected(($validated['idwilayah'] ?? '' )==$item->idwilayah)>
                                {{ $item->kabupaten }}, {{ $item->provinsi }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-6 col-lg-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            @foreach($statusLabel as $key => $label)
                            <option value="{{ $key }}"
                                @selected(($validated['status'] ?? '' )==$key)>
                                {{ $label }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 d-flex flex-wrap gap-2 pt-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i> Terapkan Filter
                        </button>

                        <a href="{{ route('admin.laporan.index') }}" class="btn btn-light border">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                        </a>

                        <a href="{{ route('admin.laporan.cetak', request()->query()) }}"
                            target="_blank" class="btn btn-success ms-md-auto">
                            <i class="bi bi-printer me-1"></i> Cetak Laporan
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-12 col-sm-6 col-xl">
            <div class="report-card">
                <div class="report-stat">
                    <div class="report-icon bg-primary-subtle text-primary">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                    <div>
                        <small>Total Pengaduan</small>
                        <h3>{{ number_format($totalPengaduan) }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl">
            <div class="report-card">
                <div class="report-stat">
                    <div class="report-icon bg-warning-subtle text-warning">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div>
                        <small>Menunggu</small>
                        <h3>{{ number_format($totalMenunggu) }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl">
            <div class="report-card">
                <div class="report-stat">
                    <div class="report-icon bg-info-subtle text-info">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>
                    <div>
                        <small>Diproses</small>
                        <h3>{{ number_format($totalDiproses) }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl">
            <div class="report-card">
                <div class="report-stat">
                    <div class="report-icon bg-success-subtle text-success">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div>
                        <small>Selesai</small>
                        <h3>{{ number_format($totalSelesai) }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl">
            <div class="report-card">
                <div class="report-stat">
                    <div class="report-icon bg-danger-subtle text-danger">
                        <i class="bi bi-x-circle"></i>
                    </div>
                    <div>
                        <small>Ditolak</small>
                        <h3>{{ number_format($totalDitolak) }}</h3>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- TABEL LAPORAN --}}
    <div class="report-panel">
        <div class="report-panel-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h5>Data Laporan Pengaduan</h5>
                <p>Data yang ditampilkan mengikuti filter yang diterapkan.</p>
            </div>
            <span class="badge bg-light text-dark border">
                {{ $data->total() }} data
            </span>
        </div>

        <div class="table-responsive">
            <table class="table report-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Tiket</th>
                        <th>Judul Pengaduan</th>
                        <th>Nama Pengadu</th>
                        <th>Kategori</th>
                        <th>Wilayah</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Detail</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($data as $index => $item)
                    <tr>
                        <td>{{ $data->firstItem() + $index }}</td>

                        <td class="fw-semibold text-primary">
                            {{ $item->nomor_tiket ?? '—' }}
                        </td>

                        <td>
                            <div class="fw-semibold text-dark">
                                {{ $item->judul }}
                            </div>
                        </td>

                        <td>{{ $item->pengadu->nama ?? '—' }}</td>

                        <td>{{ $item->kategori->namakategori ?? '—' }}</td>

                        <td>
                            @if($item->wilayah)
                            {{ $item->wilayah->kabupaten }},
                            {{ $item->wilayah->provinsi }}
                            @else
                            —
                            @endif
                        </td>

                        <td>
                            {{ $item->created_at?->format('d/m/Y') ?? '—' }}
                        </td>

                        <td>
                            <span class="report-status st-{{ $item->status }}">
                                {{ $statusLabel[$item->status] ?? ucwords(str_replace('_', ' ', $item->status ?? '-')) }}
                            </span>
                        </td>

                        <td>
                            <a href="{{ route('admin.pengaduan.show', $item->idpengaduan) }}"
                                class="btn btn-sm btn-outline-primary"
                                title="Lihat detail">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="report-empty">
                            <i class="bi bi-folder2-open fs-2 d-block mb-2"></i>
                            <strong>Tidak Ada Data Laporan</strong>
                            <div class="small mt-1">Belum ada pengaduan yang sesuai dengan filter.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($data->hasPages())
        <div class="report-pagination">
            {{ $data->links() }}
        </div>
        @endif
    </div>

</div>

@endsection