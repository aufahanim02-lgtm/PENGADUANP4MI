@extends('layouts.appadmin')

@section('page-title', 'Edit Kategori')

@section('content')

<style>
    .kategori-page {
        padding: 10px 0 35px;
        color: #334155;
    }

    .page-heading {
        margin-bottom: 24px;
    }

    .page-heading h3 {
        color: #172554;
        font-size: 25px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .page-heading p {
        color: #64748b;
        font-size: 14px;
        margin: 0;
    }

    .form-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 3px 14px rgba(15, 23, 42, .04);
    }

    .form-card-header {
        padding: 20px 25px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }

    .form-card-header h5 {
        color: #172554;
        font-size: 16px;
        font-weight: 800;
        margin: 0;
    }

    .form-card-body {
        padding: 26px;
    }

    .info-box {
        display: flex;
        gap: 12px;
        align-items: flex-start;
        padding: 15px 17px;
        margin-bottom: 25px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 10px;
        color: #1e40af;
        font-size: 13px;
    }

    .info-box i {
        font-size: 18px;
    }

    .form-label {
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
        min-height: 44px;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        font-size: 13px;
    }

    textarea.form-control {
        min-height: 125px;
        resize: vertical;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .12);
    }

    .form-text {
        color: #94a3b8;
        font-size: 12px;
        margin-top: 7px;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        padding-top: 22px;
        margin-top: 25px;
        border-top: 1px solid #e2e8f0;
    }

    .btn-form {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 19px;
        border: none;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s;
    }

    .btn-back {
        color: #475569;
        background: #f1f5f9;
    }

    .btn-back:hover {
        color: #1e293b;
        background: #e2e8f0;
    }

    .btn-save {
        color: #fff;
        background: #2563eb;
    }

    .btn-save:hover {
        color: #fff;
        background: #1d4ed8;
    }

    @media(max-width: 576px) {
        .form-card-body {
            padding: 18px;
        }

        .page-heading h3 {
            font-size: 21px;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .form-actions .btn-form {
            width: 100%;
        }
    }
</style>

@php
$statusAktif = old('aktif', $kategori->aktif ? '1' : '0');
@endphp

<div class="kategori-page">

    {{-- HEADER --}}
    <div class="page-heading">
        <h3>Edit Kategori</h3>
        <p>Perbarui informasi kategori pengaduan P4MI.</p>
    </div>

    {{-- PESAN ERROR --}}
    @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        <strong>
            <i class="bi bi-exclamation-circle me-1"></i>
            Periksa kembali data yang dimasukkan.
        </strong>

        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>

        <button type="button" class="btn-close"
            data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- FORM CARD --}}
    <div class="form-card">

        <div class="form-card-header">
            <h5>
                <i class="bi bi-pencil-square me-2"></i>
                Formulir Edit Kategori
            </h5>
        </div>

        <div class="form-card-body">

            <div class="info-box">
                <i class="bi bi-info-circle"></i>
                <div>
                    Kamu sedang mengubah kategori
                    <strong>{{ $kategori->namakategori }}</strong>.
                    Pastikan informasi yang diperbarui sudah benar.
                </div>
            </div>

            <form action="{{ route('admin.kategori.update', $kategori->idkategori) }}"
                method="POST">

                @csrf
                @method('PUT')

                {{-- NAMA KATEGORI --}}
                <div class="mb-4">
                    <label for="namakategori" class="form-label">
                        Nama Kategori <span class="required">*</span>
                    </label>

                    <input type="text"
                        name="namakategori"
                        id="namakategori"
                        class="form-control @error('namakategori') is-invalid @enderror"
                        value="{{ old('namakategori', $kategori->namakategori) }}"
                        maxlength="100"
                        placeholder="Masukkan nama kategori"
                        required>

                    @error('namakategori')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="form-text">
                        Maksimal 100 karakter dan harus unik.
                    </div>
                </div>

                {{-- KETERANGAN --}}
                <div class="mb-4">
                    <label for="keterangan" class="form-label">
                        Keterangan
                    </label>

                    <textarea name="keterangan"
                        id="keterangan"
                        class="form-control @error('keterangan') is-invalid @enderror"
                        maxlength="1000"
                        placeholder="Masukkan keterangan kategori">{{ old('keterangan', $kategori->keterangan) }}</textarea>

                    @error('keterangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="form-text">
                        Jelaskan jenis permasalahan yang termasuk dalam kategori ini.
                    </div>
                </div>

                {{-- STATUS --}}
                <div class="mb-4">
                    <label for="aktif" class="form-label">
                        Status Kategori <span class="required">*</span>
                    </label>

                    <select name="aktif"
                        id="aktif"
                        class="form-select @error('aktif') is-invalid @enderror"
                        required>

                        <option value="1" {{ $statusAktif === '1' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="0" {{ $statusAktif === '0' ? 'selected' : '' }}>
                            Nonaktif
                        </option>

                    </select>

                    @error('aktif')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="form-text">
                        Kategori nonaktif tidak dapat digunakan untuk pengaduan baru jika controller memfilter kategori aktif.
                    </div>
                </div>

                {{-- TOMBOL --}}
                <div class="form-actions">

                    <a href="{{ route('admin.kategori.index') }}"
                        class="btn-form btn-back">
                        <i class="bi bi-arrow-left"></i>
                        Kembali
                    </a>

                    <button type="submit" class="btn-form btn-save">
                        <i class="bi bi-save"></i>
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection