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
        <div class="fw-semibold mb-1">Gagal menyimpan jadwal:</div>
        <ul class="mb-0 ps-3 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    {{-- 1. Nama Kegiatan --}}
    <div class="col-md-6">
        <label for="nama_kegiatan" class="form-label admin-field-label">Nama Kegiatan</label>
        <input
            type="text"
            id="nama_kegiatan"
            name="nama_kegiatan"
            class="form-control admin-input"
            placeholder="Contoh: Uji Kelayakan dan Kepatutan (UKK)"
            value="{{ old('nama_kegiatan', $jadwal->nama_kegiatan ?? '') }}"
            required
        >
    </div>

    {{-- 2. Jabatan --}}
    @php
        $selectedJabatanId = (string) old('jabatan_id', $jadwal->jabatan_id ?? '');
        $selectedJabatan = $jabatans->first(fn ($j) => (string) $j->id === $selectedJabatanId);
    @endphp
    <div class="col-md-6">
        <label class="form-label admin-field-label">Jabatan</label>
        <input type="hidden" id="jabatan_id" name="jabatan_id" value="{{ $selectedJabatanId }}">
        <div class="dropdown w-100">
            <button type="button"
                class="btn admin-select-btn dropdown-toggle"
                id="jadwalJabatanDropdownBtn"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                {{ $selectedJabatan?->nama ?? 'Semua Jabatan' }}
            </button>
            <ul class="dropdown-menu admin-select-menu" aria-labelledby="jadwalJabatanDropdownBtn">
                <li>
                    <button type="button"
                        class="dropdown-item js-custom-select-opt {{ $selectedJabatanId === '' ? 'active' : '' }}"
                        data-target-input="jabatan_id"
                        data-target-btn="jadwalJabatanDropdownBtn"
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
                            data-target-btn="jadwalJabatanDropdownBtn"
                            data-value="{{ $jabatan->id }}"
                            data-label="{{ $jabatan->nama }}">
                            {{ $jabatan->nama }}
                        </button>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    {{-- 3. Lokasi --}}
    <div class="col-md-6">
        <label for="lokasi" class="form-label admin-field-label">Lokasi</label>
        <input
            type="text"
            id="lokasi"
            name="lokasi"
            class="form-control admin-input"
            placeholder="Contoh: Balaikota Bogor / Online via Zoom"
            value="{{ old('lokasi', $jadwal->lokasi ?? '') }}"
            required
        >
    </div>

    {{-- 4. Tautan Zoom --}}
    <div class="col-md-6">
        <label for="tautan_zoom" class="form-label admin-field-label">Tautan Zoom (Opsional)</label>
        <input
            type="url"
            id="tautan_zoom"
            name="tautan_zoom"
            class="form-control admin-input"
            placeholder="https://zoom.us/j/..."
            value="{{ old('tautan_zoom', $jadwal->tautan_zoom ?? '') }}"
        >
    </div>

    {{-- 5. Tanggal Mulai & 6. Tanggal Selesai --}}
    <div class="col-md-6">
        <label for="tanggal_mulai" class="form-label admin-field-label">Tanggal Mulai</label>
        <input
            type="datetime-local"
            id="tanggal_mulai"
            name="tanggal_mulai"
            class="form-control admin-input"
            value="{{ old('tanggal_mulai', isset($jadwal) && $jadwal->tanggal_mulai ? $jadwal->tanggal_mulai->format('Y-m-d\TH:i') : '') }}"
            required
        >
    </div>

    <div class="col-md-6">
        <label for="tanggal_selesai" class="form-label admin-field-label">Tanggal Selesai</label>
        <input
            type="datetime-local"
            id="tanggal_selesai"
            name="tanggal_selesai"
            class="form-control admin-input"
            value="{{ old('tanggal_selesai', isset($jadwal) && $jadwal->tanggal_selesai ? $jadwal->tanggal_selesai->format('Y-m-d\TH:i') : '') }}"
            required
        >
    </div>

    {{-- 7. Keterangan --}}
    <div class="col-12">
        <label for="keterangan" class="form-label admin-field-label">Keterangan (Opsional)</label>
        <textarea
            id="keterangan"
            name="keterangan"
            rows="3"
            class="form-control admin-input"
            placeholder="Catatan tambahan terkait pelaksanaan kegiatan..."
        >{{ old('keterangan', $jadwal->keterangan ?? '') }}</textarea>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top" style="border-color: #F1F5F9 !important;">
    <a href="{{ route('admin.jadwal.index') }}" class="text-decoration-none text-secondary fw-medium">
        Batal
    </a>

    <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm" style="font-size: 0.85rem;">
        {{ $submitLabel }}
    </button>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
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

