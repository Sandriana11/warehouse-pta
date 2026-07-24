<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\AssetTransferController;
use App\Http\Controllers\BinController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\JobTitleController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicAssetScanController;
use App\Http\Controllers\RackController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\StockMovementDocumentController;
use App\Http\Controllers\StockOpnameController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\WarehouseController;

/*
|--------------------------------------------------------------------------
| DEFAULT ENTRY
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/asset-scan/{token}', [PublicAssetScanController::class, 'show'])
    ->whereUuid('token')->name('assets.public-scan');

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

    Route::get(
        '/dashboard/notifications',
        [DashboardController::class, 'notifications']
    )->name('dashboard.notifications');

    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::get('/change-password', [ProfileController::class, 'edit'])
        ->name('password.change');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | USER ACCESS
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:super_admin,admin,user'])->group(function () {

        Route::resource('assets', AssetController::class)->only(['index', 'show'])->whereNumber('asset');
        Route::resource('stock-ins', StockInController::class)->parameters(['stock-ins' => 'stockIn'])->only(['index', 'create', 'store', 'show']);
        Route::resource('stock-outs', StockOutController::class)->parameters(['stock-outs' => 'stockOut'])->only(['index', 'create', 'store', 'show']);
        Route::resource('stock-opnames', StockOpnameController::class)->only(['index', 'create', 'store', 'show']);
        Route::get('/stock-movement-documents/{document}', [StockMovementDocumentController::class, 'show'])->name('stock-movement-documents.show');

        Route::get(
            '/borrowings',
            [BorrowingController::class, 'index']
        )->name('borrowings.index');

        Route::get(
            '/borrowings/create',
            [BorrowingController::class, 'create']
        )->name('borrowings.create');

        Route::post(
            '/borrowings',
            [BorrowingController::class, 'store']
        )->name('borrowings.store');

        Route::get(
            '/borrowings/{borrowing}',
            [BorrowingController::class, 'show']
        )->name('borrowings.show');
    });

    /*
    |--------------------------------------------------------------------------
    | ADMIN ACCESS
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:super_admin,admin'])->group(function () {

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD EXPORT
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/dashboard/export-pdf',
            [DashboardController::class, 'exportPdf']
        )->name('dashboard.export-pdf');

        /*
        |--------------------------------------------------------------------------
        | MASTER DATA
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'categories',
            CategoryController::class
        );

        Route::resource(
            'brands',
            BrandController::class
        );

        Route::resource(
            'departments',
            DepartmentController::class
        );

        Route::resource(
            'divisions',
            DivisionController::class
        );

        Route::resource(
            'job-titles',
            JobTitleController::class
        );

        Route::resource(
            'locations',
            LocationController::class
        );

        Route::resource(
            'vendors',
            VendorController::class
        );

        Route::resource(
            'warehouses',
            WarehouseController::class
        );

        Route::resource(
            'racks',
            RackController::class
        );

        Route::resource(
            'bins',
            BinController::class
        );

        /*
        |--------------------------------------------------------------------------
        | AJAX CASCADING DROPDOWN
        |--------------------------------------------------------------------------
        */

        Route::prefix('ajax')
            ->name('ajax.')
            ->group(function () {

                Route::get(
                    '/warehouses-by-location/{location}',
                    [WarehouseController::class, 'getByLocation']
                )->name('warehouses-by-location');

                Route::get(
                    '/racks-by-warehouse/{warehouse}',
                    [RackController::class, 'getByWarehouse']
                )->name('racks-by-warehouse');

                Route::get(
                    '/bins-by-rack/{rack}',
                    [BinController::class, 'getByRack']
                )->name('bins-by-rack');
            });

        /*
        |--------------------------------------------------------------------------
        | ITEMS / ASSETS
        |--------------------------------------------------------------------------
        |
        | Route khusus ditempatkan sebelum resource agar tidak dianggap sebagai
        | parameter {asset}.
        |
        */

        Route::get(
            '/assets/users-by-department/{department_id}',
            [AssetController::class, 'getUsersByDepartment']
        )->name('assets.users-by-department');

        Route::get(
            '/assets/export/pdf',
            [AssetController::class, 'exportPdf']
        )->name('assets.export-pdf');

        Route::get(
            '/assets/export/download',
            [AssetController::class, 'download']
        )->name('assets.download');

        Route::get(
            '/assets/{asset}/label',
            [AssetController::class, 'label']
        )->name('assets.label');

        Route::get('/assets/{asset}/reference', [AssetController::class, 'reference'])
            ->name('assets.reference');
        Route::get('/assets/{asset}/documents/{type}', [AssetController::class, 'document'])
            ->whereIn('type', ['po', 'do'])->name('assets.document');

        Route::resource('assets', AssetController::class)->except(['index', 'show']);

        /*
        |--------------------------------------------------------------------------
        | STOCK IN
        |--------------------------------------------------------------------------
        */


        /*
        |--------------------------------------------------------------------------
        | STOCK OPNAME
        |--------------------------------------------------------------------------
        */

        Route::delete('/stock-opnames/{stockOpname}', [StockOpnameController::class, 'destroy'])->name('stock-opnames.destroy');

        /*
        |--------------------------------------------------------------------------
        | BORROWING ADMIN ACTIONS
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/borrowings/{borrowing}/edit',
            [BorrowingController::class, 'edit']
        )->name('borrowings.edit');

        Route::put(
            '/borrowings/{borrowing}',
            [BorrowingController::class, 'update']
        )->name('borrowings.update');

        Route::patch(
            '/borrowings/{borrowing}',
            [BorrowingController::class, 'update']
        )->name('borrowings.patch');

        Route::delete(
            '/borrowings/{borrowing}',
            [BorrowingController::class, 'destroy']
        )->name('borrowings.destroy');

        Route::post(
            '/borrowings/{borrowing}/approve',
            [BorrowingController::class, 'approve']
        )->name('borrowings.approve');

        Route::post(
            '/borrowings/{borrowing}/handover',
            [BorrowingController::class, 'handover']
        )->name('borrowings.handover');

        Route::post(
            '/borrowings/{borrowing}/reject',
            [BorrowingController::class, 'reject']
        )->name('borrowings.reject');

        Route::get(
            '/borrowings/{borrowing}/return',
            [BorrowingController::class, 'returnForm']
        )->name('borrowings.return-form');

        Route::post(
            '/borrowings/{borrowing}/return',
            [BorrowingController::class, 'returnAsset']
        )->name('borrowings.return');

        /*
        |--------------------------------------------------------------------------
        | TICKETS
        |--------------------------------------------------------------------------
        |
        | Route export dan cancel harus berada sebelum resource route.
        |
        */

        Route::get(
            '/tickets/export/excel',
            [TicketController::class, 'exportExcel']
        )->name('tickets.export.excel');

        Route::get(
            '/tickets/export/pdf',
            [TicketController::class, 'exportPdf']
        )->name('tickets.export.pdf');

        Route::get(
            '/tickets/{ticket}/cancel',
            [TicketController::class, 'cancelForm']
        )->name('tickets.cancel-form');

        Route::post(
            '/tickets/{ticket}/cancel',
            [TicketController::class, 'cancel']
        )->name('tickets.cancel');

        Route::resource(
            'tickets',
            TicketController::class
        );

        /*
        |--------------------------------------------------------------------------
        | TEMPORARY LEGACY MODULES
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'asset-transfers',
            AssetTransferController::class
        )->only([
            'index',
            'create',
            'store',
            'show',
        ]);
        Route::get('/asset-transfers/{assetTransfer}/attachment', [AssetTransferController::class, 'attachment'])
            ->name('asset-transfers.attachment');

        Route::get('/asset-transfers-export/pdf', [AssetTransferController::class, 'exportPdf'])
            ->name('asset-transfers.export-pdf');
        Route::get('/asset-transfers-export/excel', [AssetTransferController::class, 'exportExcel'])
            ->name('asset-transfers.export-excel');

        Route::resource(
            'maintenances',
            MaintenanceController::class
        );

        /*
        |--------------------------------------------------------------------------
        | USER MANAGEMENT
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'users',
            UserManagementController::class
        );

        /*
        |--------------------------------------------------------------------------
        | AUDIT LOGS & REPORTS
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/audit-logs',
            [AuditLogController::class, 'index']
        )->name('audit-logs.index');
        Route::get('/audit-logs/{activity}', [AuditLogController::class, 'show'])
            ->whereNumber('activity')->name('audit-logs.show');

        Route::get(
            '/reports',
            [ReportController::class, 'index']
        )->name('reports.index');
    });
});

require __DIR__ . '/auth.php';
