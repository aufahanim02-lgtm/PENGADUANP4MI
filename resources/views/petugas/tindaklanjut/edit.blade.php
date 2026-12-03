
@extends('layouts.appetugas')

@section('page-title', 'Edit Tindak Lanjut')

@section('content')

<style>
    .form-page { padding: 12px 0 35px; color: #334155; }
    .form-page * { box-sizing: border-box; }

    .page-heading {
        display: flex; justify-content: space-between;
        align-items: center; flex-wrap: wrap;
        gap: 15px; margin-bottom: 23px;
    }

    .heading-left { display: flex; align-items: center; gap: 13px; }

    .heading-icon {
        width: 52px; height: 52px; display: flex;
        align-items: center; justify-content: center;
        border-radius: 15px; color: white;
        background: linear-gradient(135deg, #d97706, #b45309);
        font-size: 21px; box-shadow: 0 5px 14px rgba(217,119,6,.2);
    }

    .page-heading h2 {
        margin: 0 0 5px; color: #0f172a;
        font-size: 23px; font-weight: 800;
    }

    .page-heading p { margin: 0; color: #64748b; font-size: 13px; }

    .btn-back, .btn-submit {
        display: inline-flex; align-items: center; justify-content: center;
        gap: 8px; padding: 10px 16px; border-radius: 9px;
        font-size: 12px; font-weight: 750; text-decoration: none;
        transition: .2s; cursor: pointer;
    }

    .btn-back { color: #475569; background: white; border: 1px solid #dbe3ee; }
    .btn-back:hover { background: #f1f5f9; color: #1e293b; }

    .btn-submit { color: white; background: #d97706; border: 1px solid #d97706; }
    .btn-submit:hover { background: #b45309; color: white; transform: translateY(-1px); }

    .form-card {
        background: white; border: 1px solid #e5eaf1;
        border-radius: 15px; overflow: hidden;
        box-shadow: 0 4px 15px rgba(15,23,42,.035);
    }

    .card-heading {
        display: flex; align-items: center; gap: 11px;
        padding: 19px 22px; border-bottom: 1px solid #edf0f5;
    }

    .card-heading-icon {
        width: 37px; height: 37px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        background: #fffbeb; color: #d97706;
    }

    .card-heading h3 {
        margin: 0 0 3px; font-size: 14px;
        font-weight: 800; color: #0f172a;
    }

    .card-heading p { margin: 0; font-size: 11px; color: #94a3b8; }

    .form-body { padding: 23px; }

    .complaint-info {
        display: grid; grid-template-columns: repeat(2,minmax(0,1fr));
        gap: 15px; padding: 17px; margin-bottom: 23px;
        border: 1px solid #dbeafe; border-radius: 11px;
        background: #f8fbff;
    }

    .complaint-info small {
        display: block; margin-bottom: 5px; color: #64748b;
        font-size: 10px; font-weight: 800; text-transform: uppercase;
        letter-spacing: .5px;
    }

    .complaint-info strong { color: #1e40af; font-size: 12px; }

    .form-group { margin-bottom: 19px; }

    .form-label {
        display: block; margin-bottom: 8px;
        color: #334155; font-size: 12px; font-weight: 750;
    }

    .form-label i { color: #d97706; margin-right: 6px; }
    .required { color: #dc2626; }

    .form-control-custom {
        width: 100%; min-height: 43px; padding: 10px 13px;
        border: 1px solid #cbd5e1; border-radius: 9px;
        background: #fff; color: #334155; font-size: 13px;
        outline: none; transition: .2s;
    }

    .form-control-custom:focus {
        border-color: #f59e0b;
        box-shadow: 0 0 0 3px rgba(245,158,11,.12);
    }

    textarea.form-control-custom {
        min-height: 145px; resize: vertical; line-height: 1.7;
    }

    .form-hint { margin-top: 6px; color: #94a3b8; font-size: 11px; }

    .invalid-feedback {
        display: block; margin-top: 6px; color: #dc2626; font-size: 11px;
    }

    .is-invalid { border-color: #dc2626; }

    .form-footer {
        display: flex; justify-content: flex-end;
        flex-wrap: wrap; gap: 9px; padding: 17px 23px;
        background: #f8fafc; border-top: 1px solid #edf0f5;
    }

    .alert-custom {
        padding: 13px 16px; border-radius: 9px;
        margin-bottom: 18px; font-size: 12px;
    }

    @media(max-width:600px) {
        .page-heading h2 { font-size: 20px; }
        .complaint-info { grid-template-columns: 1fr; }
        .form-body { padding: 17px; }
        .form-footer { padding: 15px 17px; }
        .form-footer a, .form-footer button { flex: 1; }
    }
</style>

<div class="form-page">

    <div class="page-heading">
        <div class="heading-left">
            <div class="heading-icon">
                <i class="fas fa-edit"></i>
            </div>
            <div>
                <h2>Edit Tindak Lanjut</h2>
                <p>Perbarui catatan dan informasi penanganan pengaduan.</p>
            </div>
        </div>

        <a href="{{ route('petugas.pengaduan.tindaklanjut.index', $pengaduan->idpengaduan) }}"
           class="btn-back">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-custom">
            <i class="fas fa-exclamation-circle me-2"></i>
            Periksa kembali data yang kamu masukkan.
        </div>
    @endif

    <div class="form-card">

        <div class="card-heading">
            <div class="card-heading-icon">
                <i class="fas fa-pen"></i>
            </div>
            <div>
                <h3>Formulir Perubahan Tindak Lanjut</h3>
                <p>Pastikan informasi yang diperbarui sudah benar.</p>
            </div>
        </div>

        <form action="{{ route('petugas.pengaduan.tindaklanjut.update', [
                    $pengaduan->idpengaduan,
                    $tindaklanjut->idtindaklanjut
                ]) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="form-body">

                <div class="complaint-info">
                    <div>
                        <small><i class="fas fa-ticket-alt me-1"></i> Nomor Tiket</small>
                        <strong>{{ $pengaduan->nomor_tiket ?? '-' }}</strong>
                    </div>
                    <div>
                        <small><i class="fas fa-file-alt me-1"></i> Judul Pengaduan</small>
                        <strong>{{ $pengaduan->judul }}</strong>
                    </div>
                </div>

                <div class="form-group">
                    <label for="tanggal" class="form-label">
                        <i class="far fa-calendar-alt"></i>
                        Tanggal Tindak Lanjut <span class="required">*</span>
                    </label>

                    <input type="date"
                           name="tanggal"
                           id="tanggal"
                           class="form-control-custom @error('tanggal') is-invalid @enderror"
                           value="{{ old('tanggal', $tindaklanjut->tanggal ? \Carbon\Carbon::parse($tindaklanjut->tanggal)->format('Y-m-d') : '') }}"
                           max="{{ now()->format('Y-m-d') }}"
                           required>

                    @error('tanggal')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="keterangan" class="form-label">
                        <i class="fas fa-align-left"></i>
                        Keterangan Penanganan <span class="required">*</span>
                    </label>

                    <textarea name="keterangan"
                              id="keterangan"
                              class="form-control-custom @error('keterangan') is-invalid @enderror"
                              placeholder="Tuliskan tindakan dan perkembangan penanganan pengaduan..."
                              maxlength="5000"
                              required>{{ old('keterangan', $tindaklanjut->keterangan) }}</textarea>

                    <div class="form-hint">
                        Jelaskan perubahan atau perkembangan penanganan secara jelas.
                    </div>

                    @error('keterangan')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="status" class="form-label">
                        <i class="fas fa-tasks"></i>
                        Status Tindak Lanjut <span class="required">*</span>
                    </label>

                    <select name="status"
                            id="status"
                            class="form-control-custom @error('status') is-invalid @enderror"
                            required>

                        <option value="diproses"
                            {{ old('status', $tindaklanjut->status) === 'diproses' ? 'selected' : '' }}>
                            Sedang Diproses
                        </option>

                        <option value="selesai"
                            {{ old('status', $tindaklanjut->status) === 'selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>

                    </select>

                    <div class="form-hint">
                        Status selesai menandakan penanganan pengaduan telah diselesaikan.
                    </div>

                    @error('status')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="form-footer">

                <a href="{{ route('petugas.pengaduan.tindaklanjut.index', $pengaduan->idpengaduan) }}"
                   class="btn-back">
                    <i class="fas fa-times"></i>
                    Batal
                </a>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i>
                    Simpan Perubahan
                </button>

            </div>

        </form>
    </div>

</div>

@endsection
