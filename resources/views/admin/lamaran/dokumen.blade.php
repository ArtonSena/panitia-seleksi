@extends('layouts.app')

@section('title', 'Verifikasi Dokumen Pelamar - Admin Pansel Kota Bogor')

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
            margin-bottom: 20px;
        }

        .admin-title {
            color: #0B1F3A;
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .admin-subtitle {
            color: #64748B;
            font-size: 0.88rem;
            margin-bottom: 0;
        }

        .meta-label {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748B;
            margin-bottom: 4px;
        }

        .stat-grid-4 {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-top: 14px;
        }

        @media (max-width: 767.98px) {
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
            padding: 12px 16px;
            border: 1px solid #E2E8F0;
            background: #F8FAFC;
        }

        .stat-box-label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748B;
            margin-bottom: 4px;
        }

        .stat-box-value {
            font-size: 1.35rem;
            font-weight: 700;
            line-height: 1.2;
            color: #0B1F3A;
        }

        .stat-box-pending {
            background: #FFFBEB;
            border-color: #FDE68A;
        }

        .stat-box-pending .stat-box-label,
        .stat-box-pending .stat-box-value {
            color: #B45309;
        }

        .stat-box-approved {
            background: #F0FDF4;
            border-color: #BBF7D0;
        }

        .stat-box-approved .stat-box-label,
        .stat-box-approved .stat-box-value {
            color: #166534;
        }

        .stat-box-rejected {
            background: #FEF2F2;
            border-color: #FECACA;
        }

        .stat-box-rejected .stat-box-label,
        .stat-box-rejected .stat-box-value {
            color: #DC2626;
        }

        .history-card {
            background: #FFFBEB;
            border: 1px solid #FDE68A;
            border-radius: 14px;
            padding: 16px 20px;
            margin-bottom: 20px;
        }

        .history-inner-box {
            background: #FFFFFF;
            border: 1px solid #FDE68A;
            border-radius: 10px;
            padding: 12px 16px;
            margin-top: 10px;
        }

        .filter-input {
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            font-size: 0.86rem;
            padding: 8px 12px;
            color: #0B1F3A;
        }

        .filter-input:focus {
            border-color: #164A8A;
            box-shadow: 0 0 0 0.2rem rgba(22, 74, 138, 0.14);
        }

        .doc-table thead th {
            background: #F8FAFC;
            color: #64748B;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid #E2E8F0;
            padding: 11px 12px;
            white-space: nowrap;
        }

        .doc-table tbody td {
            vertical-align: top;
            padding: 14px 12px;
            border-bottom: 1px solid #F1F5F9;
            font-size: 0.86rem;
            color: #1E293B;
        }

        .doc-table tbody tr:last-child td {
            border-bottom: none;
        }

        .doc-status-badge {
            display: inline-block;
            padding: 4px 11px;
            border-radius: 999px;
            font-size: 0.74rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .doc-status-pending {
            background: #F1F5F9;
            color: #475569;
            border: 1px solid #CBD5E1;
        }

        .doc-status-approved {
            background: #DCFCE7;
            color: #166534;
        }

        .doc-status-rejected {
            background: #FEE2E2;
            color: #DC2626;
        }

        .admin-card,
        .history-card,
        .doc-table tbody td {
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

            .history-card {
                padding: 14px;
            }

            .admin-title {
                font-size: 1.15rem;
            }

            .doc-table thead th,
            .doc-table tbody td {
                padding: 10px 8px;
            }
        }
    </style>

    @php
        $tanggalLahirFormatted = $lamaran->user?->tanggal_lahir
            ? \Carbon\Carbon::parse($lamaran->user->tanggal_lahir)->translatedFormat('d M Y')
            : '-';
    @endphp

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

        {{-- Header & Info Ringkas Pelamar --}}
        <div class="admin-card">
            <div class="d-flex justify-content-between align-items-start gap-3 pb-3 border-bottom" style="border-color: #F1F5F9 !important;">
                <div>
                    <h1 class="admin-title">Verifikasi Dokumen Pelamar</h1>
                    <p class="admin-subtitle">Periksa berkas pelamar, lalu beri keputusan dan catatan.</p>
                </div>
                <a href="{{ route('admin.lamaran.index') }}"
                    class="text-secondary text-decoration-none fw-semibold small flex-shrink-0">
                    Kembali
                </a>
            </div>

            <div class="row g-3 pt-3">
                <div class="col-md-4">
                    <div class="meta-label">Pelamar</div>
                    <div class="fw-semibold text-dark">{{ $lamaran->user?->name ?? '-' }}</div>
                    <div class="text-muted small">NIK: {{ $lamaran->user?->nik ?? '-' }}</div>
                </div>

                <div class="col-md-5">
                    <div class="meta-label">Jabatan</div>
                    <div class="fw-semibold text-uppercase text-dark" style="font-size: 0.88rem;">
                        {{ $lamaran->jabatan?->nama ?? '-' }}
                    </div>
                    @if ($lamaran->jabatan?->instansi)
                        <div class="text-muted small">{{ $lamaran->jabatan->instansi }}</div>
                    @endif
                </div>

                <div class="col-md-3">
                    <div class="meta-label">Nomor Registrasi</div>
                    <div class="fw-bold text-dark">{{ $lamaran->no_registrasi ?? '-' }}</div>
                    <button type="button"
                        class="btn btn-link p-0 text-primary fw-semibold text-decoration-none small"
                        data-bs-toggle="modal"
                        data-bs-target="#detailLamaranModal">
                        Lihat Detail Lamaran
                    </button>
                </div>
            </div>
        </div>

        {{-- Ringkasan Status Dokumen Lamaran --}}
        <div class="admin-card">
            <div class="meta-label mb-1">Status Dokumen Lamaran</div>
            <div class="text-muted small">Ringkasan verifikasi berkas yang dikirim.</div>

            <div class="stat-grid-4">
                <div class="stat-box">
                    <div class="stat-box-label">Total</div>
                    <div class="stat-box-value">{{ $docStats['total'] }}</div>
                </div>
                <div class="stat-box stat-box-pending">
                    <div class="stat-box-label">Pending</div>
                    <div class="stat-box-value">{{ $docStats['pending'] }}</div>
                </div>
                <div class="stat-box stat-box-approved">
                    <div class="stat-box-label">Approved</div>
                    <div class="stat-box-value">{{ $docStats['approved'] }}</div>
                </div>
                <div class="stat-box stat-box-rejected">
                    <div class="stat-box-label">Rejected</div>
                    <div class="stat-box-value">{{ $docStats['rejected'] }}</div>
                </div>
            </div>
        </div>

        {{-- Riwayat Perubahan & Revisi Pelamar --}}
        <div class="history-card">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="fw-bold small" style="color: #92400E;">
                    <i class="bi bi-clock-history me-1" aria-hidden="true"></i>
                    Riwayat Perubahan &amp; Revisi Pelamar (1)
                </div>
                <div class="text-muted" style="font-size: 0.76rem;">
                    Log aktivitas profil &amp; berkas
                </div>
            </div>

            <div class="history-inner-box">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                    <div class="fw-semibold small text-dark">
                        {{ $lamaran->status === \App\Models\Lamaran::STATUS_PERBAIKAN_DIKIRIM ? 'Perbaikan Berkas Dikirim' : 'Lamaran Baru Berhasil Dikirim' }}
                        <span class="text-muted fw-normal">
                            &bull; {{ $lamaran->updated_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
                        </span>
                    </div>
                    <span class="badge rounded-pill" style="background: #EFF6FF; color: #164A8A; font-size: 0.7rem;">
                        {{ $lamaran->status_label }}
                    </span>
                </div>
                <div class="text-muted small">
                    Pelamar <strong>{{ $lamaran->user?->name ?? '-' }}</strong> mengirimkan berkas lamaran untuk formasi
                    <strong class="text-uppercase">{{ $lamaran->jabatan?->nama ?? '-' }}</strong>
                    (No. Registrasi: {{ $lamaran->no_registrasi ?? '-' }})
                    dengan {{ $persyaratanDokumens->count() }} dokumen persyaratan{{ $tambahanDokumens->isNotEmpty() ? ' dan ' . $tambahanDokumens->count() . ' dokumen tambahan' : '' }} terlampir.
                </div>
            </div>
        </div>

        {{-- Pencarian Dokumen --}}
        <div class="admin-card">
            <div class="row g-3 align-items-center">
                <div class="col-md-5">
                    <div class="meta-label mb-1">Pencarian Dokumen</div>
                    <div class="text-muted small">Cari berdasarkan jenis, persyaratan, status, atau catatan.</div>
                </div>
                <div class="col-md-7">
                    <input
                        type="search"
                        id="searchVerifikasiDokumen"
                        class="form-control filter-input"
                        placeholder="Cari dokumen..."
                        aria-label="Cari dokumen"
                    >
                </div>
            </div>
        </div>

        {{-- Tabel Dokumen Persyaratan --}}
        <div class="admin-card">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="h6 fw-bold mb-0" style="color: #0B1F3A;">Dokumen Persyaratan</h2>
                <span class="text-muted small">Dokumen yang terkait dengan persyaratan jabatan</span>
            </div>

            <div class="table-responsive">
                <table class="table doc-table mb-0">
                    <thead>
                        <tr>
                            <th>Persyaratan</th>
                            <th>Dokumen</th>
                            <th>Status</th>
                            <th>Catatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($persyaratanDokumens as $doc)
                            @php
                                $docStatus = $doc->status ?: \App\Models\LamaranDokumen::STATUS_PENDING;
                                $docClass = match ($docStatus) {
                                    \App\Models\LamaranDokumen::STATUS_APPROVED => 'approved',
                                    \App\Models\LamaranDokumen::STATUS_REJECTED => 'rejected',
                                    default => 'pending',
                                };
                            @endphp
                            <tr class="verifikasi-doc-row"
                                data-search="{{ strtolower($doc->nama_dokumen . ' ' . $docStatus . ' ' . ($doc->catatan ?? '')) }}">
                                <td style="min-width: 260px;">
                                    <div class="fw-medium text-dark">{{ $doc->nama_dokumen }}</div>
                                    @if ($doc->persyaratan)
                                        <span class="badge rounded-pill mt-1"
                                            style="background: {{ $doc->persyaratan->wajib ? '#DBEAFE' : '#F1F5F9' }}; color: {{ $doc->persyaratan->wajib ? '#164A8A' : '#475569' }}; font-size: 0.68rem;">
                                            {{ $doc->persyaratan->wajib ? 'Wajib' : 'Opsional' }}
                                        </span>
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    <a href="{{ route('admin.lamaran.dokumen.file', ['lamaranDokumen' => $doc, 'preview' => 1]) }}"
                                        target="_blank" rel="noopener"
                                        class="text-primary fw-semibold text-decoration-none">
                                        Lihat
                                    </a>
                                </td>
                                <td>
                                    <span class="doc-status-badge doc-status-{{ $docClass }}">
                                        {{ $docStatus }}
                                    </span>
                                </td>
                                <td class="text-muted" style="min-width: 140px;">
                                    {{ $doc->catatan ?: '-' }}
                                </td>
                                <td style="min-width: 220px;">
                                    <form method="POST" action="{{ route('admin.lamaran.dokumen.update', $doc) }}" class="m-0">
                                        @csrf
                                        @method('PATCH')

                                        <div class="mb-2">
                                            <label class="meta-label mb-1 d-block" for="doc-status-{{ $doc->id }}">Status</label>
                                            <select id="doc-status-{{ $doc->id }}" name="status" class="form-select form-select-sm filter-input">
                                                <option value="Pending" {{ $docStatus === 'Pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="Approved" {{ $docStatus === 'Approved' ? 'selected' : '' }}>Approved</option>
                                                <option value="Rejected" {{ $docStatus === 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                            </select>
                                        </div>

                                        <div class="mb-2">
                                            <label class="meta-label mb-1 d-block" for="doc-catatan-{{ $doc->id }}">Catatan</label>
                                            <textarea
                                                id="doc-catatan-{{ $doc->id }}"
                                                name="catatan"
                                                rows="2"
                                                class="form-control form-control-sm filter-input"
                                                placeholder="Catatan jika ditolak"
                                            >{{ $doc->catatan }}</textarea>
                                        </div>

                                        <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-semibold" style="font-size: 0.76rem;">
                                            SIMPAN
                                        </button>

                                        <div class="text-muted mt-1" style="font-size: 0.72rem;">
                                            Catatan wajib diisi jika ditolak.
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada dokumen persyaratan yang dilampirkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Tabel Dokumen Tambahan --}}
        <div class="admin-card">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="h6 fw-bold mb-0" style="color: #0B1F3A;">Dokumen Tambahan</h2>
                <span class="text-muted small">Dokumen di luar persyaratan jabatan</span>
            </div>

            <div class="table-responsive">
                <table class="table doc-table mb-0">
                    <thead>
                        <tr>
                            <th>Jenis</th>
                            <th>File</th>
                            <th>Status</th>
                            <th>Catatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tambahanDokumens as $doc)
                            @php
                                $docStatus = $doc->status ?: \App\Models\LamaranDokumen::STATUS_PENDING;
                                $docClass = match ($docStatus) {
                                    \App\Models\LamaranDokumen::STATUS_APPROVED => 'approved',
                                    \App\Models\LamaranDokumen::STATUS_REJECTED => 'rejected',
                                    default => 'pending',
                                };
                            @endphp
                            <tr class="verifikasi-doc-row"
                                data-search="{{ strtolower($doc->nama_dokumen . ' ' . $docStatus . ' ' . ($doc->catatan ?? '')) }}">
                                <td class="fw-medium text-dark" style="min-width: 220px;">
                                    {{ $doc->nama_dokumen }}
                                </td>
                                <td class="text-nowrap">
                                    <a href="{{ route('admin.lamaran.dokumen.file', ['lamaranDokumen' => $doc, 'preview' => 1]) }}"
                                        target="_blank" rel="noopener"
                                        class="text-primary fw-semibold text-decoration-none">
                                        Lihat
                                    </a>
                                </td>
                                <td>
                                    <span class="doc-status-badge doc-status-{{ $docClass }}">
                                        {{ $docStatus }}
                                    </span>
                                </td>
                                <td class="text-muted" style="min-width: 140px;">
                                    {{ $doc->catatan ?: '-' }}
                                </td>
                                <td style="min-width: 220px;">
                                    <form method="POST" action="{{ route('admin.lamaran.dokumen.update', $doc) }}" class="m-0">
                                        @csrf
                                        @method('PATCH')

                                        <div class="mb-2">
                                            <label class="meta-label mb-1 d-block" for="doc-status-extra-{{ $doc->id }}">Status</label>
                                            <select id="doc-status-extra-{{ $doc->id }}" name="status" class="form-select form-select-sm filter-input">
                                                <option value="Pending" {{ $docStatus === 'Pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="Approved" {{ $docStatus === 'Approved' ? 'selected' : '' }}>Approved</option>
                                                <option value="Rejected" {{ $docStatus === 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                            </select>
                                        </div>

                                        <div class="mb-2">
                                            <label class="meta-label mb-1 d-block" for="doc-catatan-extra-{{ $doc->id }}">Catatan</label>
                                            <textarea
                                                id="doc-catatan-extra-{{ $doc->id }}"
                                                name="catatan"
                                                rows="2"
                                                class="form-control form-control-sm filter-input"
                                                placeholder="Catatan jika ditolak"
                                            >{{ $doc->catatan }}</textarea>
                                        </div>

                                        <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-semibold" style="font-size: 0.76rem;">
                                            SIMPAN
                                        </button>

                                        <div class="text-muted mt-1" style="font-size: 0.72rem;">
                                            Catatan wajib diisi jika ditolak.
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada dokumen tambahan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- Modal Detail Lamaran --}}
    <div class="modal fade" id="detailLamaranModal" tabindex="-1" aria-labelledby="detailLamaranModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-bottom px-4 py-3" style="border-color: #E2E8F0 !important;">
                    <div>
                        <h5 class="modal-title fw-bold" id="detailLamaranModalLabel" style="color: #0B1F3A;">
                            Detail Lamaran Pelamar
                        </h5>
                        <div class="text-muted small">
                            Nomor Registrasi: <strong>{{ $lamaran->no_registrasi ?? '-' }}</strong>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body px-4 py-3">
                    <div class="p-3 rounded-3 border bg-light mb-3" style="border-color: #E2E8F0 !important;">
                        <div class="meta-label mb-2">Profil Pelamar</div>
                        <div class="row g-2 small">
                            <div class="col-md-6">
                                <div>Nama: <strong>{{ $lamaran->user?->name ?? '-' }}</strong></div>
                                <div>NIK: <strong>{{ $lamaran->user?->nik ?? '-' }}</strong></div>
                                <div>Email: <strong>{{ $lamaran->user?->email ?? '-' }}</strong></div>
                            </div>
                            <div class="col-md-6">
                                <div>No HP: <strong>{{ $lamaran->user?->no_hp ?? '-' }}</strong></div>
                                <div>Tempat/Tgl Lahir: <strong>{{ $lamaran->user?->tempat_lahir ?? '-' }}, {{ $tanggalLahirFormatted }}</strong></div>
                                <div>Alamat: <strong>{{ $lamaran->user?->alamat_ktp ?? '-' }}</strong></div>
                            </div>
                        </div>
                    </div>

                    <div class="p-3 rounded-3 border bg-light" style="border-color: #E2E8F0 !important;">
                        <div class="meta-label mb-2">Informasi Lamaran</div>
                        <div class="small">
                            <div class="mb-1">Jabatan: <strong class="text-uppercase">{{ $lamaran->jabatan?->nama ?? '-' }}</strong></div>
                            <div class="mb-1">Instansi: <strong>{{ $lamaran->jabatan?->instansi ?? '-' }}</strong></div>
                            <div class="mb-1">Status Saat Ini: <strong>{{ $lamaran->status_label }}</strong></div>
                            <div>Catatan Admin: <strong>{{ $lamaran->catatan ?: '-' }}</strong></div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top px-4 py-3" style="border-color: #E2E8F0 !important;">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('searchVerifikasiDokumen');
            if (!searchInput) return;

            searchInput.addEventListener('input', function () {
                const keyword = (this.value || '').trim().toLowerCase();
                document.querySelectorAll('.verifikasi-doc-row').forEach(function (row) {
                    const haystack = row.getAttribute('data-search') || '';
                    row.style.display = keyword === '' || haystack.includes(keyword) ? '' : 'none';
                });
            });
        });
    </script>
@endsection

@section('footer')
    <footer class="py-3 text-center border-top bg-white" style="border-color: var(--page-border) !important;">
        <div class="container">
            <small class="text-muted">&copy; 2026 Pemerintah Kota Bogor - Pansel Seleksi Terbuka</small>
        </div>
    </footer>
@endsection

