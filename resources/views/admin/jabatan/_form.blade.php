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
</style>

@if ($errors->any())
    <div class="alert alert-danger rounded-3 border-0 shadow-sm mb-4" role="alert">
        <div class="fw-semibold mb-1">Gagal menyimpan formasi jabatan:</div>
        <ul class="mb-0 ps-3 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    {{-- 1. Nama Jabatan & 2. Instansi --}}
    <div class="col-md-6">
        <label for="nama" class="form-label admin-field-label">Nama Jabatan</label>
        <input
            type="text"
            id="nama"
            name="nama"
            class="form-control admin-input"
            value="{{ old('nama', $jabatan->nama ?? '') }}"
            required
        >
    </div>

    <div class="col-md-6">
        <label for="instansi" class="form-label admin-field-label">Instansi</label>
        <input
            type="text"
            id="instansi"
            name="instansi"
            class="form-control admin-input"
            value="{{ old('instansi', $jabatan->instansi ?? '') }}"
            required
        >
    </div>

    {{-- 3. Syarat Minimal Golongan & 4. Kuota --}}
    <div class="col-md-6">
        <label for="syarat_minimal_golongan" class="form-label admin-field-label">Syarat Minimal Golongan</label>
        <input
            type="text"
            id="syarat_minimal_golongan"
            name="syarat_minimal_golongan"
            class="form-control admin-input"
            value="{{ old('syarat_minimal_golongan', $jabatan->syarat_minimal_golongan ?? '') }}"
        >
    </div>

    <div class="col-md-6">
        <label for="kuota" class="form-label admin-field-label">Kuota</label>
        <input
            type="number"
            id="kuota"
            name="kuota"
            min="0"
            class="form-control admin-input"
            value="{{ old('kuota', $jabatan->kuota ?? 0) }}"
            required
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
            value="{{ old('tanggal_mulai', isset($jabatan) && $jabatan->tanggal_mulai ? $jabatan->tanggal_mulai->format('Y-m-d\TH:i') : '') }}"
        >
    </div>

    <div class="col-md-6">
        <label for="tanggal_selesai" class="form-label admin-field-label">Tanggal Selesai</label>
        <input
            type="datetime-local"
            id="tanggal_selesai"
            name="tanggal_selesai"
            class="form-control admin-input"
            value="{{ old('tanggal_selesai', isset($jabatan) && $jabatan->tanggal_selesai ? $jabatan->tanggal_selesai->format('Y-m-d\TH:i') : '') }}"
        >
    </div>

    {{-- 7. Status Formasi --}}
    <div class="col-12">
        <label for="status" class="form-label admin-field-label">Status Formasi</label>
        @php
            $currentStatus = old('status', $jabatan->status ?? \App\Models\Jabatan::STATUS_DRAFT);
        @endphp
        <select id="status" name="status" class="form-select admin-input" required>
            <option value="{{ \App\Models\Jabatan::STATUS_DRAFT }}" @selected($currentStatus === \App\Models\Jabatan::STATUS_DRAFT)>
                Draft (Persiapan berkas, belum tayang ke pelamar)
            </option>
            <option value="{{ \App\Models\Jabatan::STATUS_DIBUKA }}" @selected($currentStatus === \App\Models\Jabatan::STATUS_DIBUKA)>
                Dibuka / Publish (Tayang &amp; dapat dilamar sesuai periode)
            </option>
            <option value="{{ \App\Models\Jabatan::STATUS_DITUTUP }}" @selected($currentStatus === \App\Models\Jabatan::STATUS_DITUTUP)>
                Ditutup (Pendaftaran ditutup, proses seleksi pansel)
            </option>
            <option value="{{ \App\Models\Jabatan::STATUS_SELESAI }}" @selected($currentStatus === \App\Models\Jabatan::STATUS_SELESAI)>
                Selesai / Arsip (Tahap seleksi selesai, seluruh lamaran diarsipkan)
            </option>
        </select>
    </div>

    {{-- 8. Deskripsi --}}
    <div class="col-12">
        <label for="deskripsi" class="form-label admin-field-label">Deskripsi</label>
        <textarea
            id="deskripsi"
            name="deskripsi"
            rows="4"
            class="form-control admin-input"
        >{{ old('deskripsi', $jabatan->deskripsi ?? '') }}</textarea>
    </div>
</div>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4 pt-3 border-top" style="border-color: #F1F5F9 !important;">
    <span class="text-muted small">
        Pilih &ldquo;Draft&rdquo; jika formasi masih perlu diatur sebelum dipublikasikan.
    </span>

    <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm" style="font-size: 0.85rem;">
        {{ $submitLabel }}
    </button>
</div>

