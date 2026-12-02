<aside id="admin-sidebar" class="hidden lg:flex lg:flex-col w-64 shrink-0 bg-primary text-on-primary border-r border-secondary min-h-screen">
    <div class="h-16 px-5 flex items-center justify-between gap-3 border-b border-secondary">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0">
            <div class="w-9 h-9 rounded bg-secondary text-on-secondary flex items-center justify-center shrink-0">
                <i data-lucide="anchor" class="w-4 h-4" aria-hidden="true"></i>
            </div>
            <div class="flex flex-col min-w-0">
                <span class="font-headline text-label-lg text-on-primary leading-tight truncate">DISPERKIMHUB</span>
                <span class="font-body text-body-sm text-primary-container leading-tight truncate">Admin Transportasi</span>
            </div>
        </a>
        <button type="button" id="sidebar-close-btn" aria-label="Tutup navigasi admin" class="lg:hidden w-8 h-8 rounded border border-secondary flex items-center justify-center text-primary-container hover:bg-secondary">
            <i data-lucide="x" class="w-4 h-4" aria-hidden="true"></i>
        </button>
    </div>

    <nav aria-label="Menu Administrasi" class="flex-1 p-4 flex flex-col gap-6 overflow-y-auto">
        <div class="flex flex-col gap-1">
            <span class="px-3 font-label text-label-md uppercase tracking-wider text-primary-container opacity-75">Utama</span>
            <a href="{{ route('admin.dashboard') }}"
               @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif
               class="flex items-center gap-2.5 px-3 py-2 rounded font-label text-label-lg transition-colors duration-state-change {{ request()->routeIs('admin.dashboard') ? 'bg-secondary text-on-secondary' : 'text-primary-container hover:bg-secondary hover:text-on-secondary' }}">
                <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Ringkasan Dasbor</span>
            </a>
        </div>

        <div class="flex flex-col gap-1">
            <span class="px-3 font-label text-label-md uppercase tracking-wider text-primary-container opacity-75">Data Master</span>
            <a href="{{ route('admin.wilayah.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded font-label text-label-lg transition-colors duration-state-change {{ request()->routeIs('admin.wilayah.*') ? 'bg-secondary text-on-secondary' : 'text-primary-container hover:bg-secondary hover:text-on-secondary' }}">
                <i data-lucide="map" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Kepulauan</span>
            </a>
            <a href="{{ route('admin.pelabuhan.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded font-label text-label-lg transition-colors duration-state-change {{ request()->routeIs('admin.pelabuhan.*') ? 'bg-secondary text-on-secondary' : 'text-primary-container hover:bg-secondary hover:text-on-secondary' }}">
                <i data-lucide="anchor" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Pelabuhan</span>
            </a>
            <a href="{{ route('admin.lintasan.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded font-label text-label-lg transition-colors duration-state-change {{ request()->routeIs('admin.lintasan.*') ? 'bg-secondary text-on-secondary' : 'text-primary-container hover:bg-secondary hover:text-on-secondary' }}">
                <i data-lucide="navigation" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Rute Penyeberangan</span>
            </a>
            <a href="{{ route('admin.armada.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded font-label text-label-lg transition-colors duration-state-change {{ request()->routeIs('admin.armada.*') ? 'bg-secondary text-on-secondary' : 'text-primary-container hover:bg-secondary hover:text-on-secondary' }}">
                <i data-lucide="ship" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Armada Kapal</span>
            </a>
        </div>

        <div class="flex flex-col gap-1">
            <span class="px-3 font-label text-label-md uppercase tracking-wider text-primary-container opacity-75">Operasional</span>
            <a href="{{ route('admin.jadwal-kapal.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded font-label text-label-lg transition-colors duration-state-change {{ request()->routeIs('admin.jadwal-kapal.*') ? 'bg-secondary text-on-secondary' : 'text-primary-container hover:bg-secondary hover:text-on-secondary' }}">
                <i data-lucide="calendar-clock" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Jadwal Keberangkatan</span>
            </a>
            <a href="{{ route('admin.status-operasional.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded font-label text-label-lg transition-colors duration-state-change {{ request()->routeIs('admin.status-operasional.*') ? 'bg-secondary text-on-secondary' : 'text-primary-container hover:bg-secondary hover:text-on-secondary' }}">
                <i data-lucide="activity" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Status Operasional</span>
            </a>
            <a href="{{ route('admin.informasi.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded font-label text-label-lg transition-colors duration-state-change {{ request()->routeIs('admin.informasi.*') ? 'bg-secondary text-on-secondary' : 'text-primary-container hover:bg-secondary hover:text-on-secondary' }}">
                <i data-lucide="info" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Informasi &amp; Panduan</span>
            </a>
            <a href="{{ route('admin.pengumuman.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded font-label text-label-lg transition-colors duration-state-change {{ request()->routeIs('admin.pengumuman.*') ? 'bg-secondary text-on-secondary' : 'text-primary-container hover:bg-secondary hover:text-on-secondary' }}">
                <i data-lucide="megaphone" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Pengumuman</span>
            </a>
            <a href="{{ route('admin.pesan-masuk.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded font-label text-label-lg transition-colors duration-state-change {{ request()->routeIs('admin.pesan-masuk.*') ? 'bg-secondary text-on-secondary' : 'text-primary-container hover:bg-secondary hover:text-on-secondary' }}">
                <i data-lucide="mail" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Pesan Masuk</span>
            </a>
            <a href="{{ route('admin.users.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded font-label text-label-lg transition-colors duration-state-change {{ request()->routeIs('admin.users.*') ? 'bg-secondary text-on-secondary' : 'text-primary-container hover:bg-secondary hover:text-on-secondary' }}">
                <i data-lucide="users" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Pengguna Admin</span>
            </a>
        </div>
    </nav>

    <div class="p-4 border-t border-secondary flex flex-col gap-3">
        <a href="{{ route('beranda') }}" target="_blank" class="flex items-center gap-2.5 px-3 py-2 rounded text-primary-container hover:bg-secondary hover:text-on-secondary font-label text-label-lg transition-colors duration-state-change">
            <i data-lucide="external-link" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
            <span>Lihat Portal Publik</span>
        </a>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded border border-secondary text-primary-container hover:bg-danger hover:text-on-danger hover:border-danger font-label text-label-md transition-colors duration-state-change">
                <i data-lucide="log-out" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Keluar Sesi</span>
            </button>
        </form>
    </div>
</aside>
