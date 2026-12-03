<aside class="sidebar" id="petugasSidebar">

    {{-- BRAND --}}
    <div class="sidebar-brand">
        <div class="brand-icon">
            <i class="fas fa-shield-alt"></i>
        </div>

        <div class="brand-text">
            <h2>Pengaduan P4MI</h2>
            <p>PORTAL PETUGAS</p>
        </div>

        {{-- TOMBOL TUTUP MOBILE --}}
        <button type="button" class="sidebar-close" id="sidebarClose"
            aria-label="Tutup menu">
            <i class="fas fa-times"></i>
        </button>
    </div>

    {{-- MENU UTAMA --}}
    <div class="menu-title">MENU UTAMA</div>

    <ul class="sidebar-menu">

        <li>
            <a href="{{ route('petugas.dashboard') }}"
                class="{{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">

                <span class="menu-icon">
                    <i class="fas fa-th-large"></i>
                </span>

                <span>Dashboard</span>
            </a>
        </li>

    </ul>

    {{-- PENGELOLAAN PENGADUAN --}}
    <div class="menu-title">PENGELOLAAN PENGADUAN</div>

    <ul class="sidebar-menu">

        <li>
            <a href="{{ route('petugas.pengaduan.index') }}"
                class="{{ request()->routeIs('petugas.pengaduan.index', 'petugas.pengaduan.show', 'petugas.pengaduan.edit', 'petugas.pengaduan.create') ? 'active' : '' }}">

                <span class="menu-icon">
                    <i class="fas fa-file-alt"></i>
                </span>

                <span>Data Pengaduan</span>
            </a>
        </li>

    </ul>

    {{-- LOGOUT --}}
    <div class="logout-menu">

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="logout-button">
                <span class="menu-icon">
                    <i class="fas fa-sign-out-alt"></i>
                </span>

                <span>Keluar</span>
            </button>
        </form>

    </div>

</aside>

{{-- OVERLAY MOBILE --}}
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<style>
    /* SIDEBAR DASAR */
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 255px;
        height: 100vh;
        height: 100dvh;
        background: #111827;
        color: #fff;
        padding: 24px 15px;
        z-index: 1100;
        overflow-y: auto;
        overscroll-behavior: contain;
        transition: transform .3s ease;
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
        display: flex;
        align-items: center;
        justify-content: center;
        background: #0d6efd;
        border-radius: 11px;
        font-size: 18px;
    }

    .brand-text {
        min-width: 0;
    }

    .brand-text h2 {
        font-size: 16px;
        font-weight: 800;
        white-space: nowrap;
    }

    .brand-text p {
        color: #9ca3af;
        font-size: 10px;
        margin-top: 3px;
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
        margin-bottom: 5px;
    }

    .sidebar-menu a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        color: #aeb7c5;
        border-radius: 9px;
        font-size: 13px;
        transition: .2s ease;
    }

    .sidebar-menu a:hover,
    .sidebar-menu a.active {
        background: #1f2937;
        color: #fff;
    }

    .sidebar-menu a.active {
        border-left: 3px solid #0d6efd;
    }

    .menu-icon {
        width: 22px;
        flex-shrink: 0;
        text-align: center;
        font-size: 16px;
    }

    /* LOGOUT */
    .logout-menu {
        margin-top: 25px;
        padding-top: 15px;
        border-top: 1px solid rgba(255, 255, 255, .08);
    }

    .logout-button {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        border: none;
        border-radius: 9px;
        background: transparent;
        color: #fca5a5;
        font-size: 13px;
        text-align: left;
        cursor: pointer;
    }

    .logout-button:hover {
        background: #1f2937;
        color: #fff;
    }

    /* TOMBOL TUTUP */
    .sidebar-close {
        display: none;
        margin-left: auto;
        width: 35px;
        height: 35px;
        flex-shrink: 0;
        border: none;
        border-radius: 9px;
        background: rgba(255, 255, 255, .1);
        color: #fff;
        font-size: 17px;
        cursor: pointer;
    }

    /* OVERLAY */
    .sidebar-overlay {
        display: none;
    }

    /* MOBILE / ANDROID */
    @media (max-width: 750px) {

        .sidebar {
            width: min(285px, 85vw);
            max-width: 100%;
            height: 100vh;
            height: 100dvh;
            padding: 20px 15px;
            transform: translateX(-100%);
            visibility: hidden;
            box-shadow: 8px 0 30px rgba(0, 0, 0, .18);
        }

        .sidebar.active {
            transform: translateX(0);
            visibility: visible;
        }

        .sidebar-brand {
            padding-bottom: 20px;
        }

        .brand-text {
            display: block;
        }

        .brand-text h2 {
            font-size: 15px;
        }

        .menu-title {
            display: block;
        }

        .sidebar-menu a {
            justify-content: flex-start;
            padding: 13px 12px;
        }

        .sidebar-menu a span:not(.menu-icon) {
            display: inline;
        }

        .sidebar-menu a.active {
            border-left: 3px solid #0d6efd;
        }

        .logout-button {
            justify-content: flex-start;
        }

        .sidebar-close {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-overlay {
            position: fixed;
            inset: 0;
            z-index: 1050;
            display: block;
            background: rgba(15, 23, 42, .55);
            opacity: 0;
            visibility: hidden;
            transition: .3s ease;
        }

        .sidebar-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        body.sidebar-open {
            overflow: hidden;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const sidebar = document.getElementById('petugasSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const closeButton = document.getElementById('sidebarClose');
        const menuButton = document.getElementById('sidebarToggle');

        function openSidebar() {
            sidebar.classList.add('active');
            overlay.classList.add('active');
            document.body.classList.add('sidebar-open');

            if (menuButton) {
                menuButton.setAttribute('aria-expanded', 'true');
            }
        }

        function closeSidebar() {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
            document.body.classList.remove('sidebar-open');

            if (menuButton) {
                menuButton.setAttribute('aria-expanded', 'false');
            }
        }

        if (menuButton) {
            menuButton.addEventListener('click', function() {
                if (sidebar.classList.contains('active')) {
                    closeSidebar();
                } else {
                    openSidebar();
                }
            });
        }

        if (closeButton) {
            closeButton.addEventListener('click', closeSidebar);
        }

        if (overlay) {
            overlay.addEventListener('click', closeSidebar);
        }

        sidebar.querySelectorAll('a').forEach(function(link) {
            link.addEventListener('click', closeSidebar);
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeSidebar();
            }
        });

        window.addEventListener('resize', function() {
            if (window.innerWidth > 750) {
                closeSidebar();
            }
        });

    });
</script>