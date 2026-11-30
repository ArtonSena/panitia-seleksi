@extends('layouts.app')

@section('title', 'Edit Dokumen Persyaratan - Admin Pansel Kota Bogor')

@section('navbar')
    @include('components.admin-navbar')
@endsection

@section('content')
    <style>
        .admin-form-wrap {
            padding: 32px 0 48px;
        }

        .admin-form-card {
            max-width: 820px;
            margin: 0 auto;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            padding: 28px 32px;
        }

        .admin-form-title {
            color: #0B1F3A;
            font-size: 1.35rem;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .admin-form-subtitle {
            color: #64748B;
            font-size: 0.9rem;
            margin-bottom: 0;
        }

        .field-label-sm {
            color: #64748B;
            font-size: 0.74rem;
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
            min-height: 64px;
            padding: 10px 12px;
            font-size: 0.92rem;
            color: #0B1F3A;
            outline: none;
            line-height: 1.45;
        }
    </style>

    <div class="container admin-form-wrap">
        <div class="admin-form-card">
            <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                <div>
                    <h1 class="admin-form-title">Edit Dokumen Persyaratan</h1>
                    <p class="admin-form-subtitle">Perbarui informasi dokumen untuk jabatan terkait.</p>
                </div>

                <a href="{{ $backUrl }}" class="text-decoration-none text-secondary fw-medium small">
                    Kembali
                </a>
            </div>

            <div class="p-3 rounded-3 mb-4" style="background-color: #EFF6FF; border: 1px solid #BFDBFE;">
                <div class="small text-muted">Jabatan:</div>
                <div class="fw-semibold" style="color: #0B1F3A;">{{ $persyaratan->jabatan->nama }}</div>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger rounded-3 border-0 shadow-sm mb-4" role="alert">
                    <ul class="mb-0 ps-3 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                action="{{ route('admin.persyaratan.update', $persyaratan) }}"
                enctype="multipart/form-data"
                id="edit-persyaratan-form">
                @csrf
                @method('PUT')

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
                        <div id="edit-rte-editor" class="rte-editor" contenteditable="true">{!! old('nama_dokumen', $persyaratan->sanitized_nama) !!}</div>
                    </div>
                    <input type="hidden" name="nama_dokumen" id="edit-rte-input"
                        value="{{ old('nama_dokumen', $persyaratan->sanitized_nama) }}" required>
                </div>

                <div class="mb-3">
                    <label for="keterangan" class="form-label field-label-sm">Keterangan</label>
                    <input
                        type="text"
                        id="keterangan"
                        name="keterangan"
                        class="form-control"
                        style="border-radius: 10px; border-color: #E2E8F0;"
                        value="{{ old('keterangan', $persyaratan->keterangan) }}"
                    >
                </div>

                <div class="form-check mb-4">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        id="wajib"
                        name="wajib"
                        value="1"
                        @checked(old('wajib', $persyaratan->wajib))
                    >
                    <label class="form-check-label small fw-medium text-dark" for="wajib">
                        Wajib
                    </label>
                </div>

                {{-- Template saat ini --}}
                <div class="mb-3 p-3 rounded-3 border bg-light" style="border-color: #E2E8F0 !important;">
                    <div class="field-label-sm mb-1">Template Saat Ini</div>
                    @if ($persyaratan->hasTemplateFile())
                        <div class="small">
                            Template saat ini:
                            <a href="{{ route('admin.persyaratan.template', $persyaratan) }}"
                                class="fw-semibold text-primary text-decoration-none">
                                <i class="bi bi-download me-1" aria-hidden="true"></i>Lihat Template
                            </a>
                            @if ($persyaratan->template_original_name)
                                <span class="text-muted ms-1">({{ $persyaratan->template_original_name }})</span>
                            @endif
                        </div>
                    @else
                        <div class="text-muted small">Belum ada template yang diunggah.</div>
                    @endif
                </div>

                {{-- Ganti Template --}}
                <div class="mb-4">
                    <label for="template_file" class="form-label field-label-sm">Ganti Template (Opsional)</label>
                    <input
                        type="file"
                        id="template_file"
                        name="template_file"
                        class="form-control"
                        style="border-radius: 10px; border-color: #E2E8F0;"
                        accept=".pdf,.jpg,.jpeg,.png,.docx,.xls,.xlsx"
                    >
                    <div class="form-text small text-muted">
                        Format: PDF, JPG, PNG, DOCX, XLS, XLSX (maks 20 MB). Kosongkan jika tidak ingin mengganti template.
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-3 border-top" style="border-color: #F1F5F9 !important;">
                    <a href="{{ $backUrl }}" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold" style="font-size: 0.85rem;">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm" style="font-size: 0.85rem;">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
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
            const form = document.getElementById('edit-persyaratan-form');
            const editor = document.getElementById('edit-rte-editor');
            const hiddenInput = document.getElementById('edit-rte-input');

            if (!form || !editor || !hiddenInput) return;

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
    </script>
@endpush

