<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController; 
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    
    // ROUTE PROFILE (HARI 7)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // =========================================================
    // PRODUCT & TRANSACTION (Dapat Diakses oleh STAFF & ADMIN)
    // =========================================================
    // Product: Index dan Show (list & detail produk)
    Route::resource('products', ProductController::class)->only(['index', 'show']);
    
    Route::resource('transactions', TransactionController::class)->only(['index', 'create', 'store']);


    // =========================================================
    // AREA ADMIN (Middleware 'admin') - CRUD FUNCTION
    // =========================================================
    Route::middleware(['admin'])->group(function () {
        
        Route::resource('categories', CategoryController::class);
        
        Route::resource('products', ProductController::class)->except(['index', 'show']);
        
    });
});

require __DIR__.'/auth.php';