@extends('layouts.app')

@section('title', 'Seleksi - Panitia Seleksi Pemerintah Kota Bogor')
@section('meta_description',
    'Daftar seleksi yang sedang berlangsung di Pemerintah Kota Bogor. Lihat informasi lengkap
    seleksi, status, periode, dan persyaratan.')

@section('content')


    <div class="py-4 border-bottom" style="background-color: #EAF2FB;">
        <div class="container">
            <nav aria-label="Breadcrumb">
                <ol class="breadcrumb mb-1">
                </ol>
            </nav>
            <h1 class="fw-bold mb-1">Seleksi</h1>
            <p class="text-muted mb-0">
                Daftar seleksi yang diselenggarakan oleh Pemerintah Kota Bogor. Informasi ini diperbarui secara berkala
                sesuai perkembangan terbaru.
            </p>
        </div>
    </div>


    <div class="py-3 border-bottom shadow-sm sticky-top"
        style="background: rgba(234, 242, 251, 0.92); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); top:66px; z-index:40;">
        <div class="container">
            <div class="row g-2 align-items-center">
                <div class="col-md-5" role="search">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0" aria-hidden="true">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="search" class="form-control border-start-0 ps-0" id="searchSeleksi"
                            placeholder="Cari seleksi..." aria-label="Cari seleksi">
                    </div>
                </div>
                <div class="col-md-2">
                    <select class="form-select" id="filterTahun" aria-label="Filter berdasarkan tahun">
                        <option value="">Semua Tahun</option>
                        <option value="2026" selected>2026</option>
                        <option value="2025">2025</option>
                    </select>
                </div>
                <div class="col-md-2 text-muted small" aria-live="polite">
                    Menampilkan <strong>4</strong> seleksi
                </div>
            </div>
        </div>
    </div>

    {{-- ===============================
     SELEKSI LISTING
     =============================== --}}
    <section class="py-5" aria-labelledby="seleksi-list-heading" style="background-color: #F8FAFC;">
        <div class="container">



            {{-- Info Banner --}}
            <div class="alert alert-primary d-flex align-items-start gap-3 mb-4 rounded-4"
                style="background-color: #EAF2FB; border-color: #c8def7; color: #0B1F3A;" role="note">
                <i class="bi bi-info-circle-fill fs-5 mt-1 flex-shrink-0 text-primary" aria-hidden="true"></i>
                <div>
                    <h6 class="fw-bold mb-1">Informasi Penting</h6>
                    <p class="mb-0 small">Pastikan Anda memenuhi seluruh persyaratan sebelum mendaftar. Data yang
                        ditampilkan merupakan data dummy untuk keperluan tampilan UI.</p>
                </div>
            </div>

            <h2 class="visually-hidden" id="seleksi-list-heading">Daftar Seleksi</h2>

            <div class="row g-4" role="list" aria-label="Daftar seleksi yang tersedia">

                {{-- Card 1: Dibuka --}}
                <div class="col-12" role="listitem" id="seleksi-card-1">
                    <div class="card border shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                                <span
                                    class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-2 fw-medium">Seleksi
                                    Terbuka</span>
                                <span class="text-muted small d-inline-flex align-items-center">
                                    <i class="bi bi-calendar3 me-2 text-primary" aria-hidden="true"></i>1 September 2026 s/d
                                    20 September 2026
                                </span>
                            </div>
                            <h3 class="h5 fw-bold mb-2">
                                Seleksi Terbuka Jabatan Pimpinan Tinggi Pratama Pemerintah Kota Bogor 2026
                            </h3>
                            <p class="text-muted small mb-3">
                                Seleksi terbuka untuk mengisi jabatan pimpinan tinggi pratama di lingkungan Pemerintah Kota
                                Bogor. Terbuka bagi ASN yang memenuhi persyaratan.
                            </p>
                            <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                                <span class="d-inline-flex align-items-center text-muted small">
                                    <i class="bi bi-clock me-2 text-muted" aria-hidden="true"></i>
                                    Durasi: 20 Hari
                                </span>
                                <span>
                                    <i class="bi bi-geo-alt me-1 text-primary"></i>
                                    Kota Bogor
                                </span>
                            </div>
                            <button type="button" class="btn btn-outline-primary btn-sm" id="btn-detail-1"
                                aria-label="Lihat detail Seleksi JPT Pratama 2026">
                                Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Card 2: Segera Ditutup --}}
                <div class="col-12" role="listitem" id="seleksi-card-2">
                    <div class="card border shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                                <span
                                    class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-2 fw-medium">Seleksi
                                    Jabatan</span>
                                <span class="text-muted small d-inline-flex align-items-center">
                                    <i class="bi bi-calendar3 me-2 text-primary" aria-hidden="true"></i>15 Agustus 2026 s/d
                                    10 September 2026
                                </span>
                            </div>
                            <h3 class="h5 fw-bold mb-2">
                                Hasil Seleksi Calon Anggota Direksi
                            </h3>
                            <p class="text-muted small mb-3">
                                Seleksi Calon Anggota Direksi Perusahaan Umum Daerah Pasar Pakuan Jaya Kota Bogor Periode
                                2024 - 2029
                            </p>
                            <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                                <span class="d-inline-flex align-items-center text-muted small">
                                    <i class="bi bi-clock me-2 text-muted" aria-hidden="true"></i> Durasi: 26 Hari
                                </span>
                                <span>
                                    <i class="bi bi-geo-alt me-1 text-primary"></i>
                                    Kota Bogor
                                </span>
                            </div>
                            <button type="button" class="btn btn-outline-primary btn-sm" id="btn-detail-2"
                                aria-label="Lihat detail Hasil Seleksi Calon Anggota Direksi">
                                Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Card 3: Akan Dibuka --}}
                <div class="col-12" role="listitem" id="seleksi-card-3">
                    <div class="card border shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                                <span
                                    class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-2 fw-medium">Seleksi
                                    Terbuka</span>
                                <span class="text-muted small d-inline-flex align-items-center">
                                    <i class="bi bi-calendar3 me-2 text-primary" aria-hidden="true"></i>1 Oktober 2026 s/d
                                    21 Oktober 2026
                                </span>
                            </div>
                            <h3 class="h5 fw-bold mb-2">
                                Seleksi Terbuka Jabatan Administrator Pemerintah Kota Bogor Periode II 2026
                            </h3>
                            <p class="text-muted small mb-3">
                                Seleksi terbuka untuk mengisi posisi jabatan administrator. Pendaftaran akan segera dibuka.
                            </p>
                            <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                                <span class="d-inline-flex align-items-center text-muted small">
                                    <i class="bi bi-clock me-2 text-muted" aria-hidden="true"></i> Durasi: 21 Hari
                                </span>
                                <span>
                                    <i class="bi bi-geo-alt me-1 text-primary"></i>
                                    Kota Bogor
                                </span>
                            </div>
                            <button type="button" class="btn btn-outline-primary btn-sm" id="btn-detail-3"
                                aria-label="Lihat detail Seleksi Jabatan Administrator Periode II 2026">
                                Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Card 4: Ditutup --}}
                <div class="col-12" role="listitem" id="seleksi-card-4">
                    <div class="card border shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                                <span
                                    class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-2 fw-medium">Seleksi
                                    Jabatan</span>
                                <span class="text-muted small d-inline-flex align-items-center">
                                    <i class="bi bi-calendar3 me-2 text-primary" aria-hidden="true"></i>5 Maret 2025 s/d
                                    25 Maret 2025
                                </span>
                            </div>
                            <h3 class="h5 fw-bold mb-2">
                                Seleksi Pengisian Jabatan Pimpinan Tinggi Pratama Pemerintah Kota Bogor 2025
                            </h3>
                            <p class="text-muted small mb-3">
                                Seleksi ini telah ditutup. Pengumuman hasil seleksi telah disampaikan melalui kanal resmi
                                Pemerintah Kota Bogor.
                            </p>
                            <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                                <span class="d-inline-flex align-items-center text-muted small">
                                    <i class="bi bi-clock me-2 text-muted" aria-hidden="true"></i> Durasi: 21 Hari
                                </span>
                                <span>
                                    <i class="bi bi-geo-alt me-1 text-primary"></i>
                                    Kota Bogor
                                </span>
                            </div>
                            <button type="button" class="btn btn-outline-primary btn-sm" id="btn-detail-4"
                                aria-label="Lihat detail Seleksi JPT Pratama 2025">
                                Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
