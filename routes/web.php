<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FurnitureCategoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\frontend\CartController;
use App\Http\Controllers\frontend\CheckoutController;
use App\Http\Controllers\frontend\CustomerOrderController;
use App\Http\Controllers\frontend\HomeController;
use App\Http\Controllers\frontend\productController as FrontendProductController;
use App\Http\Controllers\frontend\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\frontend\ShopController;
use App\Http\Controllers\frontend\SearchController;
use App\Http\Controllers\frontend\SocialAuthController;
use App\Http\Controllers\frontend\CategoryPageController;
use App\Http\Controllers\frontend\PageController;
use App\Http\Controllers\frontend\ContactController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\frontend\SitemapController;


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:10,1')->name('contact.store');

Route::view('/login', 'frontend.auth.login')->name('login');
Route::view('/register', 'frontend.auth.register')->name('register');

Route::get('/auth/{provider}', [SocialAuthController::class, 'redirect'])
    ->whereIn('provider', ['google', 'facebook'])
    ->name('social.redirect');
Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])
    ->whereIn('provider', ['google', 'facebook'])
    ->name('social.callback');


Route::post('/register', [CustomerAuthController::class, 'register']);


Route::post('/login', [CustomerAuthController::class, 'login'])->middleware('throttle:10,1')->name('customer.login');

Route::post('/verify-otp', [CustomerAuthController::class, 'verifyOtp']);
Route::view('/verify-otp', 'frontend.auth.otp')->name('otp.form');


Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/categories', [CategoryPageController::class, 'index'])->name('categories');
Route::get('/search', [SearchController::class, 'index'])->name('search');

Route::get('/product/{product}', [FrontendProductController::class, 'show'])
    ->name('product.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add']);
Route::post('/cart/update', [CartController::class, 'update']);
Route::post('/cart/remove', [CartController::class, 'remove']);




Route::middleware('auth:customer')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('customer.profile');
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/place-order', [CheckoutController::class, 'placeOrder'])->name('checkout.place-order');
    Route::get('/my-orders', [CustomerOrderController::class, 'index'])->name('customer.orders.index');
    Route::get('/my-orders/{order}', [CustomerOrderController::class, 'show'])->name('customer.orders.show');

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
            Route::get('/orders/offline/create', [OrderController::class, 'createOffline'])
                ->name('orders.offline.create');
            Route::post('/orders/offline', [OrderController::class, 'storeOffline'])
                ->name('orders.offline.store');

            Route::get('/orders/{order}', [OrderController::class, 'show'])
                ->name('orders.show');
            Route::get('/orders/{order}/invoice', [OrderController::class, 'invoice'])
                ->name('orders.invoice');
            Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])
                ->name('orders.update-status');

            Route::get('/contact-messages', [ContactMessageController::class, 'index'])
                ->name('contact-messages.index');
            Route::get('/contact-messages/{contactMessage}', [ContactMessageController::class, 'show'])
                ->name('contact-messages.show');
            Route::post('/contact-messages/{contactMessage}/read', [ContactMessageController::class, 'markRead'])
                ->name('contact-messages.mark-read');
            Route::delete('/contact-messages/{contactMessage}', [ContactMessageController::class, 'destroy'])
                ->name('contact-messages.destroy');
        });


        Route::middleware('role:admin,sub_admin')->group(function () {
            Route::delete('/products/image/{image}', [ProductController::class, 'destroyImage'])
                ->name('products.image.destroy');
            Route::resource('products', ProductController::class);
            Route::get('/products/{product}', [ProductController::class, 'show'])
                ->name('products.show');

            Route::resource('categories', CategoryController::class)->except(['show']);
            Route::resource('furniture-categories', FurnitureCategoryController::class)->except(['show']);

            Route::get('/customers', [CustomerController::class, 'index'])
                ->name('customers.index');

            Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])
                ->name('customers.destroy');

            Route::get('/reports', [ReportController::class, 'index'])
                ->name('reports');
        });

        Route::middleware('role:admin')->group(function () {
            Route::resource('users', UserController::class)->except(['show']);

            Route::get('/settings', [SettingController::class, 'index'])
                ->name('settings');

            Route::post('/settings', [SettingController::class, 'update'])
                ->name('settings.update');
        });
    });
