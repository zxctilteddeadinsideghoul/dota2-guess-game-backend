<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\UserAdminController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AdminAuthController::class, 'create'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'store'])->name('admin.login.store');
    });

    Route::middleware('auth')->group(function (): void {
        Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('admin.logout');

        Route::middleware(EnsureUserIsAdmin::class)->group(function (): void {
            Route::get('/', [UserAdminController::class, 'index'])->name('admin.users.index');
            Route::patch('/users/{user}/score-lock', [UserAdminController::class, 'toggleScoreLock'])
                ->name('admin.users.toggle-score-lock');
        });
    });
});
