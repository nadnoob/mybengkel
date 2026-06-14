<nav class="navbar top-navbar">
    <div class="container-fluid p-0">
        <button type="button" id="sidebarCollapse" class="btn btn-light border d-lg-none">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div class="d-none d-md-flex align-items-center">
            <span class="fw-medium outfit" style="color: var(--text-secondary);">Sistem Manajemen Bengkel Kendaraan</span>
        </div>
        <div class="d-flex align-items-center gap-3 ms-auto">
            <!-- Theme Toggle -->
            <button type="button" id="themeToggle" class="btn-theme-toggle" title="Ubah Tema">
                <i class="fa-solid fa-moon" id="themeIcon"></i>
            </button>

            <!-- User Dropdown -->
            <div class="dropdown">
                <a class="d-flex align-items-center gap-2 text-decoration-none dropdown-toggle fw-semibold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: var(--text-primary);">
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-dark" style="width: 38px; height: 38px; background: linear-gradient(135deg, #f59e0b, #f97316);">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <span class="d-none d-sm-inline">{{ Auth::user()->name ?? 'Administrator' }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm mt-2">
                    <li>
                        <a class="dropdown-item py-2" href="{{ route('profile.edit') }}">
                            <i class="fa-solid fa-user-circle me-2" style="color: var(--text-secondary);"></i>Edit Profil
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item py-2 text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fa-solid fa-sign-out-alt me-2"></i>Keluar
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
