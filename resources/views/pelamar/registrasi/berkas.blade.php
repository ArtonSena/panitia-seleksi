@extends('layouts.app')

@section('title', 'Registrasi - Upload Berkas - Pansel Kota Bogor')

@section('navbar')
    @include('components.user-navbar')
@endsection

@section('content')
    <style>
        .reg-wrap {
            padding: 32px 0 48px;
        }

        .reg-card {
            max-width: 1020px;
            margin: 0 auto;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            padding: 28px 32px;
        }

        .reg-title {
            color: #0B1F3A;
            font-size: 1.35rem;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .reg-subtitle {
            color: #64748B;
            font-size: 0.9rem;
            margin-bottom: 0;
        }

        .reg-steps {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
            margin-bottom: 12px;
        }

        .reg-step-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 16px;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            background: #F1F5F9;
            color: #64748B;
        }

        .reg-step-pill.done {
            background: #DBEAFE;
            color: #164A8A;
        }

        .reg-step-pill.active {
            background: #164A8A;
            color: #FFFFFF;
        }

        .reg-progress-track {
            width: 100%;
            height: 7px;
            background: #E2E8F0;
            border-radius: 999px;
            overflow: hidden;
            margin-bottom: 8px;
        }

        .reg-progress-fill {
            height: 100%;
            background: #164A8A;
            border-radius: 999px;
            transition: width 0.3s ease;
        }

        .selected-jabatan-box {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 20px;
        }

        .info-strip {
            background: #EFF6FF;
            border: 1px solid #BFDBFE;
            color: #164A8A;
            border-radius: 10px;
            padding: 11px 16px;
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 18px;
        }

        .berkas-item-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            padding: 18px 20px;
            margin-bottom: 16px;
        }

        .berkas-option-box {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 14px 16px;
            height: 100%;
        }

        .opsi-badge {
            display: inline-block;
            padding: 2px 9px;
            border-radius: 999px;
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 6px;
        }

        .opsi-a-badge {
            background: #DBEAFE;
            color: #164A8A;
        }

        .opsi-b-badge {
            background: #FEF3C7;
            color: #92400E;
        }

        .atau-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 4px 10px;
            border-radius: 999px;
            background: #F1F5F9;
            color: #64748B;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.04em;
        }

        .field-label-sm {
            color: #64748B;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 6px;
        }

        .tambahan-section {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            padding: 20px 22px;
            margin-top: 24px;
        }

        .summary-section {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            padding: 20px 22px;
            margin-top: 24px;
        }

        .summary-table thead th {
            background: #FFFFFF;
            color: #64748B;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid #E2E8F0;
            padding: 10px 12px;
            white-space: nowrap;
        }

        .summary-table tbody td {
            vertical-align: middle;
            padding: 13px 12px;
            border-bottom: 1px solid #F1F5F9;
            font-size: 0.88rem;
            color: #1E293B;
        }

        .summary-table tbody tr:last-child td {
            border-bottom: none;
        }

        .btn-action-edit {
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            color: #0B1F3A;
            border-radius: 999px;
            padding: 4px 14px;
            font-size: 0.76rem;
            font-weight: 600;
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
            padding: 4px 14px;
            font-size: 0.76rem;
            font-weight: 600;
        }

        .btn-action-delete:hover {
            background: #FEE2E2;
            color: #B91C1C;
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
            max-width: 400px;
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

        .berkas-item-card,
        .summary-table tbody td {
            overflow-wrap: anywhere;
        }

        @media (max-width: 575.98px) {
            .reg-wrap {
                padding: 20px 0 36px;
            }

            .reg-card {
                padding: 18px 16px;
                border-radius: 14px;
            }

            .reg-title {
                font-size: 1.18rem;
            }

            .reg-steps {
                gap: 6px;
            }

            .reg-step-pill {
                flex: 1 1 calc(50% - 6px);
                justify-content: center;
                padding: 6px 10px;
                font-size: 0.7rem;
            }

            .selected-jabatan-box,
            .berkas-item-card,
            .tambahan-section,
            .summary-section {
                padding: 14px;
            }

            .floating-toast-notice {
                top: 76px;
                left: 16px;
                right: 16px;
                max-width: none;
            }
        }
    </style>

    @if (session('success'))
        <div id="floatingBerkasToast" class="floating-toast-notice" role="status" aria-live="polite">
            <i class="bi bi-check-circle-fill fs-5" aria-hidden="true"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="floating-toast-close" aria-label="Tutup notifikasi"
                onclick="document.getElementById('floatingBerkasToast')?.remove()">&times;</button>
        </div>
    @endif

    @php
        $progressPercent = 66;
    @endphp

    <div class="container reg-wrap">
        <div class="reg-card">
            <div class="d-flex justify-content-between align-items-start gap-3">
                <div>
                    <h1 class="reg-title">Registrasi - Upload Berkas</h1>
                    <p class="reg-subtitle">Tahap 3 dari 4. Unggah dokumen wajib sesuai jabatan yang dipilih.</p>
                </div>
            </div>

            {{-- Indikator 4 Tahapan --}}
            <div class="reg-steps" role="list" aria-label="Tahapan registrasi">
                <span class="reg-step-pill done" role="listitem">1 PROFIL</span>
                <span class="reg-step-pill done" role="listitem">2 JABATAN</span>
                <span class="reg-step-pill active" role="listitem">3 BERKAS</span>
                <span class="reg-step-pill" role="listitem">4 REVIEW</span>
            </div>

            <div class="reg-progress-track" role="progressbar" aria-valuenow="{{ $progressPercent }}" aria-valuemin="0" aria-valuemax="100">
                <div class="reg-progress-fill" style="width: {{ $progressPercent }}%;"></div>
            </div>
            <div class="text-muted small mb-4">{{ $progressPercent }}% selesai</div>

            @if (session('success'))
                <div class="alert alert-primary alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4 small" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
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

            {{-- Jabatan Dipilih --}}
            <div class="selected-jabatan-box">
                <div class="field-label-sm mb-1">Jabatan Dipilih</div>
                <div class="fw-bold text-uppercase" style="color: #0B1F3A; font-size: 0.98rem;">
                    {{ $jabatan->nama }}
                </div>
                @if ($jabatan->instansi)
                    <div class="text-muted small">{{ $jabatan->instansi }}</div>
                @endif
            </div>

            {{-- Ringkasan Daftar Berkas Wajib --}}
            <div class="mb-4">
                <h2 class="fw-bold mb-1" style="color: #0B1F3A; font-size: 0.96rem;">Daftar Berkas Wajib</h2>
                <p class="text-muted small mb-2">Pastikan dokumen yang diunggah sesuai format (PDF/JPG/PNG, maks 5MB).</p>

                @if ($jabatan->persyaratans->isNotEmpty())
                    <ul class="small text-dark mb-0" style="line-height: 1.7;">
                        @foreach ($jabatan->persyaratans as $dok)
                            <li>
                                {!! $dok->sanitized_nama !!}
                                <span class="text-muted">({{ $dok->wajib ? 'Wajib' : 'Opsional' }})</span>
                                @if ($dok->hasTemplateFile())
                                    &mdash;
                                    <a href="{{ route('pelamar.registrasi.template', $dok) }}"
                                        class="text-primary fw-semibold text-decoration-none">
                                        Unduh Template
                                    </a>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="text-muted small">Belum ada berkas wajib yang ditentukan untuk jabatan ini.</div>
                @endif
            </div>

            {{-- Pilih Dokumen per Persyaratan --}}
            <div class="mb-2">
                <h2 class="fw-bold mb-1" style="color: #0B1F3A; font-size: 0.96rem;">Pilih Dokumen per Persyaratan</h2>
                <p class="text-muted small mb-3">Unggah dokumen baru atau pilih dari dokumen yang sudah pernah Anda unggah.</p>
            </div>

            <div class="info-strip d-flex align-items-center gap-2">
                <i class="bi bi-info-circle-fill flex-shrink-0" aria-hidden="true"></i>
                <span>Pilih dari dokumen yang sudah pernah diunggah (Opsi A), atau unggah dokumen baru (Opsi B) pada masing-masing persyaratan, lalu tekan tombol <strong>Simpan</strong> di bawah persyaratan terakhir.</span>
            </div>

            @if ($jabatan->persyaratans->isNotEmpty())
                <form method="POST"
                    action="{{ route('pelamar.registrasi.berkas.save') }}"
                    enctype="multipart/form-data">
                    @csrf

                    @foreach ($jabatan->persyaratans as $dok)
                        @php
                            $uploaded = $uploadedByPersyaratan->get($dok->id);
                        @endphp
                        <div class="berkas-item-card">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <span class="fw-semibold text-dark" style="font-size: 0.94rem;">
                                    {!! $dok->sanitized_nama !!}
                                </span>
                                @if ($dok->wajib)
                                    <span class="badge rounded-pill px-2 py-1"
                                        style="background: #DBEAFE; color: #164A8A; font-size: 0.7rem;">
                                        Wajib
                                    </span>
                                @else
                                    <span class="badge rounded-pill px-2 py-1"
                                        style="background: #F1F5F9; color: #475569; font-size: 0.7rem;">
                                        Opsional
                                    </span>
                                @endif

                                @if ($uploaded)
                                    <span class="badge rounded-pill px-2 py-1"
                                        style="background: #DCFCE7; color: #166534; font-size: 0.7rem;">
                                        Terunggah
                                    </span>
                                @endif
                            </div>

                            @if ($dok->hasTemplateFile())
                                <div class="small mb-2">
                                    Template tersedia:
                                    <a href="{{ route('pelamar.registrasi.template', $dok) }}"
                                        class="text-primary fw-semibold text-decoration-none">
                                        Unduh Template
                                    </a>
                                </div>
                            @endif

                            @if ($dok->keterangan)
                                <div class="text-muted small mb-2">{{ $dok->keterangan }}</div>
                            @endif

                            @if ($uploaded)
                                <div class="small mb-3 p-2 rounded-3 d-flex flex-wrap align-items-center justify-content-between gap-2"
                                    style="background: #EFF6FF; border: 1px solid #BFDBFE;">
                                    <span class="text-dark">
                                        <i class="bi bi-file-earmark-check text-primary me-1" aria-hidden="true"></i>
                                        File tersimpan: <strong>{{ $uploaded->file_original_name }}</strong>
                                    </span>
                                    <a href="{{ route('pelamar.registrasi.berkas.file', ['lamaranDokumen' => $uploaded, 'preview' => 1]) }}"
                                        target="_blank" rel="noopener"
                                        class="text-primary fw-semibold text-decoration-none">
                                        Lihat File
                                    </a>
                                </div>
                            @endif

                            <div class="row g-3 align-items-stretch">
                                {{-- OPSI A --}}
                                <div class="col-md-5">
                                    <div class="berkas-option-box">
                                        <span class="opsi-badge opsi-a-badge">Opsi A</span>
                                        <label for="existing-{{ $dok->id }}" class="form-label field-label-sm d-block">
                                            Pilih Dokumen Tersimpan
                                        </label>
                                        <select id="existing-{{ $dok->id }}"
                                            name="dokumen[{{ $dok->id }}][existing_dokumen_id]"
                                            class="form-select form-select-sm"
                                            style="border-radius: 8px; border-color: #E2E8F0;">
                                            @if ($userLibrary->isEmpty())
                                                <option value="">-- Belum ada file yang diupload --</option>
                                            @else
                                                <option value="">-- Pilih file yang sudah diupload --</option>
                                                @foreach ($userLibrary as $lib)
                                                    <option value="{{ $lib->id }}"
                                                        @selected($uploaded && (int) $uploaded->pelamar_dokumen_id === (int) $lib->id)>
                                                        {{ $lib->nama_dokumen }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2 d-flex align-items-center justify-content-center">
                                    <span class="atau-pill">ATAU</span>
                                </div>

                                {{-- OPSI B --}}
                                <div class="col-md-5">
                                    <div class="berkas-option-box">
                                        <span class="opsi-badge opsi-b-badge">Opsi B</span>
                                        <label for="file-{{ $dok->id }}" class="form-label field-label-sm d-block">
                                            Upload Dokumen Baru
                                        </label>
                                        <input type="file"
                                            id="file-{{ $dok->id }}"
                                            name="dokumen[{{ $dok->id }}][file]"
                                            class="form-control form-control-sm"
                                            style="border-radius: 8px; border-color: #E2E8F0;"
                                            accept=".pdf,.jpg,.jpeg,.png">
                                        <div class="text-muted mt-1" style="font-size: 0.72rem;">
                                            Format: PDF/JPG/PNG, maks 5MB.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="d-flex justify-content-end mt-3 mb-2">
                        <button type="submit"
                            class="btn btn-primary rounded-pill px-5 py-2 fw-semibold shadow-sm"
                            style="font-size: 0.82rem;">
                            SIMPAN
                        </button>
                    </div>
                </form>
            @else
                <div class="text-center text-muted py-4 small border rounded-3 bg-light"
                    style="border-color: #E2E8F0 !important;">
                    Belum ada persyaratan dokumen untuk jabatan ini.
                </div>
            @endif

            {{-- Dokumen Tambahan (Opsional) --}}
            <div class="tambahan-section">
                <h2 class="fw-bold mb-1" style="color: #0B1F3A; font-size: 1rem;">Dokumen Tambahan (Opsional)</h2>
                <p class="text-muted small mb-3">
                    Unggah dokumen pendukung lain jika diperlukan (misalnya sertifikat, piagam, atau surat referensi).
                </p>

                <div class="row g-3 align-items-stretch">
                    {{-- OPSI A: Dokumen Tambahan Terunggah --}}
                    <div class="col-md-5">
                        <div class="bg-white border rounded-3 p-3 h-100" style="border-color: #E2E8F0 !important;">
                            <span class="opsi-badge opsi-a-badge">Opsi A</span>
                            <div class="fw-semibold text-dark small mb-2">Dokumen Tambahan Terunggah</div>

                            @forelse ($tambahanDokumens as $extra)
                                <div class="p-2 rounded-3 border mb-2 d-flex justify-content-between align-items-center gap-2"
                                    style="border-color: #E2E8F0 !important; background: #F8FAFC;">
                                    <div style="min-width: 0;">
                                        <div class="fw-semibold small text-dark text-truncate">
                                            {{ $extra->nama_dokumen }}
                                        </div>
                                        <a href="{{ route('pelamar.registrasi.berkas.file', $extra) }}"
                                            class="text-primary text-decoration-none"
                                            style="font-size: 0.74rem;">
                                            {{ $extra->file_original_name }}
                                        </a>
                                    </div>

                                    <form method="POST"
                                        action="{{ route('pelamar.registrasi.berkas.tambahan.destroy', $extra) }}"
                                        class="m-0 flex-shrink-0"
                                        onsubmit="return confirm('Hapus dokumen tambahan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="btn btn-sm rounded-pill px-2 py-0"
                                            style="border: 1px solid #FECACA; background: #FEF2F2; color: #DC2626; font-size: 0.72rem; font-weight: 600;">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            @empty
                                <div class="text-muted small">
                                    Belum ada dokumen tambahan yang diunggah.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="col-md-2 d-flex align-items-center justify-content-center">
                        <span class="atau-pill">ATAU</span>
                    </div>

                    {{-- OPSI B: Upload Dokumen Tambahan Baru --}}
                    <div class="col-md-5">
                        <div class="bg-white border rounded-3 p-3 h-100" style="border-color: #E2E8F0 !important;">
                            <span class="opsi-badge opsi-b-badge">Opsi B</span>
                            <div class="fw-semibold text-dark small mb-2">Upload Dokumen Baru</div>

                            <form method="POST"
                                action="{{ route('pelamar.registrasi.berkas.tambahan') }}"
                                enctype="multipart/form-data">
                                @csrf

                                <div class="mb-2">
                                    <label for="tambahan_nama" class="form-label field-label-sm">Nama Dokumen</label>
                                    <input type="text"
                                        id="tambahan_nama"
                                        name="nama_dokumen"
                                        class="form-control form-control-sm"
                                        style="border-radius: 8px; border-color: #E2E8F0;"
                                        placeholder="Misal: Sertifikat Pelatihan"
                                        required>
                                </div>

                                <div class="mb-3">
                                    <label for="tambahan_file" class="form-label field-label-sm">
                                        File (PDF/JPG/PNG, Maks 5MB)
                                    </label>
                                    <input type="file"
                                        id="tambahan_file"
                                        name="file"
                                        class="form-control form-control-sm"
                                        style="border-radius: 8px; border-color: #E2E8F0;"
                                        accept=".pdf,.jpg,.jpeg,.png"
                                        required>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="submit"
                                        class="btn btn-primary btn-sm rounded-pill px-4 py-1 fw-semibold"
                                        style="font-size: 0.78rem;">
                                        UPLOAD TAMBAHAN
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Ringkasan Dokumen Anda (muncul setelah dokumen disimpan) --}}
            @if ($ringkasanDokumens->isNotEmpty())
                <div class="summary-section">
                    <h2 class="fw-bold mb-1" style="color: #0B1F3A; font-size: 1rem;">Ringkasan Dokumen Anda</h2>
                    <p class="text-muted small mb-3">
                        Menampilkan semua dokumen yang sudah dipilih/diunggah. Gunakan Edit untuk mengganti file atau Hapus jika salah.
                    </p>

                    <div class="table-responsive">
                        <table class="table summary-table mb-0">
                            <thead>
                                <tr>
                                    <th>Jenis</th>
                                    <th>File</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($ringkasanDokumens as $docItem)
                                    @php
                                        $docStatus = $docItem->status ?: ($docItem->pelamarDokumen?->status ?? 'Pending');
                                    @endphp
                                    <tr>
                                        <td class="fw-medium text-dark">
                                            {{ $docItem->nama_dokumen }}
                                            @if ($docItem->is_tambahan)
                                                <span class="badge rounded-pill ms-1"
                                                    style="background: #F1F5F9; color: #475569; font-size: 0.68rem;">
                                                    Tambahan
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('pelamar.registrasi.berkas.file', ['lamaranDokumen' => $docItem, 'preview' => 1]) }}"
                                                target="_blank" rel="noopener"
                                                class="text-primary fw-semibold text-decoration-none">
                                                Lihat
                                            </a>
                                        </td>
                                        <td class="text-secondary">
                                            {{ $docStatus }}
                                        </td>
                                        <td>
                                            <div class="d-flex flex-wrap gap-2">
                                                <button type="button"
                                                    class="btn-action-edit"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editBerkasModal"
                                                    data-action="{{ route('pelamar.registrasi.berkas.update', $docItem) }}"
                                                    data-nama="{{ $docItem->nama_dokumen }}"
                                                    data-is-tambahan="{{ $docItem->is_tambahan ? '1' : '0' }}"
                                                    data-lib-id="{{ $docItem->pelamar_dokumen_id ?? '' }}">
                                                    Edit
                                                </button>

                                                <form method="POST"
                                                    action="{{ route('pelamar.registrasi.berkas.destroy', $docItem) }}"
                                                    class="m-0"
                                                    onsubmit="return confirm('Hapus dokumen {{ addslashes($docItem->nama_dokumen) }} dari lamaran ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-action-delete">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            {{-- Footer Navigation --}}
            @if (! $allRequiredUploaded)
                <div class="mt-4 p-3 rounded-3 border bg-light small text-muted" style="border-color: #E2E8F0 !important;">
                    Pastikan seluruh dokumen wajib sudah terunggah sebelum melanjutkan ke tahap Review.
                </div>
            @endif

            <div class="mt-4 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2"
                style="border-color: #F1F5F9 !important;">
                <a href="{{ route('pelamar.registrasi.jabatan') }}"
                    class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold"
                    style="font-size: 0.8rem;">
                    SEBELUMNYA
                </a>

                @if ($allRequiredUploaded)
                    <a href="{{ route('pelamar.registrasi.review') }}"
                        class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm"
                        style="font-size: 0.8rem;">
                        LANJUT KE REVIEW
                    </a>
                @else
                    <button type="button"
                        class="btn btn-primary rounded-pill px-4 py-2 fw-semibold"
                        style="font-size: 0.8rem;"
                        title="Lengkapi seluruh dokumen wajib terlebih dahulu"
                        disabled>
                        LANJUT KE REVIEW
                    </button>
                @endif
            </div>
        </div>
    </div>

    {{-- Modal Edit Dokumen --}}
    <div class="modal fade" id="editBerkasModal" tabindex="-1" aria-labelledby="editBerkasModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-bottom px-4 py-3" style="border-color: #E2E8F0 !important;">
                    <div>
                        <h5 class="modal-title fw-bold" id="editBerkasModalLabel" style="color: #0B1F3A;">
                            Edit Dokumen Persyaratan
                        </h5>
                        <div class="text-muted small" id="editBerkasSubTitle"></div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <form id="editBerkasForm" method="POST" action="" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="modal-body px-4 py-3">
                        <div class="mb-3 d-none" id="editNamaDokumenWrap">
                            <label for="edit_nama_dokumen" class="form-label field-label-sm">Nama Dokumen</label>
                            <input type="text"
                                id="edit_nama_dokumen"
                                name="nama_dokumen"
                                class="form-control form-control-sm"
                                style="border-radius: 8px; border-color: #E2E8F0;">
                        </div>

                        <div class="mb-3">
                            <label for="edit_existing_dokumen_id" class="form-label field-label-sm">
                                Opsi A: Pilih dari Dokumen Tersimpan
                            </label>
                            <select id="edit_existing_dokumen_id"
                                name="existing_dokumen_id"
                                class="form-select form-select-sm"
                                style="border-radius: 8px; border-color: #E2E8F0;">
                                <option value="">-- Pilih file tersimpan --</option>
                                @foreach ($userLibrary as $lib)
                                    <option value="{{ $lib->id }}">{{ $lib->nama_dokumen }} ({{ $lib->file_original_name }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-1">
                            <label for="edit_file_pengganti" class="form-label field-label-sm">
                                Opsi B: Upload File Pengganti (Opsional)
                            </label>
                            <input type="file"
                                id="edit_file_pengganti"
                                name="file"
                                class="form-control form-control-sm"
                                style="border-radius: 8px; border-color: #E2E8F0;"
                                accept=".pdf,.jpg,.jpeg,.png">
                            <div class="text-muted mt-1" style="font-size: 0.72rem;">
                                Format: PDF/JPG/PNG, maks 5MB. Jika upload file baru, file baru akan digunakan.
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-top px-4 py-3" style="border-color: #E2E8F0 !important;">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toastEl = document.getElementById('floatingBerkasToast');
            if (toastEl) {
                setTimeout(function () {
                    toastEl.remove();
                }, 4500);
            }

            const modalEl = document.getElementById('editBerkasModal');
            if (!modalEl) return;

            modalEl.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                if (!button) return;

                const action = button.getAttribute('data-action') || '';
                const nama = button.getAttribute('data-nama') || '';
                const isTambahan = button.getAttribute('data-is-tambahan') === '1';
                const libId = button.getAttribute('data-lib-id') || '';

                document.getElementById('editBerkasForm').setAttribute('action', action);
                document.getElementById('editBerkasSubTitle').textContent = nama;
                document.getElementById('edit_existing_dokumen_id').value = libId;
                document.getElementById('edit_file_pengganti').value = '';

                const namaWrap = document.getElementById('editNamaDokumenWrap');
                const namaInput = document.getElementById('edit_nama_dokumen');
                if (isTambahan) {
                    namaWrap.classList.remove('d-none');
                    namaInput.value = nama;
                    namaInput.required = true;
                } else {
                    namaWrap.classList.add('d-none');
                    namaInput.value = '';
                    namaInput.required = false;
                }
            });
        });
    </script>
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

