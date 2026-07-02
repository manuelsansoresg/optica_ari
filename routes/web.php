<?php

use App\Http\Controllers\Admin\CatalogCategoryController;
use App\Http\Controllers\Admin\CatalogProductController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CatalogProductFeedController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/catalog/products-data', CatalogProductFeedController::class)->name('catalog.products.data');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::resource('catalog/products', CatalogProductController::class)
            ->names('catalog.products')
            ->parameters(['products' => 'product'])
            ->except(['show']);
        Route::delete('catalog/products/{product}/images/{image}', [CatalogProductController::class, 'destroyImage'])
            ->name('catalog.products.images.destroy');
        Route::resource('catalog/categories', CatalogCategoryController::class)
            ->names('catalog.categories')
            ->parameters(['categories' => 'category'])
            ->except(['show', 'create', 'edit']);
    });
