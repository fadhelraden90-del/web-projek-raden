<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\GuestbookController;
use App\Http\Controllers\InstitutionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VisitController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik
|--------------------------------------------------------------------------
*/
Route::get('/', [GuestbookController::class, 'create'])->name('guestbook.create');
Route::post('/buku-tamu', [GuestbookController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('guestbook.store');
Route::get('/bukti/{visit:receipt_token}', [GuestbookController::class, 'receipt'])->name('guestbook.receipt');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Area admin (butuh login)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Kunjungan: petugas boleh input dan mencatat jam pulang.
    Route::get('/kunjungan', [VisitController::class, 'index'])->name('visits.index');
    Route::get('/kunjungan/tambah', [VisitController::class, 'create'])->name('visits.create');
    Route::post('/kunjungan', [VisitController::class, 'store'])->name('visits.store');
    Route::get('/kunjungan/{visit}', [VisitController::class, 'show'])->name('visits.show');
    Route::post('/kunjungan/{visit}/checkout', [VisitController::class, 'checkout'])->name('visits.checkout');

    // Pengaturan akun sendiri (semua role).
    Route::get('/pengaturan', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/pengaturan/password', [SettingController::class, 'updatePassword'])->name('settings.password');

    // Khusus administrator.
    Route::middleware('role:admin')->group(function () {
        Route::get('/kunjungan/{visit}/edit', [VisitController::class, 'edit'])->name('visits.edit');
        Route::put('/kunjungan/{visit}', [VisitController::class, 'update'])->name('visits.update');
        Route::delete('/kunjungan/{visit}', [VisitController::class, 'destroy'])->name('visits.destroy');

        Route::resource('instansi', InstitutionController::class)
            ->parameters(['instansi' => 'institution'])
            ->names('institutions')
            ->except('show');

        Route::resource('pegawai', EmployeeController::class)
            ->parameters(['pegawai' => 'employee'])
            ->names('employees')
            ->except('show');

        Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/cetak', [ReportController::class, 'print'])->name('reports.print');
        Route::get('/laporan/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');
        Route::get('/laporan/excel', [ReportController::class, 'excel'])->name('reports.excel');

        Route::resource('pengguna', UserController::class)
            ->parameters(['pengguna' => 'user'])
            ->names('users')
            ->except('show');

        Route::put('/pengaturan/perusahaan', [SettingController::class, 'updateCompany'])->name('settings.company');
    });
});
