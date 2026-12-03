<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin - Pengaduan P4MI')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --admin-primary: #2563eb;
            --admin-primary-dark: #1d4ed8;
            --admin-sidebar: #111827;
            --admin-sidebar-hover: #1f2937;
            --admin-bg: #f5f7fb;
            --admin-text: #172033;
            --admin-muted: #64748b;
            --admin-border: #e5eaf2;
            --admin-sidebar-width: 260px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: var(--admin-bg);
            color: var(--admin-text);
            font-size: 14px;
        }

        a {
            text-decoration: none;
        }

        button,
        input,
        select,
        textarea {
            font: inherit;
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--admin-sidebar-width);
            height: 100vh;
            background: var(--admin-sidebar);
            color: #fff;
            padding: 22px 15px;
            z-index: 1050;
            overflow-y: auto;
            transition: transform .25s ease;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 2px 9px 23px;
            border-bottom: 1px solid rgba(255, 255, 255, .09);
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            border-radius: 12px;
            color: #fff;
            font-size: 13px;
            font-weight: 800;
        }

        .brand-text h2 {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
            color: #fff;
        }

        .brand-text p {
            margin: 4px 0 0;
            color: #9ca3af;
            font-size: 10px;
            letter-spacing: 1.2px;
        }

        .menu-title {
            margin: 25px 10px 10px;
            color: #7c8799;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.1px;
            text-transform: uppercase;
        }

        .sidebar-menu {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .sidebar-menu li {
            margin-bottom: 4px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 42px;
            padding: 10px 12px;
            border-radius: 9px;
            color: #b8c1ce;
            font-size: 12.5px;
            font-weight: 500;
            transition: .2s;
        }

        .sidebar-menu a:hover {
            background: var(--admin-sidebar-hover);
            color: #fff;
        }

        .sidebar-menu a.active {
            background: rgba(37, 99, 235, .2);
            color: #fff;
            box-shadow: inset 3px 0 #3b82f6;
        }

        .menu-icon {
            width: 21px;
            flex-shrink: 0;
            text-align: center;
            font-size: 16px;
        }

        .menu-divider {
            height: 1px;
            margin: 18px 5px;
            background: rgba(255, 255, 255, .09);
        }

        .logout-button {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 12px;
            border: 0;
            border-radius: 9px;
            background: transparent;
            color: #fca5a5;
            text-align: left;
            cursor: pointer;
            font-size: 12.5px;
        }

        .logout-button:hover {
            background: rgba(239, 68, 68, .12);
            color: #fff;
        }

        /* MAIN */

        .main {
            min-height: 100vh;
            margin-left: var(--admin-sidebar-width);
            display: flex;
            flex-direction: column;
            transition: margin .25s ease;
        }

        .content {
            width: 100%;
            flex: 1;
            padding: 27px 30px;
        }

        /* TOPBAR */

        .admin-topbar {
            min-height: 78px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 13px 30px;
            background: #fff;
            border-bottom: 1px solid var(--admin-border);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .admin-topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .admin-page-title h1 {
            margin: 0;
            color: #172033;
            font-size: 19px;
            font-weight: 700;
        }

        .admin-page-title p {
            margin: 4px 0 0;
            color: #94a3b8;
            font-size: 11.5px;
        }

        .sidebar-toggle {
            width: 39px;
            height: 39px;
            display: none;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--admin-border);
            border-radius: 9px;
            background: #fff;
            color: #334155;
            font-size: 19px;
            cursor: pointer;
        }

        .admin-topbar-profile {
            display: flex;
            align-items: center;
            gap: 11px;
            flex-shrink: 0;
        }

        .admin-profile-avatar {
            width: 41px;
            height: 41px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #eff6ff;
            border: 1px solid #dbeafe;
            color: var(--admin-primary);
            font-size: 16px;
            font-weight: 800;
        }

        .admin-profile-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .admin-profile-info strong {
            color: #1e293b;
            font-size: 12px;
        }

        .admin-profile-info span {
            color: #64748b;
            font-size: 10.5px;
        }

        /* CONTENT ELEMENTS */

        .card {
            border: 1px solid var(--admin-border);
            border-radius: 13px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .025);
        }

        .table {
            vertical-align: middle;
        }

        .table thead th {
            background: #f8fafc;
            color: #64748b;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .btn {
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
        }

        .form-control,
        .form-select {
            min-height: 40px;
            border-color: #dfe5ee;
            border-radius: 8px;
            font-size: 12.5px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #93c5fd;
            box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .1);
        }

        /* FOOTER */

        .footer {
            padding: 20px 30px;
            border-top: 1px solid var(--admin-border);
            background: #fff;
            color: #94a3b8;
            text-align: center;
            font-size: 11px;
        }

        /* MOBILE OVERLAY */

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, .48);
            z-index: 1040;
        }

        @media (max-width: 900px) {
            .sidebar {
                transform: translateX(-100%);
            }

            body.sidebar-open .sidebar {
                transform: translateX(0);
            }

            body.sidebar-open .sidebar-overlay {
                display: block;
            }

            .main {
                margin-left: 0;
            }

            .sidebar-toggle {
                display: flex;
            }

            .content {
                padding: 22px 18px;
            }

            .admin-topbar {
                padding: 12px 18px;
            }
        }

        @media (max-width: 480px) {
            .content {
                padding: 16px 12px;
            }

            .admin-topbar {
                min-height: 68px;
                padding: 10px 12px;
            }

            .admin-page-title h1 {
                font-size: 16px;
            }

            .admin-page-title p {
                font-size: 10px;
            }

            .admin-profile-info {
                display: none;
            }

            .footer {
                padding: 16px 10px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    @include('layouts.admin.sidebar')

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <main class="main">

        @include('layouts.admin.navbar')

        <div class="content">
            @yield('content')
        </div>

        @include('layouts.admin.footer')

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function() {
                document.body.classList.toggle('sidebar-open');
            });
        }

        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', function() {
                document.body.classList.remove('sidebar-open');
            });
        }

        document.querySelectorAll('.sidebar-menu a').forEach(function(link) {
            link.addEventListener('click', function() {
                document.body.classList.remove('sidebar-open');
            });
        });
    </script>

    @stack('scripts')

</body>

</html>