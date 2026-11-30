@extends('layouts.app')

@section('title', 'Users - Admin Pansel Kota Bogor')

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

        .stat-box-admin {
            background: #EFF6FF;
            border-color: #BFDBFE;
        }

        .stat-box-admin .stat-box-label,
        .stat-box-admin .stat-box-value {
            color: #164A8A;
        }

        .stat-box-pelamar {
            background: #F0F7FF;
            border-color: #93C5FD;
        }

        .stat-box-pelamar .stat-box-label,
        .stat-box-pelamar .stat-box-value {
            color: #1D4ED8;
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
            vertical-align: middle;
            padding: 14px;
            border-bottom: 1px solid #F1F5F9;
            font-size: 0.88rem;
            color: #1E293B;
        }

        .role-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .role-badge-admin {
            background: #DBEAFE;
            color: #164A8A;
        }

        .role-badge-pelamar {
            background: #F1F5F9;
            color: #475569;
        }

        .btn-edit-password {
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            color: #164A8A;
            border-radius: 999px;
            padding: 5px 14px;
            font-size: 0.78rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .btn-edit-password:hover {
            background: #EFF6FF;
            border-color: #93C5FD;
            color: #164A8A;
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
                <div class="fw-semibold mb-1">Gagal memperbarui password:</div>
                <ul class="mb-0 ps-3 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        {{-- Header & 3 Kartu Statistik --}}
        <div class="admin-card mb-4">
            <h1 class="admin-title">Users</h1>
            <p class="admin-subtitle">Kelola akun pengguna dan admin.</p>

            <div class="stat-grid-3">
                <div class="stat-box">
                    <div class="stat-box-label">Total Users</div>
                    <div class="stat-box-value">{{ $totalUsers }}</div>
                </div>

                <div class="stat-box stat-box-admin">
                    <div class="stat-box-label">Admin</div>
                    <div class="stat-box-value">{{ $adminCount }}</div>
                </div>

                <div class="stat-box stat-box-pelamar">
                    <div class="stat-box-label">Pelamar</div>
                    <div class="stat-box-value">{{ $pelamarCount }}</div>
                </div>
            </div>
        </div>

        {{-- Daftar Users --}}
        <div class="admin-card">
            <h2 class="admin-title mb-3" style="font-size: 1.1rem;">Daftar Users</h2>

            <form method="GET" action="{{ route('admin.users.index') }}" class="filter-box">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label for="role" class="form-label filter-label">Role</label>
                        <select id="role" name="role" class="form-select filter-input">
                            <option value="">Semua Role</option>
                            <option value="admin" @selected($selectedRole === 'admin')>Admin</option>
                            <option value="pelamar" @selected($selectedRole === 'pelamar')>Pelamar</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="q" class="form-label filter-label">Kata Kunci</label>
                        <input
                            type="text"
                            id="q"
                            name="q"
                            class="form-control filter-input"
                            placeholder="{{ $hasUsername ? 'Nama / NIK / Email / Username' : 'Nama / NIK / Email' }}"
                            value="{{ $search }}"
                        >
                    </div>

                    <div class="col-md-3 d-flex align-items-center gap-2">
                        <button type="submit"
                            class="btn btn-primary rounded-pill px-4 py-2 fw-semibold"
                            style="font-size: 0.82rem;">
                            CARI
                        </button>

                        <a href="{{ route('admin.users.index') }}"
                            class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold"
                            style="font-size: 0.82rem;">
                            RESET
                        </a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table admin-table mb-0">
                    <thead>
                        <tr>
                            <th>Nama Lengkap</th>
                            <th>NIK</th>
                            @if ($hasUsername)
                                <th>Username</th>
                            @endif
                            <th>Email</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td class="fw-semibold text-dark">
                                    {{ $user->name }}
                                </td>
                                <td>
                                    {{ $user->nik ?? '-' }}
                                </td>
                                @if ($hasUsername)
                                    <td>{{ $user->username ?? '-' }}</td>
                                @endif
                                <td>
                                    {{ $user->email }}
                                </td>
                                <td>
                                    @if ($user->role === 'admin')
                                        <span class="role-badge role-badge-admin">Admin</span>
                                    @else
                                        <span class="role-badge role-badge-pelamar">Pelamar</span>
                                    @endif
                                </td>
                                <td>
                                    <button
                                        type="button"
                                        class="btn-edit-password"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editPasswordModal"
                                        data-user-id="{{ $user->id }}"
                                        data-user-name="{{ $user->name }}"
                                        data-user-nik="{{ $user->nik ?? '-' }}"
                                        data-action="{{ route('admin.users.password', $user) }}"
                                    >
                                        Edit Password
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $hasUsername ? 6 : 5 }}" class="text-center text-muted py-4">
                                    Tidak ada akun pengguna yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="mt-4 d-flex justify-content-end">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- Modal Edit Password --}}
    <div class="modal fade" id="editPasswordModal" tabindex="-1" aria-labelledby="editPasswordModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-bottom px-4 py-3" style="border-color: #E2E8F0 !important;">
                    <div>
                        <h5 class="modal-title fw-bold" id="editPasswordModalLabel" style="color: #0B1F3A;">
                            Edit Password
                        </h5>
                        <div class="text-muted small" id="modalUserInfo"></div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <form id="editPasswordForm" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="role" value="{{ $selectedRole }}">
                    <input type="hidden" name="q" value="{{ $search }}">
                    <input type="hidden" name="page" value="{{ $users->currentPage() }}">

                    <div class="modal-body px-4 py-3">
                        <div class="mb-3">
                            <label for="modal_password" class="form-label filter-label">Password Baru</label>
                            <input
                                type="password"
                                id="modal_password"
                                name="password"
                                class="form-control filter-input"
                                autocomplete="new-password"
                                required
                            >
                        </div>

                        <div class="mb-1">
                            <label for="modal_password_confirmation" class="form-label filter-label">
                                Konfirmasi Password Baru
                            </label>
                            <input
                                type="password"
                                id="modal_password_confirmation"
                                name="password_confirmation"
                                class="form-control filter-input"
                                autocomplete="new-password"
                                required
                            >
                        </div>
                    </div>

                    <div class="modal-footer border-top px-4 py-3" style="border-color: #F1F5F9 !important;">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold"
                            data-bs-dismiss="modal" style="font-size: 0.85rem;">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold"
                            style="font-size: 0.85rem;">
                            Simpan Password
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
            const modalEl = document.getElementById('editPasswordModal');
            const formEl = document.getElementById('editPasswordForm');
            const infoEl = document.getElementById('modalUserInfo');
            const passInput = document.getElementById('modal_password');
            const confirmInput = document.getElementById('modal_password_confirmation');

            if (modalEl && formEl) {
                modalEl.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    if (!button) return;

                    const action = button.getAttribute('data-action');
                    const name = button.getAttribute('data-user-name') || '';
                    const nik = button.getAttribute('data-user-nik') || '-';

                    formEl.setAttribute('action', action);
                    if (infoEl) {
                        infoEl.textContent = name + ' (NIK: ' + nik + ')';
                    }
                    if (passInput) passInput.value = '';
                    if (confirmInput) confirmInput.value = '';
                });
            }
        });
    </script>
@endpush

