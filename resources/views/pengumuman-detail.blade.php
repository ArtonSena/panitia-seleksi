@extends('layouts.app')

@section('title', $pengumumanDetail->judul . ' - Pansel Kota Bogor')

@section('content')
    @php
        $parent = $pengumumanDetail->pengumuman;
        $publishDateFormatted = $pengumumanDetail->published_at
            ? $pengumumanDetail->published_at->copy()->locale('id')->translatedFormat('l, d F Y')
            : '-';
        $hasImage = $parent?->gambar
            && \Illuminate\Support\Facades\Storage::disk('public')->exists($parent->gambar);
        $hasPdf = $pengumumanDetail->file_pdf
            && \Illuminate\Support\Facades\Storage::disk('public')->exists($pengumumanDetail->file_pdf);
        $isArchived = $pengumumanDetail->status === \App\Models\PengumumanDetail::STATUS_KEDALUWARSA
            || ($parent?->jabatan?->status === \App\Models\Jabatan::STATUS_SELESAI);
    @endphp

    <section class="py-5" style="background-color: #F8FAFC;">
        <div class="container" style="max-width: 920px;">
            <div class="mb-3">
                <a href="{{ $isArchived ? route('arsip') : route('seleksi') }}"
                    class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold"
                    style="font-size: 0.88rem;">
                    <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>
                    {{ $isArchived ? 'Kembali ke Arsip' : 'Kembali ke Pengumuman' }}
                </a>
            </div>

            <div class="bg-white border rounded-4 p-4 p-md-5 shadow-sm"
                style="border-color: #E2E8F0 !important;">

                {{-- 1. Ikon Kalender & Tanggal Publikasi + Statistik Dilihat/Diunduh --}}
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div class="d-inline-flex align-items-center gap-2 fw-semibold"
                        style="color: #164A8A; font-size: 0.92rem;">
                        <i class="bi bi-calendar3" aria-hidden="true"></i>
                        <span>{{ $publishDateFormatted }}</span>
                    </div>

                    <div class="d-inline-flex align-items-center gap-3 text-muted small">
                        <span>
                            <i class="bi bi-eye me-1 text-primary" aria-hidden="true"></i>
                            {{ number_format($pengumumanDetail->views_count ?? 0, 0, ',', '.') }} Dilihat
                        </span>
                        <span>
                            <i class="bi bi-download me-1 text-primary" aria-hidden="true"></i>
                            {{ number_format($pengumumanDetail->downloads_count ?? 0, 0, ',', '.') }} Diunduh
                        </span>
                    </div>
                </div>

                {{-- 2. Judul Pengumuman --}}
                <h1 class="fw-bold mb-3" style="color: #0B1F3A; font-size: 1.55rem; line-height: 1.38;">
                    {{ $pengumumanDetail->judul }}
                </h1>

                @if ($parent)
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
                        @if ($parent->tahapan)
                            <span class="badge rounded-pill px-3 py-2 fw-semibold"
                                style="background-color: #164A8A; color: #FFFFFF;">
                                {{ $parent->tahapan }}
                            </span>
                        @endif
                        <span class="badge rounded-pill px-3 py-2 fw-medium"
                            style="background-color: #F1F5F9; color: #475569;">
                            {{ $parent->jabatan_label }}
                        </span>
                    </div>
                @endif

                @if ($hasImage)
                    <div class="mb-4">
                        <img src="{{ asset('storage/' . $parent->gambar) }}"
                            alt="{{ $pengumumanDetail->judul }}"
                            class="img-fluid rounded-3 border w-100"
                            style="max-height: 440px; object-fit: cover; border-color: #E2E8F0 !important;">
                    </div>
                @endif

                {{-- 3. Isi Pengumuman --}}
                <div class="lh-lg mb-4" style="color: #1E293B; font-size: 0.98rem;">
                    {!! nl2br(e($pengumumanDetail->isi)) !!}
                </div>

                {{-- 4. Dokumen PDF --}}
                <div class="pt-3 border-top" style="border-color: #E2E8F0 !important;">
                    @if ($hasPdf)
                        <a href="{{ route('pengumuman.pdf', $pengumumanDetail) }}"
                            class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm">
                            <i class="bi bi-cloud-arrow-down me-2" aria-hidden="true"></i>UNDUH PDF
                        </a>
                    @else
                        <div class="alert alert-primary d-inline-flex align-items-center gap-2 mb-0 py-2 px-3 rounded-3 border-0"
                            style="background-color: #EAF2FB; color: #0B1F3A;" role="status">
                            <i class="bi bi-info-circle text-primary" aria-hidden="true"></i>
                            <span class="small fw-medium">Dokumen PDF belum tersedia.</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
