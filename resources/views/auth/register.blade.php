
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
            min-height: 100vh;
            display: flex;
            background:
                linear-gradient(rgba(15, 35, 48, .35), rgba(15, 35, 48, .45)),
                url('/images/bg-bogor4.jpg') center/cover no-repeat;
        }

        .auth-panel {
            width: 50%;
            min-height: 100vh;
            margin-left: auto;
            padding: 20px 6%;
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
            box-shadow: 0 0 0 2px rgba(255,255,255,.2);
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

        .alert {
            font-size: 11px;
            padding: 8px 12px;
        }

        @media (max-width: 768px) {
            .auth-panel {
                width: 100%;
                padding: 25px;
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

                <!-- Nama -->
                <div class="mb-2">
                    <label for="name" class="form-label">Nama lengkap</label>

                    <input
                        type="text"
                        class="form-control"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        autocomplete="name"
                        required
                    >
                </div>

                <!-- Email -->
                <div class="mb-2">
                    <label for="email" class="form-label">Email</label>

                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        required
                    >
                </div>

                <!-- Password -->
                <div class="mb-2">
                    <label for="password" class="form-label">Password</label>

                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <!-- Konfirmasi Password -->
                <div class="mb-2">
                    <label for="password_confirmation" class="form-label">
                        Konfirmasi password
                    </label>

                    <input
                        type="password"
                        class="form-control"
                        id="password_confirmation"
                        name="password_confirmation"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <!-- Syarat dan Ketentuan -->
                <div class="form-check">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        id="terms"
                        name="terms"
                        value="1"
                        required
                    >

                    <label class="form-check-label" for="terms">
                        Saya menyetujui syarat dan ketentuan pendaftaran.
                    </label>
                </div>

                <!-- Daftar -->
                <button type="submit" class="btn btn-register">
                    Daftar
                </button>

            </form>

        </div>
    </div>
</div>

</body>
</html>
