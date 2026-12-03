<nav class="top-navbar">

    <div class="navbar-left">

        <button
            class="sidebar-toggle"
            id="sidebarToggle"
            type="button"
            aria-label="Buka menu navigasi"
            aria-expanded="false">
            <i class="bi bi-list"></i>
        </button>

        <div class="navbar-heading">
            <h5 class="navbar-title">
                @yield('page-title', 'Dashboard Pengadu')
            </h5>

            <div class="navbar-subtitle">
                <i class="bi bi-house-door"></i>
                Portal Layanan Pengaduan P4MI
            </div>
        </div>

    </div>

    <div class="navbar-user">

        <div class="navbar-user-info">
            <strong>
                {{ auth('pengadu')->user()->nama ?? 'Pengadu' }}
            </strong>

            <small>
                <i class="bi bi-person-check-fill"></i>
                Pengguna Pengadu
            </small>
        </div>

        <div class="navbar-avatar">
            {{ strtoupper(substr(auth('pengadu')->user()->nama ?? 'P', 0, 1)) }}
        </div>

    </div>

</nav>

<style>
    .top-navbar {
        min-height: 76px;
        width: 100%;
        padding: 13px 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        background: #ffffff;
        border-bottom: 1px solid #e9f0ec;
        box-shadow: 0 3px 12px rgba(20, 60, 45, .035);
        position: sticky;
        top: 0;
        z-index: 100;
    }

    .navbar-left {
        display: flex;
        align-items: center;
        gap: 15px;
        min-width: 0;
    }

    .sidebar-toggle {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e3eee8;
        border-radius: 11px;
        background: #f4faf6;
        color: #167653;
        font-size: 23px;
        cursor: pointer;
        transition: .2s ease;
        flex-shrink: 0;
    }

    .sidebar-toggle:hover {
        background: #167653;
        color: #ffffff;
        border-color: #167653;
    }

    .navbar-heading {
        min-width: 0;
    }

    .navbar-title {
        margin: 0;
        color: #203d32;
        font-size: 18px;
        font-weight: 800;
        line-height: 1.4;
    }

    .navbar-subtitle {
        margin-top: 3px;
        color: #89978f;
        font-size: 11px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .navbar-subtitle i {
        color: #16805e;
    }

    .navbar-user {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 6px 10px 6px 14px;
        border: 1px solid #edf2ef;
        border-radius: 13px;
        background: #fbfdfc;
        flex-shrink: 0;
    }

    .navbar-user-info {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 4px;
    }

    .navbar-user-info strong {
        color: #294237;
        font-size: 12px;
        font-weight: 700;
        max-width: 180px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .navbar-user-info small {
        color: #89978f;
        font-size: 10px;
    }

    .navbar-user-info small i {
        color: #16805e;
        margin-right: 3px;
    }

    .navbar-avatar {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: linear-gradient(135deg, #145c49, #20a078);
        color: #ffffff;
        font-size: 17px;
        font-weight: 800;
        flex-shrink: 0;
        box-shadow: 0 4px 10px rgba(22, 128, 94, .15);
    }

    @media (max-width: 768px) {
        .top-navbar {
            min-height: 68px;
            padding: 11px 15px;
        }

        .navbar-left {
            gap: 10px;
        }

        .navbar-title {
            font-size: 15px;
        }

        .navbar-subtitle {
            font-size: 10px;
        }

        .navbar-user {
            gap: 8px;
            padding: 4px;
            border: none;
            background: transparent;
        }

        .navbar-user-info strong {
            max-width: 100px;
            font-size: 11px;
        }

        .navbar-user-info small {
            font-size: 9px;
        }

        .navbar-avatar {
            width: 37px;
            height: 37px;
            font-size: 15px;
        }
    }

    @media (max-width: 420px) {
        .navbar-subtitle {
            display: none;
        }

        .navbar-user-info strong {
            max-width: 75px;
        }
    }
</style>