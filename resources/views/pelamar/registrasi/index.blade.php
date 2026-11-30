@extends('layouts.app')

@section('title', 'Registrasi - Lengkapi Profil - Pansel Kota Bogor')

@section('navbar')
    @include('components.user-navbar')
@endsection

@section('content')
    <style>
        .reg-wrap {
            padding: 32px 0 48px;
        }

        .reg-card {
            max-width: 980px;
            margin: 0 auto;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            padding: 28px 32px;
        }

        .reg-title {
            color: #0B1F3A;
            font-size: 1.35rem;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .reg-subtitle {
            color: #64748B;
            font-size: 0.9rem;
            margin-bottom: 22px;
        }

        .reg-steps {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }

        .reg-step-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 16px;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            background: #F1F5F9;
            color: #64748B;
        }

        .reg-step-pill.active {
            background: #164A8A;
            color: #FFFFFF;
        }

        .reg-progress-track {
            width: 100%;
            height: 7px;
            background: #E2E8F0;
            border-radius: 999px;
            overflow: hidden;
            margin-bottom: 8px;
        }

        .reg-progress-fill {
            height: 100%;
            background: #164A8A;
            border-radius: 999px;
            transition: width 0.3s ease;
        }

        .reg-inner-box {
            margin-top: 22px;
            border-radius: 14px;
            padding: 22px 24px;
            border: 1px solid #E2E8F0;
            background: #F8FAFC;
        }

        .reg-inner-box-warning {
            background: #FFFBEB;
            border-color: #FDE68A;
        }
    </style>

    @php
        $progressPercent = 0;
    @endphp

    <div class="container reg-wrap">
        <div class="reg-card">
            <h1 class="reg-title">Registrasi - Lengkapi Profil</h1>
            <p class="reg-subtitle">Tahap 1 dari 4. Lengkapi identitas sebelum memilih jabatan.</p>

            @if (session('warning'))
                <div class="alert alert-warning rounded-3 border-0 shadow-sm mb-4 small fw-medium" role="alert">
                    {{ session('warning') }}
                </div>
            @endif

            {{-- Indikator 4 Tahapan --}}
            <div class="reg-steps" role="list" aria-label="Tahapan registrasi">
                <span class="reg-step-pill active" role="listitem">1 PROFIL</span>
                <span class="reg-step-pill" role="listitem">2 JABATAN</span>
                <span class="reg-step-pill" role="listitem">3 BERKAS</span>
                <span class="reg-step-pill" role="listitem">4 REVIEW</span>
            </div>

            <div class="reg-progress-track" role="progressbar" aria-valuenow="{{ $progressPercent }}" aria-valuemin="0" aria-valuemax="100">
                <div class="reg-progress-fill" style="width: {{ $progressPercent }}%;"></div>
            </div>
            <div class="text-muted small">{{ $progressPercent }}% selesai</div>

            {{-- Kondisi Kelengkapan Profil --}}
            @if ($isProfileComplete)
                <div class="reg-inner-box">
                    <div class="fw-bold mb-1" style="color: #164A8A; font-size: 1rem;">
                        Profil sudah lengkap
                    </div>
                    <p class="text-secondary small mb-3">
                        Anda bisa langsung lanjut ke tahap pemilihan jabatan.
                    </p>

                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <a href="{{ route('pelamar.profil') }}"
                            class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold"
                            style="font-size: 0.82rem;">
                            BUKA PROFIL
                        </a>

                        <a href="{{ route('pelamar.registrasi.jabatan') }}"
                            class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm"
                            style="font-size: 0.82rem;">
                            LANJUT KE PEMILIHAN JABATAN
                        </a>
                    </div>
                </div>
            @else
                <div class="reg-inner-box reg-inner-box-warning">
                    <div class="fw-bold mb-1" style="color: #92400E; font-size: 1rem;">
                        Profil Belum Lengkap
                    </div>
                    <p class="small mb-2" style="color: #B45309;">
                        Lengkapi data diri Anda terlebih dahulu sebelum melanjutkan proses registrasi.
                    </p>

                    @if (count($missingFields) > 0)
                        <div class="small mb-3" style="color: #92400E;">
                            Data yang perlu dilengkapi:
                            <strong>{{ implode(', ', $missingFields) }}</strong>
                        </div>
                    @endif

                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <a href="{{ route('pelamar.profil') }}"
                            class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm"
                            style="font-size: 0.82rem;">
                            LENGKAPI PROFIL
                        </a>

                        <a href="{{ route('pelamar.beranda') }}"
                            class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold"
                            style="font-size: 0.82rem;">
                            KEMBALI KE BERANDA
                        </a>
                    </div>
                </div>
            @endif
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

