@extends('layouts.app')

@section('title', 'Edit Pengumuman - Admin Pansel Kota Bogor')

@section('navbar')
    @include('components.admin-navbar')
@endsection

@section('content')
    <div class="container admin-form-wrap">
        <div class="admin-form-card">
            <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
                <div>
                    <h1 class="admin-form-title">Edit Pengumuman</h1>
                    <p class="admin-form-subtitle">Publikasikan hasil setiap tahapan seleksi.</p>
                </div>

                <a href="{{ route('admin.pengumuman.index') }}" class="text-decoration-none text-secondary fw-medium small">
                    Kembali
                </a>
            </div>

            <form method="POST" action="{{ route('admin.pengumuman.update', $pengumuman) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.pengumuman._form', ['submitLabel' => 'PERBARUI PENGUMUMAN'])
            </form>
        </div>
    </div>
@endsection

@section('footer')
    <footer class="py-3 text-center border-top bg-white" style="border-color: var(--page-border) !important;">
        <div class="container">
            <small class="text-muted">&copy; 2026 Pemerintah Kota Bogor - Pansel Seleksi Terbuka</small>
        </div>
    </footer>
@endsection

