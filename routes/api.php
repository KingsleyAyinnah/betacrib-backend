<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InspectionController;
use App\Http\Controllers\KycController;
use App\Http\Controllers\LandlordController;
use App\Http\Controllers\LeaseController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\SearchReportController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public Auth routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/request-otp', [AuthController::class, 'requestOtp']);
Route::post('/auth/verify-otp', [AuthController::class, 'verifyOtp']);

// Protected routes (Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    
    // Authenticated User
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);

    // Profile & KYC
    Route::get('/profile', [KycController::class, 'getProfile']);
    Route::put('/profile', [KycController::class, 'updateProfile']);
    Route::post('/profile/avatar', [KycController::class, 'uploadAvatar']);
    Route::post('/kyc/submit', [KycController::class, 'submitKyc']);
    Route::get('/kyc/status', [KycController::class, 'getKycStatus']);

    // Wallet
    Route::get('/wallet', [WalletController::class, 'getWallet']);
    Route::get('/wallet/transactions', [WalletController::class, 'getTransactions']);
    Route::post('/wallet/fund', [WalletController::class, 'fund']);
    Route::post('/wallet/withdraw', [WalletController::class, 'withdraw']);
    Route::post('/wallet/transfer', [WalletController::class, 'transfer']);
    Route::post('/wallet/set-pin', [WalletController::class, 'setPin']);
    Route::post('/wallet/verify-pin', [WalletController::class, 'verifyPin']);
    Route::post('/wallet/toggle-biometrics', [WalletController::class, 'toggleBiometrics']);

    // Properties
    Route::get('/properties', [PropertyController::class, 'index']);
    Route::get('/properties/search', [PropertyController::class, 'search']);
    Route::get('/properties/map', [PropertyController::class, 'map']);
    Route::get('/properties/{id}', [PropertyController::class, 'show']);
    Route::post('/properties', [PropertyController::class, 'store']);
    Route::put('/properties/{id}', [PropertyController::class, 'update']);
    Route::delete('/properties/{id}', [PropertyController::class, 'destroy']);
    Route::post('/properties/{id}/media', [PropertyController::class, 'uploadMedia']);
    Route::get('/properties/{id}/reviews', [PropertyController::class, 'getReviews']);
    Route::post('/properties/{id}/reviews', [PropertyController::class, 'storeReview']);

    // Leases
    Route::post('/leases', [LeaseController::class, 'store']);
    Route::get('/leases', [LeaseController::class, 'index']);
    Route::get('/leases/{id}', [LeaseController::class, 'show']);
    Route::post('/leases/{id}/fund-escrow', [LeaseController::class, 'fundEscrow']);
    Route::post('/leases/{id}/generate-pin', [LeaseController::class, 'generatePin']);
    Route::post('/leases/{id}/release-escrow', [LeaseController::class, 'releaseEscrow']);
    Route::post('/leases/{id}/move-in', [LeaseController::class, 'moveIn']);
    Route::post('/leases/{id}/move-out', [LeaseController::class, 'moveOut']);

    // Inspections
    Route::post('/inspections', [InspectionController::class, 'store']);
    Route::get('/inspections', [InspectionController::class, 'index']);
    Route::get('/inspections/{id}', [InspectionController::class, 'show']);
    Route::post('/inspections/{id}/check-in', [InspectionController::class, 'checkIn']);
    Route::post('/inspections/{id}/verify-pin', [InspectionController::class, 'verifyPin']);
    Route::post('/inspections/{id}/upload-proof', [InspectionController::class, 'uploadProof']);

    // Agent CRM
    Route::get('/agent/dashboard', [AgentController::class, 'dashboard']);
    Route::get('/agent/leads', [AgentController::class, 'leads']);
    Route::patch('/agent/leads/{id}/status', [AgentController::class, 'updateLeadStatus']);
    Route::get('/agent/commissions', [AgentController::class, 'commissions']);
    Route::get('/agent/portfolio', [AgentController::class, 'portfolio']);
    Route::post('/agent/listings/{id}/fee-config', [AgentController::class, 'feeConfig']);
    Route::post('/agent/listings/{id}/camera-upload', [AgentController::class, 'cameraUpload']);

    // Landlord PMS
    Route::get('/landlord/dashboard', [LandlordController::class, 'dashboard']);
    Route::get('/landlord/properties', [LandlordController::class, 'getProperties']);
    Route::get('/landlord/leases', [LandlordController::class, 'getLeases']);
    Route::get('/landlord/tenants/score', [LandlordController::class, 'getTenantScore']);
    Route::get('/landlord/disputes', [LandlordController::class, 'getDisputes']);
    Route::post('/landlord/disputes/{id}/response', [LandlordController::class, 'respondToDispute']);
    Route::post('/landlord/caution-resolution', [LandlordController::class, 'resolveCaution']);
    Route::get('/landlord/reviews', [LandlordController::class, 'getReviews']);
    Route::post('/landlord/reviews/{id}/rate-tenant', [LandlordController::class, 'rateTenant']);

    // Maintenance Tickets
    Route::get('/maintenance', [MaintenanceController::class, 'index']);
    Route::post('/maintenance', [MaintenanceController::class, 'store']);
    Route::get('/maintenance/{id}', [MaintenanceController::class, 'show']);
    Route::patch('/maintenance/{id}', [MaintenanceController::class, 'update']);

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);

    // General File Uploads
    Route::post('/uploads', [UploadController::class, 'upload']);
    Route::get('/uploads/{id}', [UploadController::class, 'show']);

    // Admin Panel
    Route::get('/admin/overview', [AdminController::class, 'overview']);
    Route::get('/admin/users', [AdminController::class, 'users']);
    Route::get('/admin/properties', [AdminController::class, 'properties']);
    Route::get('/admin/leases', [AdminController::class, 'leases']);
    Route::get('/admin/transactions', [AdminController::class, 'transactions']);
    Route::get('/admin/disputes', [AdminController::class, 'disputes']);
    Route::get('/admin/kyc', [AdminController::class, 'kycRequests']);
    Route::patch('/admin/kyc/{id}/approve', [AdminController::class, 'approveKyc']);
    Route::patch('/admin/kyc/{id}/reject', [AdminController::class, 'rejectKyc']);
    Route::get('/admin/settings', [AdminController::class, 'getSettings']);
    Route::post('/admin/settings', [AdminController::class, 'updateSettings']);

    // Search & Reports Analytics
    Route::get('/search/properties', [SearchReportController::class, 'searchProperties']);
    Route::get('/search/tenants', [SearchReportController::class, 'searchTenants']);
    Route::get('/search/leases', [SearchReportController::class, 'searchLeases']);
    Route::get('/reports/dashboard', [SearchReportController::class, 'reportsDashboard']);
    Route::get('/reports/revenue', [SearchReportController::class, 'reportsRevenue']);
    Route::get('/reports/escrow', [SearchReportController::class, 'reportsEscrow']);
    Route::get('/reports/commissions', [SearchReportController::class, 'reportsCommissions']);
});
