<?php

namespace App\Providers;

use App\Models\Product;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }

        View::composer('*', function ($view) {
            static $lowStockCount = null;

            if ($lowStockCount === null) {
                try {
                    $lowStockCount = Product::whereColumn('stock', '<=', 'min_stock')->count();
                } catch (\Throwable $e) {
                    $lowStockCount = 0;
                }
            }

            $view->with('lowStockCount', $lowStockCount);
        });
    }
}<?php

namespace App\Providers;

use App\Models\Product;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }

        View::composer('*', function ($view) {
            static $lowStockCount = null;

            if ($lowStockCount === null) {
                try {
                    $lowStockCount = Product::whereColumn('stock', '<=', 'min_stock')->count();
                } catch (\Throwable $e) {
                    $lowStockCount = 0;
                }
            }

            $view->with('lowStockCount', $lowStockCount);
        });
    }
}