<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Setting;
use App\Models\Product;

use Illuminate\Pagination\Paginator;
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
    public function boot()
{
    view()->share('setting', Setting::first());
    view()->share('footerProducts',Product::where('status', 1)
                ->orderBy('sort_order', 'asc')
                ->take(4)
                ->get()
        );

    Paginator::useTailwind();

}
}
