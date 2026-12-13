<?php

use App\Http\Controllers\ServiceController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // ---- Owner & kasir: operasional harian ----
    Route::resource('customer', CustomerController::class)->except('destroy');
    Route::get('/booking/available-staff', [BookingController::class, 'availableStaff'])
        ->name('booking.available-staff');
    Route::resource('booking', BookingController::class)->except(['show', 'destroy']);
    Route::patch('/booking/{booking}/payment', [BookingController::class, 'updatePayment'])->name('booking.payment.update');
    Route::get('/booking/{booking}', [BookingController::class, 'show'])->name('booking.show');
    Route::get('/antrian', [QueueController::class, 'index'])->name('antrian.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Hapus akun sendiri dinonaktifkan untuk pilot (tidak ada route profile.destroy).

    // ---- Owner saja: master data, laporan, dan penghapusan ----
    Route::middleware('role:owner')->group(function () {
        Route::patch('/kapster/{staff}/toggle-active', [StaffController::class, 'toggleActive'])
            ->name('kapster.toggle-active');
        Route::get('/kapster/jadwal', [StaffController::class, 'schedule'])
            ->name('kapster.schedule');
        Route::resource('kapster', StaffController::class)
            ->parameters(['kapster' => 'staff'])
            ->except('show');

        Route::patch('/services/{service}/toggle-active', [ServiceController::class, 'toggleActive'])
            ->name('services.toggle-active');
        Route::resource('services', ServiceController::class)->except('show');

        Route::delete('/customer/{customer}', [CustomerController::class, 'destroy'])->name('customer.destroy');
        Route::delete('/booking/{booking}', [BookingController::class, 'destroy'])->name('booking.destroy');

        Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/data', [ReportController::class, 'getData'])->name('laporan.data');
        Route::get('/laporan/export', [ReportController::class, 'export'])->name('laporan.export');
    });

    // ---- Superadmin saja: kelola user ----
    Route::middleware('role:superadmin')->group(function () {
        Route::resource('users', UserController::class)->except('show');
    });
});

require __DIR__.'/auth.php';

