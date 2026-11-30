@extends('layouts.app')

@section('title', 'Edit Profil - Pansel Kota Bogor')

@section('navbar')
    @include('components.user-navbar')
@endsection

@section('content')
    <style>
        .profil-wrap {
            padding: 32px 0 48px;
        }

        .profil-card {
            max-width: 860px;
            margin: 0 auto;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            padding: 28px 32px;
        }

        .profil-title {
            color: #0B1F3A;
            font-size: 1.35rem;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .profil-subtitle {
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

        .profil-input {
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.92rem;
            color: #0B1F3A;
        }

        .profil-input:focus {
            border-color: #164A8A;
            box-shadow: 0 0 0 0.2rem rgba(22, 74, 138, 0.14);
        }
    </style>

    <div class="container profil-wrap">
        <div class="profil-card">
            <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
                <div>
                    <h1 class="profil-title">Edit Profil</h1>
                    <p class="profil-subtitle">Lengkapi atau perbarui data diri Anda dengan benar.</p>
                </div>

                <a href="{{ route('pelamar.profil') }}" class="text-decoration-none text-secondary fw-medium small">
                    Kembali
                </a>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger rounded-3 border-0 shadow-sm mb-4" role="alert">
                    <div class="fw-semibold mb-1">Gagal memperbarui profil:</div>
                    <ul class="mb-0 ps-3 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('pelamar.profil.update') }}">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label field-label-sm">Nama Lengkap</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control profil-input"
                            value="{{ old('name', $user->name) }}"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="nik" class="form-label field-label-sm">NIK</label>
                        <input
                            type="text"
                            id="nik"
                            class="form-control profil-input bg-light"
                            value="{{ $user->nik }}"
                            readonly
                            disabled
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label field-label-sm">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control profil-input"
                            value="{{ old('email', $user->email) }}"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="no_hp" class="form-label field-label-sm">Nomor HP</label>
                        <input
                            type="text"
                            id="no_hp"
                            name="no_hp"
                            class="form-control profil-input"
                            placeholder="Contoh: 081234567890"
                            value="{{ old('no_hp', $user->no_hp) }}"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="tempat_lahir" class="form-label field-label-sm">Tempat Lahir</label>
                        <input
                            type="text"
                            id="tempat_lahir"
                            name="tempat_lahir"
                            class="form-control profil-input"
                            placeholder="Contoh: Bogor"
                            value="{{ old('tempat_lahir', $user->tempat_lahir) }}"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="tanggal_lahir" class="form-label field-label-sm">Tanggal Lahir</label>
                        <input
                            type="date"
                            id="tanggal_lahir"
                            name="tanggal_lahir"
                            class="form-control profil-input"
                            value="{{ old('tanggal_lahir', $user->tanggal_lahir ? $user->tanggal_lahir->format('Y-m-d') : '') }}"
                            required
                        >
                    </div>

                    <div class="col-12">
                        <label for="alamat_ktp" class="form-label field-label-sm">Alamat Sesuai KTP</label>
                        <textarea
                            id="alamat_ktp"
                            name="alamat_ktp"
                            rows="3"
                            class="form-control profil-input"
                            placeholder="Masukkan alamat lengkap sesuai KTP"
                            required
                        >{{ old('alamat_ktp', $user->alamat_ktp) }}</textarea>
                    </div>

                    <div class="col-12 pt-2">
                        <hr class="my-1" style="border-color: #E2E8F0;">
                    </div>

                    <div class="col-md-6">
                        <label for="password" class="form-label field-label-sm">
                            Password Baru <span class="text-muted fw-normal text-lowercase">(opsional)</span>
                        </label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control profil-input"
                            autocomplete="new-password"
                            placeholder="Kosongkan jika tidak mengganti password"
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label field-label-sm">
                            Konfirmasi Password Baru
                        </label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-control profil-input"
                            autocomplete="new-password"
                        >
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top" style="border-color: #F1F5F9 !important;">
                    <a href="{{ route('pelamar.profil') }}" class="text-decoration-none text-secondary fw-medium">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm" style="font-size: 0.85rem;">
                        SIMPAN PERUBAHAN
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

