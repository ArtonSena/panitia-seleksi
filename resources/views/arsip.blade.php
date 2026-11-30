@extends('layouts.app')

@section('title', 'Arsip Pengumuman - Panitia Seleksi Pemerintah Kota Bogor')
@section('meta_description', 'Arsip pengumuman seleksi yang telah selesai diselenggarakan oleh Pemerintah Kota Bogor.')

@section('content')
    <style>
        .arsip-public-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .arsip-public-card:hover {
            border-color: #93C5FD;
            box-shadow: 0 8px 22px rgba(22, 74, 138, 0.08);
        }

        .arsip-thumb-wrap {
            background: #EFF6FF;
            height: 100%;
            width: 100%;
            overflow: hidden;
        }

        .arsip-thumb-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        .arsip-thumb-placeholder {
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

        .arsip-date {
            color: #164A8A;
            font-size: 0.88rem;
            font-weight: 600;
        }

        .arsip-title {
            color: #0B1F3A;
            font-size: 1.12rem;
            font-weight: 700;
            line-height: 1.4;
        }

        .arsip-tahapan-badge {
            display: inline-block;
            background-color: #164A8A;
            color: #FFFFFF;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 999px;
        }
    </style>

    {{-- PAGE HEADER --}}
    <div class="py-4 border-bottom" style="background-color: #EAF2FB;">
        <div class="container">
            <h1 class="fw-bold mb-1" style="color: #0B1F3A;">Arsip Pengumuman</h1>
            <p class="text-muted mb-0">
                Arsip pengumuman seleksi yang telah selesai diselenggarakan oleh Pemerintah Kota Bogor.
            </p>
        </div>
    </div>

    {{-- SEARCH BAR --}}
    <div class="py-3 border-bottom shadow-sm sticky-top"
        style="background: rgba(234, 242, 251, 0.92); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); top:66px; z-index:40;">
        <div class="container">
            <div class="row g-2 align-items-center">
                <div class="col-md-5" role="search">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0" aria-hidden="true">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="search" class="form-control border-start-0 ps-0" id="searchArsip"
                            placeholder="Cari arsip pengumuman..." aria-label="Cari arsip pengumuman">
                    </div>
                </div>
                <div class="col-md-3 text-muted small" aria-live="polite">
                    Menampilkan <strong id="jumlahArsip">{{ $arsips->count() }}</strong> arsip
                </div>
            </div>
        </div>
    </div>

    {{-- ARSIP LIST --}}
    <section class="py-5" style="background-color: #F8FAFC;">
        <div class="container">
            <div class="row g-4" id="daftarArsip" role="list" aria-label="Daftar arsip pengumuman">
                @forelse ($arsips as $detail)
                    @php
                        $parent = $detail->pengumuman;
                        $publishDateFormatted = $detail->published_at
                            ? $detail->published_at->copy()->locale('id')->translatedFormat('l, d F Y')
                            : '-';
                        $hasImage = $parent?->gambar
                            && \Illuminate\Support\Facades\Storage::disk('public')->exists($parent->gambar);
                    @endphp
                    <div class="col-12" role="listitem">
                        <article class="arsip-public-card">
                            <div class="row g-0 align-items-stretch">
                                {{-- Bagian Kiri: Gambar dari Pengumuman utama --}}
                                <div class="col-md-5 col-lg-4">
                                    <div class="arsip-thumb-wrap">
                                        @if ($hasImage)
                                            <img src="{{ asset('storage/' . $parent->gambar) }}"
                                                alt="{{ $detail->judul }}"
                                                class="arsip-thumb-img">
                                        @else
                                            <div class="arsip-thumb-placeholder">
                                                <i class="bi bi-archive fs-1 mb-2" aria-hidden="true"></i>
                                                <span class="small fw-semibold">Arsip Pengumuman</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- Bagian Kanan: Informasi --}}
                                <div class="col-md-7 col-lg-8">
                                    <div class="p-4 h-100 d-flex flex-column justify-content-between">
                                        <div>
                                            <div class="arsip-date d-inline-flex align-items-center gap-2 mb-2">
                                                <i class="bi bi-calendar3" aria-hidden="true"></i>
                                                <span>{{ $publishDateFormatted }}</span>
                                            </div>

                                            <h3 class="arsip-title mb-2">
                                                {{ $detail->judul }}
                                            </h3>

                                            <p class="text-muted small mb-3">
                                                {{ \Illuminate\Support\Str::limit(strip_tags($detail->isi), 180) }}
                                            </p>
                                        </div>

                                        <div class="pt-2">
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                                <span class="badge rounded-pill px-3 py-1 fw-semibold flex-shrink-0"
                                                    style="background-color: #F1F5F9; color: #475569; border: 1px solid #CBD5E1;">
                                                    <i class="bi bi-archive me-1" aria-hidden="true"></i>Diarsipkan
                                                </span>

                                                @if ($parent?->tahapan)
                                                    <span class="arsip-tahapan-badge flex-shrink-0">
                                                        {{ $parent->tahapan }}
                                                    </span>
                                                @endif
                                            </div>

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
                    <div class="col-12">
                        <div class="bg-white border rounded-4 p-5 text-center text-muted"
                            style="border-color: #E2E8F0 !important;">
                            <i class="bi bi-archive fs-2 text-primary d-block mb-2" aria-hidden="true"></i>
                            Belum ada arsip pengumuman yang tersedia.
                        </div>
                    </div>
                @endforelse
            </div>

            <div id="arsipEmptySearch" class="bg-white border rounded-4 p-5 text-center text-muted mt-4 d-none"
                style="border-color: #E2E8F0 !important;">
                Tidak ada arsip pengumuman yang sesuai dengan pencarian.
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('searchArsip');
            const daftarArsip = document.getElementById('daftarArsip');
            const jumlahArsip = document.getElementById('jumlahArsip');
            const emptySearch = document.getElementById('arsipEmptySearch');

            if (!daftarArsip) return;

            function applySearch() {
                const query = searchInput
                    ? searchInput.value.replace(/\s+/g, ' ').trim().toLowerCase()
                    : '';
                const cards = daftarArsip.querySelectorAll('[role="listitem"]');
                let visibleCount = 0;

                cards.forEach(function (card) {
                    const titleEl = card.querySelector('.arsip-title');
                    const title = titleEl
                        ? titleEl.textContent.replace(/\s+/g, ' ').trim().toLowerCase()
                        : '';
                    const isMatch = query === '' || title.includes(query);
                    card.classList.toggle('d-none', !isMatch);
                    if (isMatch) visibleCount++;
                });

                if (jumlahArsip) jumlahArsip.textContent = String(visibleCount);
                if (emptySearch) {
                    emptySearch.classList.toggle('d-none', !(cards.length > 0 && visibleCount === 0));
                }
            }

            if (searchInput) {
                searchInput.addEventListener('input', applySearch);
                searchInput.addEventListener('search', applySearch);
            }

            applySearch();
        });
    </script>
@endpush
