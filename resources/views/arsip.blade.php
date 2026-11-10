@extends('layouts.app')

@section('title', 'Arsip Pengumuman - Panitia Seleksi Pemerintah Kota Bogor')
@section('meta_description', 'Arsip pengumuman seleksi yang telah selesai diselenggarakan oleh Pemerintah Kota Bogor.')

@section('content')

{{-- PAGE HEADER --}}
<div class="py-4 border-bottom" style="background-color: #EAF2FB;">
    <div class="container">
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb mb-1">
            </ol>
        </nav>

        <h1 class="fw-bold mb-1">Arsip Pengumuman</h1>
        <p class="text-muted mb-0">
            Arsip pengumuman seleksi yang telah selesai diselenggarakan oleh Pemerintah Kota Bogor.
        </p>
    </div>
</div>

{{-- ARSIP LIST --}}
<section class="py-5" style="background-color: #F8FAFC;">
    <div class="container">

        <div class="row g-4">

            {{-- Arsip 1 --}}
            <div class="col-12">
                <div class="card border shadow-sm rounded-4">
                    <div class="card-body p-4">

                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 rounded-pill">
                                <i class="bi bi-archive me-1"></i>
                                Diarsipkan
                            </span>

                            <span class="badge bg-light text-dark rounded-pill">
                                Seleksi Jabatan
                            </span>
                        </div>

                        <h3 class="h5 fw-bold mb-2">
                            Hasil Seleksi Uji Kelayakan Dan Kepatuhan (UKK)
                        </h3>

                        <p class="text-muted small mb-3">
                           Hasil Seleksi Uji Kelayakan dan Kepatuhan (UKK) Calon Anggota Dewan Pengawas Perusahaan Umum Daerah Pasar <br>Pakuan Jaya Kota Bogor Periode 2024 - 2028
                        </p>

                        <div class="d-flex flex-wrap gap-3 text-muted small mb-3">
                            <span>
                                <i class="bi bi-calendar3 me-1 text-primary"></i>
                                5 Mar – 25 Mar 2025
                            </span>

                            <span>
                                <i class="bi bi-geo-alt me-1 text-primary"></i>
                                Kota Bogor
                            </span>

                        </div>

                        <a href="{{ route('arsip.konten') }}" class="btn btn-outline-primary btn-sm">
                            Lihat Pengumuman
                            <i class="bi bi-arrow-right ms-1"></i>
                        </a>

                    </div>
                </div>
            </div>

            {{-- Arsip 2 --}}
            <div class="col-12">
                <div class="card border shadow-sm rounded-4">
                    <div class="card-body p-4">

                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 rounded-pill">
                                <i class="bi bi-archive me-1"></i>
                                Diarsipkan
                            </span>

                            <span class="badge bg-light text-dark rounded-pill">
                                Seleksi Terbuka
                            </span>
                        </div>

                        <h3 class="h5 fw-bold mb-2">
                            Seleksi Administrasi Calon Anggota Dewan Pengawas
                        </h3>

                        <p class="text-muted small mb-3">
                            Hasil Seleksi Administrasi Calon Anggota Dewan Pengawas Perusahaan Umum Daerah Pasar Pakuan Jaya Kota Bogor Periode 2024 - 2028
                        </p>

                        <div class="d-flex flex-wrap gap-3 text-muted small mb-3">
                            <span>
                                <i class="bi bi-calendar3 me-1 text-primary"></i>
                                2024
                            </span>

                            <span>
                                <i class="bi bi-geo-alt me-1 text-primary"></i>
                                Kota Bogor
                            </span>

                        </div>

                        <a href="#" class="btn btn-outline-primary btn-sm">
                            Lihat Pengumuman
                            <i class="bi bi-arrow-right ms-1"></i>
                        </a>

                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

@endsection