@extends('layouts.app')

@section('title', 'Registrasi - Review - Pansel Kota Bogor')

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

        .review-box {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            padding: 18px 22px;
            margin-bottom: 16px;
        }

        .review-box-label {
            color: #64748B;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 10px;
        }

        .review-meta-item {
            font-size: 0.86rem;
            color: #475569;
            margin-bottom: 4px;
        }

        .review-meta-item strong {
            color: #0B1F3A;
            font-weight: 600;
        }

        .review-box,
        .review-meta-item {
            overflow-wrap: anywhere;
        }

        @media (max-width: 575.98px) {
            .reg-wrap {
                padding: 20px 0 36px;
            }

            .reg-card {
                padding: 18px 16px;
                border-radius: 14px;
            }

            .reg-title {
                font-size: 1.18rem;
            }

            .reg-steps {
                gap: 6px;
            }

            .reg-step-pill {
                flex: 1 1 calc(50% - 6px);
                justify-content: center;
                padding: 6px 10px;
                font-size: 0.7rem;
            }

            .review-box {
                padding: 14px;
            }
        }
    </style>

    @php
        $progressPercent = 100;
        $tanggalLahirFormatted = $user->tanggal_lahir
            ? \Carbon\Carbon::parse($user->tanggal_lahir)->translatedFormat('d M Y')
            : '-';
    @endphp

    <div class="container reg-wrap">
        <div class="reg-card">
            <div class="d-flex justify-content-between align-items-start gap-3">
                <div>
                    <h1 class="reg-title">Registrasi - Review</h1>
                    <p class="reg-subtitle">Tahap 4 dari 4. Pastikan data sudah benar sebelum kirim.</p>
                </div>

                <a href="{{ route('pelamar.registrasi.berkas') }}"
                    class="text-secondary text-decoration-none fw-semibold small flex-shrink-0">
                    Kembali
                </a>
            </div>

            {{-- Indikator 4 Tahapan --}}
            <div class="reg-steps" role="list" aria-label="Tahapan registrasi">
                <span class="reg-step-pill done" role="listitem">1 PROFIL</span>
                <span class="reg-step-pill done" role="listitem">2 JABATAN</span>
                <span class="reg-step-pill done" role="listitem">3 BERKAS</span>
                <span class="reg-step-pill active" role="listitem">4 REVIEW</span>
            </div>

            <div class="reg-progress-track" role="progressbar" aria-valuenow="{{ $progressPercent }}" aria-valuemin="0" aria-valuemax="100">
                <div class="reg-progress-fill" style="width: {{ $progressPercent }}%;"></div>
            </div>
            <div class="text-muted small mb-4">{{ $progressPercent }}% selesai</div>

            @if (session('warning'))
                <div class="alert alert-warning rounded-3 border-0 shadow-sm mb-4 small" role="alert">
                    {{ session('warning') }}
                </div>
            @endif

            {{-- Box 1: PROFIL --}}
            <div class="review-box">
                <div class="review-box-label">Profil</div>
                <div class="fw-bold mb-2" style="color: #0B1F3A; font-size: 0.98rem;">
                    {{ $user->name }}
                </div>
                <div class="row g-2">
                    <div class="col-md-6">
                        <div class="review-meta-item">NIK: <strong>{{ $user->nik ?? '-' }}</strong></div>
                        <div class="review-meta-item">Tempat Lahir: <strong>{{ $user->tempat_lahir ?? '-' }}</strong></div>
                        <div class="review-meta-item mb-0">Alamat: <strong>{{ $user->alamat_ktp ?? '-' }}</strong></div>
                    </div>
                    <div class="col-md-6">
                        <div class="review-meta-item">No HP: <strong>{{ $user->no_hp ?? '-' }}</strong></div>
                        <div class="review-meta-item mb-0">Tgl Lahir: <strong>{{ $tanggalLahirFormatted }}</strong></div>
                    </div>
                </div>
            </div>

            {{-- Box 2: JABATAN DIPILIH --}}
            <div class="review-box">
                <div class="review-box-label">Jabatan Dipilih</div>
                <div class="fw-bold mb-1" style="color: #0B1F3A; font-size: 0.98rem;">
                    {{ $jabatan->nama }}
                </div>
                <div class="review-meta-item mb-0">
                    Instansi: {{ $jabatan->instansi ?? '-' }}
                </div>
            </div>

            {{-- Box 3: PEMILIHAN DOKUMEN --}}
            <div class="review-box">
                <div class="review-box-label">Pemilihan Dokumen</div>

                @if ($jabatan->persyaratans->isNotEmpty())
                    <ul class="mb-0 ps-3 small" style="line-height: 1.9;">
                        @foreach ($jabatan->persyaratans as $dok)
                            @php
                                $uploaded = $uploadedByPersyaratan->get($dok->id);
                            @endphp
                            <li>
                                <span class="fw-semibold text-dark">{!! $dok->sanitized_nama !!}</span>
                                @if ($dok->wajib)
                                    <span class="badge rounded-pill px-2 py-1 ms-1"
                                        style="background: #DBEAFE; color: #164A8A; font-size: 0.68rem;">
                                        Wajib
                                    </span>
                                @else
                                    <span class="badge rounded-pill px-2 py-1 ms-1"
                                        style="background: #F1F5F9; color: #475569; font-size: 0.68rem;">
                                        Opsional
                                    </span>
                                @endif

                                @if ($uploaded)
                                    <span class="text-muted ms-1">
                                        Dipilih: <strong class="text-dark">{{ $uploaded->file_original_name }}</strong>
                                    </span>
                                    <a href="{{ route('pelamar.registrasi.berkas.file', ['lamaranDokumen' => $uploaded, 'preview' => 1]) }}"
                                        target="_blank" rel="noopener"
                                        class="text-primary fw-semibold text-decoration-none ms-1">
                                        Lihat
                                    </a>
                                @else
                                    <span class="text-muted ms-1">Belum dipilih</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="text-muted small">Tidak ada dokumen persyaratan yang ditentukan.</div>
                @endif
            </div>

            {{-- Box 4: DOKUMEN TAMBAHAN (OPSIONAL) --}}
            <div class="review-box">
                <div class="review-box-label">Dokumen Tambahan (Opsional)</div>

                @if ($tambahanDokumens->isNotEmpty())
                    <ul class="mb-0 ps-3 small" style="line-height: 1.9;">
                        @foreach ($tambahanDokumens as $extra)
                            <li>
                                <span class="fw-semibold text-dark">{{ $extra->nama_dokumen }}</span>
                                <span class="text-muted ms-1">({{ $extra->file_original_name }})</span>
                                <a href="{{ route('pelamar.registrasi.berkas.file', ['lamaranDokumen' => $extra, 'preview' => 1]) }}"
                                    target="_blank" rel="noopener"
                                    class="text-primary fw-semibold text-decoration-none ms-1">
                                    Lihat
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="text-muted small">Belum ada dokumen tambahan.</div>
                @endif
            </div>

            {{-- Footer Navigation --}}
            <div class="mt-4 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-3"
                style="border-color: #F1F5F9 !important;">
                <a href="{{ route('pelamar.registrasi.berkas') }}"
                    class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold"
                    style="font-size: 0.8rem;">
                    SEBELUMNYA
                </a>

                <div class="d-flex flex-wrap align-items-center gap-3">
                    <span class="text-muted small">Periksa kembali data di atas sebelum kirim.</span>

                    <form id="formKirimLamaran" method="POST"
                        action="{{ route('pelamar.registrasi.submit') }}"
                        class="m-0">
                        @csrf
                        <button type="button"
                            class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm"
                            style="font-size: 0.8rem;"
                            data-bs-toggle="modal"
                            data-bs-target="#confirmKirimLamaranModal">
                            KIRIM LAMARAN
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Konfirmasi Kirim Lamaran --}}
    <div class="modal fade" id="confirmKirimLamaranModal" tabindex="-1" aria-labelledby="confirmKirimLamaranModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-bottom px-4 py-3" style="border-color: #E2E8F0 !important;">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-send-check-fill fs-5" style="color: #164A8A;" aria-hidden="true"></i>
                        <h5 class="modal-title fw-bold mb-0" id="confirmKirimLamaranModalLabel" style="color: #0B1F3A;">
                            Kirim Lamaran Sekarang?
                        </h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body px-4 py-4">
                    <p class="fw-semibold text-dark mb-1">Pastikan Data Sudah Benar</p>
                    <p class="text-muted small mb-0">
                        Setelah lamaran dikirim, data pendaftaran dan dokumen tidak dapat diubah kecuali diminta perbaikan oleh panitia.
                    </p>
                </div>

                <div class="modal-footer border-top px-4 py-3" style="border-color: #E2E8F0 !important;">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="button"
                        class="btn btn-primary rounded-pill px-4 fw-semibold"
                        onclick="document.getElementById('formKirimLamaran').submit();">
                        Ya, Kirim Lamaran
                    </button>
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

