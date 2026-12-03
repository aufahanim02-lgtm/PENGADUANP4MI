@extends('layouts.appetugas')

@section('page-title', 'Tambah Dokumentasi')

@section('content')

<style>
    .bukti-page {
        padding: 8px 0 30px;
    }

    .back-link {
        display: inline-block;
        color: #475569;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .page-heading {
        margin-bottom: 22px;
    }

    .page-heading h2 {
        font-size: 23px;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 6px;
    }

    .page-heading p {
        font-size: 13px;
        color: #64748b;
        margin: 0;
    }

    .form-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .card-heading {
        padding: 18px 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .card-heading h3 {
        font-size: 16px;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 5px;
    }

    .card-heading p {
        color: #64748b;
        font-size: 12px;
        margin: 0;
    }

    .card-body {
        padding: 22px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .info-item span {
        display: block;
        color: #64748b;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .info-item strong {
        color: #334155;
        font-size: 14px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        color: #334155;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .required {
        color: #dc2626;
    }

    .form-control {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13px;
        color: #334155;
        box-sizing: border-box;
        background: #fff;
    }

    .form-control:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
    }

    textarea.form-control {
        min-height: 110px;
        resize: vertical;
    }

    .help-text {
        color: #64748b;
        font-size: 11px;
        margin-top: 7px;
    }

    .upload-box {
        border: 2px dashed #cbd5e1;
        border-radius: 10px;
        padding: 25px;
        text-align: center;
        background: #f8fafc;
    }

    .upload-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #dbeafe;
        color: #2563eb;
        border-radius: 50%;
        margin: 0 auto 12px;
        font-size: 22px;
    }

    .upload-box input {
        width: 100%;
        font-size: 12px;
        margin-top: 12px;
    }

    .file-preview {
        display: none;
        margin-top: 12px;
        padding: 10px;
        border-radius: 7px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    .alert {
        padding: 13px 16px;
        border-radius: 8px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .alert-danger {
        background: #fee2e2;
        color: #991b1b;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 25px;
    }

    .btn {
        padding: 11px 18px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        border: none;
        cursor: pointer;
    }

    .btn-primary {
        background: #1d4ed8;
        color: #fff;
    }

    .btn-primary:hover {
        background: #1e40af;
        color: #fff;
    }

    .btn-secondary {
        background: #f1f5f9;
        color: #475569;
    }

    .btn-secondary:hover {
        background: #e2e8f0;
        color: #334155;
    }

    @media(max-width: 650px) {
        .info-grid {
            grid-template-columns: 1fr;
        }

        .card-body {
            padding: 16px;
        }

        .form-actions {
            flex-direction: column;
        }

        .form-actions .btn {
            text-align: center;
        }
    }
</style>

<div class="bukti-page">

    <a href="{{ route('petugas.pengaduan.bukti.index', $pengaduan->idpengaduan) }}"
        class="back-link">
        ← Kembali ke Dokumentasi
    </a>

    <div class="page-heading">
        <h2>Tambah Dokumentasi</h2>
        <p>Unggah foto atau dokumen hasil kegiatan penanganan pengaduan.</p>
    </div>

    @if($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali data berikut:</strong>
        <ul style="margin:8px 0 0;padding-left:20px;">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- INFORMASI PENGADUAN --}}
    <div class="form-card">
        <div class="card-heading">
            <h3>Informasi Pengaduan</h3>
            <p>Dokumentasi akan dihubungkan dengan pengaduan berikut.</p>
        </div>

        <div class="card-body">
            <div class="info-grid">
                <div class="info-item">
                    <span>Nomor Tiket</span>
                    <strong>{{ $pengaduan->nomor_tiket ?? '-' }}</strong>
                </div>

                <div class="info-item">
                    <span>Judul Pengaduan</span>
                    <strong>{{ $pengaduan->judul ?? '-' }}</strong>
                </div>

                <div class="info-item">
                    <span>Nama Pengadu</span>
                    <strong>{{ $pengaduan->pengadu->nama ?? '-' }}</strong>
                </div>

                <div class="info-item">
                    <span>Status</span>
                    <strong>{{ ucwords(str_replace('_', ' ', $pengaduan->status ?? '-')) }}</strong>
                </div>
            </div>
        </div>
    </div>

    {{-- FORM DOKUMENTASI --}}
    <div class="form-card">
        <div class="card-heading">
            <h3>Form Dokumentasi Penanganan</h3>
            <p>Lengkapi informasi file dokumentasi yang akan disimpan.</p>
        </div>

        <div class="card-body">

            <form action="{{ route('petugas.pengaduan.bukti.store', $pengaduan->idpengaduan) }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="form-group">
                    <label for="file">
                        File Dokumentasi <span class="required">*</span>
                    </label>

                    <div class="upload-box">
                        <div class="upload-icon">↑</div>
                        <strong style="font-size:13px;color:#334155;">
                            Pilih file dokumentasi
                        </strong>

                        <p style="font-size:11px;color:#64748b;margin:5px 0;">
                            Foto kegiatan atau dokumen hasil penanganan
                        </p>

                        <input type="file"
                            name="file"
                            id="file"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.pdf"
                            required>

                        <div class="file-preview" id="filePreview"></div>
                    </div>

                    <div class="help-text">
                        Format JPG, JPEG, PNG, PDF. Maksimal ukuran file 10 MB.
                    </div>
                </div>

                <div class="form-group">
                    <label for="keterangan">Keterangan Dokumentasi</label>

                    <textarea name="keterangan"
                        id="keterangan"
                        class="form-control"
                        placeholder="Contoh: Dokumentasi kegiatan mediasi dengan pihak perusahaan...">{{ old('keterangan') }}</textarea>

                    <div class="help-text">
                        Jelaskan kegiatan atau tujuan dari dokumentasi yang diunggah.
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('petugas.pengaduan.bukti.index', $pengaduan->idpengaduan) }}"
                        class="btn btn-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Dokumentasi
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>

<script>
    document.getElementById('file').addEventListener('change', function() {
        const preview = document.getElementById('filePreview');

        if (this.files.length > 0) {
            preview.style.display = 'block';
            preview.textContent = 'File dipilih: ' + this.files[0].name;
        } else {
            preview.style.display = 'none';
            preview.textContent = '';
        }
    });
</script>

@endsection