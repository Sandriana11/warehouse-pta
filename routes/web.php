<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\VendorController;

use App\Http\Controllers\AssetController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\AssetTransferController;
use App\Http\Controllers\StockOpnameController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | MASTER DATA
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:super_admin,admin'])->group(function () {

        Route::resource('categories', CategoryController::class);
        Route::resource('brands', BrandController::class);
        Route::resource('departments', DepartmentController::class);
        Route::resource('locations', LocationController::class);
        Route::resource('vendors', VendorController::class);

    });

    /*
    |--------------------------------------------------------------------------
    | ASSET MANAGEMENT
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:super_admin,admin,it_support'])->group(function () {

        Route::get('/assets/{asset}/label', [AssetController::class, 'label'])
            ->name('assets.label');

        Route::resource('assets', AssetController::class);

        Route::resource('asset-transfers', AssetTransferController::class)
            ->only(['index', 'create', 'store', 'show', 'destroy']);

        Route::resource('stock-opnames', StockOpnameController::class)
            ->only(['index', 'create', 'store', 'show', 'destroy']);

        Route::resource('maintenances', MaintenanceController::class);

    });

    /*
    |--------------------------------------------------------------------------
    | HELPDESK TICKETING
    |--------------------------------------------------------------------------
    */

    Route::resource('tickets', TicketController::class);

    /*
    |--------------------------------------------------------------------------
    | USER MANAGEMENT, AUDIT & REPORTS
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:super_admin,admin'])->group(function () {

        Route::resource('users', UserManagementController::class);

        Route::get('/audit-logs', [AuditLogController::class, 'index'])
            ->name('audit-logs.index');

        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');

    });

    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

require __DIR__.'/auth.php';