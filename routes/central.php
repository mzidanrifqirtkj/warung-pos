<?php

declare(strict_types=1);

use App\Http\Controllers\Superadmin\TenantController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Central Routes (Superadmin)
|--------------------------------------------------------------------------
| These routes run on the central domain and are NOT tenant-scoped.
*/

Route::prefix('superadmin')->name('superadmin.')->middleware(['auth', 'role:superadmin'])->group(function () {
    Route::get('/', fn () => inertia('Superadmin/Dashboard'))->name('dashboard');

    Route::resource('tenants', TenantController::class);

    Route::prefix('tenants/{tenant}')->name('tenants.')->group(function () {
        Route::get('settings', [TenantController::class, 'settings'])->name('settings');
        Route::put('features/{flag}', [TenantController::class, 'toggleFeature'])->name('features.toggle');
    });
});
