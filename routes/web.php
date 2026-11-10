<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/seleksi', function () {
    return view('seleksi');
})->name('seleksi');

Route::get('/dasar-hukum', function () {
    return view('dasar-hukum');
})->name('dasar-hukum');

Route::get('/arsip', function () {
    return view('arsip');
})->name('arsip');

Route::get('/arsip-konten', function () {
    return view('arsip-konten');
})->name('arsip.konten');

Route::get('/arsip-detail', function () {
    return view('arsip-detail');
})->name('arsip.detail');

use App\Http\Controllers\AuthController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');