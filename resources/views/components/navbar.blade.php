
<nav class="navbar navbar-expand-lg navbar-light {{ request()->routeIs('home') ? 'navbar-hero' : 'navbar-glass' }}" role="navigation"
    aria-label="Navigasi utama">
    <div class="container">

        {{-- Brand --}}
        <a href="{{ route('home') }}" class="navbar-brand d-flex align-items-center gap-2"
            aria-label="Beranda - Panitia Seleksi Pemerintah Kota Bogor" style="flex: 1;">

            <div class="navbar-brand-icon">
                <img src="{{ asset('images/kota_bogor.png') }}"
                    alt="Logo Kota Bogor"
                    style="filter: drop-shadow(0 3px 6px rgba(0, 0, 0, 0.99));">
            </div>

            <div class="lh-sm">
                <div class="fw-bold text-dark" style="font-size: 1.3rem; letter-spacing: -0.01em;">
                    Panitia Seleksi
                </div>
                <div class="text-muted" style="font-size: 0.95rem;">
                    Kota Bogor
                </div>
            </div>
        </a>

        {{-- Mobile Toggle --}}
        <button class="navbar-toggler border-0" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarMain"
            aria-controls="navbarMain" aria-expanded="false"
            aria-label="Buka menu navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Nav Links --}}
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav mx-auto gap-1" role="list">

                <li class="nav-item">
                    <a href="{{ route('home') }}"
                        class="nav-link px-3 {{ request()->routeIs('home') ? 'active' : 'text-secondary' }}">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('seleksi') }}"
                        class="nav-link px-3 {{ request()->routeIs('seleksi') ? 'active' : 'text-secondary' }}">
                        Pengumuman
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('arsip') }}"
                        class="nav-link px-3 {{ request()->routeIs('arsip') ? 'active' : 'text-secondary' }}">
                        Arsip
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('dasar-hukum') }}"
                        class="nav-link px-3 {{ request()->routeIs('dasar-hukum') ? 'active' : 'text-secondary' }}">
                        FAQ
                    </a>
                </li>

            </ul>
        </div>

        {{-- Auth Links --}}
        <div class="collapse navbar-collapse justify-content-end" id="navbarAuth" style="flex: 1;">
            <ul class="navbar-nav gap-2">

                @guest
                    <li class="nav-item">
                        <a href="{{ route('login') }}"
                            class="btn btn-outline-primary px-4 rounded-pill">
                            Masuk
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('register') }}"
                            class="btn btn-primary px-4 rounded-pill shadow-sm">
                            Daftar 
                        </a>
                    </li>
                @else
                    @if (Auth::user()->isAdmin())
                        <li class="nav-item">
                            <a href="{{ route('admin.index') }}"
                                class="btn btn-outline-primary px-4 rounded-pill">
                                Panel Admin
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="{{ route('pelamar.profil') }}"
                                class="btn btn-outline-primary px-4 rounded-pill">
                                Profil Saya
                            </a>
                        </li>
                    @endif

                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit"
                                class="btn btn-primary px-4 rounded-pill shadow-sm">
                                Logout
                            </button>
                        </form>
                    </li>
                @endguest

            </ul>
        </div>

    </div>
</nav>
