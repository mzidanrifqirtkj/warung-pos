<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Central Routes (Superadmin)
|--------------------------------------------------------------------------
| These routes run on the central domain and are NOT tenant-scoped.
*/

Route::prefix('superadmin')->name('superadmin.')->middleware(['auth', 'role:superadmin'])->group(function () {
    Route::get('/', fn() => inertia('Superadmin/Dashboard'))->name('dashboard');

    Route::resource('tenants', \App\Http\Controllers\Superadmin\TenantController::class);

    Route::prefix('tenants/{tenant}')->name('tenants.')->group(function () {
        Route::get('settings', [\App\Http\Controllers\Superadmin\TenantController::class, 'settings'])->name('settings');
        Route::put('features/{flag}', [\App\Http\Controllers\Superadmin\TenantController::class, 'toggleFeature'])->name('features.toggle');
    });
});
