@extends('layouts.apppengadu')

@section('page-title', 'Edit Bukti Pengaduan')

@section('content')

<style>
    .bukti-edit-page {
        padding: 10px 0 30px;
    }

    .edit-heading {
        margin-bottom: 24px;
    }

    .edit-heading h2 {
        color: #14532d;
        font-size: 25px;
        font-weight: 750;
        margin: 0 0 6px;
    }

    .edit-heading p {
        color: #64748b;
        font-size: 14px;
        margin: 0;
    }

    .edit-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 5px 18px rgba(15, 23, 42, .05);
        max-width: 850px;
    }

    .section-title {
        color: #14532d;
        font-size: 17px;
        font-weight: 750;
        margin-bottom: 20px;
    }

    .form-group {
        margin-bottom: 21px;
    }

    .form-label {
        display: block;
        color: #334155;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .form-control {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        font-size: 14px;
        color: #1e293b;
        background: #fff;
        outline: none;
        transition: .2s;
    }

    .form-control:focus {
        border-color: #16a34a;
        box-shadow: 0 0 0 3px rgba(22, 163, 74, .12);
    }

    textarea.form-control {
        min-height: 110px;
        resize: vertical;
    }

    .current-file {
        padding: 16px;
        border: 1px solid #bbf7d0;
        background: #f0fdf4;
        border-radius: 11px;
        margin-bottom: 22px;
    }

    .current-file strong {
        display: block;
        color: #14532d;
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    .current-file small {
        display: block;
        color: #64748b;
        margin-top: 6px;
    }

    .help-text {
        display: block;
        color: #64748b;
        font-size: 12px;
        margin-top: 8px;
        line-height: 1.6;
    }

    .error-text {
        color: #dc2626;
        font-size: 12px;
        margin-top: 6px;
    }

    .alert-error {
        padding: 13px 15px;
        border-radius: 9px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .form-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 25px;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 18px;
        border: none;
        border-radius: 9px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .btn-save {
        background: #15803d;
        color: #fff;
    }

    .btn-cancel {
        background: #e2e8f0;
        color: #334155;
    }

    .btn-action:hover {
        opacity: .88;
        transform: translateY(-1px);
    }

    @media (max-width: 600px) {
        .edit-card {
            padding: 18px;
        }
    }
</style>

<div class="bukti-edit-page">

    <div class="edit-heading">
        <h2>Edit Bukti Pengaduan</h2>
        <p>Perbarui keterangan atau ganti file bukti pengaduan Anda.</p>
    </div>

    <div class="edit-card">

        <div class="section-title">Informasi File Saat Ini</div>

        <div class="current-file">
            <strong>📎 {{ $bukti->namafile }}</strong>

            <small>
                Jenis: {{ strtoupper($bukti->jenisfile ?? '-') }}
                |
                Ukuran:
                {{ $bukti->ukuranfile ? number_format($bukti->ukuranfile / 1024, 2) . ' KB' : '-' }}
            </small>
        </div>

        @if ($errors->any())
        <div class="alert-error">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul style="margin: 8px 0 0 18px; padding: 0;">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form
            action="{{ route('pengadu.pengaduan.bukti.update', [
                'idpengaduan' => $pengaduan->idpengaduan,
                'idbukti' => $bukti->idbukti
            ]) }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="file" class="form-label">
                    Ganti File Bukti (Opsional)
                </label>

                <input
                    type="file"
                    name="file"
                    id="file"
                    class="form-control"
                    accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">

                <small class="help-text">
                    Kosongkan jika tidak ingin mengganti file.
                    Format yang diperbolehkan: JPG, JPEG, PNG, PDF, DOC, DOCX.
                    Maksimal ukuran file 10 MB.
                </small>

                @error('file')
                <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="keterangan" class="form-label">
                    Keterangan Bukti
                </label>

                <textarea
                    name="keterangan"
                    id="keterangan"
                    class="form-control"
                    maxlength="255"
                    placeholder="Masukkan keterangan bukti pengaduan...">{{ old('keterangan', $bukti->keterangan) }}</textarea>

                @error('keterangan')
                <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">

                <button type="submit" class="btn-action btn-save">
                    Simpan Perubahan
                </button>

                <a
                    href="{{ route('pengadu.pengaduan.bukti.index', $pengaduan->idpengaduan) }}"
                    class="btn-action btn-cancel">
                    Batal
                </a>

            </div>

        </form>

    </div>

</div>

@endsection