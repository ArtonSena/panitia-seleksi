<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Panitia Seleksi BUMD Kota Bogor</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
        }

        .auth-page {
            position: relative;
            min-height: 100vh;
            display: flex;
            background:
                linear-gradient(
                    135deg,
                    rgba(11, 31, 58, 0.68) 0%,
                    rgba(16, 48, 88, 0.58) 50%,
                    rgba(22, 74, 138, 0.50) 100%
                ),
                url('/images/bg_bgr.jpg') center/cover no-repeat;
        }

        .auth-panel {
            width: 50%;
            min-height: 100vh;
            margin-left: auto;
            padding: 20px 6%;
            display: flex;
            justify-content: center;
            align-items: center;
            background: rgba(11, 31, 58, 0.52);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
        }

        .auth-content {
            width: 100%;
            max-width: 440px;
        }

        .auth-title {
            color: white;
            font-size: 23px;
            font-weight: 600;
            text-align: center;
            margin-bottom: 3px;
        }

        .auth-subtitle {
            color: white;
            font-size: 10px;
            text-align: center;
            margin-bottom: 22px;
        }

        .form-label {
            color: white;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 4px;
        }

        .form-control {
            height: 38px;
            border: none;
            border-radius: 8px;
            background: rgba(255, 255, 255, .22);
            color: white;
            font-size: 13px;
            padding: 8px 12px;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, .32);
            color: white;
            box-shadow: 0 0 0 2px rgba(255, 255, 255, .2);
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, .7);
        }

        .captcha-box {
            padding: 12px 14px;
            margin-bottom: 14px;
            border-radius: 8px;
            background: rgba(255, 255, 255, .18);
            border: 1px solid rgba(255, 255, 255, .2);
        }

        .captcha-question {
            color: white;
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .form-check {
            margin-top: 12px;
            margin-bottom: 20px;
            padding-left: 0;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .form-check-input {
            width: 19px;
            height: 19px;
            min-width: 19px;
            margin: 2px 0 0 0 !important;
            flex-shrink: 0;
            cursor: pointer;
        }

        .form-check-label {
            color: white;
            font-size: 13px;
            font-weight: 500;
            line-height: 1.6;
            cursor: pointer;
        }

        .btn-register {
            width: 100%;
            height: 40px;
            border: none;
            border-radius: 8px;
            background: white;
            color: #111;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-register:hover {
            background: #eeeeee;
        }

        .auth-link {
            color: #fff;
            text-decoration: none;
            font-size: 13px;
        }

        .auth-link:hover {
            text-decoration: underline;
        }

        .auth-footer {
            margin-top: 18px;
            color: #fff;
            font-size: 13px;
            text-align: center;
        }

        .alert {
            font-size: 11px;
            padding: 8px 12px;
        }

        .btn-back-home {
            position: absolute;
            top: 24px;
            left: 28px;
            z-index: 10;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: rgba(255, 255, 255, 0.95);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(15, 35, 48, 0.45);
            border: 1px solid rgba(255, 255, 255, 0.28);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            transition: background 0.2s ease, transform 0.2s ease, color 0.2s ease;
        }

        .btn-back-home:hover {
            color: #fff;
            background: rgba(15, 35, 48, 0.65);
            transform: translateX(-2px);
        }

        @media (max-width: 768px) {
            .btn-back-home {
                top: 16px;
                left: 16px;
            }

            .auth-panel {
                width: 100%;
                padding: 72px 25px 25px;
                background: rgba(80, 101, 115, .72);
            }

            .auth-content {
                max-width: 430px;
            }
        }
    </style>
</head>

<body>

    <div class="auth-page">
        <a href="{{ route('home') }}" class="btn-back-home" aria-label="Kembali ke Beranda">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            <span>Kembali ke Beranda</span>
        </a>

        <div class="auth-panel">
            <div class="auth-content">

                <h1 class="auth-title">Buat Akun Pendaftaran</h1>

                <p class="auth-subtitle">
                    Silakan lengkapi data untuk membuat akun.
                </p>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('register.post') }}">
                    @csrf

                    <!-- Nama Lengkap -->
                    <div class="mb-2">
                        <label for="name" class="form-label">Nama Lengkap</label>

                        <input type="text" class="form-control" id="name" name="name"
                            value="{{ old('name') }}" placeholder="Nama Sesuai KTP" autocomplete="name" required>
                    </div>

                    <!-- NIK -->
                    <div class="mb-2">
                        <label for="nik" class="form-label">NIK</label>

                        <input type="text" class="form-control" id="nik" name="nik"
                            value="{{ old('nik') }}" inputmode="numeric" maxlength="16" pattern="\d{16}"
                            placeholder="16 digit NIK" autocomplete="off" required>
                    </div>

                    <!-- Email -->
                    <div class="mb-2">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                            value="{{ old('email') }}" placeholder="email@contoh.go.id" autocomplete="email" required>
                    </div>

                    <!-- Password Pendaftaran -->
                    <div class="mb-2">
                        <label for="password" class="form-label">Password Pendaftaran</label>

                        <input type="password" class="form-control" id="password" name="password"
                            placeholder="Masukkan Password" autocomplete="new-password" required>
                    </div>

                    <!-- Konfirmasi Password Pendaftaran -->
                    <div class="mb-2">
                        <label for="password_confirmation" class="form-label">
                            Konfirmasi Password Pendaftaran
                        </label>

                        <input type="password" class="form-control" id="password_confirmation"
                            name="password_confirmation" placeholder="Konfirmasi Password" autocomplete="new-password" required>
                    </div>

                    <!-- CAPTCHA -->
                    <div class="mb-2">
                        <label for="captcha_answer" class="form-label">CAPTCHA</label>

                        <div class="captcha-box">
                            <div class="captcha-question">
                                Berapa hasil dari {{ $captchaQuestion ?? '' }}?
                            </div>

                            <input type="number" class="form-control" id="captcha_answer" name="captcha_answer"
                                placeholder="Masukkan jawaban" autocomplete="off" required>
                        </div>
                    </div>


                    <!-- Daftar -->
                    <button type="submit" class="btn btn-register">
                        Daftar
                    </button>

                </form>

                <div class="auth-footer">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="auth-link fw-bold">
                        Masuk
                    </a>
                </div>

            </div>
        </div>
    </div>

</body>

</html>
