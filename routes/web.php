<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistrationController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\LandingController;
use App\Http\Controllers\Public\RegistrationController as PublicRegistrationController;
use App\Http\Controllers\Public\StatusController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingController::class)->name('landing');
Route::post('/pendaftaran', [PublicRegistrationController::class, 'store'])->name('registration.store');
Route::get('/bukti/{registration:registration_code}', [PublicRegistrationController::class, 'downloadProof'])->name('registration.proof');
Route::get('/cek-status', [StatusController::class, 'index'])->name('status.index');

Route::redirect('/dashboard', '/admin')
    ->middleware(['auth', 'admin'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', AdminDashboardController::class)->name('dashboard');

        Route::get('/pendaftar', [AdminRegistrationController::class, 'index'])
            ->name('registrations.index');

        Route::get('/pendaftar/{registration}', [AdminRegistrationController::class, 'show'])
            ->name('registrations.show');

        Route::get('/pendaftar/{registration}/download', [AdminRegistrationController::class, 'download'])
            ->name('registrations.download');

        Route::patch('/pendaftar/{registration}/verify', [AdminRegistrationController::class, 'verify'])
            ->name('registrations.verify');

        Route::patch('/pendaftar/{registration}/reject', [AdminRegistrationController::class, 'reject'])
            ->name('registrations.reject');

        Route::patch('/pendaftar/{registration}/activate', [AdminRegistrationController::class, 'activate'])
            ->name('registrations.activate');

        Route::get('/slider', [SliderController::class, 'index'])->name('slider.index');
        Route::post('/slider', [SliderController::class, 'store'])->name('slider.store');
        Route::delete('/slider/{sliderImage}', [SliderController::class, 'destroy'])->name('slider.destroy');
    });

require __DIR__.'/auth.php';
