@extends('layouts.apppengadu')

@section('page-title', 'Data PMI')

@section('content')

<style>
    .pmi-page {
        padding: 8px 0 30px;
        color: #1e293b;
    }

    .pmi-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }

    .pmi-heading h4 {
        font-size: 23px;
        font-weight: 800;
        margin: 0 0 6px;
        color: #123d35;
    }

    .pmi-heading p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }

    .btn-tambah-pmi {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 17px;
        background: #11765d;
        color: white;
        border-radius: 10px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        transition: .2s;
    }

    .btn-tambah-pmi:hover {
        background: #0d604b;
        color: white;
        transform: translateY(-2px);
    }

    .pmi-stat-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 17px;
        margin-bottom: 23px;
    }

    .pmi-stat-card {
        display: flex;
        align-items: center;
        gap: 15px;
        background: white;
        border: 1px solid #e5eee9;
        border-radius: 15px;
        padding: 19px;
        box-shadow: 0 4px 15px rgba(15, 70, 55, .045);
    }

    .pmi-stat-icon {
        width: 49px;
        height: 49px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        font-size: 21px;
    }

    .stat-total {
        color: #11765d;
        background: #e1f5ed;
    }

    .stat-aktif {
        color: #15803d;
        background: #dcfce7;
    }

    .stat-nonaktif {
        color: #d97706;
        background: #fef3c7;
    }

    .pmi-stat-info small {
        display: block;
        color: #64748b;
        font-size: 12px;
        margin-bottom: 4px;
    }

    .pmi-stat-info strong {
        display: block;
        color: #123d35;
        font-size: 24px;
        font-weight: 800;
        line-height: 1.2;
    }

    .pmi-panel {
        background: white;
        border: 1px solid #e5eee9;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(15, 70, 55, .045);
        overflow: hidden;
    }

    .pmi-panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        padding: 20px;
        border-bottom: 1px solid #edf2ef;
    }

    .pmi-panel-header h5 {
        font-size: 16px;
        font-weight: 800;
        color: #123d35;
        margin: 0 0 5px;
    }

    .pmi-panel-header p {
        font-size: 12px;
        color: #94a3b8;
        margin: 0;
    }

    .pmi-search {
        display: flex;
        gap: 8px;
        width: min(100%, 350px);
    }

    .pmi-search input {
        min-width: 0;
        flex: 1;
        padding: 10px 13px;
        border: 1px solid #dbe5df;
        border-radius: 9px;
        font-size: 13px;
        outline: none;
    }

    .pmi-search input:focus {
        border-color: #11765d;
        box-shadow: 0 0 0 3px rgba(17, 118, 93, .09);
    }

    .btn-cari {
        border: none;
        padding: 0 15px;
        border-radius: 9px;
        background: #11765d;
        color: white;
        font-size: 13px;
        font-weight: 700;
    }

    .btn-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 12px;
        border: 1px solid #dbe5df;
        border-radius: 9px;
        color: #64748b;
        text-decoration: none;
        font-size: 13px;
    }

    .pmi-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .pmi-table {
        width: 100%;
        min-width: 950px;
        border-collapse: collapse;
        margin: 0;
    }

    .pmi-table thead th {
        padding: 14px 15px;
        background: #f6faf8;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .4px;
        border-bottom: 1px solid #e8efeb;
        white-space: nowrap;
    }

    .pmi-table tbody td {
        padding: 15px;
        border-bottom: 1px solid #edf2ef;
        vertical-align: middle;
        font-size: 12px;
        color: #475569;
    }

    .pmi-table tbody tr:last-child td {
        border-bottom: none;
    }

    .pmi-table tbody tr:hover {
        background: #fbfefc;
    }

    .pmi-number {
        color: #94a3b8;
        font-weight: 700;
    }

    .pmi-name {
        color: #123d35;
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 4px;
    }

    .pmi-subtext {
        color: #94a3b8;
        font-size: 11px;
    }

    .pmi-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .status-aktif {
        background: #dcfce7;
        color: #15803d;
    }

    .status-nonaktif {
        background: #fef3c7;
        color: #b45309;
    }

    .pmi-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 7px 9px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
        border: none;
        transition: .2s;
        white-space: nowrap;
    }

    .btn-edit {
        background: #e0f2fe;
        color: #0369a1;
    }

    .btn-edit:hover {
        background: #bae6fd;
        color: #075985;
    }

    .btn-hapus {
        background: #fee2e2;
        color: #dc2626;
    }

    .btn-hapus:hover {
        background: #fecaca;
        color: #b91c1c;
    }

    .pmi-empty {
        text-align: center;
        padding: 55px 20px !important;
    }

    .pmi-empty i {
        display: block;
        font-size: 40px;
        color: #a7c9ba;
        margin-bottom: 12px;
    }

    .pmi-empty strong {
        display: block;
        color: #123d35;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .pmi-empty span {
        color: #94a3b8;
        font-size: 12px;
    }

    .pmi-pagination {
        padding: 17px 20px;
        border-top: 1px solid #edf2ef;
    }

    .pmi-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .pmi-pagination p {
        margin: 0;
        font-size: 12px;
        color: #64748b;
    }

    .pmi-alert {
        border: none;
        border-radius: 10px;
        padding: 13px 16px;
        font-size: 13px;
        margin-bottom: 18px;
    }

    @media(max-width: 768px) {
        .pmi-stat-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .pmi-stat-card {
            padding: 13px;
            gap: 10px;
        }

        .pmi-stat-icon {
            width: 40px;
            height: 40px;
            font-size: 17px;
        }

        .pmi-stat-info strong {
            font-size: 20px;
        }

        .pmi-panel-header {
            align-items: flex-start;
        }

        .pmi-search {
            width: 100%;
        }
    }

    @media(max-width: 480px) {
        .pmi-heading h4 {
            font-size: 20px;
        }

        .pmi-stat-grid {
            grid-template-columns: 1fr;
        }

        .btn-tambah-pmi {
            width: 100%;
        }
    }
</style>

<div class="pmi-page">

    {{-- HEADER HALAMAN --}}
    <div class="pmi-heading">
        <div>
            <h4>Data Pekerja Migran Indonesia</h4>
            <p>Kelola dan pantau data PMI yang terdaftar pada akun Anda.</p>
        </div>

        <a href="{{ route('pengadu.pmi.create') }}" class="btn-tambah-pmi">
            <i class="bi bi-plus-circle"></i>
            Tambah Data PMI
        </a>
    </div>

    {{-- PESAN SUKSES --}}
    @if(session('success'))
    <div class="alert alert-success pmi-alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}
    </div>
    @endif

    {{-- PESAN ERROR --}}
    @if(session('error'))
    <div class="alert alert-danger pmi-alert">
        <i class="bi bi-exclamation-circle-fill me-2"></i>
        {{ session('error') }}
    </div>
    @endif

    {{-- STATISTIK --}}
    <div class="pmi-stat-grid">

        <div class="pmi-stat-card">
            <div class="pmi-stat-icon stat-total">
                <i class="bi bi-people-fill"></i>
            </div>
            <div class="pmi-stat-info">
                <small>Total Data PMI</small>
                <strong>{{ $jumlahPmi }}</strong>
            </div>
        </div>

        <div class="pmi-stat-card">
            <div class="pmi-stat-icon stat-aktif">
                <i class="bi bi-person-check-fill"></i>
            </div>
            <div class="pmi-stat-info">
                <small>PMI Aktif</small>
                <strong>{{ $jumlahAktif }}</strong>
            </div>
        </div>

        <div class="pmi-stat-card">
            <div class="pmi-stat-icon stat-nonaktif">
                <i class="bi bi-person-dash-fill"></i>
            </div>
            <div class="pmi-stat-info">
                <small>PMI Nonaktif</small>
                <strong>{{ $jumlahNonaktif }}</strong>
            </div>
        </div>

    </div>

    {{-- TABEL DATA PMI --}}
    <div class="pmi-panel">

        <div class="pmi-panel-header">

            <div>
                <h5>
                    <i class="bi bi-table me-2 text-success"></i>
                    Daftar Data PMI
                </h5>
                <p>Informasi pekerja migran yang telah Anda daftarkan.</p>
            </div>

            <form action="{{ route('pengadu.pmi.index') }}"
                method="GET"
                class="pmi-search">

                <input
                    type="text"
                    name="cari"
                    value="{{ request('cari') }}"
                    placeholder="Cari nama, NIK, negara...">

                <button type="submit" class="btn-cari">
                    <i class="bi bi-search"></i>
                    Cari
                </button>

                @if(request('cari'))
                <a href="{{ route('pengadu.pmi.index') }}"
                    class="btn-reset"
                    title="Reset pencarian">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
                @endif

            </form>

        </div>

        <div class="pmi-table-wrapper">

            <table class="pmi-table">

                <thead>
                    <tr>
                        <th width="55">No.</th>
                        <th>Identitas PMI</th>
                        <th>NIK</th>
                        <th>Jenis Kelamin</th>
                        <th>Negara</th>
                        <th>Perusahaan</th>
                        <th>No. HP</th>
                        <th>Status</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($data as $index => $pmi)

                    <tr>

                        <td>
                            <span class="pmi-number">
                                {{ $data->firstItem() + $index }}
                            </span>
                        </td>

                        <td>
                            <div class="pmi-name">
                                {{ $pmi->nama }}
                            </div>
                            <div class="pmi-subtext">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $pmi->tanggallahir
                                        ? \Carbon\Carbon::parse($pmi->tanggallahir)->format('d-m-Y')
                                        : 'Tanggal lahir belum diisi' }}
                            </div>
                        </td>

                        <td>
                            {{ $pmi->nik ?: '-' }}
                        </td>

                        <td>
                            @if($pmi->jeniskelamin === 'L')
                            Laki-laki
                            @elseif($pmi->jeniskelamin === 'P')
                            Perempuan
                            @else
                            {{ $pmi->jeniskelamin ?: '-' }}
                            @endif
                        </td>

                        <td>
                            <i class="bi bi-globe2 text-success me-1"></i>
                            {{ $pmi->negara->namnegara ?? '-' }}
                        </td>

                        <td>
                            {{ $pmi->perusahaan->namaperusahaan ?? '-' }}
                        </td>

                        <td>
                            {{ $pmi->nohp ?: '-' }}
                        </td>

                        <td>
                            @if($pmi->statuspmi === 'aktif')
                            <span class="pmi-status status-aktif">
                                <i class="bi bi-check-circle-fill"></i>
                                Aktif
                            </span>
                            @else
                            <span class="pmi-status status-nonaktif">
                                <i class="bi bi-dash-circle-fill"></i>
                                Nonaktif
                            </span>
                            @endif
                        </td>

                        <td>
                            <div class="pmi-actions">

                                <a href="{{ route('pengadu.pmi.edit', $pmi->idpmi) }}"
                                    class="btn-action btn-edit"
                                    title="Edit data PMI">
                                    <i class="bi bi-pencil-square"></i>
                                    Edit
                                </a>

                                <form action="{{ route('pengadu.pmi.destroy', $pmi->idpmi) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus data PMI ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="btn-action btn-hapus"
                                        title="Hapus data PMI">
                                        <i class="bi bi-trash3"></i>
                                        Hapus
                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="9" class="pmi-empty">

                            <i class="bi bi-person-vcard"></i>

                            <strong>
                                @if(request('cari'))
                                Data PMI Tidak Ditemukan
                                @else
                                Belum Ada Data PMI
                                @endif
                            </strong>

                            <span>
                                @if(request('cari'))
                                Coba gunakan kata kunci pencarian lainnya.
                                @else
                                Silakan tambahkan data PMI terlebih dahulu.
                                @endif
                            </span>

                            @if(!request('cari'))
                            <div class="mt-3">
                                <a href="{{ route('pengadu.pmi.create') }}"
                                    class="btn-tambah-pmi">
                                    <i class="bi bi-plus-circle"></i>
                                    Tambah Data PMI
                                </a>
                            </div>
                            @endif

                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($data->hasPages() || $data->total() > 0)
        <div class="pmi-pagination">
            {{ $data->links() }}
        </div>
        @endif

    </div>

</div>

@endsection