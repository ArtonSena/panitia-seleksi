@extends('layouts.app')

@section('title', 'Beranda Admin - Pansel Kota Bogor')

@section('navbar')
    @include('components.admin-navbar')
@endsection

@section('content')
    <style>
        .admin-home-wrap {
            padding: 32px 0 48px;
        }

        .admin-latest-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            padding: 24px 28px;
        }

        .admin-latest-heading {
            color: #0B1F3A;
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .admin-latest-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .admin-latest-item {
            display: block;
            text-decoration: none;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 18px 22px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
            cursor: pointer;
        }

        .admin-latest-item:hover {
            border-color: #93C5FD;
            box-shadow: 0 4px 14px rgba(22, 74, 138, 0.06);
        }

        .admin-latest-title {
            color: #164A8A;
            font-size: 1rem;
            font-weight: 700;
            line-height: 1.45;
            margin-bottom: 4px;
            text-transform: uppercase;
        }

        .admin-latest-item:hover .admin-latest-title {
            color: #2563A6;
        }

        .admin-latest-meta {
            color: #64748B;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.02em;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .admin-latest-excerpt {
            color: #475569;
            font-size: 0.88rem;
            margin-bottom: 0;
        }

        .admin-open-jabatan-item {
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

        .admin-open-jabatan-title {
            color: #0B1F3A;
            font-size: 0.98rem;
            font-weight: 700;
            line-height: 1.4;
            margin-bottom: 4px;
            text-transform: uppercase;
        }

        .admin-open-jabatan-meta {
            color: #64748B;
            font-size: 0.8rem;
            line-height: 1.55;
        }

        .jabatan-info-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.02em;
            white-space: nowrap;
        }

        .jabatan-badge-kuota {
            background: #F1F5F9;
            color: #475569;
            border: 1px solid #E2E8F0;
        }

        .jabatan-badge-dibuka {
            background: #DCFCE7;
            color: #166534;
        }

        .jabatan-badge-sisa {
            background: #FEF3C7;
            color: #92400E;
            border: 1px solid #FDE68A;
        }
    </style>

    <div class="container admin-home-wrap">
        <div id="pdf-unavailable-alert"
            class="alert alert-primary alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4 d-none"
            role="alert">
            <span id="pdf-unavailable-text">Dokumen PDF untuk pengumuman ini belum tersedia.</span>
            <button type="button" class="btn-close" aria-label="Tutup"
                onclick="document.getElementById('pdf-unavailable-alert').classList.add('d-none')"></button>
        </div>

        {{-- Jabatan yang Dibuka (Informasional, tidak dapat diklik) --}}
        <div class="admin-latest-card mb-4">
            <h1 class="admin-latest-heading">Jabatan yang Dibuka</h1>

            @if ($openJabatans->isNotEmpty())
                @php
                    $nowJakarta = \Carbon\Carbon::now('Asia/Jakarta');
                @endphp
                <div class="admin-latest-list">
                    @foreach ($openJabatans as $jabatan)
                        @php
                            $sisaLabel = null;
                            if ($jabatan->tanggal_selesai) {
                                $endAt = \Carbon\Carbon::parse($jabatan->tanggal_selesai->format('Y-m-d H:i:s'), 'Asia/Jakarta');
                                if ($endAt->gt($nowJakarta)) {
                                    $diffMinutes = (int) $nowJakarta->diffInMinutes($endAt);
                                    if ($diffMinutes >= 1440) {
                                        $sisaLabel = 'SISA ' . (int) floor($diffMinutes / 1440) . ' HARI';
                                    } elseif ($diffMinutes >= 60) {
                                        $sisaLabel = 'SISA ' . (int) floor($diffMinutes / 60) . ' JAM';
                                    } else {
                                        $sisaLabel = 'SISA ' . max(1, $diffMinutes) . ' MENIT';
                                    }
                                } else {
                                    $sisaLabel = 'BERAKHIR';
                                }
                            }
                        @endphp
                        <div class="admin-open-jabatan-item">
                            <div style="flex: 1; min-width: 240px;">
                                <div class="admin-open-jabatan-title">
                                    {{ $jabatan->nama }}
                                </div>
                                @if ($jabatan->instansi)
                                    <div class="admin-open-jabatan-meta">
                                        {{ $jabatan->instansi }}
                                    </div>
                                @endif
                                <div class="admin-open-jabatan-meta">
                                    Periode: {{ $jabatan->tanggal_mulai?->format('d M Y H:i') ?? '-' }} - {{ $jabatan->tanggal_selesai?->format('d M Y H:i') ?? '-' }}
                                </div>
                                <div class="admin-open-jabatan-meta">
                                    Persyaratan: {{ $jabatan->syarat_minimal_golongan ?: '-' }}
                                </div>
                            </div>

                            <div class="d-flex flex-wrap align-items-center justify-content-md-end gap-2" style="max-width: 260px;">
                                <span class="jabatan-info-badge jabatan-badge-kuota">
                                    KUOTA {{ $jabatan->kuota }}
                                </span>
                                <span class="jabatan-info-badge jabatan-badge-dibuka">
                                    DIBUKA
                                </span>
                                @if ($sisaLabel)
                                    <span class="jabatan-info-badge jabatan-badge-sisa">
                                        {{ $sisaLabel }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center text-muted py-4 small">
                    Belum ada jabatan yang dibuka saat ini.
                </div>
            @endif
        </div>

        <div class="admin-latest-card">
            <h2 class="admin-latest-heading">Pengumuman Terbaru</h2>

            @if ($announcements->isNotEmpty())
                <div class="admin-latest-list">
                    @foreach ($announcements as $item)
                        @php
                            $detailWithPdf = $item->details->first(function ($detail) {
                                return $detail->file_pdf
                                    && \Illuminate\Support\Facades\Storage::disk('public')->exists($detail->file_pdf);
                            });
                        @endphp

                        @if ($detailWithPdf)
                            <a href="{{ asset('storage/' . $detailWithPdf->file_pdf) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="admin-latest-item">
                                <div class="admin-latest-title">
                                    {{ $item->judul }}
                                </div>
                                <div class="admin-latest-meta">
                                    {{ $item->tahapan }} - {{ $item->published_at?->format('d M Y') }}
                                </div>
                                <p class="admin-latest-excerpt">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 140) ?: '-' }}
                                </p>
                            </a>
                        @else
                            <a href="#"
                                class="admin-latest-item js-no-pdf"
                                data-judul="{{ $item->judul }}">
                                <div class="admin-latest-title">
                                    {{ $item->judul }}
                                </div>
                                <div class="admin-latest-meta">
                                    {{ $item->tahapan }} - {{ $item->published_at?->format('d M Y') }}
                                </div>
                                <p class="admin-latest-excerpt">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 140) ?: '-' }}
                                </p>
                            </a>
                        @endif
                    @endforeach
                </div>
            @else
                <div class="text-center text-muted py-4 small">
                    Belum ada pengumuman terbaru.
                </div>
            @endif
        </div>

        {{-- Jadwal Terdekat (Otomatis H-15 sampai selesai) --}}
        <div class="admin-latest-card mt-4">
            <h2 class="admin-latest-heading">Jadwal Terdekat</h2>

            @if ($upcomingJadwals->isNotEmpty())
                <div class="admin-latest-list">
                    @foreach ($upcomingJadwals as $jadwal)
                        @php
                            $jadwalStatus = $jadwal->status;
                            $jadwalBadgeStyle = $jadwalStatus === \App\Models\Jadwal::STATUS_BERLANGSUNG
                                ? 'background: #DCFCE7; color: #166534;'
                                : 'background: #DBEAFE; color: #164A8A;';
                        @endphp
                        <div class="admin-open-jabatan-item">
                            <div style="flex: 1; min-width: 240px;">
                                <div class="admin-open-jabatan-title" style="color: #164A8A;">
                                    {{ $jadwal->nama_kegiatan }}
                                </div>
                                <div class="admin-open-jabatan-meta fw-medium text-dark">
                                    {{ $jadwal->jabatan_label }}
                                </div>
                                <div class="admin-open-jabatan-meta mt-1">
                                    <i class="bi bi-calendar3 me-1 text-primary" aria-hidden="true"></i>
                                    {{ $jadwal->tanggal_mulai->format('d M Y H:i') }} WIB
                                    &ndash;
                                    {{ $jadwal->tanggal_selesai->format('d M Y H:i') }} WIB
                                </div>
                                <div class="admin-open-jabatan-meta">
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

                            <div class="d-flex align-items-center">
                                <span class="jabatan-info-badge" style="{{ $jadwalBadgeStyle }}">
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

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const alertBox = document.getElementById('pdf-unavailable-alert');
            const alertText = document.getElementById('pdf-unavailable-text');

            document.querySelectorAll('.js-no-pdf').forEach(function (card) {
                card.addEventListener('click', function (e) {
                    e.preventDefault();
                    const judul = this.getAttribute('data-judul') || 'pengumuman ini';
                    if (alertBox && alertText) {
                        alertText.textContent = 'Dokumen PDF pada Detail Pengumuman untuk "' + judul + '" belum tersedia.';
                        alertBox.classList.remove('d-none');
                        alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }
                });
            });
        });
    </script>
@endpush
