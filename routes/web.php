<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminDisputeMaintenanceController;
use App\Http\Controllers\Admin\AdminKycController;
use App\Http\Controllers\Admin\AdminLeaseEscrowController;
use App\Http\Controllers\Admin\AdminPropertyController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Middleware\AdminAuthenticate;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - BetaCrib Admin Management System
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    // Guest Admin Auth routes
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    
    Route::get('/2fa/verify', [AdminAuthController::class, 'show2faVerify'])->name('2fa.verify');
    Route::post('/2fa/verify', [AdminAuthController::class, 'verify2fa'])->name('2fa.verify.post');

    // Protected Admin Routes
    Route::middleware(AdminAuthenticate::class)->group(function () {
        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Users Management
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{id}', [AdminUserController::class, 'show'])->name('users.show');
        Route::post('/users/{id}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::post('/users/{id}/adjust-wallet', [AdminUserController::class, 'adjustWallet'])->name('users.adjust-wallet');

        // KYC Verification Queue
        Route::get('/kyc', [AdminKycController::class, 'index'])->name('kyc.index');
        Route::get('/kyc/{id}', [AdminKycController::class, 'show'])->name('kyc.show');
        Route::post('/kyc/{id}/approve', [AdminKycController::class, 'approve'])->name('kyc.approve');
        Route::post('/kyc/{id}/reject', [AdminKycController::class, 'reject'])->name('kyc.reject');

        // Property Moderation
        Route::get('/properties', [AdminPropertyController::class, 'index'])->name('properties.index');
        Route::get('/properties/{id}', [AdminPropertyController::class, 'show'])->name('properties.show');
        Route::post('/properties/{id}/update-status', [AdminPropertyController::class, 'updateStatus'])->name('properties.update-status');
        Route::post('/properties/{id}/adjust-score', [AdminPropertyController::class, 'adjustScore'])->name('properties.adjust-score');
        Route::post('/properties/reviews/{id}/delete', [AdminPropertyController::class, 'deleteReview'])->name('properties.delete-review');

        // Leases & Escrows
        Route::get('/leases', [AdminLeaseEscrowController::class, 'leases'])->name('leases.index');
        Route::get('/leases/{id}', [AdminLeaseEscrowController::class, 'showLease'])->name('leases.show');
        Route::get('/escrows', [AdminLeaseEscrowController::class, 'escrows'])->name('escrows.index');
        Route::post('/escrows/{id}/release', [AdminLeaseEscrowController::class, 'release'])->name('escrows.release');
        Route::post('/escrows/{id}/reverse', [AdminLeaseEscrowController::class, 'reverse'])->name('escrows.reverse');

        // Disputes & Maintenance
        Route::get('/disputes', [AdminDisputeMaintenanceController::class, 'disputes'])->name('disputes.index');
        Route::get('/disputes/{id}', [AdminDisputeMaintenanceController::class, 'showDispute'])->name('disputes.show');
        Route::post('/disputes/{id}/resolve', [AdminDisputeMaintenanceController::class, 'resolveDispute'])->name('disputes.resolve');
        
        Route::get('/maintenance', [AdminDisputeMaintenanceController::class, 'maintenance'])->name('maintenance.index');
        Route::get('/maintenance/{id}', [AdminDisputeMaintenanceController::class, 'showMaintenance'])->name('maintenance.show');
        Route::post('/maintenance/{id}/update', [AdminDisputeMaintenanceController::class, 'updateMaintenance'])->name('maintenance.update');

        // Settings (Google Maps, Termii, Paystack etc.)
        Route::get('/settings', [AdminSettingsController::class, 'index'])->name('settings');
        Route::post('/settings', [AdminSettingsController::class, 'update'])->name('settings.update');

        // Reports & Activity Audit logs
        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports');
        Route::get('/reports/export', [AdminReportController::class, 'export'])->name('reports.export');
        Route::get('/audit-logs', [AdminReportController::class, 'auditLogs'])->name('audit-logs');
    });
});
