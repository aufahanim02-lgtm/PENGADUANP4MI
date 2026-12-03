
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengaduan P4MI | Pelayanan dan Perlindungan PMI</title>

    <meta name="description" content="Sistem Informasi Pengaduan P4MI untuk pelayanan, pencatatan, pemantauan, dan penanganan pengaduan Pekerja Migran Indonesia.">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #1746a2;
            --primary-dark: #102f70;
            --secondary: #2563eb;
            --green: #15803d;
            --text: #1e293b;
            --muted: #64748b;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 85px;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            color: var(--text);
            background: #fff;
        }

        a {
            text-decoration: none;
        }

        /* NAVBAR */

        .navbar {
            position: sticky;
            top: 0;
            background: rgba(255, 255, 255, .98);
            padding: 13px 0;
            box-shadow: 0 4px 25px rgba(15, 23, 42, .07);
            z-index: 1000;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: var(--primary-dark);
            font-size: 16px;
            font-weight: 800;
        }

        .navbar-brand:hover {
            color: var(--primary);
        }

        .brand-icon {
            width: 46px;
            height: 46px;
            border-radius: 13px;
            background: linear-gradient(135deg, #1746a2, #3b82f6);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            font-weight: 800;
            box-shadow: 0 5px 15px rgba(37, 99, 235, .2);
        }

        .brand-caption {
            display: block;
            font-size: 9px;
            color: #64748b;
            letter-spacing: 1px;
            font-weight: 600;
            margin-top: 3px;
        }

        .navbar-nav .nav-link {
            color: #475569;
            font-size: 12px;
            font-weight: 600;
            margin: 0 8px;
            transition: .2s;
        }

        .navbar-nav .nav-link:hover {
            color: var(--secondary);
        }

        .nav-login {
            background: #15803d;
            color: white !important;
            padding: 11px 19px !important;
            border-radius: 9px;
            margin-left: 9px;
            box-shadow: 0 5px 14px rgba(21, 128, 61, .18);
        }

        .nav-login:hover {
            background: #166534;
            color: white !important;
            transform: translateY(-2px);
        }

        /* HERO - FOTO GEDUNG P4MI */

        .hero {
            position: relative;
            min-height: 660px;
            padding: 115px 0;
            display: flex;
            align-items: center;
            overflow: hidden;

            background-color: #102f70;

            background-image: linear-gradient(90deg,
                rgba(8, 30, 75, .91) 0%,
                rgba(13, 48, 105, .78) 48%,
                rgba(13, 48, 105, .42) 100%),
            url("{{ asset('storage/gedung/gedung.jpeg') }}");

            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(0deg,
                    rgba(8, 30, 75, .35),
                    transparent 65%);
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 16px;
            border-radius: 30px;
            background: rgba(255, 255, 255, .16);
            border: 1px solid rgba(255, 255, 255, .25);
            color: #ffffff;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .7px;
            margin-bottom: 23px;
        }

        .hero-label span {
            width: 8px;
            height: 8px;
            background: #4ade80;
            border-radius: 50%;
        }

        .hero h1 {
            color: #ffffff;
            font-size: clamp(35px, 5vw, 55px);
            font-weight: 800;
            line-height: 1.3;
            margin-bottom: 22px;
            max-width: 750px;
        }

        .hero h1 span {
            color: #93c5fd;
        }

        .hero-description {
            max-width: 570px;
            color: #e2e8f0;
            font-size: 13px;
            line-height: 2;
            margin-bottom: 30px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .btn-hero {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 14px 21px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            transition: .25s;
        }

        .btn-hero-primary {
            background: #ffffff;
            color: #1746a2;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .18);
        }

        .btn-hero-primary:hover {
            background: #dbeafe;
            color: #102f70;
            transform: translateY(-3px);
        }

        .btn-hero-outline {
            border: 1px solid rgba(255, 255, 255, .65);
            color: #ffffff;
            background: rgba(255, 255, 255, .10);
        }

        .btn-hero-outline:hover {
            background: #ffffff;
            color: #1746a2;
            border-color: #ffffff;
            transform: translateY(-3px);
        }

        /* INFORMASI */

        .info-strip {
            padding: 27px 0;
            background: white;
            border-bottom: 1px solid #edf2f7;
        }

        .info-item {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 10px;
        }

        .info-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 12px;
            font-size: 19px;
        }

        .info-item strong {
            display: block;
            font-size: 11px;
            color: #1e293b;
        }

        .info-item small {
            display: block;
            font-size: 10px;
            color: #64748b;
            margin-top: 3px;
        }

        /* SECTION */

        .section {
            padding: 85px 0;
        }

        .section-heading {
            max-width: 650px;
            text-align: center;
            margin: 0 auto 45px;
        }

        .section-label {
            color: #2563eb;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.6px;
        }

        .section-heading h2 {
            color: #172554;
            font-size: 29px;
            font-weight: 800;
            margin: 12px 0;
        }

        .section-heading p {
            color: #64748b;
            font-size: 12px;
            line-height: 1.9;
        }

        /* LAYANAN */

        .service-card {
            height: 100%;
            border: 1px solid #e5edf8;
            border-radius: 17px;
            padding: 27px 24px;
            background: white;
            transition: .25s;
        }

        .service-card:hover {
            transform: translateY(-6px);
            border-color: #bfdbfe;
            box-shadow: 0 15px 35px rgba(15, 23, 42, .07);
        }

        .service-icon {
            width: 53px;
            height: 53px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            background: #dbeafe;
            color: #2563eb;
            font-size: 22px;
            margin-bottom: 20px;
        }

        .service-card h3 {
            color: #1e293b;
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 11px;
        }

        .service-card p {
            color: #64748b;
            font-size: 11px;
            line-height: 1.9;
            margin: 0;
        }

        /* ALUR PENGADUAN */

        .steps-section {
            background: #f6f9ff;
        }

        .step-card {
            text-align: center;
            padding: 20px 15px;
            height: 100%;
        }

        .step-number {
            width: 55px;
            height: 55px;
            margin: 0 auto 18px;
            border-radius: 17px;
            background: linear-gradient(135deg, #1746a2, #3b82f6);
            color: white;
            font-size: 20px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 18px rgba(37, 99, 235, .18);
        }

        .step-card h3 {
            font-size: 13px;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 10px;
        }

        .step-card p {
            color: #64748b;
            font-size: 11px;
            line-height: 1.8;
        }

        /* PILIHAN LOGIN */

        .login-section {
            padding: 85px 0;
            background: white;
        }

        .login-card {
            height: 100%;
            padding: 32px 28px;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            background: white;
            transition: .25s;
        }

        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 40px rgba(15, 23, 42, .08);
        }

        .login-card.admin {
            border-top: 4px solid #2563eb;
        }

        .login-card.pengadu {
            border-top: 4px solid #16a34a;
        }

        .login-icon {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 17px;
            font-size: 25px;
            margin-bottom: 21px;
        }

        .admin .login-icon {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .pengadu .login-icon {
            background: #dcfce7;
            color: #15803d;
        }

        .login-card h3 {
            color: #172554;
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 11px;
        }

        .login-card p {
            min-height: 65px;
            color: #64748b;
            font-size: 11px;
            line-height: 1.9;
        }

        .login-button {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 13px;
            border-radius: 10px;
            color: white;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .admin .login-button {
            background: #1d4ed8;
        }

        .admin .login-button:hover {
            background: #173f91;
            color: white;
        }

        .pengadu .login-button {
            background: #15803d;
        }

        .pengadu .login-button:hover {
            background: #166534;
            color: white;
        }

        .register-link {
            display: block;
            text-align: center;
            font-size: 11px;
            color: #64748b;
            margin-top: 15px;
        }

        .register-link a {
            color: #15803d;
            font-weight: 700;
        }

        /* CTA */

        .cta-section {
            padding: 20px 0 85px;
        }

        .cta-box {
            position: relative;
            overflow: hidden;
            padding: 55px 30px;
            border-radius: 23px;
            background: linear-gradient(120deg, #102f70, #2563eb);
            text-align: center;
            color: white;
        }

        .cta-box::before,
        .cta-box::after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 50%;
        }

        .cta-box::before {
            left: -100px;
            top: -130px;
        }

        .cta-box::after {
            right: -90px;
            bottom: -150px;
        }

        .cta-box h2 {
            position: relative;
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 13px;
        }

        .cta-box p {
            position: relative;
            color: #dbeafe;
            font-size: 12px;
            line-height: 1.9;
            margin-bottom: 24px;
        }

        .cta-button {
            position: relative;
            display: inline-flex;
            padding: 13px 23px;
            border-radius: 9px;
            background: white;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 800;
        }

        .cta-button:hover {
            background: #eff6ff;
            color: #1d4ed8;
        }

        /* FOOTER */

        footer {
            background: #102653;
            color: white;
            padding: 48px 0 22px;
        }

        .footer-brand {
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .footer-description {
            max-width: 450px;
            color: #cbd5e1;
            font-size: 11px;
            line-height: 1.9;
        }

        .footer-heading {
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .footer-links a {
            display: block;
            color: #cbd5e1;
            font-size: 11px;
            margin-bottom: 11px;
            transition: .2s;
        }

        .footer-links a:hover {
            color: white;
        }

        .footer-copy {
            border-top: 1px solid rgba(255, 255, 255, .13);
            margin-top: 30px;
            padding-top: 20px;
            color: #cbd5e1;
            font-size: 10px;
            text-align: center;
        }

        /* RESPONSIVE */

        @media(max-width: 991px) {
            .hero {
                min-height: 580px;
                padding: 85px 0;
            }

            .navbar-nav {
                padding-top: 15px;
                align-items: stretch !important;
            }

            .nav-login {
                display: inline-block;
                text-align: center;
                margin: 8px 0;
            }
        }

        @media(max-width: 576px) {
            .hero {
                min-height: 600px;
                padding: 75px 0;
                background-position: center center;
            }

            .hero h1 {
                font-size: 34px;
            }

            .hero-description {
                font-size: 12px;
            }

            .section {
                padding: 65px 0;
            }

            .section-heading h2 {
                font-size: 23px;
            }

            .cta-box {
                padding: 40px 20px;
            }

            .cta-box h2 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg">
        <div class="container">

            <a class="navbar-brand" href="{{ route('landing.home') }}">
                <div class="brand-icon">P4MI</div>

                <div>
                    PENGADUAN P4MI
                    <span class="brand-caption">PELAYANAN PENGADUAN PMI</span>
                </div>
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu"
                aria-controls="navbarMenu" aria-expanded="false"
                aria-label="Buka navigasi">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item">
                        <a class="nav-link" href="#beranda">Beranda</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#layanan">Layanan</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#alur">Alur Pengaduan</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#akses">Akses Sistem</a>
                    </li>

                    {{-- TOMBOL LOGIN PENGADU LANGSUNG --}}
                    <li class="nav-item">
                        <a class="nav-link nav-login"
                            href="{{ route('pengadu.login') }}">
                            Login Pengadu →
                        </a>
                    </li>

                </ul>

            </div>
        </div>
    </nav>


    {{-- HERO DENGAN FOTO LATAR BELAKANG GEDUNG P4MI --}}
    <section class="hero" id="beranda">

        <div class="container">

            <div class="row">

                <div class="col-lg-9 col-xl-8 hero-content">

                    <span class="hero-label">
                        <span></span>
                        SISTEM INFORMASI PELAYANAN P4MI
                    </span>

                    <h1>
                        Pelayanan dan Perlindungan
                        <span>Pekerja Migran Indonesia</span>
                    </h1>

                    <p class="hero-description">
                        Aplikasi Pengaduan P4MI merupakan sistem informasi
                        yang mendukung proses penyampaian, pencatatan,
                        pemantauan, dan penanganan pengaduan Pekerja Migran
                        Indonesia secara terstruktur dan terpadu.
                    </p>

                    <div class="hero-actions">

                        <a href="{{ route('pengadu.login') }}"
                            class="btn-hero btn-hero-primary">
                            Ajukan Pengaduan →
                        </a>

                        <a href="#layanan"
                            class="btn-hero btn-hero-outline">
                            Pelajari Layanan
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- INFORMASI --}}
    <section class="info-strip">

        <div class="container">

            <div class="row g-3">

                <div class="col-md-4">
                    <div class="info-item">
                        <div class="info-icon">🛡️</div>
                        <div>
                            <strong>Pelayanan Terstruktur</strong>
                            <small>Pengelolaan laporan secara sistematis</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-item">
                        <div class="info-icon">📋</div>
                        <div>
                            <strong>Pencatatan Pengaduan</strong>
                            <small>Informasi laporan terdokumentasi</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-item">
                        <div class="info-icon">🤝</div>
                        <div>
                            <strong>Penanganan Pengaduan</strong>
                            <small>Mendukung proses tindak lanjut</small>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </section>


    {{-- LAYANAN --}}
    <section class="section" id="layanan">

        <div class="container">

            <div class="section-heading">
                <span class="section-label">LAYANAN SISTEM</span>

                <h2>Fitur Pelayanan Pengaduan</h2>

                <p>
                    Berbagai fitur yang tersedia untuk mendukung pengelolaan
                    data, pencatatan laporan, dan proses penanganan pengaduan
                    Pekerja Migran Indonesia.
                </p>
            </div>

            <div class="row g-4">

                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <div class="service-icon">📄</div>
                        <h3>Pencatatan Pengaduan</h3>
                        <p>
                            Memudahkan pengadu menyampaikan laporan
                            permasalahan yang dialami oleh Pekerja Migran
                            Indonesia.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <div class="service-icon">👤</div>
                        <h3>Data Pekerja Migran</h3>
                        <p>
                            Pengelolaan informasi Pekerja Migran Indonesia
                            yang berkaitan dengan laporan pengaduan.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <div class="service-icon">📎</div>
                        <h3>Dokumentasi Bukti</h3>
                        <p>
                            Mendukung penyimpanan dokumen dan bukti
                            pendukung yang berkaitan dengan pengaduan.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <div class="service-icon">✅</div>
                        <h3>Verifikasi Pengaduan</h3>
                        <p>
                            Membantu petugas memeriksa informasi dan
                            kelengkapan laporan yang disampaikan.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <div class="service-icon">🕒</div>
                        <h3>Pemantauan Status</h3>
                        <p>
                            Memudahkan pengadu mengetahui perkembangan
                            status laporan yang telah disampaikan.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <div class="service-icon">📊</div>
                        <h3>Laporan Pengaduan</h3>
                        <p>
                            Mendukung pengelolaan, rekapitulasi,
                            dan penyajian informasi data pengaduan.
                        </p>
                    </div>
                </div>

            </div>

        </div>

    </section>


    {{-- ALUR PENGADUAN --}}
    <section class="section steps-section" id="alur">

        <div class="container">

            <div class="section-heading">
                <span class="section-label">TAHAPAN PELAYANAN</span>

                <h2>Bagaimana Alur Pengaduan?</h2>

                <p>
                    Berikut gambaran umum proses penyampaian dan
                    penanganan pengaduan melalui Aplikasi Pengaduan P4MI.
                </p>
            </div>

            <div class="row g-4">

                <div class="col-6 col-lg-3">
                    <div class="step-card">
                        <div class="step-number">1</div>
                        <h3>Registrasi dan Login</h3>
                        <p>
                            Pengadu membuat akun dan masuk ke dalam
                            sistem menggunakan akun yang telah terdaftar.
                        </p>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="step-card">
                        <div class="step-number">2</div>
                        <h3>Menyampaikan Pengaduan</h3>
                        <p>
                            Pengadu mengisi informasi laporan dan
                            melampirkan bukti pendukung jika tersedia.
                        </p>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="step-card">
                        <div class="step-number">3</div>
                        <h3>Verifikasi Petugas</h3>
                        <p>
                            Petugas melakukan pemeriksaan dan
                            verifikasi terhadap laporan yang masuk.
                        </p>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="step-card">
                        <div class="step-number">4</div>
                        <h3>Proses Tindak Lanjut</h3>
                        <p>
                            Petugas mencatat perkembangan dan
                            tindak lanjut penanganan pengaduan.
                        </p>
                    </div>
                </div>

            </div>

        </div>

    </section>


    {{-- PILIHAN LOGIN --}}
    <section class="login-section" id="akses">

        <div class="container">

            <div class="section-heading">
                <span class="section-label">AKSES PENGGUNA</span>

                <h2>Silakan Pilih Akses Masuk</h2>

                <p>
                    Gunakan halaman login sesuai dengan peran dan
                    hak akses akun masing-masing.
                </p>
            </div>

            <div class="row g-4 justify-content-center">

                {{-- LOGIN ADMIN DAN PETUGAS --}}
                <div class="col-md-6 col-lg-5">

                    <div class="login-card admin">

                        <div class="login-icon">🔐</div>

                        <h3>Admin & Petugas</h3>

                        <p>
                            Halaman khusus administrator dan petugas
                            untuk mengelola data pengguna, pengaduan,
                            verifikasi, penugasan, tindak lanjut,
                            dan laporan.
                        </p>

                        <a href="{{ route('login') }}" class="login-button">
                            Login Admin & Petugas →
                        </a>

                    </div>

                </div>


                {{-- LOGIN PENGADU --}}
                <div class="col-md-6 col-lg-5">

                    <div class="login-card pengadu">

                        <div class="login-icon">👥</div>

                        <h3>Pengadu / Pelapor</h3>

                        <p>
                            Halaman khusus masyarakat atau pelapor
                            untuk membuat pengaduan, mengelola data PMI,
                            mengunggah bukti, dan memantau status laporan.
                        </p>

                        <a href="{{ route('pengadu.login') }}" class="login-button">
                            Login Pengadu →
                        </a>

                        <div class="register-link">
                            Belum memiliki akun?

                            <a href="{{ route('pengadu.register') }}">
                                Daftar Sekarang
                            </a>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- CTA --}}
    <section class="cta-section">

        <div class="container">

            <div class="cta-box">

                <h2>Pelayanan Pengaduan Pekerja Migran Indonesia</h2>

                <p>
                    Manfaatkan sistem informasi Pengaduan P4MI untuk
                    menyampaikan laporan dan memantau proses penanganan
                    pengaduan secara terstruktur.
                </p>

                <a href="{{ route('pengadu.login') }}" class="cta-button">
                    Mulai Sampaikan Pengaduan →
                </a>

            </div>

        </div>

    </section>


    {{-- FOOTER --}}
    <footer>

        <div class="container">

            <div class="row g-4">

                <div class="col-lg-7">

                    <div class="footer-brand">
                        PENGADUAN P4MI
                    </div>

                    <p class="footer-description">
                        Sistem Informasi Pengaduan P4MI merupakan sarana
                        pendukung pelayanan untuk pencatatan, pengelolaan,
                        pemantauan, dan penanganan pengaduan Pekerja
                        Migran Indonesia.
                    </p>

                </div>

                <div class="col-6 col-lg-2">

                    <div class="footer-heading">Navigasi</div>

                    <div class="footer-links">
                        <a href="#beranda">Beranda</a>
                        <a href="#layanan">Layanan</a>
                        <a href="#alur">Alur Pengaduan</a>
                        <a href="#akses">Akses Sistem</a>
                    </div>

                </div>

                <div class="col-6 col-lg-3">

                    <div class="footer-heading">Halaman Login</div>

                    <div class="footer-links">
                        <a href="{{ route('login') }}">Admin & Petugas</a>
                        <a href="{{ route('pengadu.login') }}">Login Pengadu</a>
                        <a href="{{ route('pengadu.register') }}">Registrasi Pengadu</a>
                    </div>

                </div>

            </div>

            <div class="footer-copy">
                &copy; {{ date('Y') }} Aplikasi Pengaduan P4MI.
                Seluruh hak cipta dilindungi.
            </div>

        </div>

    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>