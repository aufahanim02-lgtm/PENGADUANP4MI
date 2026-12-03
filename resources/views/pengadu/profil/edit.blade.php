@extends('layouts.apppengadu')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@section('content')

<style>
    .profil-page {
        padding: 10px 0 30px;
    }

    .profil-header {
        background: linear-gradient(135deg, #14532d, #15803d);
        color: white;
        padding: 28px;
        border-radius: 18px;
        margin-bottom: 25px;
        box-shadow: 0 8px 22px rgba(20, 83, 45, .13);
    }

    .profil-header h3 {
        font-weight: 700;
        margin-bottom: 7px;
    }

    .profil-header p {
        margin: 0;
        color: #dcfce7;
    }

    .profil-card {
        background: white;
        border-radius: 16px;
        border: 1px solid #e5e7eb;
        padding: 25px;
        box-shadow: 0 5px 18px rgba(0, 0, 0, .04);
        margin-bottom: 22px;
    }

    .profil-avatar {
        width: 75px;
        height: 75px;
        border-radius: 50%;
        background: #dcfce7;
        color: #166534;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .profil-card h5 {
        color: #14532d;
        font-weight: 700;
        margin-bottom: 22px;
    }

    .form-label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
    }

    .form-control {
        border-radius: 10px;
        padding: 11px 13px;
        border: 1px solid #d1d5db;
    }

    .form-control:focus {
        border-color: #16a34a;
        box-shadow: 0 0 0 3px rgba(22, 163, 74, .10);
    }

    .btn-simpan {
        background: #15803d;
        color: white;
        border: none;
        padding: 11px 22px;
        border-radius: 10px;
        font-weight: 600;
    }

    .btn-simpan:hover {
        background: #166534;
        color: white;
    }

    .profil-info {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #166534;
        padding: 13px 15px;
        border-radius: 10px;
        font-size: 13px;
        margin-bottom: 20px;
    }
</style>

<div class="profil-page">

    <div class="profil-header">
        <h3><i class="bi bi-person-circle me-2"></i>Profil Pengguna</h3>
        <p>Kelola informasi pribadi dan keamanan akun Anda.</p>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="profil-card">

        <div class="profil-avatar">
            {{ strtoupper(substr($pengadu->nama ?? 'P', 0, 1)) }}
        </div>

        <h5>Informasi Pribadi</h5>

        <div class="profil-info">
            <i class="bi bi-info-circle me-1"></i>
            Pastikan informasi profil Anda selalu benar dan terbaru.
        </div>

        <form action="{{ route('pengadu.profil.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text"
                        name="nama"
                        class="form-control @error('nama') is-invalid @enderror"
                        value="{{ old('nama', $pengadu->nama) }}"
                        required>
                    @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">NIK</label>
                    <input type="text"
                        class="form-control"
                        value="{{ $pengadu->nik }}"
                        readonly>
                    <small class="text-muted">NIK tidak dapat diubah melalui halaman ini.</small>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nomor HP</label>
                    <input type="text"
                        name="nohp"
                        class="form-control @error('nohp') is-invalid @enderror"
                        value="{{ old('nohp', $pengadu->nohp) }}">
                    @error('nohp')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Username</label>
                    <input type="text"
                        class="form-control"
                        value="{{ $pengadu->username }}"
                        readonly>
                    <small class="text-muted">Username tidak dapat diubah melalui halaman ini.</small>
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat"
                        rows="3"
                        class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $pengadu->alamat) }}</textarea>
                    @error('alamat')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <button type="submit" class="btn-simpan">
                <i class="bi bi-save me-2"></i>Simpan Perubahan
            </button>

        </form>
    </div>

    <div class="profil-card">

        <h5><i class="bi bi-shield-lock me-2"></i>Keamanan Akun</h5>

        <form action="{{ route('pengadu.profil.update') }}" method="POST">
            @csrf
            @method('PUT')

            <input type="hidden" name="nama" value="{{ $pengadu->nama }}">
            <input type="hidden" name="nohp" value="{{ $pengadu->nohp }}">
            <input type="hidden" name="alamat" value="{{ $pengadu->alamat }}">

            <div class="mb-3">
                <label class="form-label">Password Baru</label>
                <input type="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Masukkan password baru">
                @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Konfirmasi Password Baru</label>
                <input type="password"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="Ulangi password baru">
            </div>

            <small class="text-muted d-block mb-3">
                Kosongkan password jika tidak ingin menggantinya.
            </small>

            <button type="submit" class="btn-simpan">
                <i class="bi bi-key me-2"></i>Perbarui Password
            </button>

        </form>

    </div>

</div>

@endsection