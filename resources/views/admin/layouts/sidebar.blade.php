
<aside class="sidebar">
    <div class="brand">
        <div class="brand-icon">⚓</div>
        <div>
            <h2>LINTAS RAAS</h2>
            <p>Administrator Panel</p>
        </div>
    </div>

    <div class="menu-title">MENU UTAMA</div>

    <nav class="menu">

        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="menu-icon">▦</span>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.jadwal-kapal.index') }}"
           class="{{ request()->routeIs('admin.jadwal-kapal.*') ? 'active' : '' }}">
            <span class="menu-icon">🗓</span>
            <span>Jadwal Kapal</span>
        </a>

        <a href="{{ route('admin.armada.index') }}"
           class="{{ request()->routeIs('admin.armada.*') ? 'active' : '' }}">
            <span class="menu-icon">🚢</span>
            <span>Data Armada</span>
        </a>

        <a href="{{ route('admin.informasi.index') }}"
           class="{{ request()->routeIs('admin.informasi.*') ? 'active' : '' }}">
            <span class="menu-icon">ℹ</span>
            <span>Informasi</span>
        </a>

        <a href="{{ route('admin.pengumuman.index') }}"
           class="{{ request()->routeIs('admin.pengumuman.*') ? 'active' : '' }}">
            <span class="menu-icon">📢</span>
            <span>Pengumuman</span>
        </a>

        <a href="{{ route('admin.pesan-masuk.index') }}"
           class="{{ request()->routeIs('admin.pesan-masuk.*') ? 'active' : '' }}">
            <span class="menu-icon">✉</span>
            <span>Pesan Masuk</span>
        </a>

    </nav>

    <div class="sidebar-bottom">
        <div class="menu-title">AKUN</div>

        <div class="admin-profile">
            <div class="avatar">A</div>
            <div>
                <h4>Administrator</h4>
                <p>Admin Lintas Raas</p>
            </div>
        </div>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">
                ↪ &nbsp; Keluar
            </button>
        </form>
    </div>
</aside>
