@extends('layouts.app')

@section('title', 'Penjadwalan Ujian - Admin Pansel Kota Bogor')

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
            margin-bottom: 0;
        }

        .stat-grid-4 {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-top: 22px;
        }

        @media (max-width: 991.98px) {
            .stat-grid-4 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 575.98px) {
            .stat-grid-4 {
                grid-template-columns: 1fr;
            }
        }

        .stat-box {
            border-radius: 12px;
            padding: 14px 16px;
            border: 1px solid #E2E8F0;
            background: #F8FAFC;
        }

        .stat-box-label {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748B;
            margin-bottom: 6px;
        }

        .stat-box-value {
            font-size: 1.5rem;
            font-weight: 700;
            line-height: 1.2;
            color: #0B1F3A;
        }

        .stat-box-terjadwal {
            background: #EFF6FF;
            border-color: #BFDBFE;
        }

        .stat-box-terjadwal .stat-box-label,
        .stat-box-terjadwal .stat-box-value {
            color: #1D4ED8;
        }

        .stat-box-berlangsung {
            background: #F0F7FF;
            border-color: #93C5FD;
        }

        .stat-box-berlangsung .stat-box-label,
        .stat-box-berlangsung .stat-box-value {
            color: #164A8A;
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
            vertical-align: top;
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

        .status-terjadwal {
            background: #DBEAFE;
            color: #1E40AF;
        }

        .status-berlangsung {
            background: #DCFCE7;
            color: #166534;
        }

        .status-selesai {
            background: #F1F5F9;
            color: #475569;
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

        {{-- Header & 4 Kartu Statistik --}}
        <div class="admin-card mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                <div>
                    <h1 class="admin-title">Penjadwalan Ujian</h1>
                    <p class="admin-subtitle">Atur jadwal ujian untuk setiap jabatan.</p>
                </div>

                <a href="{{ route('admin.jadwal.create') }}"
                    class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm"
                    style="font-size: 0.85rem;">
                    TAMBAH JADWAL
                </a>
            </div>

            <div class="stat-grid-4">
                <div class="stat-box">
                    <div class="stat-box-label">Total Jadwal</div>
                    <div class="stat-box-value">{{ $stats['total'] }}</div>
                </div>

                <div class="stat-box stat-box-terjadwal">
                    <div class="stat-box-label">Terjadwal</div>
                    <div class="stat-box-value">{{ $stats['terjadwal'] }}</div>
                </div>

                <div class="stat-box stat-box-berlangsung">
                    <div class="stat-box-label">Berlangsung</div>
                    <div class="stat-box-value">{{ $stats['berlangsung'] }}</div>
                </div>

                <div class="stat-box">
                    <div class="stat-box-label">Selesai</div>
                    <div class="stat-box-value">{{ $stats['selesai'] }}</div>
                </div>
            </div>
        </div>

        {{-- Tabel Daftar Jadwal --}}
        <div class="admin-card">
            <h2 class="admin-title mb-3" style="font-size: 1.1rem;">Daftar Jadwal</h2>

            <div class="table-responsive">
                <table class="table admin-table mb-0">
                    <thead>
                        <tr>
                            <th>Kegiatan</th>
                            <th>Jabatan</th>
                            <th>Mulai</th>
                            <th>Selesai</th>
                            <th>Lokasi/Zoom</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($jadwals as $item)
                            @php
                                $status = $item->status;
                                $badgeClass = match ($status) {
                                    \App\Models\Jadwal::STATUS_BERLANGSUNG => 'status-berlangsung',
                                    \App\Models\Jadwal::STATUS_SELESAI => 'status-selesai',
                                    default => 'status-terjadwal',
                                };
                            @endphp
                            <tr>
                                <td style="max-width: 240px;">
                                    <div class="fw-semibold text-dark">{{ $item->nama_kegiatan }}</div>
                                    @if ($item->keterangan)
                                        <div class="text-muted small mt-1">
                                            {{ \Illuminate\Support\Str::limit($item->keterangan, 90) }}
                                        </div>
                                    @endif
                                </td>
                                <td style="max-width: 220px;">
                                    {{ $item->jabatan_label }}
                                </td>
                                <td style="white-space: nowrap;">
                                    <div class="fw-medium">{{ $item->tanggal_mulai->format('d M Y') }}</div>
                                    <small class="text-muted">{{ $item->tanggal_mulai->format('H:i') }} WIB</small>
                                </td>
                                <td style="white-space: nowrap;">
                                    <div class="fw-medium">{{ $item->tanggal_selesai->format('d M Y') }}</div>
                                    <small class="text-muted">{{ $item->tanggal_selesai->format('H:i') }} WIB</small>
                                </td>
                                <td style="max-width: 220px;">
                                    <div>{{ $item->lokasi }}</div>
                                    @if ($item->tautan_zoom)
                                        <a href="{{ $item->tautan_zoom }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="small fw-semibold text-primary text-decoration-none d-inline-block mt-1">
                                            <i class="bi bi-camera-video me-1" aria-hidden="true"></i>Tautan Zoom
                                        </a>
                                    @endif
                                </td>
                                <td>
                                    <span class="status-badge {{ $badgeClass }}">
                                        {{ $status }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <a href="{{ route('admin.jadwal.edit', $item) }}" class="btn-action-edit">
                                            Edit
                                        </a>

                                        <form method="POST"
                                            action="{{ route('admin.jadwal.destroy', $item) }}"
                                            class="m-0"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus jadwal ini?');">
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
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada jadwal.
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

