<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\SiteSetting;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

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
        RateLimiter::for('login', function (Request $request): Limit {
            return Limit::perMinute(5)->by(
                Str::transliterate(Str::lower($request->string('email')).'|'.$request->ip())
            );
        });

        View::composer('layouts.app', function ($view): void {
            $view->with('siteSettings', SiteSetting::first());
        });

        View::composer('layouts.category-navigation', function ($view): void {
            $view->with(
                'navigationCategories',
                Category::query()
                    ->whereNull('parent_id')
                    ->where('is_active', true)
                    ->with(['children' => fn ($query) => $query->where('is_active', true)->orderBy('name')])
                    ->orderBy('name')
                    ->get()
            );
        });

        // Admin unread contact message count
        View::composer('layouts.admin', function ($view): void {
            $view->with(
                'unreadContactMessages',
                ContactMessage::where('is_read', false)->count()
            );
        });

        // order status counts for admin dashboard
        // Admin order status counts
        View::composer('layouts.admin', function ($view): void {

            // Only run these queries for admin sessions
            if (! session('is_admin')) {
                return;
            }

            $view->with([
                'pendingCount' => Order::where('status', 'new')->count(),

                'confirmedCount' => Order::where('status', 'confirmed')->count(),

                'shippingCount' => Order::where('status', 'shipped')->count(),

                'completeCount' => Order::where('status', 'complete')->count(),

                'cancelledCount' => Order::where('status', 'cancelled')->count(),
            ]);
        });
    }
}
