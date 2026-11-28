<?php

use App\Http\Controllers\LicenseController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LicenseController::class, 'showPublicForm'])->name('public.form');
Route::post('/request-license', [LicenseController::class, 'submitPublicRequest'])->name('public.submit');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [LicenseController::class, 'adminDashboard'])->name('dashboard');
    Route::post('/login', [LicenseController::class, 'adminLogin'])->name('login');
    Route::post('/logout', [LicenseController::class, 'adminLogout'])->name('logout');
    Route::post('/approve/{license}', [LicenseController::class, 'approveRequest'])->name('approve');
    Route::post('/direct-create', [LicenseController::class, 'directCreate'])->name('direct');
    Route::delete('/delete/{license}', [LicenseController::class, 'destroy'])->name('delete');
});
