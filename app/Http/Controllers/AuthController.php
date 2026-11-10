<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        // Pertahankan hasil verifikasi hanya ketika kembali
        // dari tombol Verify melalui redirect.
        if (
            !session('captcha_verified') ||
            !session()->has('captcha_verified_display')
        ) {
            $this->generateCaptcha();
        }

        return view('auth.login', [
            'captchaQuestion' => session('captcha_question'),
            'captchaVerified' => session('captcha_verified_display', false),
        ]);
    }

    // Membuat CAPTCHA matematika
    private function generateCaptcha()
    {
        $number1 = random_int(1, 20);
        $number2 = random_int(1, 20);

        $operator = random_int(0, 1) === 0 ? '+' : '-';

        if ($operator === '+') {
            $answer = $number1 + $number2;
        } else {
            // Pastikan hasil pengurangan tidak negatif
            if ($number1 < $number2) {
                [$number1, $number2] = [$number2, $number1];
            }

            $answer = $number1 - $number2;
        }

        session([
            'captcha_answer' => $answer,
            'captcha_question' => "$number1 $operator $number2",
            'captcha_verified' => false,
        ]);

        session()->forget('captcha_verified_display');
    }

    // Memproses login dan verifikasi CAPTCHA
    public function login(Request $request)
    {
        $action = $request->input('action', 'login');

        // =====================================
        // VERIFIKASI CAPTCHA
        // =====================================
        if ($action === 'verify') {

            $validator = Validator::make($request->all(), [
                'captcha_answer' => ['required', 'integer'],
            ], [
                'captcha_answer.required' => 'Jawaban CAPTCHA wajib diisi.',
                'captcha_answer.integer' => 'Jawaban CAPTCHA harus berupa angka.',
            ]);

            if ($validator->fails()) {
                return back()
                    ->withErrors($validator)
                    ->withInput($request->only('email'));
            }

            $captchaAnswer = session('captcha_answer');

            // Periksa jawaban CAPTCHA
            if (
                $captchaAnswer === null ||
                (int) $request->captcha_answer !== (int) $captchaAnswer
            ) {
                $this->generateCaptcha();

                return back()
                    ->withErrors([
                        'captcha_answer' => 'Jawaban CAPTCHA salah. Silakan coba lagi.'
                    ])
                    ->withInput($request->only('email'));
            }

            // CAPTCHA berhasil diverifikasi
            session([
                'captcha_verified' => true,
            ]);

            // Hapus jawaban lama agar tidak digunakan kembali
            session()->forget('captcha_answer');

            return back()
                ->with('captcha_verified_display', true)
                ->with('success', 'Verifikasi berhasil. Silakan tekan Log In.');
        }

        // =====================================
        // PROSES LOGIN
        // =====================================

        // Cegah login jika CAPTCHA belum diverifikasi
        if (!session('captcha_verified')) {
            return back()
                ->withErrors([
                    'captcha_answer' => 'Silakan verifikasi CAPTCHA terlebih dahulu.'
                ])
                ->withInput($request->only('email'));
        }

        // Validasi email dan password
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Hapus status CAPTCHA sebelum proses autentikasi
        session()->forget([
            'captcha_answer',
            'captcha_question',
            'captcha_verified',
            'captcha_verified_display',
        ]);

        // Periksa akun pengguna
        if (Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            $request->session()->regenerate();

            return redirect()->intended(route('home'));
        }

        // Jika login gagal, buat CAPTCHA baru
        $this->generateCaptcha();

        return back()
            ->withErrors([
                'email' => 'Email atau password tidak sesuai.'
            ])
            ->withInput($request->only('email'));
    }

    // Menampilkan halaman registrasi
    public function showRegister()
    {
        return view('auth.register');
    }

    // Memproses registrasi
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email'
            ],

            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults()
            ],

            'terms' => ['accepted'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
            'terms.accepted' => 'Anda harus menyetujui syarat dan ketentuan.',
        ]);

        // Simpan akun ke database
        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Arahkan ke halaman login setelah registrasi
        return redirect()
            ->route('login')
            ->with(
                'success',
                'Pendaftaran berhasil. Silakan masuk menggunakan akun Anda.'
            );
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
