<nav class="navbar navbar-expand-lg navbar-light navbar-glass" role="navigation"
    aria-label="Navigasi Pelamar">
    <div class="container">

        {{-- Brand --}}
        <a href="{{ route('pelamar.beranda') }}" class="navbar-brand d-flex align-items-center gap-2"
            aria-label="Beranda Pelamar - Pansel Kota Bogor">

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
            data-bs-toggle="collapse" data-bs-target="#navbarPelamar"
            aria-controls="navbarPelamar" aria-expanded="false"
            aria-label="Buka menu navigasi pelamar">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Nav Links & Logout --}}
        <div class="collapse navbar-collapse" id="navbarPelamar">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-2" role="list">
                <li class="nav-item">
                    <a href="{{ route('pelamar.beranda') }}"
                        class="nav-link px-2 {{ request()->routeIs('pelamar.beranda') ? 'active text-primary fw-semibold' : 'text-secondary' }}">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('pelamar.profil') }}"
                        class="nav-link px-2 {{ request()->routeIs('pelamar.profil*') ? 'active text-primary fw-semibold' : 'text-secondary' }}">
                        Profil
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('pelamar.registrasi.index') }}"
                        class="nav-link px-2 {{ request()->routeIs('pelamar.registrasi.*') ? 'active text-primary fw-semibold' : 'text-secondary' }}">
                        Registrasi
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('pelamar.dokumen.index') }}"
                        class="nav-link px-2 {{ request()->routeIs('pelamar.dokumen.*') ? 'active text-primary fw-semibold' : 'text-secondary' }}">
                        Dokumen
                    </a>
                </li>

                <li class="nav-item">
                    <span class="nav-link px-2 text-muted"
                        style="opacity: 0.55; cursor: not-allowed; pointer-events: none;"
                        aria-disabled="true"
                        title="Menu Status belum aktif">
                        Status
                    </span>
                </li>

                <li class="nav-item ms-lg-1">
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

