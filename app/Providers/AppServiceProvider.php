<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        view()->composer('*', function ($view) {
            $view->with('globalSettings', Setting::first());
        });

        view()->composer('frontend.partials.footer', function ($view) {
            $view->with('footerCategories', Category::where('status', 1)->orderBy('name')->take(6)->get());
        });

        view()->composer(['components.admin.sidebar', 'components.admin.topbar'], function ($view) {
            if (auth()->check()) {
                $view->with([
                    'unreadContactCount' => ContactMessage::where('is_read', false)->count(),
                    'latestUnreadContactMessages' => ContactMessage::where('is_read', false)
                        ->latest()
                        ->take(5)
                        ->get(),
                    'latestNotificationOrders' => Order::latest()
                        ->take(5)
                        ->get(),
                ]);
            }
        });
    }
}
