<footer class="site-footer text-white pt-5 pb-3" role="contentinfo" style="background: linear-gradient(90deg, #0A1E46 0%, #65666E 100%);">
    <div class="container">
        <div class="row g-4">

            {{-- Brand Column --}}
            <div class="col-md-5">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="navbar-brand-icon">
                        <i class="bi bi-building text-white" style="font-size: 1.1rem;" aria-hidden="true"></i>
                    </div>
                    <div class="lh-sm">
                        <div class="fw-bold" style="font-size: 0.9rem;">Panitia Seleksi</div>
                        <div class="text-muted" style="font-size: 0.75rem;">Pemerintah Kota Bogor</div>
                    </div>
                </div>

                <p class="text-muted small">
                    Portal informasi resmi Panitia Seleksi Pemerintah Kota Bogor. Menyediakan informasi seleksi, jadwal,
                    dan dasar hukum secara transparan.
                </p>

                <ul class="list-unstyled text-muted small">
                        <li class="mb-1">
                            <i class="bi bi-geo-alt me-2" style="color: #F4C542;" aria-hidden="true"></i>
                        Jl. Ir. H. Juanda No.10, RT.01/RW.01, Pabaton, Kecamatan Bogor Tengah, Kota Bogor, Jawa Barat
                        16121
                    </li>
                        <li>
                            <i class="bi bi-envelope me-2" style="color: #F4C542;" aria-hidden="true"></i>
                            <a href="mailto:kominfo@kotabogor.go.id" class="text-white text-decoration-none">kominfo@kotabogor.go.id</a>
                    </li>
                </ul>
            </div>

            {{-- Info Column --}}
            <div class="col-md-3 offset-md-1">
                <h6 class="fw-semibold mb-3">Informasi</h6>

                <ul class="list-unstyled">
                    <li class="mb-1">
                        <a href="#" class="text-muted text-decoration-none small">
                            Syarat &amp; Ketentuan
                        </a>
                    </li>
                    <li class="mb-1">
                        <a href="#" class="text-muted text-decoration-none small">
                            Kebijakan Privasi
                        </a>
                    </li>
                    <li class="mb-1">
                        <a href="#" class="text-muted text-decoration-none small">
                            Hubungi Kami
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-muted text-decoration-none small">
                            FAQ
                        </a>
                    </li>
                </ul>
            </div>

        </div>

        <hr class="border-secondary my-4">

        {{-- Bottom Bar --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <p class="text-muted small mb-0">
                &copy; {{ date('Y') }} Panitia Seleksi Pemerintah Kota Bogor.
                Seluruh hak cipta dilindungi.
            </p>
            {{-- Visit Counter (Data Simulasi) --}}
            <p class="text-muted small mb-0">
                <i class="bi bi-eye me-1" style="color: #F4C542;" aria-hidden="true"></i>
                Total Kunjungan: 1.284*
            </p>
        </div>

    </div>
</footer>
