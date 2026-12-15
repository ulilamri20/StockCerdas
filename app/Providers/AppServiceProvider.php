<?php

namespace App\Providers;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public static ?Collection $sharedLowStock = null;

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

            if (self::$sharedLowStock === null || $cachedUserId !== auth()->id()) {
                $cachedUserId = auth()->id();
                try {
                    self::$sharedLowStock = Product::with('latestPrediction')
                        ->whereColumn('stock', '<=', 'min_stock')
                        ->orderBy('stock', 'asc')
                        ->get();
                } catch (\Throwable $e) {
                    self::$sharedLowStock = collect();
                }
            }

            $view->with([
                'lowStockAlerts' => self::$sharedLowStock,
                'lowStockCount' => self::$sharedLowStock->count(),
            ]);
        });
    }
}