@extends('layouts.app')

@section('title', 'Review Lamaran - Admin Pansel Kota Bogor')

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

        .stat-grid-5 {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
            margin-top: 20px;
        }

        @media (max-width: 1199.98px) {
            .stat-grid-5 {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 767.98px) {
            .stat-grid-5 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 575.98px) {
            .stat-grid-5 {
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
            font-size: 0.7rem;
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

        .stat-box-review {
            background: #FFFBEB;
            border-color: #FDE68A;
        }

        .stat-box-review .stat-box-label,
        .stat-box-review .stat-box-value {
            color: #B45309;
        }

        .stat-box-panitia {
            background: #EFF6FF;
            border-color: #BFDBFE;
        }

        .stat-box-panitia .stat-box-label,
        .stat-box-panitia .stat-box-value {
            color: #164A8A;
        }

        .stat-box-lolos {
            background: #F0FDF4;
            border-color: #BBF7D0;
        }

        .stat-box-lolos .stat-box-label,
        .stat-box-lolos .stat-box-value {
            color: #166534;
        }

        .stat-box-gugur {
            background: #FEF2F2;
            border-color: #FECACA;
        }

        .stat-box-gugur .stat-box-label,
        .stat-box-gugur .stat-box-value {
            color: #DC2626;
        }

        .filter-box {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 16px 18px;
            margin-top: 20px;
            margin-bottom: 20px;
        }

        .filter-label {
            color: #64748B;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 6px;
        }

        .filter-input {
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            font-size: 0.88rem;
            padding: 8px 12px;
            color: #0B1F3A;
        }

        .filter-input:focus {
            border-color: #164A8A;
            box-shadow: 0 0 0 0.2rem rgba(22, 74, 138, 0.14);
        }

        .admin-table thead th {
            background: #F8FAFC;
            color: #64748B;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid #E2E8F0;
            padding: 12px 12px;
            white-space: nowrap;
        }

        .admin-table tbody td {
            vertical-align: top;
            padding: 14px 12px;
            border-bottom: 1px solid #F1F5F9;
            font-size: 0.86rem;
            color: #1E293B;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-registrasi,
        .status-perbaikan_dikirim {
            background: #F1F5F9;
            color: #334155;
            border: 1px solid #CBD5E1;
        }

        .status-perbaikan_berkas {
            background: #FEF3C7;
            color: #92400E;
        }

        .status-administrasi_diterima_panitia,
        .status-uji_kompetensi {
            background: #DBEAFE;
            color: #164A8A;
        }

        .status-lolos_administrasi {
            background: #DCFCE7;
            color: #166534;
        }

        .status-gugur {
            background: #FEE2E2;
            color: #DC2626;
        }

        .btn-verifikasi {
            display: inline-block;
            border: 1px solid #CBD5E1;
            background: #FFFFFF;
            color: #0B1F3A;
            border-radius: 999px;
            padding: 6px 14px;
            font-size: 0.76rem;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            transition: all 0.2s ease;
        }

        .btn-verifikasi:hover {
            background: #EFF6FF;
            border-color: #164A8A;
            color: #164A8A;
        }

        .inline-action-box {
            min-width: 190px;
        }

        .admin-table tbody td {
            overflow-wrap: anywhere;
        }

        @media (max-width: 575.98px) {
            .admin-page-wrap {
                padding: 20px 0 36px;
            }

            .admin-card {
                padding: 18px 16px;
                border-radius: 14px;
            }

            .admin-title {
                font-size: 1.18rem;
            }

            .filter-box {
                padding: 14px;
            }

            .admin-table thead th,
            .admin-table tbody td {
                padding: 10px 8px;
            }
        }
    </style>

    <div class="container admin-page-wrap">

        @if (session('success'))
            <div class="alert alert-primary alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <div class="admin-card">
            <div>
                <h1 class="admin-title">Review Lamaran</h1>
                <p class="admin-subtitle">
                    Periksa kelengkapan lamaran, beri catatan, dan tentukan status.
                </p>
            </div>

            {{-- 5 Kotak Ringkasan --}}
            <div class="stat-grid-5">
                <div class="stat-box">
                    <div class="stat-box-label">Total Lamaran</div>
                    <div class="stat-box-value">{{ $stats['total'] }}</div>
                </div>
                <div class="stat-box stat-box-review">
                    <div class="stat-box-label">Perlu Review</div>
                    <div class="stat-box-value">{{ $stats['perlu_review'] }}</div>
                </div>
                <div class="stat-box stat-box-panitia">
                    <div class="stat-box-label">Administrasi Diterima Panitia</div>
                    <div class="stat-box-value">{{ $stats['diterima_panitia'] }}</div>
                </div>
                <div class="stat-box stat-box-lolos">
                    <div class="stat-box-label">Lolos Administrasi</div>
                    <div class="stat-box-value">{{ $stats['lolos_administrasi'] }}</div>
                </div>
                <div class="stat-box stat-box-gugur">
                    <div class="stat-box-label">Gugur</div>
                    <div class="stat-box-value">{{ $stats['gugur'] }}</div>
                </div>
            </div>

            {{-- Filter Form --}}
            <form method="GET" action="{{ route('admin.lamaran.index') }}" class="filter-box">
                <div class="row g-3 align-items-end">
                    <div class="col-12 col-md-6 col-xl-3">
                        <label for="filter_status" class="form-label filter-label">Status</label>
                        <select id="filter_status" name="status" class="form-select filter-input">
                            <option value="semua" {{ $selectedStatus === 'semua' ? 'selected' : '' }}>Semua</option>
                            @foreach ($statusOptions as $value => $label)
                                <option value="{{ $value }}" {{ $selectedStatus === $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-6 col-xl-4">
                        <label for="filter_jabatan" class="form-label filter-label">Jabatan</label>
                        <select id="filter_jabatan" name="jabatan_id" class="form-select filter-input">
                            <option value="semua" {{ $selectedJabatanId === 'semua' ? 'selected' : '' }}>Semua</option>
                            @foreach ($jabatans as $jabatan)
                                <option value="{{ $jabatan->id }}" {{ (string) $selectedJabatanId === (string) $jabatan->id ? 'selected' : '' }}>
                                    {{ $jabatan->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-6 col-xl-3">
                        <label for="filter_q" class="form-label filter-label">Kata Kunci</label>
                        <input
                            type="text"
                            id="filter_q"
                            name="q"
                            value="{{ $search }}"
                            class="form-control filter-input"
                            placeholder="Nama/NIK/Email/No Registrasi"
                        >
                    </div>

                    <div class="col-12 col-md-6 col-xl-2 d-flex align-items-center gap-2 flex-wrap">
                        <button type="submit" class="btn btn-primary rounded-pill px-3 py-2 fw-semibold" style="font-size: 0.8rem;">
                            FILTER
                        </button>
                        <a href="{{ route('admin.lamaran.index') }}" class="btn btn-outline-secondary rounded-pill px-3 py-2 fw-semibold" style="font-size: 0.8rem;">
                            RESET
                        </a>
                    </div>
                </div>

                <div class="mt-3 d-flex justify-content-end">
                    <div class="form-check">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            id="include_archived"
                            name="include_archived"
                            value="1"
                            {{ $includeArchived ? 'checked' : '' }}
                            onchange="this.form.submit()"
                        >
                        <label class="form-check-label small text-muted" for="include_archived">
                            Sertakan Jabatan Selesai (Arsip)
                        </label>
                    </div>
                </div>
            </form>

            {{-- Tabel Review Lamaran --}}
            <div class="table-responsive">
                <table class="table admin-table mb-0">
                    <thead>
                        <tr>
                            <th>Pelamar</th>
                            <th>Jabatan</th>
                            <th>Nomor</th>
                            <th>Status</th>
                            <th>Catatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($lamarans as $item)
                            @php
                                $statusKey = strtolower((string) $item->status);
                                if ($statusKey === 'dikirim') {
                                    $statusKey = \App\Models\Lamaran::STATUS_REGISTRASI;
                                }
                            @endphp
                            <tr>
                                <td style="min-width: 170px;">
                                    <div class="fw-semibold text-dark">{{ $item->user?->name ?? '-' }}</div>
                                    <div class="text-muted small">NIK: {{ $item->user?->nik ?? '-' }}</div>
                                    <div class="text-muted small">{{ $item->user?->email ?? '-' }}</div>
                                </td>
                                <td style="min-width: 220px;">
                                    <div class="fw-semibold text-uppercase text-dark" style="font-size: 0.82rem;">
                                        {{ $item->jabatan?->nama ?? '-' }}
                                    </div>
                                    @if ($item->jabatan?->instansi)
                                        <div class="text-muted small">{{ $item->jabatan->instansi }}</div>
                                    @endif
                                </td>
                                <td class="fw-semibold text-dark" style="min-width: 115px;">
                                    {{ $item->no_registrasi ?? '-' }}
                                    <div class="text-muted fw-normal mt-1" style="font-size: 0.74rem;">
                                        {{ $item->updated_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}
                                    </div>
                                </td>
                                <td>
                                    <span class="status-badge status-{{ $statusKey }}">
                                        {{ $item->status_label }}
                                    </span>
                                </td>
                                <td style="min-width: 150px;">
                                    <div class="text-dark" style="white-space: pre-line;">{{ $item->catatan ?: '-' }}</div>
                                </td>
                                <td class="inline-action-box">
                                    <div class="mb-2">
                                        <a href="{{ route('admin.lamaran.dokumen', $item) }}" class="btn-verifikasi w-100">
                                            Verifikasi Dokumen
                                        </a>
                                    </div>

                                    <form method="POST" action="{{ route('admin.lamaran.status', $item) }}" class="m-0">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="filter_status" value="{{ $selectedStatus }}">
                                        <input type="hidden" name="filter_jabatan_id" value="{{ $selectedJabatanId }}">
                                        <input type="hidden" name="filter_q" value="{{ $search }}">
                                        <input type="hidden" name="filter_include_archived" value="{{ $includeArchived ? '1' : '0' }}">
                                        <input type="hidden" name="filter_page" value="{{ $lamarans->currentPage() }}">

                                        <div class="mb-2">
                                            <label class="filter-label mb-1 d-block" for="status-{{ $item->id }}">Status</label>
                                            <select id="status-{{ $item->id }}" name="status" class="form-select form-select-sm filter-input">
                                                @foreach ($statusOptions as $value => $label)
                                                    <option value="{{ $value }}" {{ $statusKey === $value ? 'selected' : '' }}>
                                                        {{ $label }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="mb-2">
                                            <label class="filter-label mb-1 d-block" for="catatan-{{ $item->id }}">Catatan</label>
                                            <textarea
                                                id="catatan-{{ $item->id }}"
                                                name="catatan"
                                                rows="2"
                                                class="form-control form-control-sm filter-input"
                                                placeholder="Catatan (opsional)"
                                            >{{ $item->catatan }}</textarea>
                                        </div>

                                        <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-semibold" style="font-size: 0.76rem;">
                                            SIMPAN
                                        </button>

                                        <div class="text-muted mt-1" style="font-size: 0.72rem;">
                                            Catatan wajib diisi jika status Perbaikan Berkas.
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada lamaran yang masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($lamarans->hasPages())
                <div class="mt-4 d-flex justify-content-end">
                    {{ $lamarans->links() }}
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

