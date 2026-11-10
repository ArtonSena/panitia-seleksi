@extends('layouts.app')

@section('title', 'Arsip Konten - Panitia Seleksi')

@section('content')
    <div class="container py-5" style="min-height: 60vh;">

        <h2 class="fw-bold mb-4 text-primary">Arsip Konten</h2>

        <div class="card border rounded-3 mb-4 shadow-sm" style="border-color: #dee2e6 !important;">

            <div class="card-body p-4">

                {{-- Judul Pengumuman --}}
                <h5 class="fw-bold mb-3 text-dark" style="font-size: 1.05rem; line-height: 1.6;">
                    Hasil Seleksi Uji Kelayakan dan Kepatutan (UKK)
                    Calon Anggota Dewan Pengawas Perusahaan Umum Daerah
                    Pasar Pakuan Jaya Kota Bogor Periode 2024 - 2028
                </h5>

                {{-- Statistik --}}
                <div class="d-flex align-items-center flex-wrap gap-4 mb-3">

                    <div class="d-flex align-items-center gap-2 text-muted" style="font-size: 0.85rem;">
                        <i class="bi bi-eye"></i>
                        <span><strong class="text-dark">105</strong> Dilihat</span>
                    </div>

                    <div class="d-flex align-items-center gap-2 text-muted" style="font-size: 0.85rem;">
                        <i class="bi bi-download"></i>
                        <span><strong class="text-dark">0</strong> Diunduh</span>
                    </div>

                </div>

                {{-- Tombol Detail --}}
                <a href="{{ route('arsip.detail') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold"
                    style="font-size: 0.85rem;">
                    Lihat Selengkapnya
                    <i class="bi bi-arrow-right ms-1"></i>
                </a>

            </div>
        </div>

    </div>
@endsection
