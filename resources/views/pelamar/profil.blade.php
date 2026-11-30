@extends('layouts.app')

@section('title', 'Profil Saya - Pansel Kota Bogor')

@section('navbar')
    @include('components.user-navbar')
@endsection

@section('content')
    <style>
        .profil-wrap {
            padding: 32px 0 48px;
        }

        .profil-card {
            max-width: 960px;
            margin: 0 auto;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            padding: 28px 32px;
        }

        .profil-title {
            color: #0B1F3A;
            font-size: 1.35rem;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .profil-subtitle {
            color: #64748B;
            font-size: 0.9rem;
            margin-bottom: 0;
        }

        .profil-info-box {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 14px 18px;
            height: 100%;
        }

        .profil-info-label {
            color: #64748B;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 6px;
        }

        .profil-info-value {
            color: #0B1F3A;
            font-size: 0.95rem;
            font-weight: 600;
            word-break: break-word;
        }
    </style>

    @php
        $ttlParts = [];
        if (! empty(trim((string) $user->tempat_lahir))) {
            $ttlParts[] = trim((string) $user->tempat_lahir);
        }
        if ($user->tanggal_lahir) {
            $ttlParts[] = $user->tanggal_lahir->copy()->locale('id')->translatedFormat('d F Y');
        }
        $ttlDisplay = count($ttlParts) > 0 ? implode(', ', $ttlParts) : '-';
    @endphp

    <div class="container profil-wrap">
        <div class="profil-card">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                <div>
                    <h1 class="profil-title">Profil Saya</h1>
                    <p class="profil-subtitle">Periksa dan perbarui data diri Anda.</p>
                </div>

                <a href="{{ route('pelamar.profil.edit') }}"
                    class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold"
                    style="font-size: 0.82rem;">
                    EDIT PROFIL
                </a>
            </div>

            @if (session('success'))
                <div class="alert alert-primary alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="profil-info-box">
                        <div class="profil-info-label">Nama</div>
                        <div class="profil-info-value">{{ $user->name ?: '-' }}</div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="profil-info-box">
                        <div class="profil-info-label">NIK</div>
                        <div class="profil-info-value">{{ $user->nik ?: '-' }}</div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="profil-info-box">
                        <div class="profil-info-label">Tempat, Tgl Lahir</div>
                        <div class="profil-info-value">{{ $ttlDisplay }}</div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="profil-info-box">
                        <div class="profil-info-label">No HP</div>
                        <div class="profil-info-value">{{ $user->no_hp ?: '-' }}</div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="profil-info-box">
                        <div class="profil-info-label">Alamat Sesuai KTP</div>
                        <div class="profil-info-value">{{ $user->alamat_ktp ?: '-' }}</div>
                    </div>
                </div>
            </div>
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
