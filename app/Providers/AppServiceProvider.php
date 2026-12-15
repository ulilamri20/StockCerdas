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
            if (!auth()->check()) {
                $view->with([
                    'lowStockAlerts' => collect(),
                    'lowStockCount' => 0,
                ]);
                return;
            }

            static $cachedUserId = null;
            static $lowStockAlerts = null;

            if ($lowStockAlerts === null || $cachedUserId !== auth()->id()) {
                $cachedUserId = auth()->id();
                try {
                    $lowStockAlerts = Product::with('latestPrediction')
                        ->whereColumn('stock', '<=', 'min_stock')
                        ->orderBy('stock', 'asc')
                        ->get();
                } catch (\Throwable $e) {
                    $lowStockAlerts = collect();
                }
            }

            $view->with([
                'lowStockAlerts' => $lowStockAlerts,
                'lowStockCount' => $lowStockAlerts->count(),
            ]);
        });
    }
}