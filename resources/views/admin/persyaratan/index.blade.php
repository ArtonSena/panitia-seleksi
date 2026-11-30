@extends('layouts.app')

@section('title', 'Persyaratan Dokumen per Jabatan - Admin Pansel Kota Bogor')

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

        .info-pill {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
            background: #EFF6FF;
            color: #164A8A;
            border: 1px solid #BFDBFE;
        }

        .filter-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            color: #475569;
            transition: all 0.15s ease;
        }

        .filter-btn:hover {
            border-color: #93C5FD;
            color: #164A8A;
            background: #EFF6FF;
        }

        .filter-btn.active {
            background: #164A8A;
            border-color: #164A8A;
            color: #FFFFFF;
        }

        .jabatan-accordion-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            overflow: hidden;
            margin-bottom: 16px;
            transition: border-color 0.2s ease;
        }

        .jabatan-accordion-card:hover {
            border-color: #93C5FD;
        }

        .jabatan-accordion-header {
            padding: 20px 24px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            user-select: none;
        }

        .jabatan-name {
            color: #0B1F3A;
            font-size: 1rem;
            font-weight: 700;
            line-height: 1.4;
            margin-bottom: 6px;
        }

        .jabatan-instansi {
            color: #64748B;
            font-size: 0.82rem;
        }

        .jabatan-meta-right {
            text-align: right;
            flex-shrink: 0;
            min-width: 145px;
        }

        .jabatan-toggle-hint {
            color: #164A8A;
            font-size: 0.78rem;
            font-weight: 600;
            margin-top: 4px;
        }

        .jabatan-accordion-body {
            border-top: 1px solid #E2E8F0;
            background: #F8FAFC;
            padding: 22px 24px;
        }

        .inner-panel {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            padding: 20px;
        }

        .panel-heading {
            color: #0B1F3A;
            font-size: 0.98rem;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .dok-item-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 12px;
        }

        .dok-item-card:last-child {
            margin-bottom: 0;
        }

        .status-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.72rem;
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

        .badge-wajib {
            background: #DBEAFE;
            color: #164A8A;
        }

        .badge-opsional {
            background: #F1F5F9;
            color: #475569;
        }

        .badge-template {
            background: #FEF3C7;
            color: #92400E;
        }

        .field-label-sm {
            color: #64748B;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 6px;
        }

        .rte-wrapper {
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            overflow: hidden;
            background: #FFFFFF;
        }

        .rte-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 8px 10px;
            background: #F8FAFC;
            border-bottom: 1px solid #E2E8F0;
        }

        .rte-btn-group {
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .rte-btn {
            min-width: 30px;
            height: 28px;
            padding: 0 8px;
            border: 1px solid #E2E8F0;
            border-radius: 6px;
            background: #FFFFFF;
            color: #0B1F3A;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
        }

        .rte-btn:hover {
            background: #EFF6FF;
            border-color: #93C5FD;
            color: #164A8A;
        }

        .rte-editor {
            min-height: 54px;
            padding: 10px 12px;
            font-size: 0.9rem;
            color: #0B1F3A;
            outline: none;
            line-height: 1.45;
        }

        .rte-editor:empty::before {
            content: attr(data-placeholder);
            color: #94A3B8;
        }

        .btn-action-edit {
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            color: #164A8A;
            border-radius: 999px;
            padding: 4px 12px;
            font-size: 0.76rem;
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
            font-size: 0.76rem;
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

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
                <div class="fw-semibold mb-1">Terjadi kesalahan:</div>
                <ul class="mb-0 ps-3 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        {{-- Header & Filter --}}
        <div class="admin-card mb-4">
            <h1 class="admin-title">Persyaratan Dokumen per Jabatan</h1>
            <p class="admin-subtitle">Tambah daftar berkas wajib per jabatan dan unggah file contoh/formatnya.</p>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-3">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="info-pill">Klik nama jabatan untuk melihat detail</span>
                    <span class="info-pill">Badge Wajib untuk dokumen wajib</span>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    <a href="{{ route('admin.persyaratan.index', ['filter' => 'active']) }}"
                        class="filter-btn {{ $filter === 'active' ? 'active' : '' }}">
                        Filter Aktif: Draft &amp; Dibuka ({{ $activeCount }})
                    </a>
                    <a href="{{ route('admin.persyaratan.index', ['filter' => 'closed']) }}"
                        class="filter-btn {{ $filter === 'closed' ? 'active' : '' }}">
                        Lihat Jabatan Ditutup ({{ $closedCount }})
                    </a>
                </div>
            </div>
        </div>

        {{-- Daftar Kartu Jabatan --}}
        @forelse ($jabatans as $jabatan)
            @php
                $isOpen = $openJabatanId !== null && $openJabatanId === $jabatan->id;
                $wajibCount = $jabatan->persyaratans->where('wajib', true)->count();
                $templateCount = $jabatan->persyaratans->filter(fn ($dok) => $dok->hasTemplateFile())->count();
                $statusClass = match ($jabatan->status) {
                    \App\Models\Jabatan::STATUS_DIBUKA => 'status-dibuka',
                    \App\Models\Jabatan::STATUS_DITUTUP => 'status-ditutup',
                    \App\Models\Jabatan::STATUS_SELESAI => 'status-selesai',
                    default => 'status-draft',
                };
            @endphp

            <div class="jabatan-accordion-card" id="jabatan-card-{{ $jabatan->id }}">
                <div class="jabatan-accordion-header js-accordion-toggle"
                    data-target="jabatan-body-{{ $jabatan->id }}"
                    role="button"
                    tabindex="0"
                    aria-expanded="{{ $isOpen ? 'true' : 'false' }}">
                    <div>
                        <div class="jabatan-name">
                            {{ $jabatan->nama }}
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="status-badge {{ $statusClass }}">
                                {{ $jabatan->status_label }}
                            </span>
                            @if ($jabatan->instansi)
                                <span class="jabatan-instansi">{{ $jabatan->instansi }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="jabatan-meta-right">
                        <div class="small text-muted">{{ $wajibCount }} dokumen wajib</div>
                        <div class="small text-muted">{{ $templateCount }} template terunggah</div>
                        <div class="jabatan-toggle-hint js-toggle-hint">
                            {{ $isOpen ? 'Klik untuk tutup' : 'Klik untuk buka' }}
                        </div>
                    </div>
                </div>

                <div id="jabatan-body-{{ $jabatan->id }}"
                    class="jabatan-accordion-body {{ $isOpen ? '' : 'd-none' }}">
                    <div class="row g-4">
                        {{-- Kolom Kiri: Daftar Dokumen Wajib --}}
                        <div class="col-lg-6">
                            <div class="inner-panel h-100">
                                <h2 class="panel-heading">Daftar Dokumen Wajib</h2>

                                @forelse ($jabatan->persyaratans as $dok)
                                    @php
                                        $hasTemplate = $dok->hasTemplateFile();
                                    @endphp
                                    <div class="dok-item-card">
                                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                            <span class="fw-semibold text-dark" style="font-size: 0.92rem; line-height: 1.45;">
                                                {!! $dok->sanitized_nama !!}
                                            </span>

                                            @if ($dok->wajib)
                                                <span class="status-badge badge-wajib">Wajib</span>
                                            @else
                                                <span class="status-badge badge-opsional">Opsional</span>
                                            @endif

                                            @if ($hasTemplate)
                                                <span class="status-badge badge-template">Template</span>
                                            @endif
                                        </div>

                                        @if ($dok->keterangan)
                                            <div class="text-muted small mb-2">
                                                {{ $dok->keterangan }}
                                            </div>
                                        @endif

                                        @if ($hasTemplate)
                                            <div class="mb-2">
                                                <a href="{{ route('admin.persyaratan.template', $dok) }}"
                                                    class="small fw-semibold text-primary text-decoration-none">
                                                    <i class="bi bi-download me-1" aria-hidden="true"></i>Lihat Template
                                                </a>
                                            </div>
                                        @endif

                                        <div class="d-flex align-items-center gap-2 mt-2">
                                            <a href="{{ route('admin.persyaratan.edit', $dok) }}" class="btn-action-edit">
                                                Edit
                                            </a>

                                            <form method="POST"
                                                action="{{ route('admin.persyaratan.destroy', $dok) }}"
                                                class="m-0"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus dokumen persyaratan ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action-delete">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center text-muted py-4 small border rounded-3 bg-light"
                                        style="border-color: #E2E8F0 !important;">
                                        Belum ada dokumen persyaratan untuk jabatan ini.
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        {{-- Kolom Kanan: Tambah Dokumen & Upload Template --}}
                        <div class="col-lg-6">
                            <div class="d-flex flex-column gap-4">
                                {{-- Form Tambah Dokumen Wajib --}}
                                <div class="inner-panel">
                                    <h2 class="panel-heading">Tambah Dokumen Wajib</h2>

                                    <form method="POST"
                                        action="{{ route('admin.persyaratan.store', $jabatan) }}"
                                        class="js-rte-form">
                                        @csrf

                                        <div class="mb-3">
                                            <label class="form-label field-label-sm">Nama Dokumen</label>
                                            <div class="rte-wrapper">
                                                <div class="rte-toolbar">
                                                    <div class="rte-btn-group">
                                                        <button type="button" class="rte-btn js-rte-cmd" data-cmd="italic" title="Italic (Ctrl+I)"><em>I</em></button>
                                                        <button type="button" class="rte-btn js-rte-cmd" data-cmd="bold" title="Bold (Ctrl+B)"><strong>B</strong></button>
                                                        <button type="button" class="rte-btn js-rte-cmd" data-cmd="underline" title="Underline (Ctrl+U)"><u>U</u></button>
                                                        <button type="button" class="rte-btn js-rte-cmd" data-cmd="removeFormat" title="Clear Formatting">Tx</button>
                                                    </div>
                                                    <span class="text-muted" style="font-size: 0.72rem;">
                                                        Pilih kata lalu tekan Ctrl+I atau klik <em>I</em>
                                                    </span>
                                                </div>
                                                <div class="rte-editor js-rte-editor"
                                                    contenteditable="true"
                                                    data-placeholder="Misal: Surat Lamaran (Curriculum Vitae)"></div>
                                            </div>
                                            <input type="hidden" name="nama_dokumen" class="js-rte-input" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="keterangan-{{ $jabatan->id }}" class="form-label field-label-sm">Keterangan</label>
                                            <input
                                                type="text"
                                                id="keterangan-{{ $jabatan->id }}"
                                                name="keterangan"
                                                class="form-control"
                                                style="border-radius: 10px; border-color: #E2E8F0; font-size: 0.9rem;"
                                                placeholder="Catatan tambahan (opsional)"
                                            >
                                        </div>

                                        <div class="form-check mb-3">
                                            <input
                                                class="form-check-input"
                                                type="checkbox"
                                                id="wajib-{{ $jabatan->id }}"
                                                name="wajib"
                                                value="1"
                                                checked
                                            >
                                            <label class="form-check-label small fw-medium text-dark" for="wajib-{{ $jabatan->id }}">
                                                Wajib
                                            </label>
                                        </div>

                                        <button type="submit"
                                            class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm"
                                            style="font-size: 0.82rem;">
                                            SIMPAN DOKUMEN
                                        </button>
                                    </form>
                                </div>

                                {{-- Form Upload Template Persyaratan --}}
                                <div class="inner-panel">
                                    <h2 class="panel-heading">Upload Template Persyaratan (Jika dibutuhkan)</h2>

                                    <form method="POST"
                                        action="{{ route('admin.persyaratan.upload-template', $jabatan) }}"
                                        enctype="multipart/form-data">
                                        @csrf

                                        <div class="mb-3">
                                            <label for="persyaratan_id-{{ $jabatan->id }}" class="form-label field-label-sm">
                                                Pilih Dokumen
                                            </label>
                                            <select
                                                id="persyaratan_id-{{ $jabatan->id }}"
                                                name="persyaratan_id"
                                                class="form-select"
                                                style="border-radius: 10px; border-color: #E2E8F0; font-size: 0.9rem;"
                                                {{ $jabatan->persyaratans->isEmpty() ? 'disabled' : 'required' }}
                                            >
                                                @if ($jabatan->persyaratans->isEmpty())
                                                    <option value="">Belum ada dokumen yang dapat dipilih</option>
                                                @else
                                                    <option value="">-- Pilih Dokumen --</option>
                                                    @foreach ($jabatan->persyaratans as $dok)
                                                        <option value="{{ $dok->id }}">
                                                            {{ $dok->plain_nama }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label for="template_file-{{ $jabatan->id }}" class="form-label field-label-sm">
                                                File (PDF/JPG/PNG/DOCX/XLS/XLSX, Maks 20MB)
                                            </label>
                                            <input
                                                type="file"
                                                id="template_file-{{ $jabatan->id }}"
                                                name="template_file"
                                                class="form-control"
                                                style="border-radius: 10px; border-color: #E2E8F0; font-size: 0.88rem;"
                                                accept=".pdf,.jpg,.jpeg,.png,.docx,.xls,.xlsx"
                                                {{ $jabatan->persyaratans->isEmpty() ? 'disabled' : 'required' }}
                                            >
                                        </div>

                                        <button type="submit"
                                            class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold"
                                            style="font-size: 0.82rem;"
                                            {{ $jabatan->persyaratans->isEmpty() ? 'disabled' : '' }}>
                                            UPLOAD TEMPLATE
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="admin-card text-center text-muted py-5">
                Belum ada jabatan pada kelompok filter ini.
            </div>
        @endforelse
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
            // Expand / collapse kartu jabatan
            document.querySelectorAll('.js-accordion-toggle').forEach(function (header) {
                function toggleCard() {
                    const targetId = header.getAttribute('data-target');
                    const body = document.getElementById(targetId);
                    const hint = header.querySelector('.js-toggle-hint');
                    if (!body) return;

                    const willOpen = body.classList.contains('d-none');
                    body.classList.toggle('d-none', !willOpen);
                    header.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
                    if (hint) {
                        hint.textContent = willOpen ? 'Klik untuk tutup' : 'Klik untuk buka';
                    }
                }

                header.addEventListener('click', toggleCard);
                header.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        toggleCard();
                    }
                });
            });

            // Auto-scroll ke jabatan yang sedang dibuka jika berasal dari link Kelola Persyaratan
            @if ($openJabatanId)
                const openCard = document.getElementById('jabatan-card-{{ $openJabatanId }}');
                if (openCard) {
                    openCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            @endif

            // Simple Rich Text Editor untuk Nama Dokumen
            document.querySelectorAll('.js-rte-form').forEach(function (form) {
                const editor = form.querySelector('.js-rte-editor');
                const hiddenInput = form.querySelector('.js-rte-input');
                if (!editor || !hiddenInput) return;

                function syncValue() {
                    hiddenInput.value = editor.innerHTML.trim();
                }

                form.querySelectorAll('.js-rte-cmd').forEach(function (btn) {
                    btn.addEventListener('mousedown', function (e) {
                        e.preventDefault();
                        const cmd = btn.getAttribute('data-cmd');
                        editor.focus();
                        document.execCommand(cmd, false, null);
                        syncValue();
                    });
                });

                editor.addEventListener('input', syncValue);
                editor.addEventListener('blur', syncValue);

                form.addEventListener('submit', function (e) {
                    syncValue();
                    const plainText = (editor.textContent || '').trim();
                    if (!plainText) {
                        e.preventDefault();
                        editor.focus();
                        alert('Nama dokumen wajib diisi.');
                    }
                });
            });
        });
    </script>
@endpush

