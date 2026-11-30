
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
            position: relative;
            min-height: 100vh;
            width: 100%;
            background:
                linear-gradient(
                    135deg,
                    rgba(11, 31, 58, 0.68) 0%,
                    rgba(16, 48, 88, 0.58) 50%,
                    rgba(22, 74, 138, 0.50) 100%
                ),
                url('/images/bg_bgr.jpg') center center / cover no-repeat;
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

            background: rgba(11, 31, 58, 0.52);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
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
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 4px;
        }

        .form-control {
            width: 100%;
            height: 42px;
            padding: 10px 14px;
            font-size: 13px;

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
            margin-bottom: 20px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .captcha-question {
            color: #fff;
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 8px;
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
            font-size: 13px;
            font-weight: 600;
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

        .login-alert-error {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 16px;
            margin-bottom: 18px;
            background: #FFF1F2;
            border: 1px solid #FECDD3;
            border-left: 4px solid #FB2C36;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            color: #9F1239;
        }

        .login-alert-icon {
            flex-shrink: 0;
            width: 22px;
            height: 22px;
            color: #FB2C36;
            margin-top: 1px;
        }

        .login-alert-body {
            flex: 1;
            min-width: 0;
        }

        .login-alert-title {
            font-size: 14px;
            font-weight: 700;
            color: #9F1239;
            line-height: 1.4;
            margin-bottom: 2px;
        }

        .login-alert-message {
            font-size: 13.5px;
            color: #9F1239;
            line-height: 1.45;
        }

        .login-alert-close {
            flex-shrink: 0;
            background: transparent;
            border: none;
            padding: 2px;
            margin: -2px -2px 0 4px;
            color: #FB7185;
            cursor: pointer;
            line-height: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: color 0.15s ease;
        }

        .login-alert-close:hover {
            color: #E11D48;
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
            .auth-page {
                justify-content: center;
            }

            .btn-back-home {
                top: 16px;
                left: 16px;
            }

            .auth-panel {
                width: 100%;
                padding: 72px 25px 30px;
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
    <a href="{{ route('home') }}" class="btn-back-home" aria-label="Kembali ke Beranda">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="19" y1="12" x2="5" y2="12"></line>
            <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
        <span>Kembali ke Beranda</span>
    </a>

    <div class="auth-panel">
        <div class="auth-content">

            <h2 class="auth-title">Selamat Datang Kembali</h2>
            <p class="auth-subtitle">
                Silakan masuk menggunakan akun yang telah terdaftar.
            </p>

            <div id="auth-alerts">
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="login-alert-error" role="alert">
                        <svg class="login-alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                            <line x1="12" y1="9" x2="12" y2="13"></line>
                            <line x1="12" y1="17" x2="12.01" y2="17"></line>
                        </svg>
                        <div class="login-alert-body">
                            <div class="login-alert-title">Login Gagal</div>
                            <div class="login-alert-message">
                                @foreach ($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        </div>
                        <button type="button" class="login-alert-close" aria-label="Tutup notifikasi">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                <line x1="6" y1="6" x2="18" y2="18"></line>
                            </svg>
                        </button>
                    </div>
                @endif
            </div>

            <form id="login-form" action="{{ route('login.post') }}" method="POST" autocomplete="off" novalidate>
                @csrf

                <div class="form-group">
                    <label for="nik" class="form-label">NIK</label>
                    <input
                        type="text"
                        id="nik"
                        name="nik"
                        class="form-control"
                        placeholder="3201xxxxxxxxxxxx"
                        value="{{ old('nik') }}"
                        inputmode="numeric"
                        maxlength="16"
                        autocomplete="off"
                        required
                    >
                </div>

                <div class="form-group mb-0">
                    <label for="password" class="form-label">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Kata Sandi"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <div class="d-flex justify-content-end mt-1 mb-0">
                    <a href="#" class="auth-link">Lupa Password?</a>
                </div>

                <div class="form-group">
                    <label for="captcha_answer" class="form-label">CAPTCHA</label>

                    <div class="captcha-box" id="captcha-box">
                        <div class="captcha-question" id="captcha-question">
                            Berapa hasil dari {{ $captchaQuestion ?? '' }}?
                        </div>

                        <input
                            type="number"
                            id="captcha_answer"
                            name="captcha_answer"
                            class="form-control"
                            placeholder="Jawaban"
                            autocomplete="off"
                            required
                        >
                    </div>
                </div>

                <button
                    type="submit"
                    id="btn-login"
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

<script>
    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            window.location.reload();
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('login-form');
        const nikInput = document.getElementById('nik');
        const passwordInput = document.getElementById('password');
        const alertsContainer = document.getElementById('auth-alerts');
        const captchaInput = document.getElementById('captcha_answer');

        alertsContainer.addEventListener('click', function (e) {
            const closeBtn = e.target.closest('.login-alert-close');
            if (closeBtn) {
                const alertEl = closeBtn.closest('.login-alert-error');
                if (alertEl) {
                    alertEl.remove();
                }
            }
        });

        function showErrors(messages) {
            alertsContainer.innerHTML = '';

            const alertDiv = document.createElement('div');
            alertDiv.className = 'login-alert-error';
            alertDiv.setAttribute('role', 'alert');

            alertDiv.innerHTML =
                '<svg class="login-alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' +
                    '<path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>' +
                    '<line x1="12" y1="9" x2="12" y2="13"></line>' +
                    '<line x1="12" y1="17" x2="12.01" y2="17"></line>' +
                '</svg>';

            const bodyDiv = document.createElement('div');
            bodyDiv.className = 'login-alert-body';

            const titleDiv = document.createElement('div');
            titleDiv.className = 'login-alert-title';
            titleDiv.textContent = 'Login Gagal';

            const messageDiv = document.createElement('div');
            messageDiv.className = 'login-alert-message';

            messages.forEach(function (msg) {
                const item = document.createElement('div');
                item.textContent = msg;
                messageDiv.appendChild(item);
            });

            bodyDiv.appendChild(titleDiv);
            bodyDiv.appendChild(messageDiv);
            alertDiv.appendChild(bodyDiv);

            const closeBtn = document.createElement('button');
            closeBtn.type = 'button';
            closeBtn.className = 'login-alert-close';
            closeBtn.setAttribute('aria-label', 'Tutup notifikasi');
            closeBtn.innerHTML =
                '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' +
                    '<line x1="18" y1="6" x2="6" y2="18"></line>' +
                    '<line x1="6" y1="6" x2="18" y2="18"></line>' +
                '</svg>';

            alertDiv.appendChild(closeBtn);
            alertsContainer.appendChild(alertDiv);
        }

        function getClientLoginErrors() {
            const errors = [];
            const nikVal = nikInput ? nikInput.value.trim() : '';
            const passwordVal = passwordInput ? passwordInput.value : '';
            const captchaVal = captchaInput ? captchaInput.value.trim() : '';

            const isNikEmpty = !nikVal;
            const isPasswordEmpty = !passwordVal || passwordVal.trim() === '';

            if (isNikEmpty && isPasswordEmpty) {
                errors.push('Silakan isi NIK dan kata sandi Anda terlebih dahulu untuk melanjutkan.');
                return errors;
            }

            if (isNikEmpty) {
                errors.push('NIK wajib diisi.');
            } else if (!/^\d{10,16}$/.test(nikVal)) {
                errors.push('NIK harus terdiri dari 10 hingga 16 digit angka.');
            }

            if (isPasswordEmpty) {
                errors.push('Password wajib diisi.');
            }

            if (captchaVal === '') {
                errors.push('Jawaban CAPTCHA wajib diisi.');
            } else if (!/^-?\d+$/.test(captchaVal)) {
                errors.push('Jawaban CAPTCHA harus berupa angka.');
            }

            return errors;
        }

        form.addEventListener('submit', function (e) {
            const errors = getClientLoginErrors();
            if (errors.length > 0) {
                e.preventDefault();
                showErrors(errors);
            }
        });
    });
</script>

</body>
</html>
