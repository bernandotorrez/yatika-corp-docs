<?php

use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (no authentication required)
|--------------------------------------------------------------------------
*/

// Login page (GET) - no auth, no CSRF check needed for display
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Login POST - throttle: max 5 attempts per minute per IP
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('auth.login');

/*
|--------------------------------------------------------------------------
| Protected Routes (authentication required)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('auth.logout');

    // Dashboard
    Route::get('/', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard.index');

    /*
    |--------------------------------------------------------------------------
    | Document Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('documents')->name('documents.')->group(function () {
        // List documents - requires 'view' permission
        Route::get('/', [DocumentController::class, 'index'])
            ->middleware('permission:view')
            ->name('index');

        // Upload form (GET) - requires 'upload' permission
        Route::get('/create', function () {
            return view('documents.create');
        })->middleware('permission:upload')->name('create');

        // Store new document (POST) - requires 'upload' permission
        Route::post('/', [DocumentController::class, 'store'])
            ->middleware('permission:upload')
            ->name('store');

        // Show single document - requires 'view' permission
        Route::get('/{id}', [DocumentController::class, 'show'])
            ->middleware('permission:view')
            ->name('show');

        // Download document - requires 'download' permission
        Route::get('/{id}/download', [DocumentController::class, 'download'])
            ->middleware('permission:download')
            ->name('download');

        // Delete document (DELETE) - requires 'delete' permission
        Route::delete('/{id}', [DocumentController::class, 'destroy'])
            ->middleware('permission:delete')
            ->name('destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | Approval Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('approvals')->name('approvals.')->group(function () {
        // Pending approval queue - requires 'approve' permission
        Route::get('/', [ApprovalController::class, 'index'])
            ->middleware('permission:approve')
            ->name('index');

        // Approve a document (POST) - requires 'approve' permission
        Route::post('/approve', [ApprovalController::class, 'approve'])
            ->middleware('permission:approve')
            ->name('approve');

        // Reject a document (POST) - requires 'approve' permission
        Route::post('/reject', [ApprovalController::class, 'reject'])
            ->middleware('permission:approve')
            ->name('reject');
    });

    /*
    |--------------------------------------------------------------------------
    | Search Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('search')->name('search.')->group(function () {
        // Search page (GET)
        Route::get('/', function () {
            return view('search.index');
        })->middleware('permission:view')->name('index');

        // Search endpoint (GET with query params) - requires 'view' permission
        Route::get('/results', [SearchController::class, 'search'])
            ->middleware('permission:view')
            ->name('results');
    });

    /*
    |--------------------------------------------------------------------------
    | Role Management Routes (admin only)
    |--------------------------------------------------------------------------
    */
    Route::prefix('roles')->name('roles.')->group(function () {
        // List roles
        Route::get('/', [RoleController::class, 'index'])
            ->middleware('permission:manage_roles')
            ->name('index');

        // Create role (POST)
        Route::post('/', [RoleController::class, 'store'])
            ->middleware('permission:manage_roles')
            ->name('store');

        // Update role (PUT)
        Route::put('/{id}', [RoleController::class, 'update'])
            ->middleware('permission:manage_roles')
            ->name('update');

        // Delete role (DELETE)
        Route::delete('/{id}', [RoleController::class, 'destroy'])
            ->middleware('permission:manage_roles')
            ->name('destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | Company / Subsidiary Management Routes (admin only)
    |--------------------------------------------------------------------------
    */
    Route::prefix('companies')->name('companies.')->group(function () {
        // List companies
        Route::get('/', [CompanyController::class, 'index'])
            ->middleware('permission:manage_companies')
            ->name('index');

        // Register new company (POST)
        Route::post('/', [CompanyController::class, 'store'])
            ->middleware('permission:manage_companies')
            ->name('store');

        // Update company (PUT)
        Route::put('/{id}', [CompanyController::class, 'update'])
            ->middleware('permission:manage_companies')
            ->name('update');

        // Deactivate company (POST - not DELETE since it's a soft state change)
        Route::post('/{id}/deactivate', [CompanyController::class, 'deactivate'])
            ->middleware('permission:manage_companies')
            ->name('deactivate');
    });

    /*
    |--------------------------------------------------------------------------
    | Master Data Routes (admin only)
    |--------------------------------------------------------------------------
    */
    Route::prefix('master-data')->name('master-data.')->middleware('permission:manage_master_data')->group(function () {

        // Discipline Codes
        Route::prefix('discipline-codes')->name('discipline-codes.')->group(function () {
            Route::get('/', [MasterDataController::class, 'disciplineCodes'])->name('index');
            Route::post('/', [MasterDataController::class, 'storeDisciplineCode'])->name('store');
            Route::put('/{id}', [MasterDataController::class, 'updateDisciplineCode'])->name('update');
            Route::delete('/{id}', [MasterDataController::class, 'destroyDisciplineCode'])->name('destroy');
            Route::post('/{id}/toggle', [MasterDataController::class, 'toggleDisciplineCode'])->name('toggle');
        });

        // Document Type Codes
        Route::prefix('document-type-codes')->name('document-type-codes.')->group(function () {
            Route::get('/', [MasterDataController::class, 'documentTypeCodes'])->name('index');
            Route::post('/', [MasterDataController::class, 'storeDocumentTypeCode'])->name('store');
            Route::put('/{id}', [MasterDataController::class, 'updateDocumentTypeCode'])->name('update');
            Route::delete('/{id}', [MasterDataController::class, 'destroyDocumentTypeCode'])->name('destroy');
            Route::post('/{id}/toggle', [MasterDataController::class, 'toggleDocumentTypeCode'])->name('toggle');
        });

        // System Area Codes
        Route::prefix('system-area-codes')->name('system-area-codes.')->group(function () {
            Route::get('/', [MasterDataController::class, 'systemAreaCodes'])->name('index');
            Route::post('/', [MasterDataController::class, 'storeSystemAreaCode'])->name('store');
            Route::put('/{id}', [MasterDataController::class, 'updateSystemAreaCode'])->name('update');
            Route::delete('/{id}', [MasterDataController::class, 'destroySystemAreaCode'])->name('destroy');
            Route::post('/{id}/toggle', [MasterDataController::class, 'toggleSystemAreaCode'])->name('toggle');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Audit Log Routes (admin only)
    |--------------------------------------------------------------------------
    */
    Route::prefix('audit-logs')->name('audit-logs.')->middleware('permission:view_audit_logs')->group(function () {
        Route::get('/', [AuditLogController::class, 'index'])->name('index');
        Route::get('/data', [AuditLogController::class, 'data'])->name('data');
        Route::get('/users', [AuditLogController::class, 'users'])->name('users');
    });

});
