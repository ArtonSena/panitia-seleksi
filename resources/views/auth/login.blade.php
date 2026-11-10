
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Panitia Seleksi BUMD Kota Bogor</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
        }

        .auth-page {
            min-height: 100vh;
            width: 100%;
            background:
                linear-gradient(rgba(15, 35, 48, .35), rgba(15, 35, 48, .45)),
                url('/images/bg-bogor4.jpg') center center / cover no-repeat;
            display: flex;
            justify-content: flex-end;
        }

        .auth-panel {
            width: 50%;
            min-height: 100vh;
            padding: 30px 6%;
            display: flex;
            justify-content: center;
            align-items: center;

            background: rgba(133, 151, 163, .48);
            backdrop-filter: blur(3px);
            -webkit-backdrop-filter: blur(3px);
        }

        .auth-content {
            width: 100%;
            max-width: 440px;
        }

        .auth-title {
            color: #fff;
            font-size: 30px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .auth-subtitle {
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
            margin-bottom: 28px;
        }

        .form-label {
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .form-control {
            width: 100%;
            height: 42px;
            padding: 10px 14px;

            color: #fff;
            background: rgba(255, 255, 255, 0.28);

            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 9px;

            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);

            box-shadow: none;
            outline: none;
        }

        .form-control:focus {
            color: #fff;
            background: rgba(255, 255, 255, 0.32);
            border-color: rgba(255, 255, 255, 0.5);
            box-shadow: none;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .form-control:-webkit-autofill,
        .form-control:-webkit-autofill:hover,
        .form-control:-webkit-autofill:focus {
            -webkit-text-fill-color: #fff;
            transition: background-color 9999s ease-in-out 0s;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .captcha-box {
            padding: 15px;
            margin-top: 22px;
            margin-bottom: 20px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .captcha-question {
            color: #fff;
            font-weight: 700;
            font-size: 15px;
            margin-bottom: 12px;
        }

        .captcha-success {
            color: #fff;
            background: rgba(25, 135, 84, 0.65);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            padding: 11px 13px;
            font-size: 14px;
            margin-bottom: 18px;
        }

        .btn-verify {
            height: 42px;
            padding: 0 18px;
            color: #fff;
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 8px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-verify:hover {
            color: #263746;
            background: #fff;
        }

        .btn-login {
            width: 100%;
            height: 46px;
            margin-top: 8px;
            color: #263746;
            background: #fff;
            border: none;
            border-radius: 9px;
            font-size: 15px;
            font-weight: 700;
            transition: 0.2s;
        }

        .btn-login:hover {
            background: rgba(255, 255, 255, 0.85);
            transform: translateY(-1px);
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
            margin-top: 22px;
            color: #fff;
            font-size: 13px;
            text-align: center;
        }

        .alert {
            font-size: 14px;
            border-radius: 8px;
        }

        @media (max-width: 768px) {
            .auth-page {
                justify-content: center;
            }

            .auth-panel {
                width: 100%;
                padding: 30px 25px;
                background: rgba(133, 151, 163, .48);
                backdrop-filter: blur(3px);
                -webkit-backdrop-filter: blur(3px);
            }

            .auth-title {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

<div class="auth-page">
    <div class="auth-panel">
        <div class="auth-content">

            <h2 class="auth-title">Selamat Datang Kembali</h2>
            <p class="auth-subtitle">
                Silakan masuk menggunakan akun yang telah terdaftar.
            </p>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        placeholder="Masukkan email"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <div class="d-flex justify-content-end mb-3">
                    <a href="#" class="auth-link">Lupa Password?</a>
                </div>

                <div class="captcha-box">
                    @if (!empty($captchaVerified))
                        <div class="captcha-success">
                            <strong>✓ Verifikasi berhasil!</strong>
                            <div>Silakan tekan tombol Log In.</div>
                        </div>
                    @else
                        <label class="form-label">Verifikasi CAPTCHA</label>

                        <div class="captcha-question">
                            Berapa hasil dari {{ $captchaQuestion ?? '' }}?
                        </div>

                        <div class="d-flex gap-2">
                            <input
                                type="number"
                                name="captcha_answer"
                                class="form-control"
                                placeholder="Jawaban"
                                required
                            >

                            <button
                                type="submit"
                                name="action"
                                value="verify"
                                class="btn-verify"
                                formnovalidate
                            >
                                Verifikasi
                            </button>
                        </div>
                    @endif
                </div>

                <button
                    type="submit"
                    name="action"
                    value="login"
                    class="btn-login"
                >
                    Log In
                </button>
            </form>

            <div class="auth-footer">
                Belum memiliki akun?
                <a href="{{ route('register') }}" class="auth-link fw-bold">
                    Daftar sekarang
                </a>
            </div>

        </div>
    </div>
</div>

</body>
</html>
