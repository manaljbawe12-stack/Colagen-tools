<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;


Route::get('/', [HomeController::class, 'index']);


Route::get('/about', function () {
    return view('about');
})->name('about');


Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/categories', [ProductController::class, 'categories'])
    ->name('categories.index');

/*
|--------------------------------------------------------------------------
| المنتجات للواجهة الأمامية
|--------------------------------------------------------------------------
*/

Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');


Route::get('/products/category/{slug}', [ProductController::class, 'category'])
    ->name('products.category');


Route::get('/products/{slug}', [ProductController::class, 'show'])
    ->name('products.show');



/*
|--------------------------------------------------------------------------
| تسجيل دخول المدير
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');


Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.submit');


Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->name('admin.logout');



/*
|--------------------------------------------------------------------------
| لوحة التحكم
|--------------------------------------------------------------------------
*/

Route::get('/admin', function () {
    return view('admin.dashboard');
})
->middleware('admin')
->name('admin.dashboard');



/*
|--------------------------------------------------------------------------
| إدارة المنتجات
|--------------------------------------------------------------------------
*/

Route::middleware('admin')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::resource('products', AdminProductController::class);

    });