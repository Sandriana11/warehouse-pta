<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\JobTitleController;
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

Route::middleware(['auth', 'verified'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/dashboard/notifications', [DashboardController::class, 'notifications'])
        ->name('dashboard.notifications');

    Route::get('/dashboard/export-pdf', [DashboardController::class, 'exportPdf'])
        ->name('dashboard.export-pdf');

    /*
    |--------------------------------------------------------------------------
    | MASTER DATA
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:super_admin,admin'])->group(function () {

        Route::resource('categories', CategoryController::class);
        Route::resource('brands', BrandController::class);
        Route::resource('departments', DepartmentController::class);
        Route::resource('divisions', DivisionController::class);
        Route::resource('job-titles', JobTitleController::class);
        Route::resource('locations', LocationController::class);
        Route::resource('vendors', VendorController::class);

    });

    /*
    |--------------------------------------------------------------------------
    | ASSET MANAGEMENT
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:super_admin,admin,it_support'])->group(function () {

        Route::get('/assets/export/pdf', [AssetController::class, 'exportPdf'])
            ->name('assets.export-pdf');

        Route::get('/assets/export/download', [AssetController::class, 'download'])
            ->name('assets.download');

        Route::get('/assets/{asset}/label', [AssetController::class, 'label'])
            ->name('assets.label');

        Route::resource('assets', AssetController::class);

        Route::get('/asset-transfers/export/pdf', [AssetTransferController::class, 'exportPdf'])
            ->name('asset-transfers.export-pdf');

        Route::get('/asset-transfers/export/excel', [AssetTransferController::class, 'exportExcel'])
            ->name('asset-transfers.export-excel');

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