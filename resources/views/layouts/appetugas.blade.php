<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('page-title', 'Dashboard Petugas') - Pengaduan P4MI</title>

    {{-- GOOGLE FONT --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- BOOTSTRAP 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    {{-- FONT AWESOME 6 --}}
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        html {
            min-height: 100%;
        }

        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            font-family: 'Inter', Arial, Helvetica, sans-serif;
            background: #f5f7fb;
            color: #172033;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        button,
        input,
        select,
        textarea {
            font-family: inherit;
        }

        /* =====================================
           SIDEBAR
        ===================================== */

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 255px;
            height: 100vh;
            background: #111827;
            color: white;
            padding: 24px 15px;
            z-index: 1000;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 25px;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            background: #0d6efd;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 800;
        }

        .brand-text h2 {
            margin: 0;
            font-size: 16px;
            font-weight: 800;
            color: white;
        }

        .brand-text p {
            color: #9ca3af;
            font-size: 10px;
            margin: 3px 0 0;
        }

        .menu-title {
            color: #6b7280;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            margin: 25px 10px 10px;
            letter-spacing: 1px;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu li {
            margin-bottom: 4px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 12px;
            color: #aeb7c5;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: #1f2937;
            color: white;
        }

        .sidebar-menu a.active {
            border-left: 3px solid #0d6efd;
        }

        .menu-icon {
            width: 22px;
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 15px;
        }

        /* =====================================
           LOGOUT
        ===================================== */

        .logout-menu {
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px solid rgba(255, 255, 255, .08);
        }

        .logout-button {
            width: 100%;
            border: none;
            background: transparent;
            color: #fca5a5;
            cursor: pointer;
            text-align: left;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 12px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
        }

        .logout-button:hover {
            background: #1f2937;
        }

        /* =====================================
           MAIN CONTENT
        ===================================== */

        .main {
            margin-left: 255px;
            min-height: 100vh;
            width: calc(100% - 255px);
            display: flex;
            flex-direction: column;
        }

        .content {
            width: 100%;
            flex: 1;
            padding: 28px 30px;
        }

        /* =====================================
           ICON FIX
        ===================================== */

        i.fas,
        i.far,
        i.fab,
        i.fa-solid,
        i.fa-regular,
        i.fa-brands {
            display: inline-block;
            font-style: normal;
            line-height: 1;
        }

        /* =====================================
           RESPONSIVE
        ===================================== */

        @media (max-width: 750px) {

            .sidebar {
                width: 70px;
                padding: 20px 8px;
            }

            .brand-text,
            .menu-title,
            .sidebar-menu a span:not(.menu-icon) {
                display: none;
            }

            .sidebar-brand {
                justify-content: center;
                padding-left: 0;
                padding-right: 0;
            }

            .sidebar-menu a {
                justify-content: center;
                padding: 12px;
            }

            .sidebar-menu a.active {
                border-left: none;
            }

            .logout-button {
                justify-content: center;
                text-align: center;
            }

            .logout-button span:not(.menu-icon) {
                display: none;
            }

            .main {
                margin-left: 70px;
                width: calc(100% - 70px);
            }

            .content {
                padding: 18px;
            }
        }

        @media (max-width: 480px) {
            .content {
                padding: 14px 11px;
            }
        }
    </style>

    {{-- CSS TAMBAHAN DARI HALAMAN --}}
    @stack('styles')

</head>

<body>

    {{-- SIDEBAR --}}
    @include('layouts.petugas.sidebar')

    <main class="main">

        {{-- NAVBAR --}}
        @include('layouts.petugas.navbar')

        {{-- CONTENT --}}
        <div class="content">
            @yield('content')
        </div>

        {{-- FOOTER --}}
        @include('layouts.petugas.footer')

    </main>

    {{-- BOOTSTRAP JAVASCRIPT --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- JAVASCRIPT TAMBAHAN DARI HALAMAN --}}
    @stack('scripts')

</body>

</html>