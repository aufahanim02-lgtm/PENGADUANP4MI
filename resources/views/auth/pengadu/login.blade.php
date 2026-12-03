<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pengadu - P4MI</title>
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
            font-family: 'Poppins', sans-serif;
            background: #f0fdf4;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .auth-wrapper {
            width: 100%;
            max-width: 1000px;
            min-height: 590px;
            background: white;
            border-radius: 25px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            box-shadow: 0 20px 60px rgba(20, 83, 45, .12);
        }

        .auth-banner {
            background: linear-gradient(145deg, #14532d, #15803d, #16a34a);
            color: white;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand-icon {
            width: 65px;
            height: 65px;
            border-radius: 18px;
            background: rgba(255, 255, 255, .17);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 30px;
        }

        .auth-banner h1 {
            font-size: 32px;
            line-height: 1.4;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .auth-banner p {
            color: #dcfce7;
            line-height: 1.8;
            font-size: 14px;
        }

        .banner-note {
            margin-top: 35px;
            padding: 15px;
            border-radius: 12px;
            background: rgba(255, 255, 255, .12);
            font-size: 12px;
            line-height: 1.7;
        }

        .auth-form {
            padding: 55px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .auth-form h2 {
            color: #14532d;
            font-weight: 800;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .auth-subtitle {
            color: #6b7280;
            font-size: 13px;
            margin-bottom: 30px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #374151;
        }

        .form-control {
            border-radius: 11px;
            padding: 12px 14px;
            font-size: 13px;
            border: 1px solid #d1d5db;
        }

        .form-control:focus {
            border-color: #16a34a;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, .1);
        }

        .input-group .form-control {
            border-radius: 11px 0 0 11px;
        }

        .password-toggle {
            border: 1px solid #d1d5db;
            border-left: 0;
            background: white;
            border-radius: 0 11px 11px 0;
            padding: 0 14px;
            color: #6b7280;
        }

        .btn-login {
            width: 100%;
            padding: 13px;
            background: #15803d;
            color: white;
            border: none;
            border-radius: 11px;
            font-size: 14px;
            font-weight: 700;
            margin-top: 12px;
        }

        .btn-login:hover {
            background: #166534;
            color: white;
        }

        .auth-footer {
            text-align: center;
            font-size: 13px;
            color: #6b7280;
            margin-top: 25px;
        }

        .auth-footer a {
            color: #15803d;
            font-weight: 700;
            text-decoration: none;
        }

        @media(max-width: 768px) {
            .auth-wrapper {
                grid-template-columns: 1fr;
            }

            .auth-banner {
                padding: 30px;
            }

            .auth-banner h1 {
                font-size: 25px;
            }

            .auth-form {
                padding: 35px 25px;
            }
        }
    </style>
</head>

<body>

    <div class="auth-wrapper">

        <div class="auth-banner">
            <div class="brand-icon">P4MI</div>

            <h1>Portal Layanan Pengaduan Pekerja Migran Indonesia</h1>

            <p>
                Sampaikan pengaduan dan pantau perkembangan penanganannya
                melalui layanan Pengaduan P4MI.
            </p>

            <div class="banner-note">
                <i class="bi bi-shield-check me-2"></i>
                Layanan ini disediakan untuk membantu proses penyampaian
                dan pemantauan pengaduan secara lebih mudah.
            </div>
        </div>

        <div class="auth-form">

            <h2>Selamat Datang!</h2>
            <p class="auth-subtitle">Silakan masuk ke akun Pengadu Anda.</p>

            @if(session('success'))
            <div class="alert alert-success small">
                {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger small">
                {{ session('error') }}
            </div>
            @endif

            <form action="{{ route('pengadu.login.proses') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text"
                        name="username"
                        class="form-control @error('username') is-invalid @enderror"
                        value="{{ old('username') }}"
                        placeholder="Masukkan username"
                        autocomplete="username"
                        required autofocus>
                    @error('username')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-2">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password"
                            name="password"
                            id="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required>
                        <button type="button" class="password-toggle"
                            onclick="togglePassword()">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                    @error('password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Masuk ke Akun
                </button>
            </form>

            <div class="auth-footer">
                Belum memiliki akun?
                <a href="{{ route('pengadu.register') }}">Daftar sekarang</a>
            </div>

            <div class="auth-footer mt-3">
                <a href="{{ route('landing.home') }}">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
                </a>
            </div>

        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>

</body>

</html>