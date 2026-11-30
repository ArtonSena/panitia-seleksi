@extends('layouts.app')

@section('title', 'Pengumuman - Panitia Seleksi Pemerintah Kota Bogor')
@section('meta_description',
    'Daftar pengumuman seleksi yang diselenggarakan oleh Pemerintah Kota Bogor. Informasi ini diperbarui secara berkala sesuai perkembangan terbaru.')

@section('content')
    <style>
        .pengumuman-public-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .pengumuman-public-card:hover {
            border-color: #93C5FD;
            box-shadow: 0 8px 22px rgba(22, 74, 138, 0.08);
        }

        .pengumuman-thumb-wrap {
            background: #EFF6FF;
            height: 100%;
            width: 100%;
            overflow: hidden;
        }

        .pengumuman-thumb-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        .pengumuman-thumb-placeholder {
            width: 100%;
            min-height: 200px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #164A8A;
            background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%);
            padding: 20px;
            text-align: center;
        }

        .pengumuman-date {
            color: #164A8A;
            font-size: 0.88rem;
            font-weight: 600;
        }

        .pengumuman-title {
            color: #0B1F3A;
            font-size: 1.12rem;
            font-weight: 700;
            line-height: 1.4;
        }

        .pengumuman-tahapan-badge {
            display: inline-block;
            background-color: #164A8A;
            color: #FFFFFF;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 999px;
        }

        .pengumuman-read-more {
            color: #164A8A;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .pengumuman-read-more:hover {
            color: #2563A6;
            text-decoration: underline;
        }
    </style>

    <div class="py-4 border-bottom" style="background-color: #EAF2FB;">
        <div class="container">
            <h1 class="fw-bold mb-1" style="color: #0B1F3A;">Pengumuman</h1>
            <p class="text-muted mb-0">
                Daftar pengumuman seleksi yang diselenggarakan oleh Pemerintah Kota Bogor. Informasi ini diperbarui secara berkala sesuai perkembangan terbaru.
            </p>
        </div>
    </div>

    <div class="py-3 border-bottom shadow-sm sticky-top"
        style="background: rgba(234, 242, 251, 0.92); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); top:66px; z-index:40;">
        <div class="container">
            <div class="row g-2 align-items-center">
                <div class="col-md-5" role="search">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0" aria-hidden="true">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="search" class="form-control border-start-0 ps-0" id="searchSeleksi"
                            placeholder="Cari pengumuman..." aria-label="Cari pengumuman">
                    </div>
                </div>
                <div class="col-md-3 text-muted small" aria-live="polite">
                    Menampilkan <strong id="jumlahSeleksi">{{ $pengumumans->count() }}</strong> pengumuman
                </div>
            </div>
        </div>
    </div>

    <section class="py-5" aria-labelledby="seleksi-list-heading" style="background-color: #F8FAFC;">
        <div class="container">
            <h2 class="visually-hidden" id="seleksi-list-heading">Daftar Pengumuman</h2>

            <div class="row g-4" id="daftarSeleksi" role="list" aria-label="Daftar pengumuman yang tersedia">
                @forelse ($pengumumans as $detail)
                    @php
                        $parent = $detail->pengumuman;
                        $publishYear = $detail->published_at?->format('Y') ?? '';
                        $publishDateFormatted = $detail->published_at
                            ? $detail->published_at->copy()->locale('id')->translatedFormat('l, d F Y')
                            : '-';
                        $hasImage = $parent?->gambar
                            && \Illuminate\Support\Facades\Storage::disk('public')->exists($parent->gambar);
                    @endphp
                    <div class="col-12" role="listitem" data-tahun="{{ $publishYear }}">
                        <article class="pengumuman-public-card">
                            <div class="row g-0 align-items-stretch">
                                {{-- Bagian Kiri: Gambar dari Pengumuman utama --}}
                                <div class="col-md-5 col-lg-4">
                                    <div class="pengumuman-thumb-wrap">
                                        @if ($hasImage)
                                            <img src="{{ asset('storage/' . $parent->gambar) }}"
                                                alt="{{ $detail->judul }}"
                                                class="pengumuman-thumb-img">
                                        @else
                                            <div class="pengumuman-thumb-placeholder">
                                                <i class="bi bi-megaphone fs-1 mb-2" aria-hidden="true"></i>
                                                <span class="small fw-semibold">Pengumuman Resmi</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- Bagian Kanan: Informasi dari Detail Pengumuman & Pengumuman utama --}}
                                <div class="col-md-7 col-lg-8">
                                    <div class="p-4 h-100 d-flex flex-column justify-content-between">
                                        <div>
                                            <div class="pengumuman-date d-inline-flex align-items-center gap-2 mb-2">
                                                <i class="bi bi-calendar3" aria-hidden="true"></i>
                                                <span>{{ $publishDateFormatted }}</span>
                                            </div>

                                            <h3 class="pengumuman-title mb-2">
                                                {{ $detail->judul }}
                                            </h3>

                                            <p class="text-muted small mb-3">
                                                {{ \Illuminate\Support\Str::limit(strip_tags($detail->isi), 180) }}
                                            </p>
                                        </div>

                                        <div class="pt-2">
                                            @if ($parent?->tahapan)
                                                <div class="mb-3">
                                                    <span class="pengumuman-tahapan-badge">
                                                        {{ $parent->tahapan }}
                                                    </span>
                                                </div>
                                            @endif

                                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                                <a href="{{ route('pengumuman.detail', $detail) }}"
                                                    class="btn btn-outline-primary btn-sm rounded-pill px-3 py-1 fw-semibold d-inline-flex align-items-center gap-2">
                                                    <span>Baca Selengkapnya</span>
                                                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                                </a>

                                                <div class="d-inline-flex align-items-center gap-3 text-muted small">
                                                    <span>
                                                        <i class="bi bi-eye me-1 text-primary" aria-hidden="true"></i>
                                                        {{ number_format($detail->views_count ?? 0, 0, ',', '.') }} Dilihat
                                                    </span>
                                                    <span>
                                                        <i class="bi bi-download me-1 text-primary" aria-hidden="true"></i>
                                                        {{ number_format($detail->downloads_count ?? 0, 0, ',', '.') }} Diunduh
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12" id="emptyPengumumanState">
                        <div class="bg-white border rounded-4 p-5 text-center text-muted"
                            style="border-color: #E2E8F0 !important;">
                            <i class="bi bi-megaphone fs-2 text-primary d-block mb-2" aria-hidden="true"></i>
                            Belum ada pengumuman yang tersedia.
                        </div>
                    </div>
                @endforelse
            </div>

            <div id="filterEmptyState" class="bg-white border rounded-4 p-5 text-center text-muted mt-4 d-none"
                style="border-color: #E2E8F0 !important;">
                Tidak ada pengumuman yang sesuai dengan pencarian.
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('searchSeleksi');
            const daftarSeleksi = document.getElementById('daftarSeleksi');
            const jumlahSeleksi = document.getElementById('jumlahSeleksi');
            const filterEmptyState = document.getElementById('filterEmptyState');

            if (!daftarSeleksi) {
                return;
            }

            function applyFilters() {
                const query = searchInput
                    ? searchInput.value.replace(/\s+/g, ' ').trim().toLowerCase()
                    : '';
                const cards = daftarSeleksi.querySelectorAll('[role="listitem"]');
                let visibleCount = 0;

                cards.forEach(function (card) {
                    const titleEl = card.querySelector('.pengumuman-title');
                    const cardTitle = titleEl
                        ? titleEl.textContent.replace(/\s+/g, ' ').trim().toLowerCase()
                        : '';

                    const isMatch = query === '' || cardTitle.includes(query);

                    card.classList.toggle('d-none', !isMatch);
                    if (isMatch) {
                        visibleCount++;
                    }
                });

                if (jumlahSeleksi) {
                    jumlahSeleksi.textContent = String(visibleCount);
                }

                if (filterEmptyState) {
                    filterEmptyState.classList.toggle('d-none', !(cards.length > 0 && visibleCount === 0));
                }
            }

            if (searchInput) {
                searchInput.addEventListener('input', applyFilters);
                searchInput.addEventListener('search', applyFilters);
            }

            applyFilters();
        });
    </script>
@endpush
