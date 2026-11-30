<style>
    .admin-form-wrap {
        padding: 32px 0 48px;
    }

    .admin-form-card {
        max-width: 920px;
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

    .admin-field-label {
        color: #64748B;
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 6px;
    }

    .admin-input {
        border: 1px solid #E2E8F0;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 0.92rem;
        color: #0B1F3A;
    }

    .admin-input:focus {
        border-color: #164A8A;
        box-shadow: 0 0 0 0.2rem rgba(22, 74, 138, 0.14);
    }

    .admin-select-btn {
        width: 100%;
        border: 1px solid #E2E8F0;
        border-radius: 10px;
        padding: 10px 36px 10px 14px;
        font-size: 0.88rem;
        color: #0B1F3A;
        background-color: #FFFFFF;
        text-align: left;
        position: relative;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .admin-select-btn::after {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
    }

    .admin-select-btn:focus {
        border-color: #164A8A;
        box-shadow: 0 0 0 0.2rem rgba(22, 74, 138, 0.14);
    }

    .admin-select-menu {
        width: 100%;
        max-height: 280px;
        overflow-y: auto;
        border-radius: 10px;
        border: 1px solid #CBD5E1;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.12);
        padding: 4px 0;
    }

    .admin-select-menu .dropdown-item {
        white-space: normal;
        word-break: break-word;
        font-size: 0.82rem;
        line-height: 1.4;
        padding: 8px 14px;
        color: #1E293B;
        border-left: 3px solid transparent;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .admin-select-menu .dropdown-item:hover,
    .admin-select-menu .dropdown-item:focus {
        background-color: #F1F5F9;
        color: #0B1F3A;
        border-left-color: #164A8A;
    }

    .admin-select-menu .dropdown-item.active {
        background-color: #E2E8F0;
        color: #0B1F3A;
        font-weight: 600;
        border-left-color: #164A8A;
    }
</style>

@if ($errors->any())
    <div class="alert alert-danger rounded-3 border-0 shadow-sm mb-4" role="alert">
        <div class="fw-semibold mb-1">Gagal menyimpan detail pengumuman:</div>
        <ul class="mb-0 ps-3 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    {{-- 1. Judul --}}
    <div class="col-12">
        <label for="judul" class="form-label admin-field-label">Judul</label>
        <input
            type="text"
            id="judul"
            name="judul"
            class="form-control admin-input"
            value="{{ old('judul', $pengumumanDetail->judul ?? '') }}"
            required
        >
    </div>

    {{-- 2. Isi --}}
    <div class="col-12">
        <label for="isi" class="form-label admin-field-label">Isi</label>
        <textarea
            id="isi"
            name="isi"
            rows="4"
            class="form-control admin-input"
            required
        >{{ old('isi', $pengumumanDetail->isi ?? '') }}</textarea>
    </div>

    {{-- 3. Pengumuman & 4. File PDF --}}
    @php
        $selectedPengumumanId = (string) old('pengumuman_id', $pengumumanDetail->pengumuman_id ?? '');
        $selectedPengumuman = $pengumumans->first(fn ($p) => (string) $p->id === $selectedPengumumanId);
    @endphp
    <div class="col-md-6">
        <label class="form-label admin-field-label">Pengumuman</label>
        <input type="hidden" id="pengumuman_id" name="pengumuman_id" value="{{ $selectedPengumumanId }}" required>
        <div class="dropdown w-100">
            <button type="button"
                class="btn admin-select-btn dropdown-toggle"
                id="pengumumanDropdownBtn"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                {{ $selectedPengumuman?->judul ?? '-- Pilih Pengumuman --' }}
            </button>
            <ul class="dropdown-menu admin-select-menu" aria-labelledby="pengumumanDropdownBtn">
                <li>
                    <button type="button"
                        class="dropdown-item js-custom-select-opt {{ $selectedPengumumanId === '' ? 'active' : '' }}"
                        data-target-input="pengumuman_id"
                        data-target-btn="pengumumanDropdownBtn"
                        data-value=""
                        data-label="-- Pilih Pengumuman --">
                        -- Pilih Pengumuman --
                    </button>
                </li>
                @foreach ($pengumumans as $item)
                    <li>
                        <button type="button"
                            class="dropdown-item js-custom-select-opt {{ $selectedPengumumanId === (string) $item->id ? 'active' : '' }}"
                            data-target-input="pengumuman_id"
                            data-target-btn="pengumumanDropdownBtn"
                            data-value="{{ $item->id }}"
                            data-label="{{ $item->judul }}">
                            {{ $item->judul }}
                        </button>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="col-md-6">
        <label for="file_pdf" class="form-label admin-field-label">File PDF</label>
        <input
            type="file"
            id="file_pdf"
            name="file_pdf"
            class="form-control admin-input"
            accept=".pdf,application/pdf"
        >
        <div class="form-text text-muted small">
            Format: PDF, maks 5MB. {{ isset($pengumumanDetail) ? 'Kosongkan jika tidak diganti.' : 'Boleh dikosongkan jika belum tersedia.' }}
        </div>

        <div id="selected-pdf-name" class="small text-primary fw-medium mt-1 d-none"></div>

        @if (isset($pengumumanDetail) && $pengumumanDetail->file_pdf)
            <div class="mt-2 small">
                <a href="{{ route('admin.pengumuman-detail.download', $pengumumanDetail) }}"
                    class="fw-semibold text-primary text-decoration-none">
                    <i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i>
                    Lihat file saat ini ({{ $pengumumanDetail->file_pdf_name ?? basename($pengumumanDetail->file_pdf) }})
                </a>
            </div>
        @endif
    </div>

    {{-- 5. Tgl Publish & 6. Tgl Unpublish --}}
    <div class="col-md-6">
        <label for="published_at" class="form-label admin-field-label">Tgl Publish</label>
        <input
            type="datetime-local"
            id="published_at"
            name="published_at"
            class="form-control admin-input"
            value="{{ old('published_at', isset($pengumumanDetail) && $pengumumanDetail->published_at ? $pengumumanDetail->published_at->format('Y-m-d\TH:i') : '') }}"
        >
        <div class="form-text text-muted small">
            Zona waktu: Asia/Jakarta. Kosongkan jika disimpan sebagai Draft.
        </div>
    </div>

    <div class="col-md-6">
        <label for="unpublished_at" class="form-label admin-field-label">Tgl Unpublish</label>
        <input
            type="datetime-local"
            id="unpublished_at"
            name="unpublished_at"
            class="form-control admin-input"
            value="{{ old('unpublished_at', isset($pengumumanDetail) && $pengumumanDetail->unpublished_at ? $pengumumanDetail->unpublished_at->format('Y-m-d\TH:i') : '') }}"
        >
    </div>

    {{-- 7. Status Draft --}}
    <div class="col-12">
        <div class="form-check mt-1">
            <input
                class="form-check-input"
                type="checkbox"
                id="is_draft"
                name="is_draft"
                value="1"
                @checked(old('is_draft', $pengumumanDetail->is_draft ?? false))
            >
            <label class="form-check-label text-secondary small fw-medium" for="is_draft">
                Simpan sebagai Draft (belum diterbitkan)
            </label>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top" style="border-color: #F1F5F9 !important;">
    <a href="{{ route('admin.pengumuman-detail.index') }}" class="text-decoration-none text-secondary fw-medium">
        Batal
    </a>

    <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm" style="font-size: 0.85rem;">
        {{ $submitLabel }}
    </button>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const pdfInput = document.getElementById('file_pdf');
            const selectedNameEl = document.getElementById('selected-pdf-name');

            if (pdfInput && selectedNameEl) {
                pdfInput.addEventListener('change', function () {
                    const file = this.files && this.files[0];
                    if (file) {
                        selectedNameEl.textContent = 'File dipilih: ' + file.name;
                        selectedNameEl.classList.remove('d-none');
                    } else {
                        selectedNameEl.textContent = '';
                        selectedNameEl.classList.add('d-none');
                    }
                });
            }

            document.querySelectorAll('.js-custom-select-opt').forEach(function (opt) {
                opt.addEventListener('click', function () {
                    const inputEl = document.getElementById(this.getAttribute('data-target-input'));
                    const btnEl = document.getElementById(this.getAttribute('data-target-btn'));
                    if (inputEl) inputEl.value = this.getAttribute('data-value') || '';
                    if (btnEl) btnEl.textContent = this.getAttribute('data-label') || '';
                    this.closest('.dropdown-menu')?.querySelectorAll('.dropdown-item').forEach(function (i) {
                        i.classList.remove('active');
                    });
                    this.classList.add('active');
                });
            });
        });
    </script>
@endpush

