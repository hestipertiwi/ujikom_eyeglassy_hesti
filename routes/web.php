<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');



Route::get('/', function () {
    return redirect('/login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/user', [UserController::class, 'index'])->name('user.index');
Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
Route::post('/user', [UserController::class, 'store'])->name('user.store');
Route::get('/user/edit/{user}', [UserController::class, 'edit'])->name('user.edit');
Route::post('/user/update/{user}', [UserController::class, 'update'])->name('user.update');
Route::get('/user/destroy/{user}', [UserController::class, 'destroy'])->name('user.destroy');

Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
Route::get('/produk/create', [ProdukController::class, 'create'])->name('produk.create');
Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');
Route::get('/produk/edit/{produk}', [ProdukController::class, 'edit'])->name('produk.edit');
Route::post('/produk/update/{produk}', [ProdukController::class, 'update'])->name('produk.update');
Route::get('/produk/destroy/{produk}', [ProdukController::class, 'destroy'])->name('produk.destroy');

Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
Route::get('/penjualan/create', [PenjualanController::class, 'create'])->name('penjualan.create');
Route::post('/penjualan', [PenjualanController::class, 'store'])->name('penjualan.store');
Route::get('/penjualan/edit/{penjualan}', [PenjualanController::class, 'edit'])->name('penjualan.edit');
Route::post('/penjualan/update/{penjualan}', [PenjualanController::class, 'update'])->name('penjualan.update');
Route::get('/penjualan/destroy/{penjualan}', [PenjualanController::class, 'destroy'])->name('penjualan.destroy');
Route::get('/penjualan/{id}', [PenjualanController::class, 'show'])->name('penjualan.show');

Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
Route::get('/pelanggan/create', [PelangganController::class, 'create'])->name('pelanggan.create');
Route::post('/pelanggan', [PelangganController::class, 'store'])->name('pelanggan.store');
Route::get('/pelanggan/{id}/edit', [PelangganController::class, 'edit'])->name('pelanggan.edit');
Route::post('/pelanggan/{id}/update', [PelangganController::class, 'update'])->name('pelanggan.update');
Route::get('/pelanggan/destroy/{id}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');

