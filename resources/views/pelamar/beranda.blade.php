@extends('layouts.app')

@section('title', 'Beranda Pelamar - Pansel Kota Bogor')

@section('navbar')
    @include('components.user-navbar')
@endsection

@section('content')
    <style>
        .user-home-wrap {
            padding: 32px 0 48px;
        }

        .profile-notice-incomplete {
            background: #FFFBEB;
            border: 1px solid #FDE68A;
            border-radius: 16px;
            padding: 20px 24px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }

        .profile-notice-complete {
            background: #EFF6FF;
            border: 1px solid #BFDBFE;
            border-radius: 16px;
            padding: 20px 24px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }

        .user-section-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            padding: 24px 28px;
        }

        .user-section-heading {
            color: #0B1F3A;
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .user-item-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .user-item-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 18px 22px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
        }

        .user-item-title {
            color: #0B1F3A;
            font-size: 0.98rem;
            font-weight: 700;
            line-height: 1.4;
            margin-bottom: 4px;
            text-transform: uppercase;
        }

        .user-item-meta {
            color: #64748B;
            font-size: 0.82rem;
            line-height: 1.55;
        }

        .info-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.02em;
            white-space: nowrap;
        }

        .badge-kuota {
            background: #F1F5F9;
            color: #475569;
            border: 1px solid #E2E8F0;
        }

        .badge-dibuka {
            background: #DCFCE7;
            color: #166534;
        }

        .badge-sisa {
            background: #FEF3C7;
            color: #92400E;
            border: 1px solid #FDE68A;
        }
    </style>

    <div class="container user-home-wrap">

        {{-- A. Notifikasi Kelengkapan Profil --}}
        @if (! $isProfileComplete)
            <div class="profile-notice-incomplete d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <div class="fw-bold mb-1" style="color: #92400E; font-size: 1rem;">
                        Lengkapi Profil Anda
                    </div>
                    <div class="small" style="color: #B45309;">
                        Profil belum lengkap. Lengkapi data agar bisa melamar jabatan yang dibuka.
                    </div>
                </div>

                <a href="{{ route('pelamar.profil') }}"
                    class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm"
                    style="font-size: 0.82rem;">
                    LENGKAPI PROFIL
                </a>
            </div>
        @else
            <div class="profile-notice-complete d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <div class="fw-bold mb-1" style="color: #0B1F3A; font-size: 1rem;">
                        <i class="bi bi-check-circle-fill text-primary me-1" aria-hidden="true"></i>
                        Profil Anda Sudah Lengkap
                    </div>
                    <div class="small text-secondary">
                        Data diri Anda sudah lengkap dan siap digunakan untuk proses pendaftaran seleksi.
                    </div>
                </div>

                <a href="{{ route('pelamar.profil') }}"
                    class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold"
                    style="font-size: 0.82rem;">
                    LIHAT PROFIL
                </a>
            </div>
        @endif

        {{-- B. Jabatan yang Dibuka --}}
        <div class="user-section-card mb-4">
            <h1 class="user-section-heading">Jabatan yang Dibuka</h1>

            @if ($openJabatans->isNotEmpty())
                @php
                    $nowJakarta = \Carbon\Carbon::now('Asia/Jakarta');
                @endphp
                <div class="user-item-list">
                    @foreach ($openJabatans as $jabatan)
                        @php
                            $sisaLabel = null;
                            if ($jabatan->tanggal_selesai) {
                                $endAt = \Carbon\Carbon::parse($jabatan->tanggal_selesai->format('Y-m-d H:i:s'), 'Asia/Jakarta');
                                if ($endAt->gt($nowJakarta)) {
                                    $diffMinutes = (int) $nowJakarta->diffInMinutes($endAt);
                                    $days = (int) floor($diffMinutes / 1440);
                                    $hours = (int) floor(($diffMinutes % 1440) / 60);
                                    if ($days > 0 && $hours > 0) {
                                        $sisaLabel = "SISA {$days} HARI {$hours} JAM";
                                    } elseif ($days > 0) {
                                        $sisaLabel = "SISA {$days} HARI";
                                    } elseif ($hours > 0) {
                                        $sisaLabel = "SISA {$hours} JAM";
                                    } else {
                                        $sisaLabel = 'SISA ' . max(1, $diffMinutes) . ' MENIT';
                                    }
                                }
                            }
                        @endphp
                        <div class="user-item-card">
                            <div style="flex: 1; min-width: 240px;">
                                <div class="user-item-title">
                                    {{ $jabatan->nama }}
                                </div>
                                @if ($jabatan->instansi)
                                    <div class="user-item-meta">
                                        {{ $jabatan->instansi }}
                                    </div>
                                @endif
                                <div class="user-item-meta">
                                    Periode: {{ $jabatan->tanggal_mulai?->format('d M Y H:i') ?? '-' }} - {{ $jabatan->tanggal_selesai?->format('d M Y H:i') ?? '-' }}
                                </div>
                                <div class="user-item-meta">
                                    Persyaratan: {{ $jabatan->syarat_minimal_golongan ?: '-' }}
                                </div>
                            </div>

                            <div class="d-flex flex-wrap align-items-center justify-content-md-end gap-2" style="max-width: 280px;">
                                <span class="info-badge badge-kuota">
                                    KUOTA {{ $jabatan->kuota }}
                                </span>
                                <span class="info-badge badge-dibuka">
                                    DIBUKA
                                </span>
                                @if ($sisaLabel)
                                    <span class="info-badge badge-sisa">
                                        {{ $sisaLabel }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center text-muted py-4 small">
                    Belum ada jabatan yang dibuka.
                </div>
            @endif
        </div>

        {{-- C. Informasi Relevan untuk Pelamar: Pengumuman Terbaru --}}
        <div class="user-section-card mb-4">
            <h2 class="user-section-heading">Pengumuman Terbaru</h2>

            @if ($announcements->isNotEmpty())
                <div class="user-item-list">
                    @foreach ($announcements as $item)
                        <a href="{{ route('pengumuman.detail', $item) }}"
                            class="user-item-card text-decoration-none"
                            style="display: block;">
                            <div class="user-item-title" style="color: #164A8A;">
                                {{ $item->judul }}
                            </div>
                            <div class="user-item-meta mb-1">
                                @if ($item->pengumuman?->tahapan)
                                    {{ strtoupper($item->pengumuman->tahapan) }} -
                                @endif
                                {{ $item->published_at?->format('d M Y') }}
                            </div>
                            <div class="text-secondary small">
                                {{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 140) ?: '-' }}
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="text-center text-muted py-4 small">
                    Belum ada pengumuman terbaru.
                </div>
            @endif
        </div>

        {{-- Jadwal Terdekat --}}
        <div class="user-section-card">
            <h2 class="user-section-heading">Jadwal Terdekat</h2>

            @if ($upcomingJadwals->isNotEmpty())
                <div class="user-item-list">
                    @foreach ($upcomingJadwals as $jadwal)
                        @php
                            $jadwalStatus = $jadwal->status;
                            $jadwalBadgeStyle = $jadwalStatus === \App\Models\Jadwal::STATUS_BERLANGSUNG
                                ? 'background: #DCFCE7; color: #166534;'
                                : 'background: #DBEAFE; color: #164A8A;';
                        @endphp
                        <div class="user-item-card">
                            <div style="flex: 1; min-width: 240px;">
                                <div class="user-item-title" style="color: #164A8A;">
                                    {{ $jadwal->nama_kegiatan }}
                                </div>
                                <div class="user-item-meta fw-medium text-dark">
                                    {{ $jadwal->jabatan_label }}
                                </div>
                                <div class="user-item-meta mt-1">
                                    <i class="bi bi-calendar3 me-1 text-primary" aria-hidden="true"></i>
                                    {{ $jadwal->tanggal_mulai->format('d M Y H:i') }} WIB
                                    &ndash;
                                    {{ $jadwal->tanggal_selesai->format('d M Y H:i') }} WIB
                                </div>
                                <div class="user-item-meta">
                                    <i class="bi bi-geo-alt me-1 text-primary" aria-hidden="true"></i>
                                    {{ $jadwal->lokasi }}
                                </div>
                                @if ($jadwal->tautan_zoom)
                                    <div class="mt-2">
                                        <a href="{{ $jadwal->tautan_zoom }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold"
                                            style="font-size: 0.78rem;">
                                            <i class="bi bi-camera-video me-1" aria-hidden="true"></i>Buka Tautan Zoom
                                        </a>
                                    </div>
                                @endif
                            </div>

                            <div>
                                <span class="info-badge" style="{{ $jadwalBadgeStyle }}">
                                    {{ $jadwalStatus }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center text-muted py-4 small">
                    Belum ada jadwal.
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

