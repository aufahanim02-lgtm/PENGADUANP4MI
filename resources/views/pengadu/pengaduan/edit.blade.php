@extends('layouts.apppengadu')

@section('page-title', 'Edit Pengaduan')

@section('content')

<style>
    .edit-page {
        padding: 10px 0 35px;
    }

    .edit-heading {
        margin-bottom: 25px;
    }

    .edit-heading h2 {
        color: #14532d;
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .edit-heading p {
        color: #64748b;
        font-size: 14px;
        margin: 0;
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
    }

    .alert-custom {
        padding: 14px 17px;
        border-radius: 11px;
        margin-bottom: 20px;
        font-size: 14px;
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

    .pmi-option {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 20px;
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

    @media(max-width: 768px) {
        .form-card {
            padding: 19px;
        }

        .edit-heading h2 {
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
@endphp

<div class="edit-page">

    <div class="edit-heading">
        <h2>Edit Pengaduan</h2>
        <p>
            Perbarui informasi pengaduan Anda dengan data yang benar dan lengkap.
        </p>
    </div>

    {{-- ERROR VALIDASI --}}
    @if ($errors->any())
    <div class="alert-custom alert-error">
        <strong>Periksa kembali data Anda.</strong>
        <ul class="mb-0 mt-2 ps-3">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- INFORMASI --}}
    <div class="alert-custom alert-info">
        Pengaduan hanya dapat diubah selama masih berstatus
        <strong>Menunggu Verifikasi</strong>.
    </div>

    @if ($daftarPmi->isEmpty())

    <div class="alert-custom alert-error">
        Data PMI tidak ditemukan. Silakan tambahkan data PMI terlebih dahulu.
        <div class="mt-3">
            <a href="{{ route('pengadu.pmi.create') }}"
                class="btn-custom btn-submit">
                + Tambah Data PMI
            </a>
        </div>
    </div>

    @else

    <div class="form-card">

        <form action="{{ route('pengadu.pengaduan.update', $pengaduan->idpengaduan) }}"
            method="POST">

            @csrf
            @method('PUT')

            {{-- DATA PMI --}}
            <div class="form-section">

                <div class="section-title">
                    <span class="section-number">1</span>
                    Informasi PMI
                </div>

                <div class="pmi-option">

                    <label for="idpmi" class="form-label">
                        PMI yang Mengalami Permasalahan
                        <span class="required">*</span>
                    </label>

                    <select name="idpmi"
                        id="idpmi"
                        class="form-select @error('idpmi') is-invalid @enderror"
                        required>

                        <option value="">-- Pilih Data PMI --</option>

                        @foreach ($daftarPmi as $item)
                        <option value="{{ $item->idpmi }}"
                            {{ old('idpmi', $pengaduan->idpmi) == $item->idpmi ? 'selected' : '' }}>
                            {{ $item->nama }} - NIK: {{ $item->nik }}
                        </option>
                        @endforeach

                    </select>

                    @error('idpmi')
                    <span class="invalid-feedback-custom">{{ $message }}</span>
                    @enderror

                    <div class="form-hint">
                        Anda hanya dapat memilih PMI yang terdaftar pada akun Anda.
                    </div>

                </div>

            </div>

            {{-- DATA PENGADUAN --}}
            <div class="form-section">

                <div class="section-title">
                    <span class="section-number">2</span>
                    Informasi Pengaduan
                </div>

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

                        @foreach (($kategori ?? collect()) as $item)
                        <option value="{{ $item->idkategori }}"
                            {{ old('idkategori', $pengaduan->idkategori) == $item->idkategori ? 'selected' : '' }}>
                            {{ $item->nama }}
                        </option>
                        @endforeach

                    </select>

                    @error('idkategori')
                    <span class="invalid-feedback-custom">{{ $message }}</span>
                    @enderror

                </div>

                <div class="mb-3">

                    <label for="judul" class="form-label">
                        Judul Pengaduan
                        <span class="required">*</span>
                    </label>

                    <input type="text"
                        name="judul"
                        id="judul"
                        class="form-control @error('judul') is-invalid @enderror"
                        value="{{ old('judul', $pengaduan->judul) }}"
                        maxlength="200"
                        required>

                    @error('judul')
                    <span class="invalid-feedback-custom">{{ $message }}</span>
                    @enderror

                </div>

                <div class="mb-3">

                    <label for="isi" class="form-label">
                        Kronologi atau Isi Pengaduan
                        <span class="required">*</span>
                    </label>

                    <textarea name="isi"
                        id="isi"
                        class="form-control @error('isi') is-invalid @enderror"
                        required>{{ old('isi', $pengaduan->isi) }}</textarea>

                    @error('isi')
                    <span class="invalid-feedback-custom">{{ $message }}</span>
                    @enderror

                </div>

            </div>

            {{-- WAKTU DAN LOKASI --}}
            <div class="form-section">

                <div class="section-title">
                    <span class="section-number">3</span>
                    Waktu dan Lokasi Kejadian
                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label for="tanggal" class="form-label">
                            Tanggal Pengaduan
                            <span class="required">*</span>
                        </label>

                        <input type="date"
                            name="tanggal"
                            id="tanggal"
                            class="form-control @error('tanggal') is-invalid @enderror"
                            value="{{ old('tanggal', optional($pengaduan->tanggal)->format('Y-m-d') ?? $pengaduan->tanggal) }}"
                            max="{{ now()->toDateString() }}"
                            required>

                        @error('tanggal')
                        <span class="invalid-feedback-custom">{{ $message }}</span>
                        @enderror

                    </div>

                    <div class="col-md-6 mb-3">

                        <label for="tanggalkejadian" class="form-label">
                            Tanggal Kejadian
                        </label>

                        <input type="date"
                            name="tanggalkejadian"
                            id="tanggalkejadian"
                            class="form-control @error('tanggalkejadian') is-invalid @enderror"
                            value="{{ old('tanggalkejadian', optional($pengaduan->tanggalkejadian)->format('Y-m-d') ?? $pengaduan->tanggalkejadian) }}"
                            max="{{ now()->toDateString() }}">

                        @error('tanggalkejadian')
                        <span class="invalid-feedback-custom">{{ $message }}</span>
                        @enderror

                    </div>

                </div>

                <div class="mb-3">

                    <label for="lokasikejadian" class="form-label">
                        Lokasi Kejadian
                    </label>

                    <textarea name="lokasikejadian"
                        id="lokasikejadian"
                        class="form-control @error('lokasikejadian') is-invalid @enderror"
                        placeholder="Tuliskan alamat, kota, negara, atau lokasi kejadian...">{{ old('lokasikejadian', $pengaduan->lokasikejadian) }}</textarea>

                    @error('lokasikejadian')
                    <span class="invalid-feedback-custom">{{ $message }}</span>
                    @enderror

                </div>

            </div>

            {{-- TOMBOL --}}
            <div class="form-actions">

                <a href="{{ route('pengadu.pengaduan.show', $pengaduan->idpengaduan) }}"
                    class="btn-custom btn-back">
                    Batal
                </a>

                <button type="submit" class="btn-custom btn-submit">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

    @endif

</div>

@endsection