<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Models\Product;
use App\Models\Category;
use App\Http\Controllers\CartController;    
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminUserController;

Route::get('/', [ProductController::class, 'index']);   


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/products', [ProductController::class, 'index']);
Route::get('/category/{id}', [ProductController::class, 'showByCategory']);
Route::get('/product/{id}', [ProductController::class, 'show'])->name('products.show');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->middleware('auth');  
Route::get('/cart', [CartController::class, 'index'])->middleware('auth');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->middleware('auth');
Route::post('/cart/increase/{id}', [CartController::class, 'increase']);
Route::post('/cart/decrease/{id}', [CartController::class, 'decrease']);
Route::post('/place-order', [OrderController::class, 'store']);
Route::get('/orders', [OrderController::class, 'index']);
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/orders', [OrderController::class, 'adminIndex']);
    Route::post('/admin/orders/{id}/update-status', [OrderController::class, 'updateStatus'])
    ->name('admin.orders.updateStatus');

    // User Management Routes
    Route::get('/admin/users', [AdminUserController::class, 'index']);
    Route::post('/admin/users/{user}/toggle-admin', [AdminUserController::class, 'toggleAdmin']);
    
    Route::get('/products/create', [ProductController::class, 'create']);
    Route::post('/products', [ProductController::class, 'store']);
    Route::get('/products/{id}/edit', [ProductController::class, 'edit']);
    Route::put('/products/{id}', [ProductController::class, 'update']); 
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);
});


require __DIR__.'/auth.php';
