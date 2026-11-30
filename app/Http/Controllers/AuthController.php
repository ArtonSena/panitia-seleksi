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
    public function showLogin(Request $request)
    {
        // Pastikan sesi akun sebelumnya tidak terbawa saat mengakses halaman login
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        $this->generateCaptcha('login');

        return response()
            ->view('auth.login', [
                'captchaQuestion' => session('login_captcha_question'),
            ])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
    }

    // Membuat CAPTCHA matematika sederhana (angka 1-9)
    private function generateCaptcha(string $prefix = 'login'): void
    {
        $number1 = random_int(1, 9);
        $number2 = random_int(1, 9);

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
            "{$prefix}_captcha_answer" => $answer,
            "{$prefix}_captcha_question" => "$number1 $operator $number2",
        ]);
    }

    /**
     * Tambahkan validasi jawaban CAPTCHA ke validator terhadap nilai di session.
     */
    private function attachCaptchaValidation($validator, Request $request, string $prefix): void
    {
        $validator->after(function ($validator) use ($request, $prefix) {
            if ($validator->errors()->has('captcha_answer')) {
                return;
            }

            $captchaAnswer = session("{$prefix}_captcha_answer");
            $rawCaptcha = $request->input('captcha_answer');

            if (
                $captchaAnswer === null ||
                filter_var($rawCaptcha, FILTER_VALIDATE_INT) === false ||
                (int) $rawCaptcha !== (int) $captchaAnswer
            ) {
                $validator->errors()->add(
                    'captcha_answer',
                    'Jawaban CAPTCHA salah. Silakan coba lagi.'
                );
            }
        });
    }

    /**
     * Validasi input NIK, password, dan CAPTCHA saat login.
     */
    private function validateLoginRequest(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'nik' => ['required', 'regex:/^\d+$/', 'digits_between:10,16'],
            'password' => ['required', 'string'],
            'captcha_answer' => ['required', 'integer'],
        ], [
            'nik.required' => 'NIK wajib diisi.',
            'nik.regex' => 'NIK harus berupa angka.',
            'nik.digits_between' => 'NIK harus terdiri dari 10 hingga 16 digit angka.',
            'password.required' => 'Password wajib diisi.',
            'captcha_answer.required' => 'Jawaban CAPTCHA wajib diisi.',
            'captcha_answer.integer' => 'Jawaban CAPTCHA harus berupa angka.',
        ]);

        $this->attachCaptchaValidation($validator, $request, 'login');

        if (!$validator->fails()) {
            return ['fails' => false, 'errors' => []];
        }

        $nikEmpty = trim((string) $request->input('nik', '')) === '';
        $passwordEmpty = trim((string) $request->input('password', '')) === '';

        if ($nikEmpty && $passwordEmpty) {
            return [
                'fails' => true,
                'errors' => ['Silakan isi NIK dan kata sandi Anda terlebih dahulu untuk melanjutkan.'],
            ];
        }

        return [
            'fails' => true,
            'errors' => $validator->errors()->all(),
        ];
    }

    // Memproses login dan memeriksa CAPTCHA saat tombol login ditekan
    public function login(Request $request)
    {
        // Jangan sampai pengguna otomatis masuk menggunakan sesi atau akun sebelumnya
        if (Auth::check()) {
            Auth::logout();
        }

        $validation = $this->validateLoginRequest($request);

        if ($validation['fails']) {
            $this->generateCaptcha('login');

            return back()
                ->withErrors($validation['errors'])
                ->withInput($request->only('nik'));
        }

        // Hapus CAPTCHA sebelum proses autentikasi
        session()->forget([
            'login_captcha_answer',
            'login_captcha_question',
        ]);

        $nik = trim((string) $request->input('nik'));
        $password = (string) $request->input('password');

        // Pastikan autentikasi memverifikasi NIK dan password terhadap akun di database
        $user = User::where('nik', $nik)->first();

        if (
            $nik !== '' &&
            $password !== '' &&
            $user !== null &&
            Hash::check($password, $user->password) &&
            Auth::attempt(
                ['nik' => $nik, 'password' => $password],
                $request->boolean('remember')
            )
        ) {
            $request->session()->regenerate();

            if (Auth::user()?->isAdmin()) {
                return redirect()->intended(route('admin.index'));
            }

            return redirect()->intended(route('pelamar.beranda'));
        }

        // Jika login gagal, pastikan tidak ada sesi autentikasi dan buat CAPTCHA baru
        Auth::logout();
        $this->generateCaptcha('login');

        return back()
            ->withErrors([
                'nik' => 'NIK atau password tidak sesuai.',
            ])
            ->withInput($request->only('nik'));
    }

    // Menampilkan halaman registrasi
    public function showRegister()
    {
        $this->generateCaptcha('register');

        return response()
            ->view('auth.register', [
                'captchaQuestion' => session('register_captcha_question'),
            ])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
    }

    // Memproses registrasi
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'digits:16', 'unique:users,nik'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],
            'captcha_answer' => ['required', 'integer'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari 16 digit angka.',
            'nik.unique' => 'NIK sudah terdaftar.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password pendaftaran wajib diisi.',
            'password.confirmed' => 'Konfirmasi password pendaftaran tidak sesuai.',
            'captcha_answer.required' => 'Jawaban CAPTCHA wajib diisi.',
            'captcha_answer.integer' => 'Jawaban CAPTCHA harus berupa angka.',
        ]);

        $this->attachCaptchaValidation($validator, $request, 'register');

        if ($validator->fails()) {
            $this->generateCaptcha('register');

            return back()
                ->withErrors($validator)
                ->withInput($request->except('password', 'password_confirmation', 'captcha_answer'));
        }

        $validated = $validator->validated();

        session()->forget([
            'register_captcha_answer',
            'register_captcha_question',
        ]);

        // Simpan akun ke database
        User::create([
            'name' => $validated['name'],
            'nik' => $validated['nik'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'pelamar',
        ]);

        // Arahkan ke halaman login setelah registrasi
        return redirect()
            ->route('login')
            ->with(
                'success',
                'Pendaftaran berhasil. Silakan masuk menggunakan NIK dan password Anda.'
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
