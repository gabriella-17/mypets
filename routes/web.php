<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Kasir\DashboardKasirController;
use App\Http\Controllers\Kasir\CustomerController;
use App\Http\Controllers\Kasir\GroomingController;
use App\Http\Controllers\Kasir\PetHotelController;
use App\Http\Controllers\Kasir\InvoiceController;
use App\Http\Controllers\Spv\DashboardSpvController;
use App\Http\Controllers\Spv\LaporanHarianController;
use App\Http\Controllers\Spv\RekapTransaksiController;
use App\Http\Controllers\Spv\CustomerSpvController;
use App\Http\Controllers\Spv\KelolaPenggunaController;

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', fn() => redirect()->route('login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

/*
|--------------------------------------------------------------------------
| KASIR ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('kasir')
    ->middleware(['auth', 'role.kasir'])
    ->name('kasir.')
    ->group(function () {

    Route::get('/dashboard', [DashboardKasirController::class, 'index'])->name('dashboard');

    Route::resource('customer', CustomerController::class)
        ->only(['index', 'create', 'store', 'show', 'edit', 'update']);
    Route::get('customer/{customer}/hewan/{hewan}/edit', [CustomerController::class, 'editHewan'])
        ->name('customer.hewan.edit');
    Route::put('customer/{customer}/hewan/{hewan}', [CustomerController::class, 'updateHewan'])
        ->name('customer.hewan.update');

    Route::get('/grooming', [GroomingController::class, 'index'])->name('grooming.index');
    Route::get('/grooming/tambah', [GroomingController::class, 'create'])->name('grooming.create');
    Route::post('/grooming', [GroomingController::class, 'store'])->name('grooming.store');
    Route::patch('/grooming/{grooming}/status', [GroomingController::class, 'updateStatus'])
        ->name('grooming.update-status');

    Route::get('/pethotel', [PetHotelController::class, 'index'])->name('pethotel.index');
    Route::get('/pethotel/tambah', [PetHotelController::class, 'create'])->name('pethotel.create');
    Route::post('/pethotel', [PetHotelController::class, 'store'])->name('pethotel.store');
    Route::patch('/pethotel/{petHotel}/tanggal', [PetHotelController::class, 'updateTanggal'])
        ->name('pethotel.update-tanggal');

    Route::get('/invoice', [InvoiceController::class, 'index'])->name('invoice.index');
    Route::get('/invoice/{invoice}', [InvoiceController::class, 'show'])->name('invoice.show');
    Route::get('/invoice/{invoice}/pdf', [InvoiceController::class, 'downloadPdf'])->name('invoice.pdf');
});

/*
|--------------------------------------------------------------------------
| SPV / ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('spv')
    ->middleware(['auth', 'role.spv'])
    ->name('spv.')
    ->group(function () {

    Route::get('/dashboard', [DashboardSpvController::class, 'index'])->name('dashboard');

    Route::get('/laporan/harian', [LaporanHarianController::class, 'index'])->name('laporan.harian');
    Route::get('/laporan/harian/export', [LaporanHarianController::class, 'exportExcel'])
        ->name('laporan.harian.export');

    Route::get('/rekap', [RekapTransaksiController::class, 'index'])->name('rekap.index');
    Route::get('/rekap/export', [RekapTransaksiController::class, 'exportExcel'])->name('rekap.export');

    Route::get('/customer', [CustomerSpvController::class, 'index'])->name('customer.index');
    Route::get('/customer/{customer}/riwayat', [CustomerSpvController::class, 'riwayat'])
        ->name('customer.riwayat');

    Route::get('/users', [KelolaPenggunaController::class, 'index'])->name('users.index');
    Route::post('/users', [KelolaPenggunaController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [KelolaPenggunaController::class, 'update'])->name('users.update');
    Route::patch('/users/{user}/toggle', [KelolaPenggunaController::class, 'toggleAktif'])
        ->name('users.toggle');
});