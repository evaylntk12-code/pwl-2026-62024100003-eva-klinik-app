<!--begin::Sidebar-->
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ route('dashboard') }}" class="brand-link">
            <img src="{{ asset('adminLTE/assets/img/AdminLTELogo.png') }}" alt="Logo"
                 class="brand-image opacity-75 shadow" />
            <span class="brand-text fw-light">Sistem Informasi Klinik</span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2" aria-label="Main navigation">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" id="navigation">

                {{-- Dashboard: semua user yang sudah login --}}
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}"
                       class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                {{-- Pasien: admin, registration --}}
                @if (Auth::user()->hasRole('admin', 'registration'))
                    <li class="nav-item">
                        <a href="{{ route('pasien.index') }}"
                        class="nav-link {{ request()->routeIs('pasien.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-people"></i>
                            <p>Pasien</p>
                        </a>
                    </li>
                @endif

                {{-- Pendaftaran: admin, registration, doctor --}}
                @if (Auth::user()->hasRole('admin', 'registration', 'doctor'))
                    <li class="nav-item">
                        <a href="{{ route('pendaftaran.index') }}"
                        class="nav-link {{ request()->routeIs('pendaftaran.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-clipboard-check"></i>
                            <p>Pendaftaran</p>
                        </a>
                    </li>
                @endif

                {{-- Pemeriksaan: admin, doctor --}}
                @if (Auth::user()->hasRole('admin', 'doctor'))
                    <li class="nav-item">
                        <a href="{{ route('pemeriksaan.index') }}"
                           class="nav-link {{ request()->routeIs('pemeriksaan.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-heart-pulse"></i>
                            <p>Pemeriksaan</p>
                        </a>
                    </li>
                @endif

                {{-- Data master dan user: hanya admin --}}
                @if (Auth::user()->hasRole('admin'))
                    <li class="nav-item">
                        <a href="{{ route('dokter.index') }}"
                           class="nav-link {{ request()->routeIs('dokter.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-person-badge"></i>
                            <p>Dokter</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('poli.index') }}"
                           class="nav-link {{ request()->routeIs('poli.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-hospital"></i>
                            <p>Poli</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('users.index') }}"
                           class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-person-gear"></i>
                            <p>Manajemen User</p>
                        </a>
                    </li>
                @endif

                {{-- Jadwal: semua user yang sudah login --}}
                <li class="nav-item">
                    <a href="{{ route('jadwal.index') }}"
                       class="nav-link {{ request()->routeIs('jadwal.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-calendar3"></i>
                        <p>Jadwal</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</aside>
<!--end::Sidebar-->