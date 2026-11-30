@extends('layouts.app')

@section('title', 'Detail Pengumuman - Admin Pansel Kota Bogor')

@section('navbar')
    @include('components.admin-navbar')
@endsection

@section('content')
    <style>
        .admin-page-wrap {
            padding: 32px 0 48px;
        }

        .admin-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            padding: 24px 28px;
        }

        .admin-title {
            color: #0B1F3A;
            font-size: 1.35rem;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .admin-subtitle {
            color: #64748B;
            font-size: 0.9rem;
            margin-bottom: 4px;
        }

        .admin-server-time {
            color: #64748B;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.03em;
        }

        .admin-table thead th {
            background: #F8FAFC;
            color: #64748B;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid #E2E8F0;
            padding: 12px 14px;
            white-space: nowrap;
        }

        .admin-table tbody td {
            vertical-align: middle;
            padding: 14px;
            border-bottom: 1px solid #F1F5F9;
            font-size: 0.88rem;
            color: #1E293B;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-terpublikasi {
            background: #DCFCE7;
            color: #166534;
        }

        .status-terjadwal {
            background: #DBEAFE;
            color: #1E40AF;
        }

        .status-kedaluwarsa {
            background: #FEF3C7;
            color: #92400E;
        }

        .status-draft {
            background: #F1F5F9;
            color: #475569;
        }

        .btn-action-download {
            border: 1px solid #BFDBFE;
            background: #EFF6FF;
            color: #164A8A;
            border-radius: 999px;
            padding: 4px 12px;
            font-size: 0.78rem;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn-action-download:hover {
            background: #DBEAFE;
            color: #164A8A;
        }

        .btn-action-edit {
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            color: #164A8A;
            border-radius: 999px;
            padding: 4px 12px;
            font-size: 0.78rem;
            font-weight: 600;
            text-decoration: none;
        }

        .btn-action-edit:hover {
            background: #EFF6FF;
            border-color: #93C5FD;
            color: #164A8A;
        }

        .btn-action-delete {
            border: 1px solid #FECACA;
            background: #FEF2F2;
            color: #DC2626;
            border-radius: 999px;
            padding: 4px 12px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .btn-action-delete:hover {
            background: #FEE2E2;
            color: #B91C1C;
        }
    </style>

    <div class="container admin-page-wrap">

        @if (session('success'))
            <div class="alert alert-primary alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        {{-- Header --}}
        <div class="admin-card mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h1 class="admin-title">Detail Pengumuman</h1>
                    <p class="admin-subtitle">Kelola lampiran detail dan dokumen pendukung.</p>
                    <div class="admin-server-time">
                        WAKTU SERVER: {{ $serverTime }} (ASIA/JAKARTA)
                    </div>
                </div>

                <a href="{{ route('admin.pengumuman-detail.create') }}"
                    class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm"
                    style="font-size: 0.85rem;">
                    TAMBAH DETAIL
                </a>
            </div>
        </div>

        {{-- Tabel Daftar Detail Pengumuman --}}
        <div class="admin-card">
            <h2 class="admin-title mb-3" style="font-size: 1.1rem;">Daftar Detail Pengumuman</h2>

            <div class="table-responsive">
                <table class="table admin-table mb-0">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Pengumuman</th>
                            <th>Publish</th>
                            <th>Unpublish</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($details as $item)
                            @php
                                $status = $item->status;
                                $badgeClass = match ($status) {
                                    \App\Models\PengumumanDetail::STATUS_TERPUBLIKASI => 'status-terpublikasi',
                                    \App\Models\PengumumanDetail::STATUS_TERJADWAL => 'status-terjadwal',
                                    \App\Models\PengumumanDetail::STATUS_KEDALUWARSA => 'status-kedaluwarsa',
                                    default => 'status-draft',
                                };
                                $hasPdf = $item->file_pdf
                                    && \Illuminate\Support\Facades\Storage::disk('public')->exists($item->file_pdf);
                            @endphp
                            <tr>
                                <td style="max-width: 280px;">
                                    <div class="fw-semibold text-dark">
                                        {{ $item->judul }}
                                    </div>
                                    <div class="text-muted small mt-1">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 90) }}
                                    </div>
                                </td>
                                <td style="max-width: 240px;">
                                    {{ $item->pengumuman?->judul ?? '-' }}
                                </td>
                                <td style="white-space: nowrap;">
                                    @if ($item->published_at)
                                        <div class="fw-medium">{{ $item->published_at->format('d M Y') }}</div>
                                        <small class="text-muted">{{ $item->published_at->format('H:i') }}</small>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td style="white-space: nowrap;">
                                    @if ($item->unpublished_at)
                                        <div class="fw-medium">{{ $item->unpublished_at->format('d M Y') }}</div>
                                        <small class="text-muted">{{ $item->unpublished_at->format('H:i') }}</small>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="status-badge {{ $badgeClass }}">
                                        {{ $status }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if ($hasPdf)
                                            <a href="{{ route('admin.pengumuman-detail.download', $item) }}"
                                                class="btn-action-download">
                                                Unduh
                                            </a>
                                        @endif

                                        <a href="{{ route('admin.pengumuman-detail.edit', $item) }}"
                                            class="btn-action-edit">
                                            Edit
                                        </a>

                                        <form method="POST"
                                            action="{{ route('admin.pengumuman-detail.destroy', $item) }}"
                                            class="m-0"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus detail pengumuman ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action-delete">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada Detail Pengumuman.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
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

