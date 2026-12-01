@extends('layouts.app')

@section('title', 'Status Lamaran - Pansel Kota Bogor')

@section('navbar')
    @include('components.user-navbar')
@endsection

@section('content')
    <style>
        .status-wrap {
            padding: 32px 0 48px;
        }

        .status-card {
            max-width: 1020px;
            margin: 0 auto;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            padding: 28px 32px;
        }

        .status-title {
            color: #0B1F3A;
            font-size: 1.35rem;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .status-subtitle {
            color: #64748B;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }

        .status-success-banner {
            background: #EFF6FF;
            border: 1px solid #BFDBFE;
            color: #164A8A;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 0.88rem;
            font-weight: 500;
            margin-bottom: 12px;
        }

        .status-info-banner {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            color: #475569;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 0.85rem;
            margin-bottom: 20px;
        }

        .status-table thead th {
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

        .status-table tbody td {
            vertical-align: middle;
            padding: 16px 14px;
            border-bottom: 1px solid #F1F5F9;
            font-size: 0.88rem;
            color: #1E293B;
        }

        .status-table tbody tr:last-child td {
            border-bottom: none;
        }

        .status-pill {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-pill-registrasi {
            background: #F1F5F9;
            border: 1px solid #CBD5E1;
            color: #334155;
        }

        .status-pill-approve {
            background: #DCFCE7;
            border: 1px solid #BBF7D0;
            color: #166534;
        }

        .status-pill-perbaikan {
            background: #FEF3C7;
            border: 1px solid #FDE68A;
            color: #92400E;
        }

        .status-pill-biru {
            background: #DBEAFE;
            border: 1px solid #BFDBFE;
            color: #164A8A;
        }

        .status-pill-ditolak {
            background: #FEE2E2;
            border: 1px solid #FECACA;
            color: #B91C1C;
        }

        .status-empty-box {
            background: #F8FAFC;
            border: 1px dashed #CBD5E1;
            border-radius: 14px;
            padding: 28px 24px;
            text-align: center;
        }

        .status-table tbody td {
            overflow-wrap: anywhere;
        }

        @media (max-width: 575.98px) {
            .status-wrap {
                padding: 20px 0 36px;
            }

            .status-card {
                padding: 18px 16px;
                border-radius: 14px;
            }

            .status-title {
                font-size: 1.18rem;
            }

            .status-empty-box {
                padding: 20px 14px;
            }

            .status-table thead th,
            .status-table tbody td {
                padding: 12px 10px;
            }
        }
    </style>

    <div class="container status-wrap">
        <div class="status-card">
            <h1 class="status-title">Status Lamaran</h1>
            <p class="status-subtitle">Pantau progres lamaran Anda.</p>

            @if (session('success'))
                <div class="status-success-banner" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('warning'))
                <div class="alert alert-warning rounded-3 border-0 shadow-sm mb-3 small" role="alert">
                    {{ session('warning') }}
                </div>
            @endif

            <div class="status-info-banner">
                Jika status <strong>Perbaikan Berkas</strong>, perbarui profil/berkas terlebih dahulu lalu klik tombol <strong>Kirim Perbaikan</strong>.
            </div>

            @if ($submittedLamarans->isNotEmpty())
                <div class="table-responsive">
                    <table class="table status-table mb-0">
                        <thead>
                            <tr>
                                <th>Nomor Registrasi</th>
                                <th>Jabatan</th>
                                <th>Tgl Daftar</th>
                                <th>Status</th>
                                <th>Catatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($submittedLamarans as $lamaran)
                                @php
                                    $rawStatus = strtolower((string) $lamaran->status);
                                    $tglDaftar = $lamaran->updated_at
                                        ? $lamaran->updated_at->timezone('Asia/Jakarta')->translatedFormat('d M Y')
                                        : '-';
                                @endphp
                                <tr>
                                    <td class="fw-semibold text-dark" style="min-width: 130px;">
                                        {{ $lamaran->no_registrasi ?? '-' }}
                                    </td>
                                    <td class="text-dark">
                                        {{ $lamaran->jabatan?->nama ?? '-' }}
                                    </td>
                                    <td class="text-nowrap">
                                        {{ $tglDaftar }}
                                    </td>
                                    <td>
                                        @if (in_array($rawStatus, ['approve', 'approved', 'disetujui', 'diterima', 'lolos_administrasi'], true))
                                            <span class="status-pill status-pill-approve">{{ $lamaran->status_label }}</span>
                                        @elseif (in_array($rawStatus, ['perbaikan_berkas', 'perbaikan'], true))
                                            <span class="status-pill status-pill-perbaikan">Perbaikan Berkas</span>
                                        @elseif (in_array($rawStatus, ['administrasi_diterima_panitia', 'uji_kompetensi'], true))
                                            <span class="status-pill status-pill-biru">{{ $lamaran->status_label }}</span>
                                        @elseif (in_array($rawStatus, ['ditolak', 'gugur'], true))
                                            <span class="status-pill status-pill-ditolak">{{ $lamaran->status_label }}</span>
                                        @elseif ($rawStatus === 'perbaikan_dikirim')
                                            <span class="status-pill status-pill-registrasi">Perbaikan Dikirim</span>
                                        @else
                                            <span class="status-pill status-pill-registrasi">Registrasi</span>
                                        @endif
                                    </td>
                                    <td class="text-muted">
                                        {{ $lamaran->catatan ?: '-' }}
                                    </td>
                                    <td>
                                        @if (in_array($rawStatus, ['perbaikan_berkas', 'perbaikan'], true))
                                            <div class="d-flex flex-wrap gap-2">
                                                <a href="{{ route('pelamar.registrasi.berkas') }}"
                                                    class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold"
                                                    style="font-size: 0.76rem; white-space: nowrap;">
                                                    Perbarui Berkas
                                                </a>
                                                <form method="POST"
                                                    action="{{ route('pelamar.status.perbaikan', $lamaran) }}"
                                                    class="m-0">
                                                    @csrf
                                                    <button type="submit"
                                                        class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold"
                                                        style="font-size: 0.76rem; white-space: nowrap;">
                                                        Kirim Perbaikan
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="status-empty-box">
                    <div class="mb-2">
                        <i class="bi bi-hourglass-split fs-2" style="color: #164A8A;" aria-hidden="true"></i>
                    </div>

                    @if ($draftLamaran)
                        <h2 class="h6 fw-bold mb-1" style="color: #0B1F3A;">Registrasi Belum Dikirim</h2>
                        <p class="text-muted small mb-3 mx-auto" style="max-width: 540px;">
                            Anda masih memiliki draft lamaran untuk jabatan
                            <strong class="text-dark">{{ $draftLamaran->jabatan?->nama ?? '-' }}</strong>
                            (No. Registrasi: <strong>{{ $draftLamaran->no_registrasi ?? '-' }}</strong>).
                            Selesaikan unggah berkas dan klik <strong>Kirim Lamaran</strong> pada tahap Review agar status lamaran tampil di sini.
                        </p>
                        <a href="{{ $user->isProfileComplete() ? route('pelamar.registrasi.berkas') : route('pelamar.registrasi.index') }}"
                            class="btn btn-primary btn-sm rounded-pill px-4 py-2 fw-semibold"
                            style="font-size: 0.8rem;">
                            LANJUTKAN REGISTRASI
                        </a>
                    @else
                        <h2 class="h6 fw-bold mb-1" style="color: #0B1F3A;">Belum Ada Lamaran yang Dikirim</h2>
                        <p class="text-muted small mb-3 mx-auto" style="max-width: 540px;">
                            Anda belum menyelesaikan proses registrasi seleksi. Silakan lengkapi profil, pilih jabatan, unggah berkas, dan kirim lamaran terlebih dahulu.
                        </p>
                        <a href="{{ route('pelamar.registrasi.index') }}"
                            class="btn btn-primary btn-sm rounded-pill px-4 py-2 fw-semibold"
                            style="font-size: 0.8rem;">
                            MULAI REGISTRASI
                        </a>
                    @endif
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

