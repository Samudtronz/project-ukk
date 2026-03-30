<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\welcomeController;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\InputController;  
use App\Http\Controllers\UmpanController;
use App\Http\Controllers\HistoriController; 


Route::get('/', function () {
    return view(view: 'auth.login');
});

//lOGIN
Route::get('/login', [AuthController::class, 'loginpage'])->name('loginpage');
Route::post('/login/admin', [AuthController::class, 'LoginAdmin'])->name('login.admin');
Route::post('/login/siswa', [AuthController::class, 'LoginSiswa'])->name('login.siswa');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');
//

Route::middleware('guard:admin')->group(function () {

Route::prefix('admin')->group(function () {
//KATEGORI
Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
Route::post('/kategori/store', [KategoriController::class, 'store'])->name('kategori.store');
Route::delete('/kategori/delete/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');
//

//AKUN
Route::get('/akun', [AkunController::class, 'index'])->name('akun.index');
Route::post('/akun/siswa/store', [AkunController::class, 'storeSiswa'])->name('akun.siswa.store');
Route::get('/akun/siswa/edit/{id}', [AkunController::class, 'editSiswa'])->name('akun.siswa.edit');
Route::post('/akun/siswa/update/{id}', [AkunController::class, 'updateSiswa'])->name('akun.siswa.update');
Route::delete('/akun/siswa/delete/{id}', [AkunController::class, 'destroySiswa'])->name('akun.siswa.destroy');
//

//UMPAN BALIK
Route::get('/umpan', [UmpanController::class, 'index'])->name('umpan.index');
Route::get('/umpan/create', [UmpanController::class, 'create'])->name('umpan.create'); 
Route::post('/umpan/store', [UmpanController::class, 'store'])->name('umpan.store');
Route::get('/umpan/edit/{id}', [UmpanController::class, 'edit'])->name('umpan.edit');
Route::get('/umpan/show/{id}', [UmpanController::class, 'show'])->name('umpan.show');
Route::post('/umpan/update/{id}', [UmpanController::class, 'update'])->name('umpan.update');
//
});
});

Route::middleware('guard:siswa')->group(function () {

Route::prefix('siswa')->group(function () {
//INPUT
Route::get('/input', [InputController::class, 'index'])->name('input.index');
Route::post('/input/store', [InputController::class, 'store'])->name('input.store');
Route::get('/input/edit/{id}', [InputController::class, 'edit'])->name('input.edit');
Route::post('/input/update/{id}', [InputController::class, 'update'])->name('input.update');
Route::delete('/input/delete/{id}', [InputController::class, 'destroy'])->name('input.delete');
//

});
});

Route::middleware('guard:admin,siswa')->group(function () {
//HISTORI
Route::get('/histori', [HistoriController::class, 'index'])->name('histori.index');
});

