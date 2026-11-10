@extends('layouts.app')
@section('title', 'FAQ - Panitia Seleksi Pemerintah Kota Bogor')
@section('meta_description', 'Frequently Asked Questions (FAQ) seputar seleksi di Pemerintah Kota Bogor.')
@section('content')

<div class="py-4 border-bottom" style="background-color: #EAF2FB;">
    <div class="container">
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb mb-1">
            </ol>
        </nav>

        <h1 class="fw-bold mb-1">FAQ (Tanya Jawab)</h1>
        <p class="text-muted mb-0">
            Pertanyaan yang sering diajukan seputar proses seleksi di lingkungan Pemerintah Kota Bogor.
        </p>
    </div>
</div>

<section class="py-5" aria-labelledby="faq-heading" style="background-color: #F8FAFC;">
    <div class="container">

        <h2 class="visually-hidden" id="faq-heading">Daftar FAQ</h2>

        {{-- Bagian FAQ --}}
        <div class="accordion" id="accordionFAQ">

            {{-- Item 1 --}}
            <div class="accordion-item border-0 mb-3 shadow-sm rounded-4 overflow-hidden">
                <h3 class="accordion-header" id="headingOne">
                    <button
                        class="accordion-button collapsed fw-bold text-dark bg-white"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapseOne"
                        aria-expanded="false"
                        aria-controls="collapseOne"
                    >
                        <i class="bi bi-question-circle-fill text-primary me-3 flex-shrink-0" aria-hidden="true"></i>
                        Bagaimana cara mendaftar seleksi?
                    </button>
                </h3>

                <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                    <div class="accordion-body text-muted bg-white border-top">
                        <p>Pendaftaran dilakukan melalui portal resmi seleksi ini. Langkah-langkahnya:</p>

                        <ol class="mb-3">
                            <li>Buat akun di halaman <a href="{{ route('register') }}" class="text-primary fw-medium">Daftar</a></li>
                            <li>Login dan lengkapi profil Anda</li>
                            <li>Pilih posisi yang tersedia di halaman <a href="{{ route('seleksi') }}" class="text-primary fw-medium">Seleksi</a></li>
                            <li>Unggah dokumen persyaratan</li>
                            <li>Submit formulir pendaftaran</li>
                        </ol>

                        <p class="mb-0">
                            Pastikan semua dokumen sudah lengkap dan valid sebelum mengirimkan pendaftaran.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Item 2 --}}
            <div class="accordion-item border-0 mb-3 shadow-sm rounded-4 overflow-hidden">
                <h3 class="accordion-header" id="headingTwo">
                    <button
                        class="accordion-button collapsed fw-bold text-dark bg-white"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapseTwo"
                        aria-expanded="false"
                        aria-controls="collapseTwo"
                    >
                        <i class="bi bi-question-circle-fill text-primary me-3 flex-shrink-0" aria-hidden="true"></i>
                        Apa saja persyaratan umum yang dibutuhkan?
                    </button>
                </h3>

                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                    <div class="accordion-body text-muted bg-white border-top">
                        <p>Persyaratan umum yang harus dipenuhi antara lain:</p>

                        <ul class="mb-3">
                            <li>Warga Negara Indonesia (WNI)</li>
                            <li>Sehat jasmani dan rohani</li>
                            <li>Tidak sedang menjalani hukuman pidana</li>
                            <li>Memenuhi kualifikasi pendidikan yang ditentukan</li>
                            <li>Memiliki pengalaman kerja yang relevan</li>
                            <li>Tidak memiliki konflik kepentingan dengan BUMD yang bersangkutan</li>
                        </ul>

                        <p class="mb-0">
                            Persyaratan spesifik untuk masing-masing posisi dapat dilihat di halaman detail seleksi.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Item 3 --}}
            <div class="accordion-item border-0 mb-3 shadow-sm rounded-4 overflow-hidden">
                <h3 class="accordion-header" id="headingThree">
                    <button
                        class="accordion-button collapsed fw-bold text-dark bg-white"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapseThree"
                        aria-expanded="false"
                        aria-controls="collapseThree"
                    >
                        <i class="bi bi-question-circle-fill text-primary me-3 flex-shrink-0" aria-hidden="true"></i>
                        Kapan pengumuman hasil seleksi administrasi?
                    </button>
                </h3>

                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                    <div class="accordion-body text-muted bg-white border-top">
                        <p class="mb-0">
                            Pengumuman hasil seleksi administrasi dilakukan paling lambat
                            <strong>7 hari kerja</strong> setelah batas akhir pendaftaran.
                            Informasi pengumuman akan dipublikasikan di portal ini dan dapat
                            dipantau di halaman
                            <a href="{{ route('seleksi') }}" class="text-primary fw-medium">Seleksi</a>.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Item 4 --}}
            <div class="accordion-item border-0 mb-3 shadow-sm rounded-4 overflow-hidden">
                <h3 class="accordion-header" id="headingFour">
                    <button
                        class="accordion-button collapsed fw-bold text-dark bg-white"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapseFour"
                        aria-expanded="false"
                        aria-controls="collapseFour"
                    >
                        <i class="bi bi-question-circle-fill text-primary me-3 flex-shrink-0" aria-hidden="true"></i>
                        Apakah saya bisa melamar lebih dari satu posisi?
                    </button>
                </h3>

                <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                    <div class="accordion-body text-muted bg-white border-top">
                        <p class="mb-0">
                            Setiap peserta hanya diperbolehkan melamar <strong>satu posisi</strong>
                            dalam satu periode seleksi. Hal ini berlaku untuk menjaga integritas
                            dan fokus dalam proses seleksi.
                        </p>
                    </div>
                </div>
            </div>

        </div>

        {{-- Form Pertanyaan dari Pengunjung, dipindahkan ke bawah FAQ --}}
        <div class="card border-0 shadow-sm rounded-4 mt-5 mb-5">
            <div class="card-body p-4 p-md-5">

                <div class="d-flex align-items-center gap-3 mb-4">
                    <div
                        class="rounded-3 bg-primary bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
                        style="width:48px;height:48px;"
                    >
                        <i class="bi bi-chat-dots-fill text-primary fs-5" aria-hidden="true"></i>
                    </div>

                    <div>
                        <h2 class="h5 fw-bold mb-0">Punya Pertanyaan?</h2>
                        <p class="text-muted small mb-0">
                            Tulis pertanyaan Anda dan akan kami jawab secepatnya.
                        </p>
                    </div>
                </div>

                <form id="formPertanyaan" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="inputNama" class="form-label fw-medium small">
                            Nama Lengkap <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            class="form-control rounded-3"
                            id="inputNama"
                            name="nama"
                            placeholder="Masukkan nama lengkap Anda"
                            autocomplete="name"
                        >
                    </div>

                    <div class="mb-3">
                        <label for="inputEmail" class="form-label fw-medium small">
                            Alamat Email <span class="text-danger">*</span>
                        </label>

                        <input
                            type="email"
                            class="form-control rounded-3"
                            id="inputEmail"
                            name="email"
                            placeholder="contoh@email.com"
                            autocomplete="email"
                        >
                    </div>

                    <div class="mb-4">
                        <label for="inputPertanyaan" class="form-label fw-medium small">
                            Pertanyaan Anda <span class="text-danger">*</span>
                        </label>

                        <textarea
                            class="form-control rounded-3"
                            id="inputPertanyaan"
                            name="pertanyaan"
                            rows="4"
                            placeholder="Tuliskan pertanyaan Anda di sini..."
                        ></textarea>
                    </div>

                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <button
                            type="button"
                            id="btnKirimPertanyaan"
                            class="btn btn-primary px-5 py-2 rounded-pill"
                            style="cursor: pointer; opacity: 0.65; pointer-events: none;"
                            aria-disabled="true"
                            tabindex="-1"
                            title="Fitur pengiriman pertanyaan sedang dalam pengembangan"
                        >
                            <i class="bi bi-send me-2" aria-hidden="true"></i>
                            Kirim Pertanyaan
                        </button>

                        <span class="text-muted small">
                            <i class="bi bi-clock me-1" aria-hidden="true"></i>
                            Fitur pengiriman sedang dalam pengembangan
                        </span>
                    </div>
                </form>

            </div>
        </div>

    </div>
</section>

@endsection