@extends('layouts.app')

@section('title', 'Unggah Dokumen - Pansel Kota Bogor')

@section('navbar')
    @include('components.user-navbar')
@endsection

@section('content')
    <style>
        .dok-wrap {
            padding: 32px 0 48px;
        }

        .dok-card {
            max-width: 980px;
            margin: 0 auto;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            padding: 28px 32px;
        }

        .dok-title {
            color: #0B1F3A;
            font-size: 1.35rem;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .dok-subtitle {
            color: #64748B;
            font-size: 0.9rem;
            margin-bottom: 18px;
        }

        .step-pill {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            background: #EFF6FF;
            color: #164A8A;
            border: 1px solid #BFDBFE;
        }

        .field-label-sm {
            color: #64748B;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 6px;
        }

        .dok-input {
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.9rem;
            color: #0B1F3A;
        }

        .dok-input:focus {
            border-color: #164A8A;
            box-shadow: 0 0 0 0.2rem rgba(22, 74, 138, 0.14);
        }

        .pantau-box {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            padding: 20px 22px;
            margin-top: 24px;
        }

        .dok-table thead th {
            background: transparent;
            color: #64748B;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid #E2E8F0;
            padding: 10px 12px;
            white-space: nowrap;
        }

        .dok-table tbody td {
            vertical-align: middle;
            padding: 12px;
            border-bottom: 1px solid #E2E8F0;
            font-size: 0.86rem;
            color: #1E293B;
        }

        .dok-table tbody tr:last-child td {
            border-bottom: none;
        }

        .badge-pending {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.74rem;
            font-weight: 600;
            background: #F1F5F9;
            color: #475569;
        }

        .badge-draft {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 600;
            background: #FEF3C7;
            color: #92400E;
        }

        .btn-action-edit {
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            color: #164A8A;
            border-radius: 999px;
            padding: 4px 12px;
            font-size: 0.76rem;
            font-weight: 600;
        }

        .btn-action-edit:hover {
            background: #EFF6FF;
            border-color: #93C5FD;
        }

        .btn-action-delete {
            border: 1px solid #FECACA;
            background: #FEF2F2;
            color: #DC2626;
            border-radius: 999px;
            padding: 4px 12px;
            font-size: 0.76rem;
            font-weight: 600;
        }

        .btn-action-delete:hover {
            background: #FEE2E2;
            color: #B91C1C;
        }

        .success-inline-banner {
            background: #EFF6FF;
            border: 1px solid #BFDBFE;
            color: #164A8A;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 0.88rem;
            font-weight: 500;
            margin-bottom: 18px;
        }

        .floating-toast-notice {
            position: fixed;
            top: 90px;
            right: 24px;
            z-index: 1080;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #164A8A;
            color: #FFFFFF;
            padding: 12px 18px;
            border-radius: 12px;
            box-shadow: 0 10px 28px rgba(11, 31, 58, 0.22);
            font-size: 0.88rem;
            font-weight: 600;
            max-width: 380px;
        }

        .floating-toast-close {
            background: transparent;
            border: none;
            color: rgba(255, 255, 255, 0.85);
            font-size: 1.1rem;
            line-height: 1;
            padding: 0 0 0 6px;
            cursor: pointer;
        }
    </style>

    @if (session('success'))
        <div id="floatingDokToast" class="floating-toast-notice" role="status" aria-live="polite">
            <i class="bi bi-check-circle-fill fs-5" aria-hidden="true"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="floating-toast-close" aria-label="Tutup notifikasi"
                onclick="document.getElementById('floatingDokToast')?.remove()">&times;</button>
        </div>
    @endif

    <div class="container dok-wrap">
        <div class="dok-card">
            <h1 class="dok-title">Unggah Dokumen</h1>
            <p class="dok-subtitle">Alur: 1) Upload dokumen 2) Pantau status.</p>

            @if (session('success'))
                <div class="success-inline-banner" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger rounded-3 border-0 shadow-sm mb-4 small" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- LANGKAH 1: UPLOAD DOKUMEN --}}
            <div class="mb-3">
                <span class="step-pill">Langkah 1: Upload Dokumen</span>
            </div>

            <form method="POST" action="{{ route('pelamar.dokumen.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="row g-3 align-items-end">
                    <div class="col-md-6">
                        <label for="nama_dokumen" class="form-label field-label-sm">Jenis Dokumen</label>
                        <input
                            type="text"
                            id="nama_dokumen"
                            name="nama_dokumen"
                            class="form-control dok-input"
                            placeholder="Misal: SK Pangkat / Ijazah"
                            value="{{ old('nama_dokumen') }}"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="file" class="form-label field-label-sm">
                            File (PDF/XLS/XLSX/JPG/PNG, Maks 20MB)
                        </label>
                        <input
                            type="file"
                            id="file"
                            name="file"
                            class="form-control dok-input"
                            accept=".pdf,.xls,.xlsx,.jpg,.jpeg,.png"
                            required
                        >
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                    <span class="text-muted small">Pastikan ukuran file sesuai ketentuan.</span>

                    <button type="submit"
                        class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm"
                        style="font-size: 0.8rem;">
                        UPLOAD BERKAS
                    </button>
                </div>
            </form>

            {{-- LANGKAH 2: PANTAU DOKUMEN --}}
            <div class="pantau-box">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <span class="step-pill">Langkah 2: Pantau Dokumen</span>
                    <h2 class="fw-bold mb-0" style="color: #0B1F3A; font-size: 1rem;">Daftar Dokumen</h2>
                </div>
                <p class="text-muted small mb-4">Cek status verifikasi, edit, atau hapus dokumen yang sudah diunggah.</p>

                {{-- DOKUMEN LAMARAN --}}
                <div class="mb-4">
                    <div class="field-label-sm mb-2">Dokumen Lamaran</div>

                    @forelse ($lamarans as $lamaran)
                        <div class="mb-3">
                            <div class="fw-bold text-uppercase small" style="color: #0B1F3A;">
                                {{ $lamaran->jabatan?->nama ?? '-' }}
                            </div>
                            <div class="small text-muted mb-2 d-flex align-items-center gap-2">
                                <span>No. Registrasi: <strong>{{ $lamaran->no_registrasi ?? '-' }}</strong></span>
                                <span class="badge-draft">{{ $lamaran->status_label }}</span>
                            </div>

                            <div class="table-responsive">
                                <table class="table dok-table mb-0">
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
                                        @forelse ($lamaran->dokumens as $dok)
                                            <tr>
                                                <td class="fw-medium">{{ $dok->nama_dokumen }}</td>
                                                <td>
                                                    <a href="{{ route('pelamar.registrasi.berkas.file', $dok) }}"
                                                        class="text-primary fw-semibold text-decoration-none">
                                                        Lihat Dokumen
                                                    </a>
                                                </td>
                                                <td>
                                                    @php
                                                        $dokStatus = $dok->status ?? 'Pending';
                                                    @endphp
                                                    @if ($dokStatus === 'Approved')
                                                        <span class="badge rounded-pill px-2 py-1" style="background: #DCFCE7; color: #166534; font-size: 0.74rem; font-weight: 600;">Approved</span>
                                                    @elseif ($dokStatus === 'Rejected')
                                                        <span class="badge rounded-pill px-2 py-1" style="background: #FEE2E2; color: #DC2626; font-size: 0.74rem; font-weight: 600;">Rejected</span>
                                                    @else
                                                        <span class="badge-pending">Pending</span>
                                                    @endif
                                                </td>
                                                <td class="text-muted">{{ $dok->catatan ?: '-' }}</td>
                                                <td>
                                                    <a href="{{ route('pelamar.registrasi.berkas') }}"
                                                        class="btn-action-edit text-decoration-none">
                                                        Kelola
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-3 small">
                                                    Belum ada dokumen untuk lamaran ini.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @empty
                        <div class="text-muted small py-2">
                            Belum ada lamaran aktif.
                        </div>
                    @endforelse
                </div>

                {{-- DOKUMEN PRIBADI --}}
                <div>
                    <div class="field-label-sm mb-2">Dokumen Pribadi</div>

                    <div class="table-responsive">
                        <table class="table dok-table mb-0">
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
                                @forelse ($dokumenPribadi as $item)
                                    <tr>
                                        <td class="fw-medium text-dark">{{ $item->nama_dokumen }}</td>
                                        <td>
                                            <a href="{{ route('pelamar.dokumen.lihat', $item) }}"
                                                class="text-primary fw-semibold text-decoration-none">
                                                Lihat Dokumen
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge-pending">{{ $item->status ?? 'Pending' }}</span>
                                        </td>
                                        <td class="text-muted">{{ $item->catatan ?: '-' }}</td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <button type="button"
                                                    class="btn-action-edit"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editDokumenModal"
                                                    data-action="{{ route('pelamar.dokumen.update', $item) }}"
                                                    data-nama="{{ $item->nama_dokumen }}"
                                                    data-file="{{ $item->file_original_name }}">
                                                    Edit
                                                </button>

                                                <form method="POST"
                                                    action="{{ route('pelamar.dokumen.destroy', $item) }}"
                                                    class="m-0"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokumen ini?');">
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
                                        <td colspan="5" class="text-center text-muted py-3 small">
                                            Belum ada dokumen pribadi.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Edit Dokumen Pribadi --}}
    <div class="modal fade" id="editDokumenModal" tabindex="-1" aria-labelledby="editDokumenModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-bottom px-4 py-3" style="border-color: #E2E8F0 !important;">
                    <h5 class="modal-title fw-bold" id="editDokumenModalLabel" style="color: #0B1F3A;">
                        Edit Dokumen
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <form id="editDokumenForm" method="POST" action="" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="modal-body px-4 py-3">
                        <div class="mb-3">
                            <label for="edit_nama_dokumen" class="form-label field-label-sm">Jenis Dokumen</label>
                            <input type="text"
                                id="edit_nama_dokumen"
                                name="nama_dokumen"
                                class="form-control dok-input"
                                required>
                        </div>

                        <div class="mb-2">
                            <label for="edit_file" class="form-label field-label-sm">
                                Ganti File (Opsional)
                            </label>
                            <input type="file"
                                id="edit_file"
                                name="file"
                                class="form-control dok-input"
                                accept=".pdf,.xls,.xlsx,.jpg,.jpeg,.png">
                            <div class="form-text small text-muted" id="editFileInfo"></div>
                        </div>
                    </div>

                    <div class="modal-footer border-top px-4 py-3" style="border-color: #F1F5F9 !important;">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold"
                            data-bs-dismiss="modal" style="font-size: 0.82rem;">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold"
                            style="font-size: 0.82rem;">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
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

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toast = document.getElementById('floatingDokToast');
            if (toast) {
                setTimeout(function () {
                    toast.remove();
                }, 5000);
            }

            const modalEl = document.getElementById('editDokumenModal');
            const formEl = document.getElementById('editDokumenForm');
            const namaInput = document.getElementById('edit_nama_dokumen');
            const fileInfo = document.getElementById('editFileInfo');

            if (modalEl && formEl) {
                modalEl.addEventListener('show.bs.modal', function (event) {
                    const btn = event.relatedTarget;
                    if (!btn) return;
                    formEl.setAttribute('action', btn.getAttribute('data-action') || '');
                    if (namaInput) namaInput.value = btn.getAttribute('data-nama') || '';
                    if (fileInfo) {
                        const fname = btn.getAttribute('data-file') || '';
                        fileInfo.textContent = fname
                            ? 'File saat ini: ' + fname + ' (kosongkan jika tidak diganti).'
                            : 'Kosongkan jika tidak mengganti file.';
                    }
                });
            }
        });
    </script>
@endpush

