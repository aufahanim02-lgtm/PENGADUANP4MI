<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Pengadu - P4MI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #f0fdf4;
            font-family: 'Poppins', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
        }

        .register-card {
            width: 100%;
            max-width: 850px;
            background: white;
            border-radius: 23px;
            padding: 38px 45px;
            box-shadow: 0 15px 50px rgba(20, 83, 45, .10);
        }

        .register-brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .brand-icon {
            width: 58px;
            height: 58px;
            border-radius: 16px;
            background: #dcfce7;
            color: #166534;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 20px;
            margin-bottom: 13px;
        }

        .register-brand h2 {
            color: #14532d;
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .register-brand p {
            color: #6b7280;
            font-size: 13px;
        }

        .section-title {
            font-weight: 700;
            color: #166534;
            font-size: 15px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 12px;
            margin: 25px 0 18px;
        }

        .form-label {
            color: #374151;
            font-size: 13px;
            font-weight: 600;
        }

        .form-control {
            padding: 11px 13px;
            border-radius: 10px;
            font-size: 13px;
            border: 1px solid #d1d5db;
        }

        .form-control:focus {
            border-color: #16a34a;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, .1);
        }

        .btn-register {
            width: 100%;
            padding: 13px;
            background: #15803d;
            border: none;
            border-radius: 11px;
            color: white;
            font-weight: 700;
            margin-top: 12px;
        }

        .btn-register:hover {
            background: #166534;
        }

        .register-footer {
            text-align: center;
            color: #6b7280;
            font-size: 13px;
            margin-top: 22px;
        }

        .register-footer a {
            color: #15803d;
            text-decoration: none;
            font-weight: 700;
        }

        @media(max-width: 576px) {
            .register-card {
                padding: 28px 20px;
            }
        }
    </style>
</head>

<body>

    <div class="register-card">

        <div class="register-brand">
            <div class="brand-icon">P4MI</div>
            <h2>Registrasi Akun Pengadu</h2>
            <p>Silakan lengkapi data diri untuk membuat akun.</p>
        </div>

        @if($errors->any())
        <div class="alert alert-danger small">
            <strong>Periksa kembali data Anda.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('pengadu.register.proses') }}" method="POST">
            @csrf

            <div class="section-title">
                <i class="bi bi-person-vcard me-2"></i>Informasi Pribadi
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama"
                        class="form-control"
                        value="{{ old('nama') }}"
                        placeholder="Masukkan nama lengkap"
                        maxlength="100" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">NIK</label>
                    <input type="text" name="nik"
                        class="form-control"
                        value="{{ old('nik') }}"
                        placeholder="Masukkan NIK"
                        maxlength="30" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nomor HP</label>
                    <input type="text" name="nohp"
                        class="form-control"
                        value="{{ old('nohp') }}"
                        placeholder="Contoh: 081234567890"
                        maxlength="20" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Alamat</label>
                    <input type="text" name="alamat"
                        class="form-control"
                        value="{{ old('alamat') }}"
                        placeholder="Masukkan alamat lengkap"
                        maxlength="1000" required>
                </div>
            </div>

            <div class="section-title">
                <i class="bi bi-shield-lock me-2"></i>Informasi Akun
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username"
                        class="form-control"
                        value="{{ old('username') }}"
                        placeholder="Buat username"
                        maxlength="50" required>
                    <small class="text-muted">Gunakan huruf, angka, atau tanda hubung.</small>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password"
                        class="form-control"
                        placeholder="Minimal 8 karakter"
                        minlength="8" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation"
                        class="form-control"
                        placeholder="Ulangi password"
                        minlength="8" required>
                </div>
            </div>

            <div class="alert alert-success small mt-2">
                <i class="bi bi-info-circle me-2"></i>
                Pastikan data yang dimasukkan benar. Gunakan username dan
                password tersebut untuk masuk ke Portal Pengadu P4MI.
            </div>

            <button type="submit" class="btn-register">
                <i class="bi bi-person-plus me-2"></i>Daftar Akun
            </button>
        </form>

        <div class="register-footer">
            Sudah memiliki akun?
            <a href="{{ route('pengadu.login') }}">Login di sini</a>
            <div class="mt-3">
                <a href="{{ route('landing.home') }}">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
                </a>
            </div>
        </div>

    </div>

</body>

</html>