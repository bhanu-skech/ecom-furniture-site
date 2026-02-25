<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\frontend\CartController;
use App\Http\Controllers\frontend\HomeController;
use App\Http\Controllers\frontend\productController as FrontendProductController;
use App\Http\Controllers\frontend\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\frontend\ShopController;


Route::get('/', [HomeController::class, 'index'])->name('home');

Route::view('/login', 'frontend.auth.login')->name('login');
Route::view('/register', 'frontend.auth.register')->name('register');


Route::post('/register', [CustomerAuthController::class, 'register']);


Route::post('/login', [CustomerAuthController::class, 'login'])->name('customer.login');

Route::post('/verify-otp', [CustomerAuthController::class, 'verifyOtp']);
Route::view('/verify-otp', 'frontend.auth.otp')->name('otp.form');


Route::get('/shop', [ShopController::class, 'index'])->name('shop');

Route::get('/product/{product}', [FrontendProductController::class, 'show'])
    ->name('product.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add']);
Route::post('/cart/update', [CartController::class, 'update']);
Route::post('/cart/remove', [CartController::class, 'remove']);




Route::middleware('auth:customer')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('customer.profile');

    Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('customer.logout');
});

Route::get('/admin/login', [LoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [LoginController::class, 'login'])->name('admin.login');
Route::post('/admin/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->prefix('admin')->name('admin.')->middleware('auth:web')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::middleware('role:admin,sub_admin,staff')->group(function () {
            Route::get('/orders', [OrderController::class, 'index'])
                ->name('orders.index');

            Route::get('/orders/{order}', [OrderController::class, 'show'])
                ->name('orders.show');
        });


        Route::middleware('role:admin,sub_admin')->group(function () {
            Route::resource('products', ProductController::class);
            Route::get('/products/{product}', [ProductController::class, 'show'])
                ->name('products.show');

            Route::resource('categories', CategoryController::class);

            Route::get('/customers', [CustomerController::class, 'index'])
                ->name('customers.index');

            Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])
                ->name('customers.destroy');

            Route::get('/reports', [ReportController::class, 'index'])
                ->name('reports');
        });

        Route::middleware('role:admin')->group(function () {
            Route::resource('users', UserController::class);

            Route::get('/settings', [SettingController::class, 'index'])
                ->name('settings');

            Route::post('/settings', [SettingController::class, 'update'])
                ->name('settings.update');
        });
    });
