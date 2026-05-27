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

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('auth.login');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

    // Dashboard
    Route::get('/', function () {
        return view('dashboard');
    })->name('dashboard');

    // Document CRUD
    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::get('/documents/upload', function () {
        return view('documents.upload');
    })->name('documents.upload.form');
    Route::post('/documents', [DocumentController::class, 'store'])
        ->middleware('permission:upload')
        ->name('documents.store');
    Route::get('/documents/{id}', [DocumentController::class, 'show'])->name('documents.show');
    Route::delete('/documents/{id}', [DocumentController::class, 'destroy'])
        ->middleware('permission:delete')
        ->name('documents.destroy');
    Route::get('/documents/{id}/download', [DocumentController::class, 'download'])
        ->middleware('permission:download')
        ->name('documents.download');

    // Search
    Route::get('/search', [SearchController::class, 'search'])->name('search');

    // Approval workflow
    Route::get('/approvals', [ApprovalController::class, 'index'])
        ->middleware('permission:approve')
        ->name('approvals.index');
    Route::post('/approvals/approve', [ApprovalController::class, 'approve'])
        ->middleware('permission:approve')
        ->name('approvals.approve');
    Route::post('/approvals/reject', [ApprovalController::class, 'reject'])
        ->middleware('permission:approve')
        ->name('approvals.reject');

    // Role management (admin only)
    Route::prefix('admin')->group(function () {
        Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
        Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
        Route::put('/roles/{id}', [RoleController::class, 'update'])->name('roles.update');
        Route::delete('/roles/{id}', [RoleController::class, 'destroy'])->name('roles.destroy');

        // Company management
        Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
        Route::post('/companies', [CompanyController::class, 'store'])->name('companies.store');
        Route::put('/companies/{id}', [CompanyController::class, 'update'])->name('companies.update');
        Route::post('/companies/{id}/deactivate', [CompanyController::class, 'deactivate'])->name('companies.deactivate');

        // Master Data Page (combined - legacy)
        Route::get('/master-data', function () {
            return view('admin.master-data');
        })->name('admin.master-data');

        // Master Data Individual Pages
        Route::get('/master-data/discipline-codes', function () {
            return view('admin.discipline-codes');
        })->name('admin.discipline-codes');
        Route::get('/master-data/document-type-codes', function () {
            return view('admin.document-type-codes');
        })->name('admin.document-type-codes');
        Route::get('/master-data/system-area-codes', function () {
            return view('admin.system-area-codes');
        })->name('admin.system-area-codes');

        // Master Data - Discipline Codes
        Route::get('/master/discipline-codes', [MasterDataController::class, 'disciplineCodes'])->name('master.discipline-codes.index');
        Route::post('/master/discipline-codes', [MasterDataController::class, 'storeDisciplineCode'])->name('master.discipline-codes.store');
        Route::put('/master/discipline-codes/{id}', [MasterDataController::class, 'updateDisciplineCode'])->name('master.discipline-codes.update');
        Route::delete('/master/discipline-codes/{id}', [MasterDataController::class, 'destroyDisciplineCode'])->name('master.discipline-codes.destroy');
        Route::post('/master/discipline-codes/{id}/toggle', [MasterDataController::class, 'toggleDisciplineCode'])->name('master.discipline-codes.toggle');

        // Master Data - Document Type Codes
        Route::get('/master/document-type-codes', [MasterDataController::class, 'documentTypeCodes'])->name('master.document-type-codes.index');
        Route::post('/master/document-type-codes', [MasterDataController::class, 'storeDocumentTypeCode'])->name('master.document-type-codes.store');
        Route::put('/master/document-type-codes/{id}', [MasterDataController::class, 'updateDocumentTypeCode'])->name('master.document-type-codes.update');
        Route::delete('/master/document-type-codes/{id}', [MasterDataController::class, 'destroyDocumentTypeCode'])->name('master.document-type-codes.destroy');
        Route::post('/master/document-type-codes/{id}/toggle', [MasterDataController::class, 'toggleDocumentTypeCode'])->name('master.document-type-codes.toggle');

        // Master Data - System Area Codes
        Route::get('/master/system-area-codes', [MasterDataController::class, 'systemAreaCodes'])->name('master.system-area-codes.index');
        Route::post('/master/system-area-codes', [MasterDataController::class, 'storeSystemAreaCode'])->name('master.system-area-codes.store');
        Route::put('/master/system-area-codes/{id}', [MasterDataController::class, 'updateSystemAreaCode'])->name('master.system-area-codes.update');
        Route::delete('/master/system-area-codes/{id}', [MasterDataController::class, 'destroySystemAreaCode'])->name('master.system-area-codes.destroy');
        Route::post('/master/system-area-codes/{id}/toggle', [MasterDataController::class, 'toggleSystemAreaCode'])->name('master.system-area-codes.toggle');

        // Audit Logs
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('admin.audit-logs');
        Route::get('/audit-logs/data', [AuditLogController::class, 'data'])->name('admin.audit-logs.data');
        Route::get('/audit-logs/users', [AuditLogController::class, 'users'])->name('admin.audit-logs.users');
    });
});
