@extends('layouts.app')

@section('title', 'Manajemen Jabatan - Admin Pansel Kota Bogor')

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

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 14px;
            margin-top: 22px;
        }

        @media (max-width: 991.98px) {
            .stat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 575.98px) {
            .stat-grid {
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

        .stat-box-draft {
            background: #FFFBEB;
            border-color: #FDE68A;
        }

        .stat-box-draft .stat-box-label,
        .stat-box-draft .stat-box-value {
            color: #B45309;
        }

        .stat-box-dibuka {
            background: #EFF6FF;
            border-color: #93C5FD;
        }

        .stat-box-dibuka .stat-box-label,
        .stat-box-dibuka .stat-box-value {
            color: #164A8A;
        }

        .stat-box-ditutup {
            background: #F1F5F9;
            border-color: #CBD5E1;
        }

        .stat-box-ditutup .stat-box-label,
        .stat-box-ditutup .stat-box-value {
            color: #475569;
        }

        .stat-box-selesai {
            background: #F0F7FF;
            border-color: #BFDBFE;
        }

        .stat-box-selesai .stat-box-label,
        .stat-box-selesai .stat-box-value {
            color: #1D4ED8;
        }

        .filter-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            color: #475569;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .filter-pill:hover {
            border-color: #93C5FD;
            color: #164A8A;
            background: #EFF6FF;
        }

        .filter-pill.active {
            background: #164A8A;
            border-color: #164A8A;
            color: #FFFFFF;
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

        .status-dibuka {
            background: #DCFCE7;
            color: #166534;
        }

        .status-draft {
            background: #FEF3C7;
            color: #92400E;
        }

        .status-ditutup {
            background: #F1F5F9;
            color: #475569;
        }

        .status-selesai {
            background: #DBEAFE;
            color: #1E40AF;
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
            white-space: nowrap;
        }

        .btn-action-edit:hover {
            background: #EFF6FF;
            border-color: #93C5FD;
            color: #164A8A;
        }

        .btn-action-toggle {
            border: 1px solid #CBD5E1;
            background: #F8FAFC;
            color: #334155;
            border-radius: 999px;
            padding: 4px 12px;
            font-size: 0.78rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .btn-action-toggle:hover {
            background: #E2E8F0;
            color: #0F172A;
        }

        .btn-action-delete {
            border: 1px solid #FECACA;
            background: #FEF2F2;
            color: #DC2626;
            border-radius: 999px;
            padding: 4px 12px;
            font-size: 0.78rem;
            font-weight: 600;
            white-space: nowrap;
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

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        {{-- Header & 5 Kartu Statistik --}}
        <div class="admin-card mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                <div>
                    <h1 class="admin-title">Manajemen Jabatan</h1>
                    <p class="admin-subtitle">Tambah dan ubah formasi jabatan. Status mengikuti jadwal publish yang ditentukan.</p>
                </div>

                <a href="{{ route('admin.jabatan.create') }}"
                    class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm"
                    style="font-size: 0.85rem;">
                    TAMBAH JABATAN
                </a>
            </div>

            <div class="stat-grid">
                <div class="stat-box">
                    <div class="stat-box-label">Total Jabatan</div>
                    <div class="stat-box-value">{{ $stats['total'] }}</div>
                </div>

                <div class="stat-box stat-box-draft">
                    <div class="stat-box-label">Draft (Persiapan)</div>
                    <div class="stat-box-value">{{ $stats['draft'] }}</div>
                </div>

                <div class="stat-box stat-box-dibuka">
                    <div class="stat-box-label">Dibuka (Publish)</div>
                    <div class="stat-box-value">{{ $stats['dibuka'] }}</div>
                </div>

                <div class="stat-box stat-box-ditutup">
                    <div class="stat-box-label">Ditutup (Seleksi)</div>
                    <div class="stat-box-value">{{ $stats['ditutup'] }}</div>
                </div>

                <div class="stat-box stat-box-selesai">
                    <div class="stat-box-label">Selesai (Arsip)</div>
                    <div class="stat-box-value">{{ $stats['selesai'] }}</div>
                </div>
            </div>
        </div>

        {{-- Daftar Jabatan --}}
        <div class="admin-card">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <div>
                    <h2 class="admin-title mb-1" style="font-size: 1.1rem;">Daftar Jabatan</h2>
                    <p class="admin-subtitle small">Kelola formasi, jadwal publish, dan kuota pendaftaran.</p>
                </div>

                <form method="GET" action="{{ route('admin.jabatan.index') }}" class="d-flex align-items-center gap-2">
                    <input type="hidden" name="status" value="{{ $statusFilter }}">
                    <input
                        type="text"
                        name="q"
                        class="form-control form-control-sm rounded-pill px-3"
                        style="min-width: 220px; border-color: #E2E8F0;"
                        placeholder="Cari nama jabatan / instansi..."
                        value="{{ $search }}"
                    >
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold">
                        Cari
                    </button>
                </form>
            </div>

            {{-- Filter Status Pills --}}
            <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
                <span class="text-muted small fw-medium me-1">Tampilan:</span>

                <a href="{{ route('admin.jabatan.index', ['status' => 'active', 'q' => $search]) }}"
                    class="filter-pill {{ $statusFilter === 'active' ? 'active' : '' }}">
                    Draft &amp; Dibuka (Aktif) <span>{{ $stats['active'] }}</span>
                </a>

                <a href="{{ route('admin.jabatan.index', ['status' => 'draft', 'q' => $search]) }}"
                    class="filter-pill {{ $statusFilter === 'draft' ? 'active' : '' }}">
                    Draft <span>{{ $stats['draft'] }}</span>
                </a>

                <a href="{{ route('admin.jabatan.index', ['status' => 'dibuka', 'q' => $search]) }}"
                    class="filter-pill {{ $statusFilter === 'dibuka' ? 'active' : '' }}">
                    Dibuka <span>{{ $stats['dibuka'] }}</span>
                </a>

                <a href="{{ route('admin.jabatan.index', ['status' => 'ditutup', 'q' => $search]) }}"
                    class="filter-pill {{ $statusFilter === 'ditutup' ? 'active' : '' }}">
                    Ditutup (Seleksi) <span>{{ $stats['ditutup'] }}</span>
                </a>

                <a href="{{ route('admin.jabatan.index', ['status' => 'selesai', 'q' => $search]) }}"
                    class="filter-pill {{ $statusFilter === 'selesai' ? 'active' : '' }}">
                    Selesai (Arsip) <span>{{ $stats['selesai'] }}</span>
                </a>

                <a href="{{ route('admin.jabatan.index', ['status' => 'all', 'q' => $search]) }}"
                    class="filter-pill {{ $statusFilter === 'all' ? 'active' : '' }}">
                    Semua <span>{{ $stats['total'] }}</span>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table admin-table mb-0">
                    <thead>
                        <tr>
                            <th>Jabatan</th>
                            <th>Instansi</th>
                            <th>Kuota</th>
                            <th>Pelamar</th>
                            <th>Status</th>
                            <th>Periode</th>
                            <th>Aksi</th>
                            <th>Dokumen Wajib</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($jabatans as $item)
                            @php
                                $badgeClass = match ($item->status) {
                                    \App\Models\Jabatan::STATUS_DIBUKA => 'status-dibuka',
                                    \App\Models\Jabatan::STATUS_DITUTUP => 'status-ditutup',
                                    \App\Models\Jabatan::STATUS_SELESAI => 'status-selesai',
                                    default => 'status-draft',
                                };
                            @endphp
                            <tr>
                                <td class="fw-semibold text-dark" style="max-width: 280px;">
                                    {{ $item->nama }}
                                    @if ($item->syarat_minimal_golongan)
                                        <div class="text-muted small fw-normal mt-1">
                                            {{ $item->syarat_minimal_golongan }}
                                        </div>
                                    @endif
                                </td>
                                <td style="max-width: 210px;">
                                    {{ $item->instansi ?: '-' }}
                                </td>
                                <td>{{ $item->kuota }}</td>
                                <td>
                                    <span class="badge rounded-pill px-2 py-1"
                                        style="background-color: #EFF6FF; color: #164A8A;">
                                        {{ $item->lamarans_count }}
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge {{ $badgeClass }}">
                                        {{ $item->status_label }}
                                    </span>
                                </td>
                                <td style="white-space: nowrap;">
                                    @if ($item->tanggal_mulai || $item->tanggal_selesai)
                                        <div class="small">
                                            {{ $item->tanggal_mulai?->format('d M Y H:i') ?? '-' }}
                                        </div>
                                        <div class="small text-muted">
                                            s/d {{ $item->tanggal_selesai?->format('d M Y H:i') ?? '-' }}
                                        </div>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <a href="{{ route('admin.jabatan.edit', $item) }}" class="btn-action-edit">
                                            Edit
                                        </a>

                                        @if ($item->status === \App\Models\Jabatan::STATUS_DIBUKA)
                                            <form method="POST"
                                                action="{{ route('admin.jabatan.status', $item) }}"
                                                class="m-0">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="{{ \App\Models\Jabatan::STATUS_DITUTUP }}">
                                                <input type="hidden" name="status_filter" value="{{ $statusFilter }}">
                                                <input type="hidden" name="q" value="{{ $search }}">
                                                <button type="submit" class="btn-action-toggle">
                                                    Tutup
                                                </button>
                                            </form>
                                        @endif

                                        <form method="POST"
                                            action="{{ route('admin.jabatan.destroy', $item) }}"
                                            class="m-0"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus formasi jabatan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action-delete">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                <td style="min-width: 260px; max-width: 340px;">
                                    @php
                                        $persyaratanFilter = in_array($item->status, [
                                            \App\Models\Jabatan::STATUS_DITUTUP,
                                            \App\Models\Jabatan::STATUS_SELESAI,
                                        ], true) ? 'closed' : 'active';
                                    @endphp

                                    @if ($item->persyaratans->isNotEmpty())
                                        <div class="d-flex flex-column gap-2 mb-2">
                                            @foreach ($item->persyaratans as $dok)
                                                <div class="p-2 rounded-3 border bg-white" style="border-color: #E2E8F0 !important;">
                                                    <div class="d-flex flex-wrap align-items-center gap-1 mb-1">
                                                        <span class="fw-medium text-dark small" style="line-height: 1.35;">
                                                            {!! $dok->sanitized_nama !!}
                                                        </span>
                                                        @if ($dok->wajib)
                                                            <span class="badge rounded-pill px-2 py-1"
                                                                style="background-color: #DBEAFE; color: #164A8A; font-size: 0.7rem;">
                                                                Wajib
                                                            </span>
                                                        @else
                                                            <span class="badge rounded-pill px-2 py-1"
                                                                style="background-color: #F1F5F9; color: #475569; font-size: 0.7rem;">
                                                                Opsional
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div class="text-muted" style="font-size: 0.74rem;">
                                                        {{ $dok->hasTemplateFile() ? 'Template tersedia' : 'Belum ada template' }}
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="text-muted small mb-2">
                                            Belum ada dokumen persyaratan.
                                        </div>
                                    @endif

                                    <a href="{{ route('admin.persyaratan.index', ['filter' => $persyaratanFilter, 'jabatan' => $item->id]) }}"
                                        class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold"
                                        style="font-size: 0.76rem;">
                                        Kelola Persyaratan
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Belum ada formasi jabatan.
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

