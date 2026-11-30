@extends('layouts.app')

@section('title', 'Registrasi - Pilih Jabatan - Pansel Kota Bogor')

@section('navbar')
    @include('components.user-navbar')
@endsection

@section('content')
    <style>
        .reg-wrap {
            padding: 32px 0 48px;
        }

        .reg-card {
            max-width: 1020px;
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
            margin-bottom: 0;
        }

        .reg-steps {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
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

        .reg-step-pill.done {
            background: #DBEAFE;
            color: #164A8A;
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

        .draft-inline-banner {
            background: #EFF6FF;
            border: 1px solid #BFDBFE;
            color: #164A8A;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 0.88rem;
            font-weight: 500;
            margin-bottom: 20px;
        }

        .jabatan-choice-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            padding: 20px 22px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .jabatan-choice-card:hover {
            border-color: #93C5FD;
            box-shadow: 0 4px 14px rgba(22, 74, 138, 0.06);
        }

        .jabatan-choice-card.is-selected {
            background: #F0F7FF;
            border: 1.5px solid #60A5FA;
            box-shadow: 0 4px 16px rgba(22, 74, 138, 0.08);
        }

        .jabatan-choice-title {
            color: #0B1F3A;
            font-size: 0.96rem;
            font-weight: 700;
            line-height: 1.4;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .badge-dipilih {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
            background: #DBEAFE;
            color: #164A8A;
            border: 1px solid #93C5FD;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .berkas-wajib-heading {
            color: #64748B;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-top: 12px;
            margin-bottom: 6px;
        }

        .berkas-wajib-list {
            padding-left: 18px;
            margin-bottom: 18px;
            color: #334155;
            font-size: 0.82rem;
            line-height: 1.55;
        }

        .berkas-wajib-list li {
            margin-bottom: 4px;
        }

        .floating-toast-notice {
            position: fixed;
            top: 90px;
            right: 24px;
            z-index: 1080;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #164A8A;
            color: #FFFFFF;
            padding: 12px 18px;
            border-radius: 12px;
            box-shadow: 0 10px 28px rgba(11, 31, 58, 0.22);
            font-size: 0.88rem;
            font-weight: 600;
            max-width: 380px;
        }

        .floating-toast-close {
            background: transparent;
            border: none;
            color: rgba(255, 255, 255, 0.85);
            font-size: 1.1rem;
            line-height: 1;
            padding: 0 0 0 6px;
            cursor: pointer;
        }

        .floating-toast-close:hover {
            color: #FFFFFF;
        }
    </style>

    @php
        $draftNotice = session('draft_notice');
        $progressPercent = 33;
    @endphp

    @if ($draftNotice)
        <div id="floatingDraftToast" class="floating-toast-notice" role="status" aria-live="polite">
            <i class="bi bi-check-circle-fill fs-5" aria-hidden="true"></i>
            <span>{{ $draftNotice }}</span>
            <button type="button" class="floating-toast-close" aria-label="Tutup notifikasi"
                onclick="document.getElementById('floatingDraftToast')?.remove()">&times;</button>
        </div>
    @endif

    <div class="container reg-wrap">
        <div class="reg-card">
            <div>
                <h1 class="reg-title">Registrasi - Pilih Jabatan</h1>
                <p class="reg-subtitle">Tahap 2 dari 4. Pilih satu jabatan yang dibuka.</p>
            </div>

            {{-- Indikator 4 Tahapan --}}
            <div class="reg-steps" role="list" aria-label="Tahapan registrasi">
                <span class="reg-step-pill done" role="listitem">1 PROFIL</span>
                <span class="reg-step-pill active" role="listitem">2 JABATAN</span>
                <span class="reg-step-pill" role="listitem">3 BERKAS</span>
                <span class="reg-step-pill" role="listitem">4 REVIEW</span>
            </div>

            <div class="reg-progress-track" role="progressbar" aria-valuenow="{{ $progressPercent }}" aria-valuemin="0" aria-valuemax="100">
                <div class="reg-progress-fill" style="width: {{ $progressPercent }}%;"></div>
            </div>
            <div class="text-muted small mb-3">{{ $progressPercent }}% selesai</div>

            @if (session('warning'))
                <div class="alert alert-warning rounded-3 border-0 shadow-sm mb-3 small fw-medium" role="alert">
                    {{ session('warning') }}
                </div>
            @endif

            @if ($draftNotice || $selectedJabatanId)
                <div class="draft-inline-banner" role="status">
                    {{ $draftNotice ?? 'Jabatan ini sudah dipilih sebagai draft.' }}
                </div>
            @endif

            @if ($openJabatans->isNotEmpty())
                <div class="row g-3">
                    @foreach ($openJabatans as $jabatan)
                        @php
                            $isSelected = $selectedJabatanId !== null && (int) $selectedJabatanId === (int) $jabatan->id;
                        @endphp
                        <div class="col-md-6">
                            <div class="jabatan-choice-card {{ $isSelected ? 'is-selected' : '' }}">
                                <div>
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                        <div class="jabatan-choice-title">
                                            {{ $jabatan->nama }}
                                        </div>

                                        @if ($isSelected)
                                            <span class="badge-dipilih">Dipilih</span>
                                        @endif
                                    </div>

                                    <div class="text-muted small mb-2">
                                        Instansi: {{ $jabatan->instansi ?: '-' }}
                                    </div>

                                    <div class="small fw-semibold text-dark">
                                        Kuota: {{ $jabatan->kuota }}
                                    </div>
                                    <div class="small text-muted mb-2">
                                        Minimal Golongan: {{ $jabatan->syarat_minimal_golongan ?: '-' }}
                                    </div>

                                    <div class="small text-muted mb-2">
                                        {{ $jabatan->deskripsi ?: '-' }}
                                    </div>

                                    <div class="berkas-wajib-heading">Berkas Wajib</div>
                                    @if ($jabatan->persyaratans->isNotEmpty())
                                        <ul class="berkas-wajib-list">
                                            @foreach ($jabatan->persyaratans as $dok)
                                                <li>
                                                    {!! $dok->sanitized_nama !!}
                                                    ({{ $dok->wajib ? 'Wajib' : 'Opsional' }})
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <div class="text-muted small mb-3">
                                            Belum ada berkas wajib.
                                        </div>
                                    @endif
                                </div>

                                <form method="POST" action="{{ route('pelamar.registrasi.jabatan.select') }}" class="m-0">
                                    @csrf
                                    <input type="hidden" name="jabatan_id" value="{{ $jabatan->id }}">
                                    <button type="submit"
                                        class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm"
                                        style="font-size: 0.78rem;">
                                        PILIH JABATAN
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center text-muted py-4 small border rounded-3 bg-light"
                    style="border-color: #E2E8F0 !important;">
                    Belum ada jabatan yang dibuka saat ini.
                </div>
            @endif

            <div class="mt-4 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2"
                style="border-color: #F1F5F9 !important;">
                <a href="{{ route('pelamar.registrasi.index') }}"
                    class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold"
                    style="font-size: 0.8rem;">
                    SEBELUMNYA
                </a>

                @if ($selectedJabatanId)
                    <a href="{{ route('pelamar.registrasi.berkas') }}"
                        class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm"
                        style="font-size: 0.8rem;">
                        LANJUT KE BERKAS
                    </a>
                @else
                    <button type="button"
                        class="btn btn-primary rounded-pill px-4 py-2 fw-semibold"
                        style="font-size: 0.8rem;"
                        title="Pilih jabatan terlebih dahulu"
                        disabled>
                        LANJUT KE BERKAS
                    </button>
                @endif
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

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toast = document.getElementById('floatingDraftToast');
            if (toast) {
                setTimeout(function () {
                    toast.remove();
                }, 5000);
            }
        });
    </script>
@endpush
