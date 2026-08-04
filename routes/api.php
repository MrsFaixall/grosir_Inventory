<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;

// Auth Routes
Route::post('/auth/login', [AuthController::class, 'login']);

// Products CRUD
Route::apiResource('/products', ProductController::class);
Route::put('/products/{id}/adjust-stock', [ProductController::class, 'adjustStock']);

// Suppliers CRUD
Route::apiResource('/suppliers', SupplierController::class);

// POS / Sales Transactions
Route::get('/sales', [SaleController::class, 'index']);
Route::post('/sales', [SaleController::class, 'store']);
Route::get('/sales/invoice/{invoice_number}', [SaleController::class, 'showByInvoice']);

// Purchases (Proses Beli Barang)
Route::get('/purchases', [PurchaseController::class, 'index']);
Route::post('/purchases', [PurchaseController::class, 'store']);
Route::get('/purchases/{id}', [PurchaseController::class, 'show']);
Route::delete('/purchases/{id}', [PurchaseController::class, 'destroy']);

// Returns (Proses Retur Barang)
Route::get('/returns', [ReturnController::class, 'index']);
Route::post('/returns', [ReturnController::class, 'store']);
Route::get('/returns/{id}', [ReturnController::class, 'show']);
Route::delete('/returns/{id}', [ReturnController::class, 'destroy']);

// Reports
Route::get('/reports/sales-detail', [ReportController::class, 'salesDetail']);
Route::get('/reports/sales-total', [ReportController::class, 'salesTotal']);
Route::get('/reports/daily-recap', [ReportController::class, 'dailyRecap']);

// Settings & Backup
Route::get('/settings/profile', [SettingController::class, 'getProfile']);
Route::put('/settings/profile', [SettingController::class, 'updateProfile']);
Route::get('/settings/backup', [SettingController::class, 'backupDatabase']);

// Users endpoint
Route::get('/users', function() {
    return \App\Models\User::all();
});
