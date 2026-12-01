<?php

use App\Http\Controllers\Admin\JabatanController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\LamaranController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\PengumumanDetailController;
use App\Http\Controllers\Admin\PersyaratanController;
use App\Http\Controllers\Admin\PertanyaanController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Pelamar\BerandaController;
use App\Http\Controllers\Pelamar\DokumenController;
use App\Http\Controllers\Pelamar\ProfilController;
use App\Http\Controllers\Pelamar\RegistrasiController;
use App\Http\Controllers\Pelamar\StatusController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/seleksi', [HomeController::class, 'seleksi'])->name('seleksi');

Route::get('/dasar-hukum', function () {
    return view('dasar-hukum');
})->name('dasar-hukum');

Route::post('/pertanyaan', [HomeController::class, 'storePertanyaan'])->name('pertanyaan.store');

Route::get('/arsip', [HomeController::class, 'arsip'])->name('arsip');

Route::get('/arsip-konten', function () {
    return view('arsip-konten');
})->name('arsip.konten');

Route::get('/arsip-detail', function () {
    return view('arsip-detail');
})->name('arsip.detail');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth', 'role:pelamar'])->group(function () {
    Route::get('/beranda', [BerandaController::class, 'index'])->name('pelamar.beranda');
    Route::get('/profil-saya', [ProfilController::class, 'index'])->name('pelamar.profil');
    Route::get('/profil-saya/edit', [ProfilController::class, 'edit'])->name('pelamar.profil.edit');
    Route::put('/profil-saya', [ProfilController::class, 'update'])->name('pelamar.profil.update');

    Route::get('/registrasi', [RegistrasiController::class, 'index'])->name('pelamar.registrasi.index');
    Route::get('/registrasi/jabatan', [RegistrasiController::class, 'jabatan'])->name('pelamar.registrasi.jabatan');
    Route::post('/registrasi/jabatan', [RegistrasiController::class, 'selectJabatan'])->name('pelamar.registrasi.jabatan.select');
    Route::get('/registrasi/berkas', [RegistrasiController::class, 'berkas'])->name('pelamar.registrasi.berkas');
    Route::post('/registrasi/berkas/simpan', [RegistrasiController::class, 'saveBerkas'])->name('pelamar.registrasi.berkas.save');
    Route::put('/registrasi/berkas/file/{lamaranDokumen}', [RegistrasiController::class, 'updateBerkasItem'])->name('pelamar.registrasi.berkas.update');
    Route::delete('/registrasi/berkas/file/{lamaranDokumen}', [RegistrasiController::class, 'destroyBerkasItem'])->name('pelamar.registrasi.berkas.destroy');
    Route::post('/registrasi/berkas/tambahan', [RegistrasiController::class, 'storeTambahan'])->name('pelamar.registrasi.berkas.tambahan');
    Route::delete('/registrasi/berkas/tambahan/{lamaranDokumen}', [RegistrasiController::class, 'destroyTambahan'])->name('pelamar.registrasi.berkas.tambahan.destroy');
    Route::get('/registrasi/template/{persyaratan}', [RegistrasiController::class, 'downloadTemplate'])->name('pelamar.registrasi.template');
    Route::get('/registrasi/berkas/file/{lamaranDokumen}', [RegistrasiController::class, 'downloadBerkas'])->name('pelamar.registrasi.berkas.file');
    Route::get('/registrasi/review', [RegistrasiController::class, 'review'])->name('pelamar.registrasi.review');
    Route::post('/registrasi/review/kirim', [RegistrasiController::class, 'submit'])->name('pelamar.registrasi.submit');

    Route::get('/dokumen', [DokumenController::class, 'index'])->name('pelamar.dokumen.index');
    Route::post('/dokumen', [DokumenController::class, 'store'])->name('pelamar.dokumen.store');
    Route::put('/dokumen/{pelamarDokumen}', [DokumenController::class, 'update'])->name('pelamar.dokumen.update');
    Route::delete('/dokumen/{pelamarDokumen}', [DokumenController::class, 'destroy'])->name('pelamar.dokumen.destroy');
    Route::get('/dokumen/{pelamarDokumen}/lihat', [DokumenController::class, 'download'])->name('pelamar.dokumen.lihat');

    Route::get('/status', [StatusController::class, 'index'])->name('pelamar.status.index');
    Route::post('/status/{lamaran}/kirim-perbaikan', [StatusController::class, 'kirimPerbaikan'])->name('pelamar.status.perbaikan');
});

Route::get('/pengumuman/{pengumumanDetail}', [HomeController::class, 'showPengumuman'])->name('pengumuman.detail');
Route::get('/pengumuman/{pengumumanDetail}/unduh-pdf', [HomeController::class, 'downloadPengumumanPdf'])->name('pengumuman.pdf');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [PengumumanController::class, 'home'])->name('index');

    Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');
    Route::get('/pengumuman/tambah', [PengumumanController::class, 'create'])->name('pengumuman.create');
    Route::post('/pengumuman', [PengumumanController::class, 'store'])->name('pengumuman.store');
    Route::get('/pengumuman/{pengumuman}/edit', [PengumumanController::class, 'edit'])->name('pengumuman.edit');
    Route::put('/pengumuman/{pengumuman}', [PengumumanController::class, 'update'])->name('pengumuman.update');
    Route::delete('/pengumuman/{pengumuman}', [PengumumanController::class, 'destroy'])->name('pengumuman.destroy');

    Route::get('/pengumuman-detail', [PengumumanDetailController::class, 'index'])->name('pengumuman-detail.index');
    Route::get('/pengumuman-detail/tambah', [PengumumanDetailController::class, 'create'])->name('pengumuman-detail.create');
    Route::post('/pengumuman-detail', [PengumumanDetailController::class, 'store'])->name('pengumuman-detail.store');
    Route::get('/pengumuman-detail/{pengumumanDetail}/edit', [PengumumanDetailController::class, 'edit'])->name('pengumuman-detail.edit');
    Route::put('/pengumuman-detail/{pengumumanDetail}', [PengumumanDetailController::class, 'update'])->name('pengumuman-detail.update');
    Route::delete('/pengumuman-detail/{pengumumanDetail}', [PengumumanDetailController::class, 'destroy'])->name('pengumuman-detail.destroy');
    Route::get('/pengumuman-detail/{pengumumanDetail}/unduh', [PengumumanDetailController::class, 'download'])->name('pengumuman-detail.download');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::put('/users/{user}/password', [UserController::class, 'updatePassword'])->name('users.password');

    Route::get('/jabatan', [JabatanController::class, 'index'])->name('jabatan.index');
    Route::get('/jabatan/create', [JabatanController::class, 'create'])->name('jabatan.create');
    Route::post('/jabatan', [JabatanController::class, 'store'])->name('jabatan.store');
    Route::get('/jabatan/{jabatan}/edit', [JabatanController::class, 'edit'])->name('jabatan.edit');
    Route::put('/jabatan/{jabatan}', [JabatanController::class, 'update'])->name('jabatan.update');
    Route::patch('/jabatan/{jabatan}/status', [JabatanController::class, 'updateStatus'])->name('jabatan.status');
    Route::delete('/jabatan/{jabatan}', [JabatanController::class, 'destroy'])->name('jabatan.destroy');

    Route::get('/persyaratan', [PersyaratanController::class, 'index'])->name('persyaratan.index');
    Route::post('/persyaratan/{jabatan}', [PersyaratanController::class, 'store'])->name('persyaratan.store');
    Route::post('/persyaratan/{jabatan}/upload-template', [PersyaratanController::class, 'uploadTemplate'])->name('persyaratan.upload-template');
    Route::get('/persyaratan/{persyaratan}/edit', [PersyaratanController::class, 'edit'])->name('persyaratan.edit');
    Route::put('/persyaratan/{persyaratan}', [PersyaratanController::class, 'update'])->name('persyaratan.update');
    Route::delete('/persyaratan/{persyaratan}', [PersyaratanController::class, 'destroy'])->name('persyaratan.destroy');
    Route::get('/persyaratan/{persyaratan}/template', [PersyaratanController::class, 'downloadTemplate'])->name('persyaratan.template');

    Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
    Route::get('/jadwal/create', [JadwalController::class, 'create'])->name('jadwal.create');
    Route::post('/jadwal', [JadwalController::class, 'store'])->name('jadwal.store');
    Route::get('/jadwal/{jadwal}/edit', [JadwalController::class, 'edit'])->name('jadwal.edit');
    Route::put('/jadwal/{jadwal}', [JadwalController::class, 'update'])->name('jadwal.update');
    Route::delete('/jadwal/{jadwal}', [JadwalController::class, 'destroy'])->name('jadwal.destroy');

    Route::get('/pertanyaan', [PertanyaanController::class, 'index'])->name('pertanyaan.index');
    Route::patch('/pertanyaan/{pertanyaan}', [PertanyaanController::class, 'update'])->name('pertanyaan.update');
    Route::delete('/pertanyaan/{pertanyaan}', [PertanyaanController::class, 'destroy'])->name('pertanyaan.destroy');

    Route::get('/lamaran', [LamaranController::class, 'index'])->name('lamaran.index');
    Route::patch('/lamaran/{lamaran}/status', [LamaranController::class, 'updateStatus'])->name('lamaran.status');
    Route::get('/lamaran/{lamaran}/dokumen', [LamaranController::class, 'dokumen'])->name('lamaran.dokumen');
    Route::patch('/lamaran/dokumen/{lamaranDokumen}', [LamaranController::class, 'updateDokumenStatus'])->name('lamaran.dokumen.update');
    Route::get('/lamaran/dokumen/{lamaranDokumen}/file', [LamaranController::class, 'viewDokumenFile'])->name('lamaran.dokumen.file');
});