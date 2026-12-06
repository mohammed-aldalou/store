<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StoreController;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Storefront (public)
Route::get('/', [StoreController::class, 'index'])->name('store.index');
Route::get('/products/{id}', [StoreController::class, 'show'])->name('store.show');

// Authentication (laravel/ui)
Auth::routes();
Route::get('/home', function () {
    return redirect()->route('admin.dashboard');
});

// Admin area (requires login)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard', [
            'categoriesCount' => Category::count(),
            'productsCount' => Product::count(),
        ]);
    })->name('dashboard');

    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('products', ProductController::class)->except(['show']);
});
