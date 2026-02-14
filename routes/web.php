<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\TarifController;
use App\Http\Controllers\Admin\AreaController;
use App\Http\Controllers\Admin\KendaraanController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Petugas\PetugasController;
use App\Http\Controllers\Petugas\TransaksiController;
use App\Http\Controllers\Owner\OwnerController;
use App\Http\Controllers\Owner\RekapController;

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin routes
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/profile', [AdminController::class, 'profile'])->name('admin.profile');
Route::put('/admin/profile', [AdminController::class, 'updateProfile'])->name('admin.profile.update');

// Admin - User Management
Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
Route::get('/admin/users/create', [UserController::class, 'create'])->name('admin.users.create');
Route::post('/admin/users', [UserController::class, 'store'])->name('admin.users.store');
Route::get('/admin/users/{id}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
Route::put('/admin/users/{id}', [UserController::class, 'update'])->name('admin.users.update');
Route::delete('/admin/users/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');

// Admin - Tarif Management
Route::get('/admin/tarif', [TarifController::class, 'index'])->name('admin.tarif.index');
Route::get('/admin/tarif/create', [TarifController::class, 'create'])->name('admin.tarif.create');
Route::post('/admin/tarif', [TarifController::class, 'store'])->name('admin.tarif.store');
Route::get('/admin/tarif/{id}/edit', [TarifController::class, 'edit'])->name('admin.tarif.edit');
Route::put('/admin/tarif/{id}', [TarifController::class, 'update'])->name('admin.tarif.update');
Route::delete('/admin/tarif/{id}', [TarifController::class, 'destroy'])->name('admin.tarif.destroy');

// Admin - Area Management
Route::get('/admin/area', [AreaController::class, 'index'])->name('admin.area.index');
Route::get('/admin/area/create', [AreaController::class, 'create'])->name('admin.area.create');
Route::post('/admin/area', [AreaController::class, 'store'])->name('admin.area.store');
Route::get('/admin/area/{id}/edit', [AreaController::class, 'edit'])->name('admin.area.edit');
Route::put('/admin/area/{id}', [AreaController::class, 'update'])->name('admin.area.update');
Route::delete('/admin/area/{id}', [AreaController::class, 'destroy'])->name('admin.area.destroy');

// Admin - Kendaraan Management
Route::get('/admin/kendaraan', [KendaraanController::class, 'index'])->name('admin.kendaraan.index');
Route::get('/admin/kendaraan/create', [KendaraanController::class, 'create'])->name('admin.kendaraan.create');
Route::post('/admin/kendaraan', [KendaraanController::class, 'store'])->name('admin.kendaraan.store');
Route::get('/admin/kendaraan/{id}/edit', [KendaraanController::class, 'edit'])->name('admin.kendaraan.edit');
Route::put('/admin/kendaraan/{id}', [KendaraanController::class, 'update'])->name('admin.kendaraan.update');
Route::delete('/admin/kendaraan/{id}', [KendaraanController::class, 'destroy'])->name('admin.kendaraan.destroy');

// Admin - Log Activity
Route::get('/admin/log', [LogController::class, 'index'])->name('admin.log.index');

// Petugas routes
Route::get('/petugas/dashboard', [PetugasController::class, 'dashboard'])->name('petugas.dashboard');
Route::get('/petugas/transaksi', [TransaksiController::class, 'index'])->name('petugas.transaksi.index');
Route::get('/petugas/transaksi/create', [TransaksiController::class, 'create'])->name('petugas.transaksi.create');
Route::post('/petugas/transaksi', [TransaksiController::class, 'store'])->name('petugas.transaksi.store');
Route::get('/petugas/transaksi/{id}/checkout', [TransaksiController::class, 'checkout'])->name('petugas.transaksi.checkout');
Route::put('/petugas/transaksi/{id}/process', [TransaksiController::class, 'processCheckout'])->name('petugas.transaksi.process');
Route::get('/petugas/transaksi/{id}/struk', [TransaksiController::class, 'struk'])->name('petugas.transaksi.struk');

// Owner routes
Route::get('/owner/dashboard', [OwnerController::class, 'dashboard'])->name('owner.dashboard');
Route::get('/owner/rekap', [RekapController::class, 'index'])->name('owner.rekap.index');
Route::get('/owner/rekap/filter', [RekapController::class, 'filter'])->name('owner.rekap.filter');