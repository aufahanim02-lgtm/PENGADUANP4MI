@extends('layouts.appetugas')

@section('page-title', 'Edit Dokumentasi')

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

    .form-control {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13px;
        color: #334155;
        box-sizing: border-box;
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

    .current-file {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 15px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        margin-bottom: 15px;
    }

    .file-icon {
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #dbeafe;
        color: #1d4ed8;
        border-radius: 9px;
        font-size: 11px;
        font-weight: 800;
    }

    .file-info strong {
        display: block;
        font-size: 13px;
        color: #1e293b;
        overflow-wrap: anywhere;
    }

    .file-info span {
        display: block;
        font-size: 11px;
        color: #64748b;
        margin-top: 5px;
    }

    .help-text {
        color: #64748b;
        font-size: 11px;
        margin-top: 7px;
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
        <h2>Edit Dokumentasi</h2>
        <p>Perbarui file atau keterangan dokumentasi penanganan.</p>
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

    <div class="form-card">

        <div class="card-heading">
            <h3>Informasi Dokumentasi</h3>
            <p>Dokumentasi yang akan diperbarui.</p>
        </div>

        <div class="card-body">

            <form action="{{ route('petugas.pengaduan.bukti.update', [$pengaduan->idpengaduan, $bukti->idbukti]) }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- FILE LAMA --}}
                <div class="form-group">
                    <label>File Dokumentasi Saat Ini</label>

                    <div class="current-file">
                        <div class="file-icon">
                            {{ strtoupper(pathinfo($bukti->namafile, PATHINFO_EXTENSION)) }}
                        </div>

                        <div class="file-info">
                            <strong>{{ $bukti->namafile }}</strong>
                            <span>
                                {{ $bukti->ukuranfile ? number_format($bukti->ukuranfile / 1024, 2) . ' KB' : '-' }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- FILE BARU --}}
                <div class="form-group">
                    <label for="file">Ganti File Dokumentasi</label>

                    <input type="file"
                        name="file"
                        id="file"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.pdf">

                    <div class="help-text">
                        Kosongkan jika tidak ingin mengganti file. Format JPG, JPEG, PNG, PDF. Maksimal 10 MB.
                    </div>

                    <div id="filePreview"
                        style="display:none;background:#eff6ff;color:#1d4ed8;padding:10px;border-radius:7px;margin-top:10px;font-size:12px;">
                    </div>
                </div>

                {{-- KETERANGAN --}}
                <div class="form-group">
                    <label for="keterangan">Keterangan Dokumentasi</label>

                    <textarea name="keterangan"
                        id="keterangan"
                        class="form-control"
                        placeholder="Masukkan keterangan dokumentasi...">{{ old('keterangan', $bukti->keterangan) }}</textarea>

                    <div class="help-text">
                        Maksimal 1.000 karakter.
                    </div>
                </div>

                <div class="form-actions">

                    <a href="{{ route('petugas.pengaduan.bukti.index', $pengaduan->idpengaduan) }}"
                        class="btn btn-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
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
            preview.textContent = 'File pengganti: ' + this.files[0].name;
        } else {
            preview.style.display = 'none';
            preview.textContent = '';
        }
    });
</script>

@endsection