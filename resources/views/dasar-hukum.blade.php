@extends('layouts.app')
@section('title', 'FAQ - Panitia Seleksi Pemerintah Kota Bogor')
@section('meta_description', 'Frequently Asked Questions (FAQ) seputar seleksi di Pemerintah Kota Bogor.')
@section('content')

<section class="py-4 py-md-5" aria-labelledby="faq-heading" style="background-color: #F8FAFC;">
    <div class="container">

        {{-- Header Card Pusat Bantuan --}}
        <div class="card border shadow-sm rounded-3 mb-3 bg-white">
            <div class="card-body p-4">
                <div class="text-uppercase fw-bold mb-1" style="font-size: 0.78rem; letter-spacing: 0.04em; color: #D97706;">
                    Pusat Bantuan
                </div>
                <h1 class="h3 fw-bold mb-1" id="faq-heading" style="color: #0B1F3A;">
                    Pertanyaan yang Sering Diajukan
                </h1>
                <p class="text-muted mb-2" style="font-size: 0.94rem;">
                    Informasi ringkas seputar akun pelamar, proses pendaftaran, dan pengumuman hasil seleksi.
                </p>
                <ul class="text-muted mb-0 ps-3" style="font-size: 0.9rem;">
                    <li>Langkah membuat Akun Pelamar dan aktivasi</li>
                    <li>Cara mengajukan lamaran dan mengunggah dokumen</li>
                    <li>Status seleksi, pengumuman, dan bantuan lupa kata sandi</li>
                </ul>
            </div>
        </div>

        {{-- Bagian FAQ --}}
        <div class="accordion rounded-3 overflow-hidden shadow-sm border" id="accordionFAQ">

            {{-- Item 1 (Terbuka Default) --}}
            <div class="accordion-item border-0 border-bottom">
                <h2 class="accordion-header" id="headingOne">
                    <button
                        class="accordion-button fw-medium"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapseOne"
                        aria-expanded="true"
                        aria-controls="collapseOne"
                    >
                        Apa itu portal seleksi BUMD?
                    </button>
                </h2>

                <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionFAQ">
                    <div class="accordion-body text-secondary bg-white border-top">
                        <p class="mb-0">
                            Portal ini adalah laman resmi Panitia Seleksi BUMD Kota Bogor untuk informasi, pendaftaran,
                            dan pengajuan lamaran pada seleksi jabatan. Semua pelamar wajib membuat Akun Pelamar sebelum mendaftar.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Item 2 --}}
            <div class="accordion-item border-0 border-bottom">
                <h2 class="accordion-header" id="headingTwo">
                    <button
                        class="accordion-button collapsed fw-medium"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapseTwo"
                        aria-expanded="false"
                        aria-controls="collapseTwo"
                    >
                        Bagaimana cara membuat Akun Pelamar?
                    </button>
                </h2>

                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                    <div class="accordion-body text-secondary bg-white border-top">
                        <p class="mb-0">
                            Klik menu <a href="{{ route('register') }}" class="text-primary fw-medium">Daftar</a> pada bagian atas halaman,
                            lalu lengkapi data pendaftaran (NIK, nama lengkap, alamat email, kata sandi, dan verifikasi keamanan).
                            Setelah akun berhasil dibuat, Anda dapat langsung masuk melalui halaman
                            <a href="{{ route('login') }}" class="text-primary fw-medium">Masuk</a>.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Item 3 --}}
            <div class="accordion-item border-0 border-bottom">
                <h2 class="accordion-header" id="headingThree">
                    <button
                        class="accordion-button collapsed fw-medium"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapseThree"
                        aria-expanded="false"
                        aria-controls="collapseThree"
                    >
                        Saya sudah punya akun, bagaimana mengajukan lamaran?
                    </button>
                </h2>

                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                    <div class="accordion-body text-secondary bg-white border-top">
                        <p class="mb-0">
                            Masuk ke akun Anda melalui halaman <a href="{{ route('login') }}" class="text-primary fw-medium">Masuk</a>,
                            lengkapi data diri pada menu <strong>Profil Saya</strong>, kemudian buka menu <strong>Registrasi</strong>
                            untuk memilih formasi jabatan yang tersedia, mengunggah dokumen persyaratan, dan menyimpan lamaran.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Item 4 --}}
            <div class="accordion-item border-0 border-bottom">
                <h2 class="accordion-header" id="headingFour">
                    <button
                        class="accordion-button collapsed fw-medium"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapseFour"
                        aria-expanded="false"
                        aria-controls="collapseFour"
                    >
                        Dokumen apa saja yang harus diunggah?
                    </button>
                </h2>

                <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                    <div class="accordion-body text-secondary bg-white border-top">
                        <p class="mb-0">
                            Jenis dokumen persyaratan disesuaikan dengan masing-masing jabatan yang dilamar (daftar rincian dan
                            templat dokumen jika tersedia dapat dilihat langsung pada tahap unggah berkas di menu <strong>Registrasi</strong>).
                            Anda juga dapat menyiapkan dokumen pribadi terlebih dahulu di menu <strong>Dokumen</strong> setelah masuk.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Item 5 --}}
            <div class="accordion-item border-0 border-bottom">
                <h2 class="accordion-header" id="headingFive">
                    <button
                        class="accordion-button collapsed fw-medium"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapseFive"
                        aria-expanded="false"
                        aria-controls="collapseFive"
                    >
                        Bagaimana memantau status seleksi dan pengumuman?
                    </button>
                </h2>

                <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                    <div class="accordion-body text-secondary bg-white border-top">
                        <p class="mb-0">
                            Informasi pengumuman resmi, tahapan, dan jadwal seleksi dapat dipantau secara berkala melalui halaman
                            <a href="{{ route('seleksi') }}" class="text-primary fw-medium">Pengumuman</a>. Pengumuman periode
                            sebelumnya yang telah berakhir dapat diakses melalui halaman
                            <a href="{{ route('arsip') }}" class="text-primary fw-medium">Arsip</a>.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Item 6 --}}
            <div class="accordion-item border-0 border-bottom">
                <h2 class="accordion-header" id="headingSix">
                    <button
                        class="accordion-button collapsed fw-medium"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapseSix"
                        aria-expanded="false"
                        aria-controls="collapseSix"
                    >
                        Tidak bisa membuka PDF di handphone?
                    </button>
                </h2>

                <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                    <div class="accordion-body text-secondary bg-white border-top">
                        <p class="mb-0">
                            Pastikan perangkat Anda memiliki aplikasi pembaca PDF (seperti Google Drive PDF Viewer atau Adobe Acrobat Reader)
                            serta koneksi internet yang stabil. Jika dokumen tidak langsung tampil di browser, unduh file PDF melalui tombol
                            unduh pada halaman detail pengumuman lalu buka dari folder Unduhan perangkat Anda.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Item 7 --}}
            <div class="accordion-item border-0 border-bottom">
                <h2 class="accordion-header" id="headingSeven">
                    <button
                        class="accordion-button collapsed fw-medium"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapseSeven"
                        aria-expanded="false"
                        aria-controls="collapseSeven"
                    >
                        Bagaimana jika lupa kata sandi atau butuh bantuan?
                    </button>
                </h2>

                <div id="collapseSeven" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                    <div class="accordion-body text-secondary bg-white border-top">
                        <p class="mb-0">
                            Apabila lupa kata sandi atau mengalami kendala teknis terkait akun pelamar, silakan hubungi Panitia Seleksi
                            melalui kontak resmi yang tertera pada bagian bawah halaman agar admin dapat membantu pengaturan ulang kata sandi Anda.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Item 8 --}}
            <div class="accordion-item border-0">
                <h2 class="accordion-header" id="headingEight">
                    <button
                        class="accordion-button collapsed fw-medium"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapseEight"
                        aria-expanded="false"
                        aria-controls="collapseEight"
                    >
                        Apa manfaat membuat akun lebih awal?
                    </button>
                </h2>

                <div id="collapseEight" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                    <div class="accordion-body text-secondary bg-white border-top">
                        <p class="mb-0">
                            Dengan membuat akun lebih awal, Anda dapat melengkapi data profil dan menyimpan dokumen persyaratan di menu
                            <strong>Dokumen</strong> terlebih dahulu. Ketika formasi jabatan dibuka, proses pengajuan lamaran menjadi lebih cepat
                            karena berkas tersimpan dapat langsung dipilih.
                        </p>
                    </div>
                </div>
            </div>

        </div>

        {{-- Form Pertanyaan dari Pengunjung, dipindahkan ke bawah FAQ --}}
        <div id="punya-pertanyaan" class="card border-0 shadow-sm rounded-4 mt-5 mb-5">
            <div class="card-body p-4 p-md-5">

                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="d-flex align-items-center justify-content-center flex-shrink-0" style="width:40px;height:40px;">
                        <i class="bi bi-chat-dots-fill fs-2" style="color: #164A8A;" aria-hidden="true"></i>
                    </div>

                    <div>
                        <h2 class="h5 fw-bold mb-0" style="color: #0B1F3A;">Punya Pertanyaan?</h2>
                        <p class="text-muted small mb-0">
                            Tulis pertanyaan Anda dan akan kami jawab secepatnya.
                        </p>
                    </div>
                </div>

                @if (session('pertanyaan_success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
                        <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>
                        {{ session('pertanyaan_success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                <form id="formPertanyaan" method="POST" action="{{ route('pertanyaan.store') }}" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="inputNama" class="form-label fw-medium small">
                            Nama Lengkap <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            class="form-control rounded-3 @error('nama') is-invalid @enderror"
                            id="inputNama"
                            name="nama"
                            value="{{ old('nama') }}"
                            placeholder="Masukkan nama lengkap Anda"
                            autocomplete="name"
                            required
                        >
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="inputEmail" class="form-label fw-medium small">
                            Alamat Email <span class="text-danger">*</span>
                        </label>

                        <input
                            type="email"
                            class="form-control rounded-3 @error('email') is-invalid @enderror"
                            id="inputEmail"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="contoh@email.com"
                            autocomplete="email"
                            required
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="inputPertanyaan" class="form-label fw-medium small">
                            Pertanyaan Anda <span class="text-danger">*</span>
                        </label>

                        <textarea
                            class="form-control rounded-3 @error('pertanyaan') is-invalid @enderror"
                            id="inputPertanyaan"
                            name="pertanyaan"
                            rows="4"
                            placeholder="Tuliskan pertanyaan Anda di sini..."
                            required
                        >{{ old('pertanyaan') }}</textarea>
                        @error('pertanyaan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <button
                            type="submit"
                            id="btnKirimPertanyaan"
                            class="btn btn-primary px-5 py-2 rounded-pill fw-semibold"
                        >
                            <i class="bi bi-send me-2" aria-hidden="true"></i>
                            Kirim Pertanyaan
                        </button>
                    </div>
                </form>

            </div>
        </div>

    </div>
</section>

@endsection