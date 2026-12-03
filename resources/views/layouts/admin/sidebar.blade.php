<aside class="sidebar">

    {{-- BRAND --}}
    <div class="sidebar-brand">

        <div class="brand-icon">P4MI</div>

        <div class="brand-text">
            <h2>Pengaduan P4MI</h2>
            <p>ADMINISTRATOR</p>
        </div>

    </div>

    {{-- DASHBOARD --}}
    <div class="menu-title">Menu Utama</div>

    <ul class="sidebar-menu">

        <li>
            <a href="{{ route('admin.dashboard') }}"
                class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="menu-icon"><i class="bi bi-grid-1x2"></i></span>
                <span>Dashboard</span>
            </a>
        </li>

    </ul>

    {{-- PENGELOLAAN PENGGUNA --}}
    <div class="menu-title">Pengelolaan Pengguna</div>

    <ul class="sidebar-menu">

        <li>
            <a href="{{ route('admin.user.index') }}"
                class="{{ request()->routeIs('admin.user.*') ? 'active' : '' }}">
                <span class="menu-icon"><i class="bi bi-person-gear"></i></span>
                <span>Data User</span>
            </a>
        </li>

        <li>
            <a href="{{ route('admin.pengadu.index') }}"
                class="{{ request()->routeIs('admin.pengadu.*') ? 'active' : '' }}">
                <span class="menu-icon"><i class="bi bi-people"></i></span>
                <span>Data Pengadu</span>
            </a>
        </li>

    </ul>

    {{-- DATA MASTER --}}
    <div class="menu-title">Data Master</div>

    <ul class="sidebar-menu">

        <li>
            <a href="{{ route('admin.kategori.index') }}"
                class="{{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                <span class="menu-icon"><i class="bi bi-tags"></i></span>
                <span>Kategori</span>
            </a>
        </li>

        <li>
            <a href="{{ route('admin.wilayah.index') }}"
                class="{{ request()->routeIs('admin.wilayah.*') ? 'active' : '' }}">
                <span class="menu-icon"><i class="bi bi-geo-alt"></i></span>
                <span>Wilayah</span>
            </a>
        </li>

        <li>
            <a href="{{ route('admin.negara.index') }}"
                class="{{ request()->routeIs('admin.negara.*') ? 'active' : '' }}">
                <span class="menu-icon"><i class="bi bi-globe"></i></span>
                <span>Negara</span>
            </a>
        </li>

        <li>
            <a href="{{ route('admin.perusahaan.index') }}"
                class="{{ request()->routeIs('admin.perusahaan.*') ? 'active' : '' }}">
                <span class="menu-icon"><i class="bi bi-building"></i></span>
                <span>Perusahaan</span>
            </a>
        </li>

    </ul>

    {{-- LAYANAN --}}
    <div class="menu-title">Layanan Pengaduan</div>

    <ul class="sidebar-menu">

        <li>
            <a href="{{ route('admin.pmi.index') }}"
                class="{{ request()->routeIs('admin.pmi.*') ? 'active' : '' }}">
                <span class="menu-icon"><i class="bi bi-person-vcard"></i></span>
                <span>Data PMI</span>
            </a>
        </li>

        <li>
            <a href="{{ route('admin.pengaduan.index') }}"
                class="{{ request()->routeIs('admin.pengaduan.*') ? 'active' : '' }}">
                <span class="menu-icon"><i class="bi bi-file-earmark-text"></i></span>
                <span>Data Pengaduan</span>
            </a>
        </li>

        <li>
            <a href="{{ route('admin.tindaklanjut.index') }}"
                class="{{ request()->routeIs('admin.tindaklanjut.*') ? 'active' : '' }}">
                <span class="menu-icon"><i class="bi bi-clipboard-check"></i></span>
                <span>Penanganan</span>
            </a>
        </li>

        <li>
            <a href="{{ route('admin.penugasan.index') }}"
                class="{{ request()->routeIs('admin.penugasan.*') ? 'active' : '' }}">
                <span class="menu-icon"><i class="bi bi-person-check"></i></span>
                <span>Penugasan</span>
            </a>
        </li>

        <li>
            <a href="{{ route('admin.riwayatstatus.index') }}"
                class="{{ request()->routeIs('admin.riwayatstatus.*') ? 'active' : '' }}">
                <span class="menu-icon"><i class="bi bi-clock-history"></i></span>
                <span>Riwayat Status</span>
            </a>
        </li>

    </ul>

    {{-- LAPORAN DAN AKTIVITAS --}}
    <div class="menu-title">Laporan dan Aktivitas</div>

    <ul class="sidebar-menu">

        <li>
            <a href="{{ route('admin.laporan.index') }}"
                class="{{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                <span class="menu-icon"><i class="bi bi-bar-chart"></i></span>
                <span>Laporan</span>
            </a>
        </li>

        <li>
            <a href="{{ route('admin.logaktivitas.index') }}"
                class="{{ request()->routeIs('admin.logaktivitas.*') ? 'active' : '' }}">
                <span class="menu-icon"><i class="bi bi-activity"></i></span>
                <span>Log Aktivitas</span>
            </a>
        </li>

    </ul>

    {{-- LOGOUT --}}
    <div class="menu-divider"></div>

    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button type="submit" class="logout-button">
            <span class="menu-icon"><i class="bi bi-box-arrow-left"></i></span>
            <span>Keluar dari Aplikasi</span>
        </button>
    </form>

</aside>