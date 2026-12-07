<!-- ==========================================
 START: Sidebar Component (SB Admin)
 ========================================== -->

<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                <div class="sb-sidenav-menu-heading">Menu</div>

                <!-- dashboard -->
                <a href="{{ route('admin.dashboard') }}"
                    class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" id="menu-overview"
                    title="Overview">
                    <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                    Dashboard
                </a>

                <!-- data ruang -->
                <a href="{{ route('admin.ruang.index') }}"
                    class="nav-link {{ request()->routeIs('admin.ruang.*') ? 'active' : '' }}" id="menu-ruang"
                    title="Data Ruang">
                    <div class="sb-nav-link-icon"><i class="fas fa-door-open"></i></div>
                    Data Ruang
                </a>

                <!-- data kategori -->
                <a href="{{ route('admin.kategori.index') }}"
                    class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}" id="menu-kategori"
                    title="Data Kategori">
                    <div class="sb-nav-link-icon"><i class="fas fa-tags"></i></div>
                    Data Kategori
                </a>
            </div>
        </div>

        <!-- Sidebar Profile (Dynamic Footer) -->
        <div class="sb-sidenav-footer">
            <div class="small">{{ Auth::user()->name }}</div>
            {{ Auth::user()->email }}
        </div>
    </nav>
</div>

<!-- ==========================================
END: Sidebar Component
========================================== -->