<nav class="navbar navbar-expand-lg navbar-light navbar-glass" role="navigation"
    aria-label="Navigasi Admin">
    <div class="container">

        {{-- Brand --}}
        <a href="{{ route('admin.index') }}" class="navbar-brand d-flex align-items-center gap-2"
            aria-label="Beranda Admin - Pansel Kota Bogor">

            <div class="navbar-brand-icon">
                <img src="{{ asset('images/kota_bogor.png') }}"
                    alt="Logo Kota Bogor"
                    style="filter: drop-shadow(0 3px 6px rgba(0, 0, 0, 0.25));">
            </div>

            <div class="lh-sm">
                <div class="fw-bold text-dark" style="font-size: 1.25rem; letter-spacing: -0.01em;">
                    Pansel Kota Bogor
                </div>
                <div class="text-muted" style="font-size: 0.85rem;">
                    Portal Pendaftaran Seleksi
                </div>
            </div>
        </a>

        {{-- Mobile Toggle --}}
        <button class="navbar-toggler border-0" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarAdmin"
            aria-controls="navbarAdmin" aria-expanded="false"
            aria-label="Buka menu navigasi admin">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Nav Links & Right Controls --}}
        <div class="collapse navbar-collapse" id="navbarAdmin">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-2" role="list">
                <li class="nav-item">
                    <a href="{{ route('admin.index') }}"
                        class="nav-link px-2 {{ request()->routeIs('admin.index') ? 'active text-primary fw-semibold' : 'text-secondary' }}">
                        Beranda
                    </a>
                </li>

                {{-- Ikon Notifikasi --}}
                <li class="nav-item">
                    <a href="#" class="nav-link px-2 text-primary d-inline-flex align-items-center"
                        aria-label="Notifikasi">
                        <i class="bi bi-bell fs-5"></i>
                    </a>
                </li>

                {{-- Dropdown ADMIN --}}
                <li class="nav-item dropdown">
                    <a class="btn btn-outline-primary btn-sm px-3 py-1 rounded-pill fw-semibold dropdown-toggle"
                        style="font-size: 0.85rem;"
                        href="#" id="adminDropdown" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        ADMIN
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border"
                        style="border-color: var(--page-border); border-radius: 10px;"
                        aria-labelledby="adminDropdown">
                        <li>
                            <a class="dropdown-item py-2 px-3 fw-medium text-dark"
                                href="{{ route('admin.lamaran.index') }}">
                                Lamaran
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item py-2 px-3 fw-medium text-dark"
                                href="{{ route('admin.jabatan.index') }}">
                                Jabatan
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item py-2 px-3 fw-medium text-dark"
                                href="{{ route('admin.persyaratan.index') }}">
                                Persyaratan
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item py-2 px-3 fw-medium text-dark"
                                href="{{ route('admin.users.index') }}">
                                Users
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item py-2 px-3 fw-medium text-dark"
                                href="{{ route('admin.jadwal.index') }}">
                                Jadwal
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item py-2 px-3 fw-medium text-dark"
                                href="{{ route('admin.pengumuman.index') }}">
                                Pengumuman
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item py-2 px-3 fw-medium text-dark"
                                href="{{ route('admin.pengumuman-detail.index') }}">
                                Detail Pengumuman
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item py-2 px-3 fw-medium text-dark"
                                href="{{ route('admin.pertanyaan.index') }}">
                                Pertanyaan
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Tombol LOGOUT --}}
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit"
                            class="btn btn-outline-primary btn-sm px-3 py-1 rounded-pill fw-semibold"
                            style="font-size: 0.85rem;">
                            LOGOUT
                        </button>
                    </form>
                </li>
            </ul>
        </div>

    </div>
</nav>

