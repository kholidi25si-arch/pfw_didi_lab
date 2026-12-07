<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik (tanpa login)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

Route::get('/mahasiswa', function () {
    return 'Hallo Mahasiswa';
});

Route::get('/pcr', function () {
    return 'Aku mahasiswa politeknik caltex riau';
});

Route::get('/mahasiswa/detail', function () {
    return '<h1>selamat datang</h1><h2>INI ADALAH DETAIL MAHASISWA</h2>';
});

Route::get('/mahasiswa/profil', function () {
    return '<h1>selamat datang</h1><h2>INI ADALAH PROFIL MAHASISWA</h2>';
});

Route::get('/about', function () {
    return view('halaman-about');
});

Route::get('/home', [HomeController::class, 'index']);

Route::get('/question', [QuestionController::class, 'index'])
    ->name('question.index');

Route::post('/question/store', [QuestionController::class, 'store'])
    ->name('question.store');

/*
|--------------------------------------------------------------------------
| Authentication (login & logout)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('auth.logout');

/*
|--------------------------------------------------------------------------
| Halaman yang wajib login
|--------------------------------------------------------------------------
| Alur request:  login? -> role? -> controller
|
| - Dashboard memakai middleware latihan `checkislogin` (CheckIsLogin).
| - Route lain memakai middleware bawaan `auth` (hasilnya sama; pakai salah
|   satu saja pada tiap route, jangan keduanya).
| - `checkrole:...` membatasi berdasarkan kolom users.role; bila tidak
|   cocok, respons 403.
*/
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('checkislogin')
    ->name('dashboard.index');

Route::middleware('auth')->group(function () {

    Route::get('/admin', [AdminController::class, 'index']);

    // Hanya Super Admin: kelola data user
    Route::middleware('checkrole:Super Admin')->group(function () {
        Route::resource('user', UserController::class)->except(['show']);
    });

    // Super Admin dan mitra: kelola data pelanggan
    Route::middleware('checkrole:Super Admin,mitra')->group(function () {
        Route::resource('pelanggan', PelangganController::class);
    });
});
Route::get('/auth/redirect-google',
    [AuthController::class, 'redirectToGoogle']
)->name('redirect.google');

Route::get('/google/callback',
    [AuthController::class, 'handleGoogleCallback']
)->name('google.callback');
