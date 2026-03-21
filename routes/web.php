<?php

<<<<<<< HEAD
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
=======
use App\Http\Controllers\POSController;
>>>>>>> feature/pos-system
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/offline', function () {
    return view('offline');
})->name('offline');

Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

<<<<<<< HEAD
    // Category Management
    Route::resource('categories', CategoryController::class);

    // Product Management
    Route::resource('products', ProductController::class);
=======
    // POS System
    Route::get('/pos', [POSController::class, 'index'])->name('pos.index');
    Route::post('/pos/add', [POSController::class, 'addToCart'])->name('pos.add');
    Route::post('/pos/update', [POSController::class, 'updateCart'])->name('pos.update');
    Route::post('/pos/remove', [POSController::class, 'removeFromCart'])->name('pos.remove');
    Route::post('/pos/clear', [POSController::class, 'clearCart'])->name('pos.clear');
    Route::post('/pos/checkout', [POSController::class, 'checkout'])->name('pos.checkout');
>>>>>>> feature/pos-system
});

require __DIR__.'/auth.php';
