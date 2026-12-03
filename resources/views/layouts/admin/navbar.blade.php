
<header class="admin-topbar">

    <div class="admin-topbar-left">

        <button type="button" class="sidebar-toggle" id="sidebarToggle"
            aria-label="Buka atau tutup menu">
            <i class="bi bi-list"></i>
        </button>

        <div class="admin-page-title">
            <h1>@yield('page-title', 'Dashboard Admin')</h1>

            <p>
                @yield('page-description', 'Sistem Informasi Pengaduan P4MI')
            </p>
        </div>

    </div>

    <div class="admin-topbar-profile">

        <div class="admin-profile-avatar">
            {{ strtoupper(substr(auth('user')->user()->nama ?? 'A', 0, 1)) }}
        </div>

        <div class="admin-profile-info">

            <strong>
                {{ auth('user')->user()->nama ?? 'Administrator' }}
            </strong>

            <span>
                <i class="bi bi-shield-check text-primary"></i>
                Administrator
            </span>

        </div>

    </div>

</header>
