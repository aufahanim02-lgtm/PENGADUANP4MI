@extends('layouts.appadmin')

@section('page-title', 'Edit Perusahaan')

@section('content')
<style>
    .form-page {
        max-width: 900px;
        margin: 10px auto 35px;
        color: #334155;
    }

    .form-heading {
        margin-bottom: 22px;
    }

    .form-heading h2 {
        font-size: 23px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 5px;
    }

    .form-heading p {
        font-size: 13px;
        color: #64748b;
        margin: 0;
    }

    .form-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
    }

    .form-card-header {
        padding: 18px 22px;
        border-bottom: 1px solid #e2e8f0;
        font-weight: 700;
        color: #0f172a;
    }

    .form-card-body {
        padding: 24px;
    }

    .form-label {
        font-size: 13px;
        font-weight: 650;
        color: #334155;
        margin-bottom: 7px;
    }

    .form-control,
    .form-select {
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 13px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .12);
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        border-top: 1px solid #e2e8f0;
        padding: 17px 24px;
    }

    .btn-save,
    .btn-back {
        border: 0;
        border-radius: 8px;
        padding: 10px 17px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-save {
        background: #2563eb;
        color: #fff;
    }

    .btn-save:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .btn-back {
        background: #f1f5f9;
        color: #475569;
    }

    .required {
        color: #dc2626;
    }
</style>

<div class="form-page">
    <div class="form-heading">
        <h2>Edit Perusahaan</h2>
        <p>Perbarui informasi perusahaan yang telah terdaftar.</p>
    </div>

    <div class="form-card">
        <div class="form-card-header">
            <i class="bi bi-pencil-square me-2"></i>Formulir Edit Perusahaan
            <span class="text-muted fw-normal small ms-2">ID: #{{ $perusahaan->idperusahaan }}</span>
        </div>

        <form action="{{ route('admin.perusahaan.update', $perusahaan->idperusahaan) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-card-body">
                @if($errors->any())
                <div class="alert alert-danger small">
                    <strong>Periksa kembali data yang dimasukkan.</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label">Negara <span class="required">*</span></label>
                        <select name="idnegara" class="form-select @error('idnegara') is-invalid @enderror" required>
                            <option value="">-- Pilih Negara --</option>
                            @foreach($negara as $item)
                            <option value="{{ $item->idnegara }}"
                                {{ old('idnegara', $perusahaan->idnegara) == $item->idnegara ? 'selected' : '' }}>
                                {{ $item->namnegara }}
                                @if($item->kodeiso2) ({{ $item->kodeiso2 }}) @endif
                            </option>
                            @endforeach
                        </select>
                        @error('idnegara') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Nama Perusahaan <span class="required">*</span></label>
                        <input type="text" name="namaperusahaan"
                            value="{{ old('namaperusahaan', $perusahaan->namaperusahaan) }}"
                            class="form-control @error('namaperusahaan') is-invalid @enderror"
                            maxlength="150" required>
                        @error('namaperusahaan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Alamat Perusahaan</label>
                        <textarea name="alamat" rows="3"
                            class="form-control @error('alamat') is-invalid @enderror"
                            placeholder="Masukkan alamat lengkap perusahaan">{{ old('alamat', $perusahaan->alamat) }}</textarea>
                        @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Nomor HP</label>
                        <input type="text" name="nohp"
                            value="{{ old('nohp', $perusahaan->nohp) }}"
                            class="form-control @error('nohp') is-invalid @enderror"
                            maxlength="30" placeholder="Contoh: +60123456789">
                        @error('nohp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email Perusahaan</label>
                        <input type="email" name="email"
                            value="{{ old('email', $perusahaan->email) }}"
                            class="form-control @error('email') is-invalid @enderror"
                            maxlength="150" placeholder="contoh@perusahaan.com">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status Perusahaan <span class="required">*</span></label>
                        <select name="aktif" class="form-select @error('aktif') is-invalid @enderror" required>
                            <option value="1" {{ (string) old('aktif', (int) $perusahaan->aktif) === '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ (string) old('aktif', (int) $perusahaan->aktif) === '0' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        @error('aktif') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.perusahaan.index') }}" class="btn-back">Batal</a>
                <button type="submit" class="btn-save"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection