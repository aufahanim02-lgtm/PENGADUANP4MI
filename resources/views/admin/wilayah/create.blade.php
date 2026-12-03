@extends('layouts.appadmin')

@section('page-title', 'Tambah Data Wilayah')

@section('content')

<style>
    .wilayah-form-page {
        padding: 10px 0 30px;
    }

    .form-heading {
        margin-bottom: 24px;
    }

    .form-heading h3 {
        color: #172554;
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .form-heading p {
        color: #64748b;
        margin: 0;
    }

    .form-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(15, 23, 42, .05);
    }

    .form-label {
        color: #334155;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .form-control {
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        padding: 11px 13px;
        min-height: 46px;
    }

    .form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
    }

    .form-text {
        color: #64748b;
        font-size: 12px;
    }

    .btn-simpan {
        background: #2563eb;
        color: white;
        border: none;
        border-radius: 9px;
        padding: 11px 20px;
        font-weight: 700;
    }

    .btn-simpan:hover {
        background: #1d4ed8;
        color: white;
    }

    .btn-kembali {
        background: #f1f5f9;
        color: #334155;
        border-radius: 9px;
        padding: 11px 20px;
        font-weight: 700;
        text-decoration: none;
    }

    .btn-kembali:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    .required {
        color: #dc2626;
    }

    .form-info {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 10px;
        padding: 13px 16px;
        color: #1e40af;
        font-size: 13px;
        margin-bottom: 24px;
    }

    @media (max-width: 576px) {
        .form-card {
            padding: 20px;
        }

        .form-heading h3 {
            font-size: 22px;
        }
    }
</style>

<div class="wilayah-form-page">

    <div class="form-heading">
        <h3>Tambah Data Wilayah</h3>
        <p>Masukkan data provinsi, kabupaten, dan kecamatan baru.</p>
    </div>

    <div class="form-card">

        <div class="form-info">
            <i class="bi bi-info-circle me-2"></i>
            Lengkapi seluruh informasi wilayah yang bertanda bintang (*).
        </div>

        <form action="{{ route('admin.wilayah.store') }}" method="POST">
            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">
                        Provinsi <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="provinsi"
                        class="form-control @error('provinsi') is-invalid @enderror"
                        value="{{ old('provinsi', 'Aceh') }}"
                        placeholder="Masukkan nama provinsi"
                        maxlength="100"
                        required>

                    @error('provinsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Kabupaten/Kota <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="kabupaten"
                        class="form-control @error('kabupaten') is-invalid @enderror"
                        value="{{ old('kabupaten', 'Aceh Tamiang') }}"
                        placeholder="Masukkan nama kabupaten atau kota"
                        maxlength="100"
                        required>

                    @error('kabupaten')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Kecamatan <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="kecamatan"
                        class="form-control @error('kecamatan') is-invalid @enderror"
                        value="{{ old('kecamatan') }}"
                        placeholder="Masukkan nama kecamatan"
                        maxlength="100"
                        required>

                    @error('kecamatan')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2 flex-wrap">

                <a href="{{ route('admin.wilayah.index') }}" class="btn-kembali">
                    <i class="bi bi-arrow-left me-1"></i>
                    Batal
                </a>

                <button type="submit" class="btn-simpan">
                    <i class="bi bi-plus-circle me-1"></i>
                    Simpan Data
                </button>

            </div>

        </form>

    </div>
</div>

@endsection