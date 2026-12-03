@extends('layouts.apppengadu')

@section('page-title', 'Unggah Bukti Pengaduan')

@section('content')

<style>
    .bukti-create {
        padding: 10px 0 30px;
    }

    .create-heading {
        margin-bottom: 24px;
    }

    .create-heading h2 {
        color: #14532d;
        font-size: 25px;
        font-weight: 750;
        margin: 0 0 6px;
    }

    .create-heading p {
        color: #64748b;
        font-size: 14px;
        margin: 0;
    }

    .create-card {
        max-width: 850px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 5px 18px rgba(15, 23, 42, .05);
    }

    .info-box {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 11px;
        padding: 16px;
        margin-bottom: 24px;
    }

    .info-box strong {
        display: block;
        color: #14532d;
        font-size: 14px;
        margin-bottom: 7px;
    }

    .info-box p {
        color: #475569;
        font-size: 13px;
        margin: 0;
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
    }

    .form-control:focus {
        border-color: #16a34a;
        box-shadow: 0 0 0 3px rgba(22, 163, 74, .12);
    }

    textarea.form-control {
        min-height: 110px;
        resize: vertical;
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
    }

    @media (max-width: 600px) {
        .create-card {
            padding: 18px;
        }
    }
</style>

<div class="bukti-create">

    <div class="create-heading">
        <h2>Unggah Bukti Pengaduan</h2>
        <p>Tambahkan dokumen atau foto sebagai bukti pendukung pengaduan Anda.</p>
    </div>

    <div class="create-card">

        <div class="info-box">
            <strong>Informasi Pengaduan</strong>

            <p>
                Nomor Tiket:
                <b>{{ $pengaduan->nomor_tiket ?? '-' }}</b>
            </p>

            <p style="margin-top: 5px;">
                Judul:
                <b>{{ $pengaduan->judul ?? '-' }}</b>
            </p>
        </div>

        @if ($errors->any())
        <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:13px 15px;border-radius:9px;margin-bottom:20px;font-size:13px;">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul style="margin:8px 0 0 18px;padding:0;">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form
            action="{{ route('pengadu.pengaduan.bukti.store', $pengaduan->idpengaduan) }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label for="file" class="form-label">
                    Pilih File Bukti <span style="color:#dc2626;">*</span>
                </label>

                <input
                    type="file"
                    name="file"
                    id="file"
                    class="form-control"
                    accept=".jpg,.jpeg,.png,.pdf,.doc,.docx"
                    required>

                <small class="help-text">
                    Format: JPG, JPEG, PNG, PDF, DOC, DOCX.
                    Ukuran maksimal 10 MB.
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
                    placeholder="Jelaskan isi atau tujuan bukti yang diunggah...">{{ old('keterangan') }}</textarea>

                @error('keterangan')
                <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">

                <button type="submit" class="btn-action btn-save">
                    Unggah Bukti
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