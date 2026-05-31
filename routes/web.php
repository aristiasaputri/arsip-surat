<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SuratMasukController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Halaman Awal
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| AUTH (Login & Register)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

});

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| AREA LOGIN (WAJIB AUTH)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */
   Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | 🔥 ROUTE PDF (WAJIB DI ATAS)
    |--------------------------------------------------------------------------
    */
    Route::get('/suratmasuk/pdf', [SuratMasukController::class, 'exportPdf'])->name('suratmasuk.pdf');
    Route::get('/suratkeluar/pdf', [SuratKeluarController::class, 'exportPdf'])->name('suratkeluar.pdf');

    /*
    |--------------------------------------------------------------------------
    | SURAT MASUK (CRUD)
    |--------------------------------------------------------------------------
    */
    Route::resource('suratmasuk', SuratMasukController::class);

    /*
    |--------------------------------------------------------------------------
    | SURAT KELUAR (CRUD)
    |--------------------------------------------------------------------------
    */
    Route::resource('suratkeluar', SuratKeluarController::class);

});