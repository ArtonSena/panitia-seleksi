@extends('layouts.app')

@section('title', 'Beranda - Panitia Seleksi Pemerintah Kota Bogor')
@section('meta_description',
    'Portal informasi resmi Panitia Seleksi Pemerintah Kota Bogor. Temukan informasi seleksi,
    jadwal, dan dasar hukum pelaksanaan seleksi.')

@section('content')

    {{-- ===============================
     HERO SECTION DENGAN SLIDESHOW BACKGROUND
     =============================== --}}
    <section class="hero-section" aria-labelledby="hero-heading">
        {{-- Slideshow Background Images --}}
        <div class="hero-slideshow" aria-hidden="true">
            <div class="hero-slide active" style="background-image: url('{{ asset('images/bg_bgr.jpg') }}');"></div>
            <div class="hero-slide" style="background-image: url('{{ asset('images/bg_bgr2.jpg') }}');"></div>
            <div class="hero-slide" style="background-image: url('{{ asset('images/bg_bgr3.jpg') }}');"></div>
            <div class="hero-overlay"></div>
        </div>

        <div class="container position-relative" style="z-index: 3;">

            {{-- Hero Top Row: Heading (kiri) + 4 Kartu Glassmorphism (kanan) --}}
            <div class="row align-items-center hero-content-row g-4">

                {{-- Kolom Kiri: Heading dan Tombol --}}
                <div class="col-lg-6 col-xl-6">
                    <span class="badge hero-badge px-3 py-2 mb-3 d-inline-flex align-items-center gap-2">
                        <span class="hero-badge-dot" aria-hidden="true"></span>
                        Portal Resmi Seleksi BUMD
                    </span>

                    <h1 class="display-5 fw-bold mb-3 hero-title" id="hero-heading">
                        Panitia Seleksi<br>
                        <span class="text-hero-accent">BUMD Kota Bogor</span>
                    </h1>

                    <p class="hero-lead mb-4">
                        Portal informasi seleksi BUMD Kota Bogor yang menyediakan informasi mengenai calon Direksi dan Dewan
                        Pengawas, tahapan seleksi, serta pengumuman hasil seleksi.
                    </p>

                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('seleksi') }}" class="btn btn-primary btn-hero-primary px-4 py-2" id="btn-lihat-seleksi">
                            <i class="bi bi-search me-2" aria-hidden="true"></i> Lihat Seleksi
                        </a>
                        <a href="{{ route('arsip') }}" class="btn btn-outline-light btn-hero-secondary px-4 py-2" id="btn-dasar-hukum">
                            <i class="bi bi-file-text me-2" aria-hidden="true"></i> Arsip
                        </a>
                    </div>
                </div>

                {{-- Kolom Kanan: 4 Kartu Glassmorphism --}}
                <div class="col-lg-6 col-xl-6">
                    <div class="hero-glass-grid">
                        {{-- Card 1: BUMD --}}
                        <div class="hero-glass-card">
                            <div class="hero-cat-icon-wrapper mb-1">
                                <i class="bi bi-buildings" aria-hidden="true"></i>
                            </div>
                            <div class="hero-cat-title">BUMD</div>
                            <div class="hero-cat-desc">Badan Usaha</div>
                        </div>

                        {{-- Card 2: Kredibel --}}
                        <div class="hero-glass-card">
                            <div class="hero-cat-icon-wrapper mb-1">
                                <i class="bi bi-shield-check" aria-hidden="true"></i>
                            </div>
                            <div class="hero-cat-title">Kredibel</div>
                            <div class="hero-cat-desc">Proses Seleksi</div>
                        </div>

                        {{-- Card 3: Objektif --}}
                        <div class="hero-glass-card">
                            <div class="hero-cat-icon-wrapper mb-1">
                                <i class="bi bi-clipboard2-check" aria-hidden="true"></i>
                            </div>
                            <div class="hero-cat-title">Objektif</div>
                            <div class="hero-cat-desc">Penilaian</div>
                        </div>

                        {{-- Card 4: Unggul --}}
                        <div class="hero-glass-card">
                            <div class="hero-cat-icon-wrapper mb-1">
                                <i class="bi bi-award" aria-hidden="true"></i>
                            </div>
                            <div class="hero-cat-title">Unggul</div>
                            <div class="hero-cat-desc">Kandidat</div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>


    {{-- ===============================
     SECTION NAVIGASI INFO: Seleksi, Jadwal, Arsip
     =============================== --}}
    <section class="info-nav-section" aria-labelledby="info-nav-heading">
        <div class="container">
            {{-- Header: Judul & Subjudul Informasi Seleksi --}}
            <div class="info-nav-header">
                <h2 class="info-nav-main-title" id="info-nav-heading">
                    Informasi Seleksi
                </h2>
                <p class="info-nav-main-desc">
                    Temukan informasi seleksi yang sedang berlangsung, jadwal tahapan, persyaratan.
                </p>
            </div>

            <div class="row g-3">

                {{-- Card Seleksi --}}
                <div class="col-md-4">
                    <a href="{{ route('seleksi') }}"
                        class="info-nav-card text-decoration-none d-flex flex-column h-100"
                        id="card-seleksi">
                        <div class="info-nav-icon-wrapper mb-3">
                            <i class="bi bi-people-fill" aria-hidden="true"></i>
                        </div>
                        <h3 class="info-nav-title mb-2">Seleksi</h3>
                        <p class="info-nav-desc mb-0">
                            Informasi mengenai seleksi yang sedang berlangsung di lingkungan Pemerintah Kota Bogor,
                            termasuk jenis dan persyaratannya.
                        </p>
                    </a>
                </div>

                {{-- Card Jadwal --}}
                <div class="col-md-4">
                    <div class="info-nav-card d-flex flex-column h-100" id="card-jadwal">
                        <div class="info-nav-icon-wrapper mb-3">
                            <i class="bi bi-calendar3" aria-hidden="true"></i>
                        </div>
                        <h3 class="info-nav-title mb-2">Jadwal</h3>
                        <p class="info-nav-desc mb-0">
                            Informasi jadwal dan tahapan seleksi secara lengkap. Pantau setiap tahapan mulai dari
                            pendaftaran hingga pengumuman hasil.
                        </p>
                    </div>
                </div>

                {{-- Card Arsip --}}
                <div class="col-md-4">
                    <a href="{{ route('dasar-hukum') }}"
                        class="info-nav-card text-decoration-none d-flex flex-column h-100"
                        id="card-dasar-hukum">
                        <div class="info-nav-icon-wrapper mb-3">
                            <i class="bi bi-archive-fill" aria-hidden="true"></i>
                        </div>
                        <h3 class="info-nav-title mb-2">Arsip</h3>
                        <p class="info-nav-desc mb-0">
                            Informasi pengumuman seleksi yang telah selesai beserta
                            dokumen dan data terkait yang tersimpan.
                        </p>
                    </a>
                </div>

            </div>

            <hr class="my-5" style="border: 0; border-top: 1px solid #E5E7EB; opacity: 1;">
        </div>
    </section>


    {{-- ===============================
     SECTION TAHAPAN SELEKSI RESMI
     =============================== --}}
    <section class="timeline-section" aria-labelledby="timeline-heading">
        <div class="container">
            {{-- Header dengan aksen vertikal bar di sebelah kiri & subjudul --}}
            <div class="timeline-header-wrap">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="timeline-accent-bar" aria-hidden="true"></span>
                    <h2 class="timeline-title" id="timeline-heading">
                        Tahapan Seleksi Resmi
                    </h2>
                </div>
                <p class="timeline-subtitle">
                    Berikut merupakan urutan tahapan dalam proses seleksi BUMD Kota Bogor.
                </p>
            </div>

            {{-- Grid Tahapan Seleksi Horizontal (2 Baris x 4 Kolom di Desktop) --}}
            <div class="timeline-grid">

                {{-- 01. Pendaftaran --}}
                <div class="timeline-step-item">
                    <div class="timeline-card">
                        <div class="timeline-number-badge" aria-hidden="true">01</div>
                        <div class="timeline-icon-box" aria-hidden="true">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>
                        <h3 class="timeline-step-title">Pendaftaran</h3>
                        <p class="timeline-step-desc">Pembukaan dan penerimaan berkas.</p>
                    </div>
                    <div class="timeline-arrow-connector" aria-hidden="true">
                        <i class="bi bi-chevron-right arrow-horizontal"></i>
                        <i class="bi bi-chevron-down arrow-vertical"></i>
                    </div>
                </div>

                {{-- 02. Seleksi Administrasi --}}
                <div class="timeline-step-item">
                    <div class="timeline-card">
                        <div class="timeline-number-badge" aria-hidden="true">02</div>
                        <div class="timeline-icon-box" aria-hidden="true">
                            <i class="bi bi-clipboard-check"></i>
                        </div>
                        <h3 class="timeline-step-title">Seleksi Administrasi</h3>
                        <p class="timeline-step-desc">Verifikasi persyaratan peserta.</p>
                    </div>
                    <div class="timeline-arrow-connector" aria-hidden="true">
                        <i class="bi bi-chevron-right arrow-horizontal"></i>
                        <i class="bi bi-chevron-down arrow-vertical"></i>
                    </div>
                </div>

                {{-- 03. Seleksi Rekam Jejak --}}
                <div class="timeline-step-item">
                    <div class="timeline-card">
                        <div class="timeline-number-badge" aria-hidden="true">03</div>
                        <div class="timeline-icon-box" aria-hidden="true">
                            <i class="bi bi-file-earmark-person"></i>
                        </div>
                        <h3 class="timeline-step-title">Seleksi Rekam Jejak</h3>
                        <p class="timeline-step-desc">Penilaian pengalaman dan integritas.</p>
                    </div>
                    <div class="timeline-arrow-connector" aria-hidden="true">
                        <i class="bi bi-chevron-right arrow-horizontal"></i>
                        <i class="bi bi-chevron-down arrow-vertical"></i>
                    </div>
                </div>

                {{-- 04. Uji Kelayakan dan Kepatutan (UKK) --}}
                <div class="timeline-step-item">
                    <div class="timeline-card">
                        <div class="timeline-number-badge" aria-hidden="true">04</div>
                        <div class="timeline-icon-box" aria-hidden="true">
                            <i class="bi bi-person-check"></i>
                        </div>
                        <h3 class="timeline-step-title">Uji Kelayakan dan Kepatutan (UKK)</h3>
                        <p class="timeline-step-desc">Penilaian kompetensi calon.</p>
                    </div>
                    <div class="timeline-arrow-connector" aria-hidden="true">
                        <i class="bi bi-chevron-right arrow-horizontal"></i>
                        <i class="bi bi-chevron-down arrow-vertical"></i>
                    </div>
                </div>

                {{-- 05. Presentasi dan Wawancara --}}
                <div class="timeline-step-item">
                    <div class="timeline-card">
                        <div class="timeline-number-badge" aria-hidden="true">05</div>
                        <div class="timeline-icon-box" aria-hidden="true">
                            <i class="bi bi-easel"></i>
                        </div>
                        <h3 class="timeline-step-title">Presentasi dan Wawancara</h3>
                        <p class="timeline-step-desc">Pemaparan gagasan dan tanya jawab.</p>
                    </div>
                    <div class="timeline-arrow-connector" aria-hidden="true">
                        <i class="bi bi-chevron-right arrow-horizontal"></i>
                        <i class="bi bi-chevron-down arrow-vertical"></i>
                    </div>
                </div>

                {{-- 06. Pengumuman Hasil Seleksi --}}
                <div class="timeline-step-item">
                    <div class="timeline-card">
                        <div class="timeline-number-badge" aria-hidden="true">06</div>
                        <div class="timeline-icon-box" aria-hidden="true">
                            <i class="bi bi-check2-circle"></i>
                        </div>
                        <h3 class="timeline-step-title">Pengumuman Hasil Seleksi</h3>
                        <p class="timeline-step-desc">Informasi hasil setiap tahapan.</p>
                    </div>
                    <div class="timeline-arrow-connector" aria-hidden="true">
                        <i class="bi bi-chevron-right arrow-horizontal"></i>
                        <i class="bi bi-chevron-down arrow-vertical"></i>
                    </div>
                </div>

                {{-- 07. Wawancara Akhir --}}
                <div class="timeline-step-item">
                    <div class="timeline-card">
                        <div class="timeline-number-badge" aria-hidden="true">07</div>
                        <div class="timeline-icon-box" aria-hidden="true">
                            <i class="bi bi-chat-left-dots"></i>
                        </div>
                        <h3 class="timeline-step-title">Wawancara Akhir</h3>
                        <p class="timeline-step-desc">Evaluasi akhir oleh pihak berwenang.</p>
                    </div>
                    <div class="timeline-arrow-connector" aria-hidden="true">
                        <i class="bi bi-chevron-right arrow-horizontal"></i>
                        <i class="bi bi-chevron-down arrow-vertical"></i>
                    </div>
                </div>

                {{-- 08. Penetapan dan Pelantikan --}}
                <div class="timeline-step-item">
                    <div class="timeline-card">
                        <div class="timeline-number-badge" aria-hidden="true">08</div>
                        <div class="timeline-icon-box" aria-hidden="true">
                            <i class="bi bi-award"></i>
                        </div>
                        <h3 class="timeline-step-title">Penetapan dan Pelantikan</h3>
                        <p class="timeline-step-desc">Penetapan calon terpilih.</p>
                    </div>
                    <div class="timeline-arrow-connector" aria-hidden="true">
                        <i class="bi bi-chevron-right arrow-horizontal"></i>
                        <i class="bi bi-chevron-down arrow-vertical"></i>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Navbar Glassmorphism Scroll Handler
            const navbar = document.querySelector('.navbar-hero');
            if (navbar) {
                const handleNavbarScroll = function () {
                    if (window.scrollY > 30) {
                        navbar.classList.add('scrolled');
                    } else {
                        navbar.classList.remove('scrolled');
                    }
                };
                window.addEventListener('scroll', handleNavbarScroll, { passive: true });
                handleNavbarScroll();
            }

            // 2. Hero Background Slideshow (8-Second Interval & Crossfade Transition)
            const slides = document.querySelectorAll('.hero-slide');
            if (slides.length > 1) {
                // Preload slideshow images to guarantee instant, flicker-free transitions
                slides.forEach(function (slide) {
                    const bgStyle = slide.style.backgroundImage;
                    if (bgStyle) {
                        const imgUrl = bgStyle.replace(/^url\(["']?/, '').replace(/["']?\)$/, '');
                        if (imgUrl) {
                            const preloadImg = new Image();
                            preloadImg.src = imgUrl;
                        }
                    }
                });

                // Honor prefers-reduced-motion
                const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                if (!prefersReducedMotion) {
                    let currentSlide = 0;
                    const slideInterval = setInterval(function () {
                        slides[currentSlide].classList.remove('active');
                        currentSlide = (currentSlide + 1) % slides.length;
                        slides[currentSlide].classList.add('active');
                    }, 8000);

                    // Clean up interval timer upon navigation or unload
                    window.addEventListener('pagehide', function () {
                        clearInterval(slideInterval);
                    });
                    window.addEventListener('beforeunload', function () {
                        clearInterval(slideInterval);
                    });
                }
            }
        });
    </script>
@endpush

