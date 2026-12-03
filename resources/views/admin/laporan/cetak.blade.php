<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pengaduan P4MI</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #1e293b;
            font-size: 12px;
            margin: 25px;
        }

        .print-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-bottom: 20px;
        }

        .print-actions button,
        .print-actions a {
            border: 0;
            border-radius: 5px;
            padding: 9px 14px;
            font-size: 12px;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-print {
            background: #166534;
            color: white;
        }

        .btn-back {
            background: #e2e8f0;
            color: #334155;
        }

        .report-header {
            text-align: center;
            border-bottom: 2px solid #1e293b;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }

        .report-header h2 {
            font-size: 18px;
            margin: 0 0 5px;
            text-transform: uppercase;
        }

        .report-header h3 {
            font-size: 15px;
            margin: 0 0 5px;
        }

        .report-header p {
            margin: 0;
            font-size: 11px;
        }

        .report-info {
            margin-bottom: 17px;
            line-height: 1.8;
        }

        .report-info strong {
            display: inline-block;
            min-width: 125px;
        }

        .summary {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 17px;
        }

        .summary-item {
            border: 1px solid #cbd5e1;
            padding: 8px 12px;
            min-width: 110px;
            border-radius: 5px;
        }

        .summary-item span {
            display: block;
            color: #64748b;
            font-size: 10px;
            margin-bottom: 4px;
        }

        .summary-item strong {
            font-size: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #cbd5e1;
            padding: 8px 7px;
            text-align: left;
            vertical-align: top;
            line-height: 1.5;
        }

        th {
            background: #f1f5f9;
            text-align: center;
            font-size: 10px;
            text-transform: uppercase;
        }

        td {
            font-size: 10px;
        }

        .text-center {
            text-align: center;
        }

        .report-footer {
            margin-top: 25px;
            text-align: right;
            line-height: 1.6;
        }

        .signature-space {
            height: 65px;
        }

        @page {
            size: landscape;
            margin: 12mm;
        }

        @media print {
            body {
                margin: 0;
            }

            .print-actions {
                display: none !important;
            }

            thead {
                display: table-header-group;
            }

            tr {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body>

    @php
    $statusLabel = [
    'menunggu_verifikasi' => 'Menunggu Verifikasi',
    'diproses' => 'Diproses',
    'selesai' => 'Selesai',
    'ditolak' => 'Ditolak',
    ];

    $jumlahMenunggu = $data->where('status', 'menunggu_verifikasi')->count();
    $jumlahDiproses = $data->where('status', 'diproses')->count();
    $jumlahSelesai = $data->where('status', 'selesai')->count();
    $jumlahDitolak = $data->where('status', 'ditolak')->count();
    @endphp

    <div class="print-actions">
        <a href="{{ route('admin.laporan.index', $validated) }}" class="btn-back">
            Kembali
        </a>

        <button type="button" class="btn-print" onclick="window.print()">
            Cetak Laporan
        </button>
    </div>

    <div class="report-header">
        <h2>Laporan Data Pengaduan</h2>
        <h3>Pelaksana Teknis P4MI</h3>
        <p>Rekapitulasi Data Pengaduan Pekerja Migran Indonesia</p>
    </div>

    <div class="report-info">
        <div>
            <strong>Periode Tanggal</strong>:
            {{ !empty($validated['tanggalmulai']) ? \Carbon\Carbon::parse($validated['tanggalmulai'])->format('d/m/Y') : 'Semua tanggal' }}
            sampai
            {{ !empty($validated['tanggalakhir']) ? \Carbon\Carbon::parse($validated['tanggalakhir'])->format('d/m/Y') : 'Semua tanggal' }}
        </div>

        <div>
            <strong>Kategori</strong>:
            @if(!empty($validated['idkategori']))
            {{ \App\Models\ModelKategori::find($validated['idkategori'])?->namakategori ?? 'Tidak ditemukan' }}
            @else
            Semua kategori
            @endif
        </div>

        <div>
            <strong>Wilayah</strong>:
            @if(!empty($validated['idwilayah']))
            @php
            $wilayahCetak = \App\Models\ModelWilayah::find($validated['idwilayah']);
            @endphp
            {{ $wilayahCetak ? $wilayahCetak->kabupaten . ', ' . $wilayahCetak->provinsi : 'Tidak ditemukan' }}
            @else
            Semua wilayah
            @endif
        </div>

        <div>
            <strong>Status</strong>:
            {{ !empty($validated['status']) ? ($statusLabel[$validated['status']] ?? $validated['status']) : 'Semua status' }}
        </div>

        <div>
            <strong>Tanggal Dicetak</strong>:
            {{ now()->translatedFormat('d F Y, H:i') }} WIB
        </div>
    </div>

    <div class="summary">
        <div class="summary-item">
            <span>Total Pengaduan</span>
            <strong>{{ number_format($data->count()) }}</strong>
        </div>

        <div class="summary-item">
            <span>Menunggu Verifikasi</span>
            <strong>{{ number_format($jumlahMenunggu) }}</strong>
        </div>

        <div class="summary-item">
            <span>Diproses</span>
            <strong>{{ number_format($jumlahDiproses) }}</strong>
        </div>

        <div class="summary-item">
            <span>Selesai</span>
            <strong>{{ number_format($jumlahSelesai) }}</strong>
        </div>

        <div class="summary-item">
            <span>Ditolak</span>
            <strong>{{ number_format($jumlahDitolak) }}</strong>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:35px;">No.</th>
                <th>Nomor Tiket</th>
                <th>Judul Pengaduan</th>
                <th>Nama Pengadu</th>
                <th>Kategori</th>
                <th>Wilayah</th>
                <th>Tanggal Pengaduan</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($data as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>

                <td>{{ $item->nomor_tiket ?? '—' }}</td>

                <td>{{ $item->judul ?? '—' }}</td>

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

                <td class="text-center">
                    {{ $item->created_at?->format('d/m/Y') ?? '—' }}
                </td>

                <td>
                    {{ $statusLabel[$item->status] ?? ucwords(str_replace('_', ' ', $item->status ?? '-')) }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">
                    Tidak ada data pengaduan sesuai filter.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="report-footer">
        <p>Dicetak pada {{ now()->translatedFormat('d F Y') }}</p>
        <p>Petugas / Administrator,</p>
        <div class="signature-space"></div>
        <strong>( ........................................ )</strong>
    </div>

</body>

</html>