@extends('layouts.app')

@section('title', 'Arsip Pengumuman - Panitia Seleksi')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-3 text-primary">Arsip Pengumuman</h2>
    
    <h5 class="fw-bold mb-2 text-primary" style="line-height: 1.4;">
        Hasil Seleksi Uji Kelayakan dan Kepatutan (UKK) Calon Anggota Dewan Pengawas Perusahaan Umum Daerah Pasar Pakuan Jaya Kota Bogor Periode 2024 - 2028
    </h5>
    
    <p class="text-muted mb-4" style="font-size: 0.95rem;">
        Hasil Seleksi Administrasi Calon Anggota Dewan Pengawas Perusahaan Umum Daerah Pasar Pakuan Jaya Kota Bogor Periode 2024 - 2028
    </p>
    
    <div class="card shadow-sm border-0 rounded-3 overflow-hidden">

        <iframe 
            src="{{ asset('pengumuman.pdf') }}" 
            width="100%" 
            height="800px" 
            style="border: none; background-color: #525659;"
            title="Dokumen Pengumuman">
            <p>Browser Anda tidak mendukung iframe. Anda dapat <a href="{{ asset('pengumuman.pdf') }}">mengunduh file PDF</a> untuk membacanya.</p>
        </iframe>
    </div>
</div>
@endsection
