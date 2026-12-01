@extends('layouts.app')

@section('title', 'Pertanyaan Masuk - Admin Pansel Kota Bogor')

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

        .stat-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-top: 20px;
        }

        @media (max-width: 767.98px) {
            .stat-grid-3 {
                grid-template-columns: 1fr;
            }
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

        .stat-box {
            border-radius: 12px;
            padding: 14px 18px;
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

        .stat-box-baru {
            background: #EFF6FF;
            border-color: #BFDBFE;
        }

        .stat-box-baru .stat-box-label,
        .stat-box-baru .stat-box-value {
            color: #164A8A;
        }

        .stat-box-selesai {
            background: #F0FDF4;
            border-color: #BBF7D0;
        }

        .stat-box-selesai .stat-box-label,
        .stat-box-selesai .stat-box-value {
            color: #166534;
        }

        .filter-box {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 16px 18px;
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
            font-size: 0.9rem;
            padding: 9px 14px;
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

        .status-baru {
            background: #DBEAFE;
            color: #1E40AF;
        }

        .status-selesai {
            background: #DCFCE7;
            color: #166534;
        }

        .btn-action-detail {
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            color: #164A8A;
            border-radius: 999px;
            padding: 4px 12px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .btn-action-detail:hover {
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

        .question-preview-box {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            padding: 12px 14px;
            color: #1E293B;
            font-size: 0.9rem;
            white-space: pre-line;
            max-height: 220px;
            overflow-y: auto;
        }
    </style>

    <div class="container admin-page-wrap">

        @if (session('success'))
            <div class="alert alert-primary alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if (session('warning'))
            <div class="alert alert-warning alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
                {{ session('warning') }}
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

        {{-- Header & Ringkasan --}}
        <div class="admin-card mb-4">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
                <div>
                    <h1 class="admin-title">Pertanyaan Masuk</h1>
                    <p class="admin-subtitle">
                        Daftar pertanyaan pengunjung yang dikirim melalui formulir halaman FAQ publik.
                    </p>
                </div>
                <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill fw-semibold align-self-start align-self-md-center">
                    <i class="bi bi-clock me-1" aria-hidden="true"></i>
                    Zona Waktu: Asia/Jakarta
                </span>
            </div>

            <div class="stat-grid-3">
                <div class="stat-box">
                    <div class="stat-box-label">Total Pertanyaan</div>
                    <div class="stat-box-value">{{ $stats['total'] }}</div>
                </div>
                <div class="stat-box stat-box-baru">
                    <div class="stat-box-label">Belum Ditangani (Baru)</div>
                    <div class="stat-box-value">{{ $stats['baru'] }}</div>
                </div>
                <div class="stat-box stat-box-selesai">
                    <div class="stat-box-label">Sudah Ditangani (Selesai)</div>
                    <div class="stat-box-value">{{ $stats['selesai'] }}</div>
                </div>
            </div>
        </div>

        {{-- Filter & Tabel Pertanyaan --}}
        <div class="admin-card">
            <h2 class="h6 fw-bold mb-3" style="color: #0B1F3A;">Daftar Pertanyaan Pengunjung</h2>

            <form method="GET" action="{{ route('admin.pertanyaan.index') }}" class="filter-box">
                <div class="row g-3 align-items-end">
                    <div class="col-12 col-md-6 col-lg-5">
                        <label for="filter_q" class="form-label filter-label">Cari Pertanyaan</label>
                        <input
                            type="text"
                            id="filter_q"
                            name="q"
                            value="{{ $search }}"
                            class="form-control filter-input"
                            placeholder="Cari nama, email, atau isi pertanyaan..."
                        >
                    </div>

                    <div class="col-12 col-md-6 col-lg-4">
                        <label for="filter_status" class="form-label filter-label">Status</label>
                        <select id="filter_status" name="status" class="form-select filter-input">
                            <option value="semua" {{ $selectedStatus === 'semua' ? 'selected' : '' }}>Semua Status</option>
                            <option value="baru" {{ $selectedStatus === 'baru' ? 'selected' : '' }}>Baru (Belum Ditangani)</option>
                            <option value="selesai" {{ $selectedStatus === 'selesai' ? 'selected' : '' }}>Selesai (Sudah Ditangani)</option>
                        </select>
                    </div>

                    <div class="col-12 col-lg-3 d-flex align-items-center gap-2 flex-wrap">
                        <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold" style="font-size: 0.82rem;">
                            CARI
                        </button>
                        <a href="{{ route('admin.pertanyaan.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold" style="font-size: 0.82rem;">
                            RESET
                        </a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table admin-table mb-0">
                    <thead>
                        <tr>
                            <th>Pengirim</th>
                            <th style="min-width: 280px;">Pertanyaan</th>
                            <th>Waktu Kirim</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pertanyaans as $item)
                            <tr>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $item->nama }}</div>
                                    <a href="mailto:{{ $item->email }}" class="text-primary small text-decoration-none">
                                        {{ $item->email }}
                                    </a>
                                </td>
                                <td>
                                    <div class="text-dark" style="white-space: pre-line;">{{ \Illuminate\Support\Str::limit($item->pertanyaan, 180) }}</div>
                                    @if ($item->catatan_admin)
                                        <div class="mt-2 small text-muted bg-light border rounded-2 px-2 py-1">
                                            <strong>Catatan Admin:</strong> {{ \Illuminate\Support\Str::limit($item->catatan_admin, 120) }}
                                        </div>
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    <div>{{ $item->created_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</div>
                                    <div class="text-muted small">{{ $item->created_at?->timezone('Asia/Jakarta')->format('H:i') }} WIB</div>
                                </td>
                                <td>
                                    @if ($item->status === \App\Models\Pertanyaan::STATUS_SELESAI)
                                        <span class="status-badge status-selesai">Selesai</span>
                                        @if ($item->handler)
                                            <div class="text-muted mt-1" style="font-size: 0.74rem;">
                                                oleh {{ $item->handler->name }}
                                            </div>
                                        @endif
                                    @else
                                        <span class="status-badge status-baru">Baru</span>
                                    @endif

                                    @if ($item->balasan_terkirim_at)
                                        <div class="text-success mt-1" style="font-size: 0.74rem;">
                                            <i class="bi bi-envelope-check me-1" aria-hidden="true"></i>
                                            Email terkirim
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-2">
                                        <button
                                            type="button"
                                            class="btn-action-detail"
                                            data-bs-toggle="modal"
                                            data-bs-target="#detailPertanyaanModal"
                                            data-action="{{ route('admin.pertanyaan.update', $item) }}"
                                            data-nama="{{ $item->nama }}"
                                            data-email="{{ $item->email }}"
                                            data-waktu="{{ $item->created_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB"
                                            data-pertanyaan="{{ $item->pertanyaan }}"
                                            data-status="{{ $item->status }}"
                                            data-catatan="{{ $item->catatan_admin ?? '' }}"
                                        >
                                            Detail
                                        </button>

                                        <form
                                            method="POST"
                                            action="{{ route('admin.pertanyaan.destroy', $item) }}"
                                            class="m-0"
                                            onsubmit="return confirm('Hapus pertanyaan dari {{ addslashes($item->nama) }}?');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="status" value="{{ $selectedStatus }}">
                                            <input type="hidden" name="q" value="{{ $search }}">
                                            <input type="hidden" name="page" value="{{ $pertanyaans->currentPage() }}">
                                            <button type="submit" class="btn-action-delete">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada pertanyaan yang masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($pertanyaans->hasPages())
                <div class="mt-4 d-flex justify-content-end">
                    {{ $pertanyaans->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- Modal Detail & Tindak Lanjut Pertanyaan --}}
    <div class="modal fade" id="detailPertanyaanModal" tabindex="-1" aria-labelledby="detailPertanyaanModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-bottom px-4 py-3" style="border-color: #E2E8F0 !important;">
                    <div>
                        <h5 class="modal-title fw-bold" id="detailPertanyaanModalLabel" style="color: #0B1F3A;">
                            Detail &amp; Tindak Lanjut Pertanyaan
                        </h5>
                        <div class="text-muted small" id="modalPengirimInfo"></div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <form id="detailPertanyaanForm" method="POST" action="">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status_filter" value="{{ $selectedStatus }}">
                    <input type="hidden" name="q" value="{{ $search }}">
                    <input type="hidden" name="page" value="{{ $pertanyaans->currentPage() }}">

                    <div class="modal-body px-4 py-3">
                        <div class="mb-3">
                            <div class="filter-label">Isi Pertanyaan</div>
                            <div id="modalIsiPertanyaan" class="question-preview-box"></div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="modalStatusPertanyaan" class="form-label filter-label">Status Penanganan</label>
                                <select id="modalStatusPertanyaan" name="status" class="form-select filter-input" required>
                                    <option value="baru">Baru (Belum Ditangani)</option>
                                    <option value="selesai">Selesai (Sudah Ditangani)</option>
                                </select>
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <a id="modalBalasEmailBtn" href="#" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold w-100" style="font-size: 0.85rem;">
                                    <i class="bi bi-envelope me-1" aria-hidden="true"></i>
                                    Balas via Email
                                </a>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label for="modalCatatanAdmin" class="form-label filter-label">Jawaban / Catatan Admin</label>
                            <textarea
                                id="modalCatatanAdmin"
                                name="catatan_admin"
                                rows="4"
                                class="form-control filter-input"
                                placeholder="Tuliskan jawaban atau catatan tindak lanjut..."
                            ></textarea>
                            <div class="form-text text-muted small">
                                Jika memilih <strong>Simpan &amp; Kirim ke Email</strong>, isi kolom ini akan dikirimkan langsung ke email penanya.
                            </div>
                        </div>

                        @if (config('mail.default') === 'log')
                            <div class="alert alert-warning py-2 px-3 small mb-0 mt-2 rounded-3">
                                <i class="bi bi-exclamation-triangle me-1" aria-hidden="true"></i>
                                Pengiriman email saat ini masih memakai mode <code>MAIL_MAILER=log</code> di <code>.env</code>. Atur SMTP di <code>.env</code> agar email terkirim ke inbox penanya.
                            </div>
                        @endif
                    </div>

                    <div class="modal-footer border-top px-4 py-3 d-flex justify-content-between flex-wrap gap-2" style="border-color: #E2E8F0 !important;">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
                            Tutup
                        </button>
                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" name="kirim_email" value="0" class="btn btn-outline-primary rounded-pill px-4 fw-semibold">
                                Simpan Saja
                            </button>
                            <button type="submit" name="kirim_email" value="1" class="btn btn-primary rounded-pill px-4 fw-semibold">
                                <i class="bi bi-send me-1" aria-hidden="true"></i>
                                Simpan &amp; Kirim ke Email
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalEl = document.getElementById('detailPertanyaanModal');
            if (!modalEl) return;

            modalEl.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                if (!button) return;

                const action = button.getAttribute('data-action') || '';
                const nama = button.getAttribute('data-nama') || '';
                const email = button.getAttribute('data-email') || '';
                const waktu = button.getAttribute('data-waktu') || '';
                const pertanyaan = button.getAttribute('data-pertanyaan') || '';
                const status = button.getAttribute('data-status') || 'baru';
                const catatan = button.getAttribute('data-catatan') || '';

                document.getElementById('detailPertanyaanForm').setAttribute('action', action);
                document.getElementById('modalPengirimInfo').textContent = nama + ' (' + email + ') • ' + waktu;
                document.getElementById('modalIsiPertanyaan').textContent = pertanyaan;
                document.getElementById('modalStatusPertanyaan').value = status;
                document.getElementById('modalCatatanAdmin').value = catatan;

                const subject = encodeURIComponent('Tanggapan Pertanyaan - Pansel BUMD Kota Bogor');
                document.getElementById('modalBalasEmailBtn').setAttribute('href', 'mailto:' + email + '?subject=' + subject);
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

