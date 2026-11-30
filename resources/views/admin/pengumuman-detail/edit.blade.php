@extends('layouts.app')

@section('title', 'Edit Detail Pengumuman - Admin Pansel Kota Bogor')

@section('navbar')
    @include('components.admin-navbar')
@endsection

@section('content')
    <div class="container admin-form-wrap">
        <div class="admin-form-card">
            <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
                <div>
                    <h1 class="admin-form-title">Edit Detail Pengumuman</h1>
                    <p class="admin-form-subtitle">Perbarui informasi dan file lampiran PDF.</p>
                </div>

                <a href="{{ route('admin.pengumuman-detail.index') }}" class="text-decoration-none text-secondary fw-medium small">
                    Kembali
                </a>
            </div>

            <form method="POST" action="{{ route('admin.pengumuman-detail.update', $pengumumanDetail) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.pengumuman-detail._form', ['submitLabel' => 'SIMPAN PERUBAHAN'])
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

