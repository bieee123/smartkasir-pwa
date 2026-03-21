<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\POSController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportExportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Dashboard API endpoints
Route::middleware('auth')->group(function () {
    Route::get('/api/dashboard/sales', [DashboardController::class, 'salesData'])->name('api.dashboard.sales');
    Route::get('/api/dashboard/top-products', [DashboardController::class, 'topProducts'])->name('api.dashboard.top-products');
});

Route::get('/offline', function () {
    return view('offline');
})->name('offline');

Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Category Management
    Route::resource('categories', CategoryController::class);

    // Product Management
    Route::resource('products', ProductController::class);

    // POS System
    Route::get('/pos', [POSController::class, 'index'])->name('pos.index');
    Route::post('/pos/add', [POSController::class, 'addToCart'])->name('pos.add');
    Route::post('/pos/update', [POSController::class, 'updateCart'])->name('pos.update');
    Route::post('/pos/remove', [POSController::class, 'removeFromCart'])->name('pos.remove');
    Route::post('/pos/clear', [POSController::class, 'clearCart'])->name('pos.clear');
    Route::post('/pos/checkout', [POSController::class, 'checkout'])->name('pos.checkout');

    // Reporting System
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/daily', [ReportController::class, 'daily'])->name('reports.daily');
    Route::get('/reports/range', [ReportController::class, 'range'])->name('reports.range');

    // Export System (Admin Only)
    Route::middleware('role:admin')->group(function () {
        Route::get('/reports/settings', [ReportExportController::class, 'settings'])->name('reports.settings');
        Route::post('/reports/settings', [ReportExportController::class, 'saveSettings'])->name('reports.settings.save');
        Route::get('/reports/export/pdf', [ReportExportController::class, 'exportPdf'])->name('reports.export.pdf');
        Route::get('/reports/export/excel', [ReportExportController::class, 'exportExcel'])->name('reports.export.excel');
    });

    // User Management (Admin Only)
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
    });
});

require __DIR__.'/auth.php';
