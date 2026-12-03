<header class="topbar">

    <div class="page-title">
        <h1>@yield('page-title', 'Dashboard')</h1>
        <p>
            <i class="fa-solid fa-shield-halved"></i>
            Panel Petugas Pengaduan P4MI
        </p>
    </div>

    <div class="petugas-profile">

        <div class="profile-avatar">
            {{ strtoupper(substr(auth('user')->user()->nama ?? 'P', 0, 1)) }}
        </div>

        <div class="profile-info">
            <strong>
                {{ auth('user')->user()->nama ?? 'Petugas' }}
            </strong>

            <span>
                <i class="fa-solid fa-circle-check"></i>
                Petugas
            </span>
        </div>

    </div>

</header>

<style>
    .topbar {
        min-height: 76px;
        background: #fff;
        border-bottom: 1px solid #e8ecf3;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 32px;
        gap: 15px;
        position: sticky;
        top: 0;
        z-index: 900;
    }

    .page-title h1 {
        font-size: 20px;
        font-weight: 700;
        color: #172033;
    }

    .page-title p {
        font-size: 12px;
        color: #8a94a6;
        margin-top: 5px;
    }

    .page-title p i {
        color: #0d6efd;
        margin-right: 5px;
    }

    .petugas-profile {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .profile-avatar {
        width: 42px;
        height: 42px;
        background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        color: #0d6efd;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        font-weight: 800;
        flex-shrink: 0;
    }

    .profile-info strong {
        display: block;
        font-size: 13px;
        color: #172033;
        margin-bottom: 4px;
    }

    .profile-info span {
        color: #8993a4;
        font-size: 11px;
    }

    .profile-info span i {
        color: #16a34a;
        font-size: 10px;
        margin-right: 3px;
    }

    @media (max-width: 750px) {
        .topbar {
            min-height: 70px;
            padding: 12px 16px;
        }

        .profile-info {
            display: none;
        }

        .page-title h1 {
            font-size: 17px;
        }

        .page-title p {
            font-size: 10px;
        }

        .profile-avatar {
            width: 37px;
            height: 37px;
        }
    }
</style>