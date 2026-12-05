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
                <a href="{{ route('admin.data-ruang') }}"
                    class="nav-link {{ request()->routeIs('admin.data-ruang') ? 'active' : '' }}" id="menu-ruang"
                    title="Data Ruang">
                    <div class="sb-nav-link-icon"><i class="fas fa-door-open"></i></div>
                    Data Ruang
                </a>
            </div>
        </div>

        <!-- Sidebar Profile (Dynamic Footer) -->
        <div class="sb-sidenav-footer">
            <div class="small">Administrator</div>
            admin@sipera.test
        </div>
    </nav>
</div>

<!-- ==========================================
END: Sidebar Component
========================================== -->