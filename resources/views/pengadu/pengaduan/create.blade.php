@extends('layouts.apppengadu')

@section('page-title', 'Buat Pengaduan')

@section('content')

<style>
    .create-page {
        padding: 10px 0 35px;
    }

    .create-heading {
        margin-bottom: 25px;
    }

    .create-heading h2 {
        color: #14532d;
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .create-heading p {
        color: #64748b;
        font-size: 14px;
        margin: 0;
        line-height: 1.6;
    }

    .form-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 28px;
        box-shadow: 0 8px 25px rgba(15, 23, 42, .05);
    }

    .form-section {
        margin-bottom: 28px;
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #14532d;
        font-size: 16px;
        font-weight: 800;
        padding-bottom: 13px;
        margin-bottom: 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .section-number {
        width: 29px;
        height: 29px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: #dcfce7;
        color: #166534;
        font-size: 13px;
        font-weight: 800;
        flex-shrink: 0;
    }

    .form-label {
        display: block;
        color: #334155;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .required {
        color: #dc2626;
    }

    .form-control,
    .form-select {
        width: 100%;
        min-height: 46px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 10px 13px;
        color: #334155;
        font-size: 14px;
        background-color: #fff;
        transition: .2s;
    }

    textarea.form-control {
        min-height: 130px;
        resize: vertical;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #16a34a;
        box-shadow: 0 0 0 3px rgba(22, 163, 74, .12);
        outline: none;
    }

    .form-hint {
        color: #64748b;
        font-size: 12px;
        margin-top: 7px;
        line-height: 1.5;
    }

    .alert-custom {
        padding: 14px 17px;
        border-radius: 11px;
        margin-bottom: 20px;
        font-size: 14px;
        line-height: 1.6;
    }

    .alert-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    .alert-info {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #166534;
    }

    .alert-warning {
        background: #fffbeb;
        border: 1px solid #fde68a;
        color: #92400e;
    }

    .pmi-option {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 12px;
        padding: 17px;
        margin-bottom: 20px;
    }

    .empty-category {
        color: #92400e;
        font-size: 13px;
        margin-top: 8px;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }

    .btn-custom {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 44px;
        padding: 11px 20px;
        border-radius: 10px;
        text-decoration: none;
        border: none;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .btn-submit {
        color: #fff;
        background: #15803d;
    }

    .btn-submit:hover {
        background: #166534;
        color: #fff;
        transform: translateY(-1px);
    }

    .btn-submit:disabled {
        opacity: .6;
        cursor: not-allowed;
        transform: none;
    }

    .btn-back {
        color: #475569;
        background: #f1f5f9;
    }

    .btn-back:hover {
        background: #e2e8f0;
        color: #334155;
    }

    .invalid-feedback-custom {
        display: block;
        color: #dc2626;
        font-size: 12px;
        margin-top: 6px;
    }

    .form-control.is-invalid,
    .form-select.is-invalid {
        border-color: #dc2626;
    }

    @media(max-width: 768px) {
        .form-card {
            padding: 19px;
        }

        .create-heading h2 {
            font-size: 21px;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .btn-custom {
            width: 100%;
        }
    }
</style>

@php
    $daftarPmi = $pmi ?? collect();
    $daftarKategori = $kategori ?? collect();
@endphp

<div class="create-page">

    {{-- JUDUL HALAMAN --}}
    <div class="create-heading">
        <h2>Buat Pengaduan Baru</h2>
        <p>
            Sampaikan permasalahan yang Anda alami agar dapat ditindaklanjuti oleh Petugas P4MI.
        </p>
    </div>

    {{-- NOTIFIKASI ERROR --}}
    @if ($errors->any())
        <div class="alert-custom alert-error">
            <strong>Pengaduan belum dapat disimpan.</strong>

            <ul class="mb-0 mt-2 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- NOTIFIKASI SESSION --}}
    @if (session('success'))
        <div class="alert-custom alert-info">
            {{ session('success') }}
        </div>
    @endif

    @if (session('warning'))
        <div class="alert-custom alert-warning">
            {{ session('warning') }}
        </div>
    @endif

    {{-- CEK DATA PMI --}}
    @if ($daftarPmi->isEmpty())

        <div class="alert-custom alert-info">
            <strong>Data PMI belum tersedia.</strong>

            <p class="mb-3 mt-2">
                Anda harus menambahkan data PMI terlebih dahulu sebelum membuat pengaduan.
            </p>

            <a href="{{ route('pengadu.pmi.create') }}"
                class="btn-custom btn-submit">
                + Tambah Data PMI
            </a>
        </div>

    @else

        <div class="form-card">

            <form action="{{ route('pengadu.pengaduan.store') }}"
                method="POST">

                @csrf

                {{-- INFORMASI PMI --}}
                <div class="form-section">

                    <div class="section-title">
                        <span class="section-number">1</span>
                        Informasi PMI
                    </div>

                    <div class="pmi-option">

                        <label for="idpmi" class="form-label">
                            Pilih PMI yang Mengalami Permasalahan
                            <span class="required">*</span>
                        </label>

                        <select name="idpmi"
                            id="idpmi"
                            class="form-select @error('idpmi') is-invalid @enderror"
                            required>

                            <option value="">-- Pilih Data PMI --</option>

                            @foreach ($daftarPmi as $item)
                                <option value="{{ $item->idpmi }}"
                                    {{ old('idpmi') == $item->idpmi ? 'selected' : '' }}>
                                    {{ $item->nama }} - NIK: {{ $item->nik }}
                                </option>
                            @endforeach

                        </select>

                        @error('idpmi')
                            <span class="invalid-feedback-custom">
                                {{ $message }}
                            </span>
                        @enderror

                        <div class="form-hint">
                            Pilih data PMI yang berkaitan dengan permasalahan yang ingin Anda laporkan.
                        </div>

                    </div>

                </div>

                {{-- INFORMASI PENGADUAN --}}
                <div class="form-section">

                    <div class="section-title">
                        <span class="section-number">2</span>
                        Informasi Pengaduan
                    </div>

                    {{-- KATEGORI --}}
                    <div class="mb-3">

                        <label for="idkategori" class="form-label">
                            Kategori Pengaduan
                            <span class="required">*</span>
                        </label>

                        <select name="idkategori"
                            id="idkategori"
                            class="form-select @error('idkategori') is-invalid @enderror"
                            required>

                            <option value="">-- Pilih Kategori --</option>

                            @foreach ($daftarKategori as $item)
                                <option value="{{ $item->idkategori }}"
                                    {{ old('idkategori') == $item->idkategori ? 'selected' : '' }}>
                                    {{ $item->namakategori }}
                                </option>
                            @endforeach

                        </select>

                        @error('idkategori')
                            <span class="invalid-feedback-custom">
                                {{ $message }}
                            </span>
                        @enderror

                        @if ($daftarKategori->isEmpty())
                            <div class="empty-category">
                                Kategori pengaduan belum tersedia. Silakan hubungi administrator.
                            </div>
                        @endif

                    </div>

                    {{-- JUDUL --}}
                    <div class="mb-3">

                        <label for="judul" class="form-label">
                            Judul Pengaduan
                            <span class="required">*</span>
                        </label>

                        <input type="text"
                            name="judul"
                            id="judul"
                            class="form-control @error('judul') is-invalid @enderror"
                            value="{{ old('judul') }}"
                            maxlength="200"
                            placeholder="Contoh: Permasalahan Gaji Belum Dibayarkan"
                            required>

                        @error('judul')
                            <span class="invalid-feedback-custom">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>

                    {{-- ISI PENGADUAN --}}
                    <div class="mb-3">

                        <label for="isi" class="form-label">
                            Kronologi atau Isi Pengaduan
                            <span class="required">*</span>
                        </label>

                        <textarea name="isi"
                            id="isi"
                            class="form-control @error('isi') is-invalid @enderror"
                            placeholder="Jelaskan permasalahan yang dialami secara lengkap, jelas, dan sesuai fakta..."
                            required>{{ old('isi') }}</textarea>

                        @error('isi')
                            <span class="invalid-feedback-custom">
                                {{ $message }}
                            </span>
                        @enderror

                        <div class="form-hint">
                            Jelaskan kejadian secara berurutan agar Petugas lebih mudah memahami permasalahan.
                        </div>

                    </div>

                </div>

                {{-- WAKTU DAN LOKASI --}}
                <div class="form-section">

                    <div class="section-title">
                        <span class="section-number">3</span>
                        Waktu dan Lokasi Kejadian
                    </div>

                    <div class="row">

                        {{-- TANGGAL PENGADUAN --}}
                        <div class="col-md-6 mb-3">

                            <label for="tanggal" class="form-label">
                                Tanggal Pengaduan
                                <span class="required">*</span>
                            </label>

                            <input type="date"
                                name="tanggal"
                                id="tanggal"
                                class="form-control @error('tanggal') is-invalid @enderror"
                                value="{{ old('tanggal', now()->toDateString()) }}"
                                max="{{ now()->toDateString() }}"
                                required>

                            @error('tanggal')
                                <span class="invalid-feedback-custom">
                                    {{ $message }}
                                </span>
                            @enderror

                            <div class="form-hint">
                                Tanggal pengaduan dibuat.
                            </div>

                        </div>

                        {{-- TANGGAL KEJADIAN --}}
                        <div class="col-md-6 mb-3">

                            <label for="tanggalkejadian" class="form-label">
                                Tanggal Kejadian
                            </label>

                            <input type="date"
                                name="tanggalkejadian"
                                id="tanggalkejadian"
                                class="form-control @error('tanggalkejadian') is-invalid @enderror"
                                value="{{ old('tanggalkejadian') }}"
                                max="{{ old('tanggal', now()->toDateString()) }}">

                            @error('tanggalkejadian')
                                <span class="invalid-feedback-custom">
                                    {{ $message }}
                                </span>
                            @enderror

                            <div class="form-hint">
                                Isi jika tanggal kejadian diketahui.
                            </div>

                        </div>

                    </div>

                    {{-- LOKASI --}}
                    <div class="mb-3">

                        <label for="lokasikejadian" class="form-label">
                            Lokasi Kejadian
                        </label>

                        <textarea name="lokasikejadian"
                            id="lokasikejadian"
                            class="form-control @error('lokasikejadian') is-invalid @enderror"
                            placeholder="Tuliskan alamat, kota, negara, atau lokasi tempat kejadian...">{{ old('lokasikejadian') }}</textarea>

                        @error('lokasikejadian')
                            <span class="invalid-feedback-custom">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>

                </div>

                {{-- TOMBOL --}}
                <div class="form-actions">

                    <a href="{{ route('pengadu.pengaduan.index') }}"
                        class="btn-custom btn-back">
                        Kembali
                    </a>

                    <button type="submit"
                        class="btn-custom btn-submit"
                        {{ $daftarKategori->isEmpty() ? 'disabled' : '' }}>
                        Kirim Pengaduan
                    </button>

                </div>

            </form>

        </div>

    @endif

</div>

@endsection
