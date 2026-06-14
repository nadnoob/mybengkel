<div class="sidebar">
    <div class="sidebar-brand">
        <i class="fa-solid fa-screwdriver-wrench"></i> MyBengkel
    </div>
    <ul class="sidebar-menu">
        <li class="menu-item {{ Request::routeIs('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}">
                <i class="fa-solid fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="menu-header">Master Data</li>
        <li class="menu-item {{ Request::routeIs('pelanggan.*') ? 'active' : '' }}">
            <a href="{{ route('pelanggan.index') }}">
                <i class="fa-solid fa-users"></i>
                <span>Pelanggan</span>
            </a>
        </li>
        <li class="menu-item {{ Request::routeIs('kendaraan.*') ? 'active' : '' }}">
            <a href="{{ route('kendaraan.index') }}">
                <i class="fa-solid fa-car"></i>
                <span>Kendaraan</span>
            </a>
        </li>
        <li class="menu-item {{ Request::routeIs('mekanik.*') ? 'active' : '' }}">
            <a href="{{ route('mekanik.index') }}">
                <i class="fa-solid fa-user-gear"></i>
                <span>Mekanik</span>
            </a>
        </li>
        <li class="menu-item {{ Request::routeIs('suku-cadang.*') ? 'active' : '' }}">
            <a href="{{ route('suku-cadang.index') }}">
                <i class="fa-solid fa-gears"></i>
                <span>Suku Cadang</span>
            </a>
        </li>

        <li class="menu-header">Transaksi</li>
        <li class="menu-item {{ Request::routeIs('servis.*') ? 'active' : '' }}">
            <a href="{{ route('servis.index') }}">
                <i class="fa-solid fa-clipboard-list"></i>
                <span>Servis</span>
            </a>
        </li>

        <li class="menu-header">Laporan</li>
        <li class="menu-item {{ Request::routeIs('laporan.servis') ? 'active' : '' }}">
            <a href="{{ route('laporan.servis') }}">
                <i class="fa-solid fa-file-invoice-dollar"></i>
                <span>Data Servis</span>
            </a>
        </li>
        <li class="menu-item {{ Request::routeIs('laporan.sparepart') ? 'active' : '' }}">
            <a href="{{ route('laporan.sparepart') }}">
                <i class="fa-solid fa-cubes"></i>
                <span>Sparepart</span>
            </a>
        </li>
        <li class="menu-item {{ Request::routeIs('laporan.pelanggan') ? 'active' : '' }}">
            <a href="{{ route('laporan.pelanggan') }}">
                <i class="fa-solid fa-file-users"></i>
                <span>Pelanggan</span>
            </a>
        </li>
        <li class="menu-item {{ Request::routeIs('laporan.kendaraan') ? 'active' : '' }}">
            <a href="{{ route('laporan.kendaraan') }}">
                <i class="fa-solid fa-car-side"></i>
                <span>Kendaraan</span>
            </a>
        </li>

        <li class="menu-header">Sistem</li>
        <li class="menu-item {{ Request::routeIs('profile.*') ? 'active' : '' }}">
            <a href="{{ route('profile.edit') }}">
                <i class="fa-solid fa-user-circle"></i>
                <span>Profil</span>
            </a>
        </li>
        <li class="menu-item">
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fa-solid fa-sign-out-alt"></i>
                <span>Keluar</span>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </li>
    </ul>
</div>
