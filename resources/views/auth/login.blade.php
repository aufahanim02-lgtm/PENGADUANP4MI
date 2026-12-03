<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Administrator | Pengaduan P4MI</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            background: #f1f5f9;
        }

        .login-container {
            width: 100%;
            max-width: 1000px;
            min-height: 580px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #ffffff;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 15px 45px rgba(15, 23, 42, .12);
        }

        .login-banner {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 55px;
            color: white;
            background: linear-gradient(135deg,
                rgba(8, 30, 75, .96),
                rgba(13, 48, 105, .82)),
           url("{{ asset('storage/gedung/gedung.jpeg') }}");center/cover;
        }

        .login-banner h1 {
            font-size: 32px;
            font-weight: 800;
            line-height: 1.4;
            margin-bottom: 18px;
        }

        .login-banner p {
            font-size: 14px;
            line-height: 1.9;
            color: #dbeafe;
        }

        .banner-line {
            width: 65px;
            height: 5px;
            background: #60a5fa;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .login-content {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 55px 45px;
        }

        .login-header {
            margin-bottom: 30px;
        }

        .login-header .subtitle {
            color: #2563eb;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        .login-header h2 {
            color: #0f172a;
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .login-header p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .form-group input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            outline: none;
            font-size: 13px;
            transition: .3s;
        }

        .form-group input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
        }

        .login-button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: #1d4ed8;
            color: white;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: .3s;
        }

        .login-button:hover {
            background: #1e40af;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(30, 64, 175, .2);
        }

        .landing-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            width: 100%;
            margin-top: 16px;
            padding: 13px 18px;
            border: 1px solid #1e40af;
            border-radius: 10px;
            background: #ffffff;
            color: #1e40af;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: .3s;
        }

        .landing-button:hover {
            background: #1e40af;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(30, 64, 175, .15);
        }

        .alert-error {
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 9px;
            background: #fee2e2;
            color: #b91c1c;
            font-size: 13px;
        }

        .login-footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            color: #94a3b8;
            font-size: 11px;
            text-align: center;
        }

        @media (max-width: 768px) {
            body {
                padding: 15px;
            }

            .login-container {
                max-width: 480px;
                grid-template-columns: 1fr;
            }

            .login-banner {
                min-height: 220px;
                padding: 30px;
            }

            .login-banner h1 {
                font-size: 24px;
            }

            .login-content {
                padding: 35px 25px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        <div class="login-banner">
            <div class="banner-line"></div>

            <h1>
                SISTEM INFORMASI<br>
                PENGADUAN P4MI
            </h1>

            <p>
                Pelayanan pengaduan dan perlindungan Pekerja Migran Indonesia.
                Silakan masuk menggunakan akun petugas atau administrator
                untuk mengelola layanan pengaduan.
            </p>
        </div>

        <div class="login-content">

            <div class="login-header">
                <div class="subtitle">ADMINISTRATOR & PETUGAS AREA</div>

                <h2>Selamat Datang</h2>

                <p>
                    Silakan masuk menggunakan username dan password
                    akun Administrator atau Petugas Anda.
                </p>
            </div>

            @if ($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
            @endif

            @if (session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
            @endif

            <form action="{{ route('login.proses') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="username">Username</label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        placeholder="Masukkan username"
                        required
                        autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        required>
                </div>

                <button type="submit" class="login-button">
                    Masuk ke Dashboard
                </button>
            </form>

            <a href="{{ route('landing.home') }}" class="landing-button">
                <svg width="17" height="17" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6" />
                    <path d="M9 12h12" />
                </svg>

                Kembali ke Halaman Utama
            </a>

            <div class="login-footer">
                &copy; {{ date('Y') }} Pengaduan P4MI.
                Seluruh Hak Cipta Dilindungi.
            </div>

        </div>

    </div>

</body>

</html>