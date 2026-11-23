<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\SiteSetting;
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
    }
}
