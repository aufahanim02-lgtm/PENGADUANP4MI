
@extends('layouts.appadmin')

@section('page-title', 'Edit Data Negara')

@section('content')

<style>
    .negara-form-page {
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

    .form-section-title {
        color: #172554;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .form-section-description {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 22px;
    }

    .form-label {
        color: #334155;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .form-control,
    .form-select {
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        padding: 11px 13px;
        min-height: 46px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
    }

    .form-text {
        color: #64748b;
        font-size: 12px;
    }

    .required {
        color: #dc2626;
    }

    .form-info {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        color: #1e40af;
        border-radius: 10px;
        padding: 13px 16px;
        font-size: 13px;
        margin-bottom: 25px;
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

    @media(max-width: 576px) {
        .form-card {
            padding: 20px;
        }

        .form-heading h3 {
            font-size: 22px;
        }
    }
</style>

<div class="negara-form-page">

    <div class="form-heading">
        <h3>Edit Data Negara</h3>
        <p>Perbarui informasi negara yang sudah terdaftar di sistem.</p>
    </div>

    <div class="form-card">

        <div class="form-info">
            <i class="bi bi-info-circle me-2"></i>
            Periksa kembali perubahan data sebelum menyimpan pembaruan.
        </div>

        <div class="mb-4">
            <div class="form-section-title">
                <i class="bi bi-globe2 text-primary me-2"></i>
                Informasi Negara
            </div>

            <div class="form-section-description">
                Perbarui nama negara, kode ISO, dan status negara.
            </div>
        </div>

        <form action="{{ route('admin.negara.update', $negara->idnegara) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">
                        Nama Negara <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="namnegara"
                        class="form-control @error('namnegara') is-invalid @enderror"
                        value="{{ old('namnegara', $negara->namnegara) }}"
                        placeholder="Masukkan nama negara"
                        maxlength="100"
                        required>

                    @error('namnegara')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Kode ISO 2 <span class="text-muted">(Opsional)</span>
                    </label>

                    <input
                        type="text"
                        name="kodeiso2"
                        class="form-control text-uppercase @error('kodeiso2') is-invalid @enderror"
                        value="{{ old('kodeiso2', $negara->kodeiso2) }}"
                        placeholder="Contoh: MY"
                        maxlength="2">

                    <div class="form-text">
                        Kode negara internasional yang terdiri dari dua huruf.
                    </div>

                    @error('kodeiso2')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Status Negara <span class="required">*</span>
                    </label>

                    <select
                        name="aktif"
                        class="form-select @error('aktif') is-invalid @enderror"
                        required>

                        <option value="">-- Pilih Status --</option>

                        <option value="1"
                            {{ old('aktif', (string) $negara->aktif) == '1' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="0"
                            {{ old('aktif', (string) $negara->aktif) == '0' ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>

                    </select>

                    @error('aktif')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2 flex-wrap">

                <a href="{{ route('admin.negara.index') }}" class="btn-kembali">
                    <i class="bi bi-arrow-left me-1"></i>
                    Batal
                </a>

                <button type="submit" class="btn-simpan">
                    <i class="bi bi-check-circle me-1"></i>
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
