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

    .gambar-preview-box {
        margin-top: 10px;
        border: 1px solid #E2E8F0;
        border-radius: 10px;
        padding: 8px;
        background: #F8FAFC;
        display: inline-block;
    }

    .gambar-preview-img {
        max-width: 260px;
        max-height: 150px;
        object-fit: cover;
        border-radius: 6px;
        display: block;
    }
</style>

@if ($errors->any())
    <div class="alert alert-danger rounded-3 border-0 shadow-sm mb-4" role="alert">
        <div class="fw-semibold mb-1">Gagal menyimpan pengumuman:</div>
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
            value="{{ old('judul', $pengumuman->judul ?? '') }}"
            required
        >
    </div>

    {{-- 2. Isi Pengumuman --}}
    <div class="col-12">
        <label for="isi" class="form-label admin-field-label">Isi Pengumuman</label>
        <textarea
            id="isi"
            name="isi"
            rows="4"
            class="form-control admin-input"
            required
        >{{ old('isi', $pengumuman->isi ?? '') }}</textarea>
    </div>

    {{-- 3. Gambar & 4. Tahapan --}}
    <div class="col-md-6">
        <label for="gambar" class="form-label admin-field-label">Gambar</label>
        <input
            type="file"
            id="gambar"
            name="gambar"
            class="form-control admin-input"
            accept=".jpg,.jpeg,.png,image/jpeg,image/png"
        >
        <div class="form-text text-muted small">
            Format: JPG/PNG, maks 20MB. Boleh dikosongkan jika tidak tersedia.
        </div>

        @php
            $existingImage = isset($pengumuman) && $pengumuman->gambar
                ? asset('storage/' . $pengumuman->gambar)
                : null;
        @endphp

        <div id="preview-container" class="gambar-preview-box {{ $existingImage ? '' : 'd-none' }}">
            <img
                id="gambar-preview"
                src="{{ $existingImage ?? '' }}"
                alt="Preview gambar pengumuman"
                class="gambar-preview-img"
            >
        </div>
    </div>

    <div class="col-md-6">
        <label for="tahapan" class="form-label admin-field-label">Tahapan</label>
        <input
            type="text"
            id="tahapan"
            name="tahapan"
            class="form-control admin-input"
            placeholder="Administrasi / Uji Kompetensi"
            value="{{ old('tahapan', $pengumuman->tahapan ?? '') }}"
            required
        >
    </div>

    {{-- 5. Jabatan & 6. Tgl Publish --}}
    @php
        $selectedJabatanId = (string) old('jabatan_id', $pengumuman->jabatan_id ?? '');
        $selectedJabatan = $jabatans->first(fn ($j) => (string) $j->id === $selectedJabatanId);
    @endphp
    <div class="col-md-6">
        <label class="form-label admin-field-label">Jabatan</label>
        <input type="hidden" id="jabatan_id" name="jabatan_id" value="{{ $selectedJabatanId }}">
        <div class="dropdown w-100">
            <button type="button"
                class="btn admin-select-btn dropdown-toggle"
                id="jabatanDropdownBtn"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                {{ $selectedJabatan?->nama ?? 'Semua Jabatan' }}
            </button>
            <ul class="dropdown-menu admin-select-menu" aria-labelledby="jabatanDropdownBtn">
                <li>
                    <button type="button"
                        class="dropdown-item js-custom-select-opt {{ $selectedJabatanId === '' ? 'active' : '' }}"
                        data-target-input="jabatan_id"
                        data-target-btn="jabatanDropdownBtn"
                        data-value=""
                        data-label="Semua Jabatan">
                        Semua Jabatan
                    </button>
                </li>
                @foreach ($jabatans as $jabatan)
                    <li>
                        <button type="button"
                            class="dropdown-item js-custom-select-opt {{ $selectedJabatanId === (string) $jabatan->id ? 'active' : '' }}"
                            data-target-input="jabatan_id"
                            data-target-btn="jabatanDropdownBtn"
                            data-value="{{ $jabatan->id }}"
                            data-label="{{ $jabatan->nama }}">
                            {{ $jabatan->nama }}
                        </button>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="col-md-6">
        <label for="published_at" class="form-label admin-field-label">Tgl Publish</label>
        <input
            type="datetime-local"
            id="published_at"
            name="published_at"
            class="form-control admin-input"
            value="{{ old('published_at', isset($pengumuman) && $pengumuman->published_at ? $pengumuman->published_at->format('Y-m-d\TH:i') : '') }}"
        >
        <div class="form-text text-muted small">
            Zona waktu: Asia/Jakarta. Kosongkan jika disimpan sebagai Draft.
        </div>
    </div>

    {{-- 7. Tgl Unpublish --}}
    <div class="col-md-6">
        <label for="unpublished_at" class="form-label admin-field-label">Tgl Unpublish</label>
        <input
            type="datetime-local"
            id="unpublished_at"
            name="unpublished_at"
            class="form-control admin-input"
            value="{{ old('unpublished_at', isset($pengumuman) && $pengumuman->unpublished_at ? $pengumuman->unpublished_at->format('Y-m-d\TH:i') : '') }}"
        >
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top" style="border-color: #F1F5F9 !important;">
    <a href="{{ route('admin.pengumuman.index') }}" class="text-decoration-none text-secondary fw-medium">
        Batal
    </a>

    <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm" style="font-size: 0.85rem;">
        {{ $submitLabel }}
    </button>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const fileInput = document.getElementById('gambar');
            const previewBox = document.getElementById('preview-container');
            const previewImg = document.getElementById('gambar-preview');

            if (fileInput && previewBox && previewImg) {
                fileInput.addEventListener('change', function () {
                    const file = this.files && this.files[0];
                    if (!file) {
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = function (e) {
                        previewImg.src = e.target.result;
                        previewBox.classList.remove('d-none');
                    };
                    reader.readAsDataURL(file);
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

