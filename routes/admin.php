<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BillingController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ShippingController;
use App\Http\Controllers\Admin\SubCategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminHomeController;



//  Public Routes (no login required)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AdminAuthController::class, 'login'])->name('login.submit');
});

//  Protected Admin Routes
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {

    // 🔻 Logout
    Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');

    // 🔻 Dashboard + Sections
    Route::get('dashboard', [AdminHomeController::class, 'index'])->name('dashboard.index');
    Route::get('discounts', [AdminHomeController::class, 'discounts'])->name('discounts.index');
    Route::get('pages', [AdminHomeController::class, 'pages'])->name('pages.index');

    // 🔻 Product Management
    Route::get('product', [ProductController::class, 'products'])->name('products.index');
    Route::get('product/create', [ProductController::class, 'createProduct'])->name('products.create');
    Route::post('product/store', [ProductController::class, 'store'])->name('products.store');
    Route::get('products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

    // 🔻 Banner Management
    Route::get('banners', [BannerController::class, 'index'])->name('banners.index');
    Route::get('banners/create', [BannerController::class, 'create'])->name('banners.create');
    Route::post('banners/store', [BannerController::class, 'store'])->name('banners.store');
    Route::get('banners/{id}/edit', [BannerController::class, 'edit'])->name('banners.edit');
    Route::put('banners/{id}', [BannerController::class, 'update'])->name('banners.update');
    Route::delete('banners/{id}', [BannerController::class, 'destroy'])->name('banners.destroy');

    // 🔻 Category Management
    Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('categories/store', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('categories/{id}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('categories/{id}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // 🔻 Sub Category Management
    Route::get('subcategory', [SubCategoryController::class, 'index'])->name('subcategories.index');
    Route::get('subcategory/create', [SubCategoryController::class, 'create'])->name('subcategory.create');
    Route::post('subcategory/store', [SubCategoryController::class, 'store'])->name('subcategory.store');
    Route::get('subcategory/{id}/edit', [SubCategoryController::class, 'edit'])->name('subcategory.edit');
    Route::put('subcategory/{id}', [SubCategoryController::class, 'update'])->name('subcategory.update');
    Route::delete('subcategory/{id}', [SubCategoryController::class, 'destroy'])->name('subcategory.destroy');

    // 🔻 Brand Management
    Route::get('brands', [BrandController::class, 'index'])->name('brands.index');
    Route::get('brands/create', [BrandController::class, 'create'])->name('brands.create');
    Route::post('brands/store', [BrandController::class, 'store'])->name('brands.store');
    Route::get('brands/{id}/edit', [BrandController::class, 'edit'])->name('brands.edit');
    Route::put('brands/{id}', [BrandController::class, 'update'])->name('brands.update');
    Route::delete('brands/{id}', [BrandController::class, 'destroy'])->name('brands.destroy');

    // 🔻 Billing Management
    Route::get('billings', [BillingController::class, 'index'])->name('billings.index');
    Route::get('billings/{id}', [BillingController::class, 'show'])->name('billings.show');
    Route::delete('billings/{id}', [BillingController::class, 'destroy'])->name('billings.destroy');

    // 🔻 Shipping Management
    Route::get('shippings', [ShippingController::class, 'index'])->name('shipping.index');
    Route::get('shippings/create', [ShippingController::class, 'create'])->name('shippings.create');
    Route::post('shippings/store', [ShippingController::class, 'store'])->name('shippings.store');
    Route::get('shippings/{id}/edit', [ShippingController::class, 'edit'])->name('shippings.edit');
    Route::put('shippings/{id}', [ShippingController::class, 'update'])->name('shippings.update');
    Route::delete('shippings/{id}', [ShippingController::class, 'destroy'])->name('shippings.destroy');

    // 🔻 Order Management
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');

    // 🔻 User Management
    Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
});
