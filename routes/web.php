<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\HTTP\Middleware\AuthAdmin;


Auth::routes();

Route::get('/', [HomeController::class, 'index'])->name('home.index');

// to Check The Normally User Customur
Route::middleware(['auth'])->group( function(){
    Route::get('/account-dashboard', [UserController::class, 'index'])->name('user.index');
} );

// To Check The User Is Admin TO open DashBoard
Route::middleware(['auth', AuthAdmin::class])->group( function(){

    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');

    Route::get('/admin/brands', [AdminController::class, 'brands'])->name('admin.brands');
    Route::get('/admin/brands/add', [AdminController::class, 'add_brand'])->name('admin.brand.add');
    Route::post('/admin/brands/store', [AdminController::class, 'store_brand'])->name('admin.brand.store');
    Route::get('/admin/brands/edit/{id}', [AdminController::class, 'edit_brand'])->name('admin.brand.edit');
    Route::post('/admin/brands/update', [AdminController::class, 'update_brand'])->name('admin.brand.update');
    Route::get('/admin/brands/delete/{id}', [AdminController::class, 'delete_brand'])->name('admin.brand.remove');

    Route::get('/admin/categories', [AdminController::class, 'category'])->name('admin.categories');
    Route::get('/admin/catetory/add', [AdminController::class, 'add_category'])->name('admin.category.add');
    Route::post('/admin/category/store', [AdminController::class, 'store_category'])->name('admin.category.store');
    Route::get('/admin/category/edit/{id}', [AdminController::class, 'edit_category'])->name('admin.category.edit');
    Route::post('/admin/category/update', [AdminController::class, 'update_category'])->name('admin.category.update');

    Route::get('/admin/category/delete/{id}', [AdminController::class, 'delete_category'])->name('admin.category.remove');

    Route::get('/admin/products', [AdminController::class, 'product'])->name('admin.products');
    Route::get('/admin/product/add', [AdminController::class, 'add_product'])->name('admin.product.add');
} );

