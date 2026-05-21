<?php

use App\Http\Controllers\Auth\SuperAdminSessionController;
use App\Http\Controllers\Central\ProfileController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware('web')
    ->group(function (): void {
        Route::middleware('guest')->group(function (): void {
            Route::get('/login', [SuperAdminSessionController::class, 'create'])->name('login');
            Route::post('/login', [SuperAdminSessionController::class, 'store'])->name('login.store');
        });

        Route::post('/logout', [SuperAdminSessionController::class, 'destroy'])
            ->middleware('auth')
            ->name('logout');

        Route::middleware(['auth', 'super-admin'])
            ->prefix('central')
            ->name('central.')
            ->group(function (): void {
                Route::view('/dashboard', 'erp.central-dashboard')->name('dashboard');
                Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
                Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
                Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
            });
    });
