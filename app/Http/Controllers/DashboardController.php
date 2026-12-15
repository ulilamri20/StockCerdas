<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;
use App\Providers\AppServiceProvider;
use App\Services\InventoryAIService;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(InventoryAIService $aiService): View
    {
        // 1. Ambil seluruh produk + relasinya cukup 1 KALI
        $products = Product::with(['category', 'supplier', 'latestPrediction'])->get();

        // Jalankan prediksi otomatis hanya jika produk ada namun belum punya prediksi sama sekali
        if ($products->isNotEmpty() && $products->every(fn ($p) => $p->latestPrediction === null)) {
            $aiService->analyzeAllProducts();
            $products = Product::with(['category', 'supplier', 'latestPrediction'])->get();
        }

        $totalProducts = $products->count();
        $totalStockUnits = $products->sum('stock');
        $totalAssetValue = $products->sum(fn ($p) => $p->stock * $p->buy_price);
        $lowStockProducts = $products->filter(fn ($p) => $p->stock <= $p->min_stock)->sortBy('stock')->values();

        // Setor hasil stok menipis ke AppServiceProvider agar navbar tidak query database lagi
        AppServiceProvider::$sharedLowStock = $lowStockProducts;

        // 2. Olah rekomendasi restock AI langsung dari koleksi $products (0 query tambahan)
        $restockRecommendations = $products
            ->filter(fn ($p) => $p->latestPrediction && $p->latestPrediction->recommended_restock_qty > 0)
            ->map(function ($p) {
                $pred = $p->latestPrediction;
                $pred->setRelation('product', $p);
                return $pred;
            })
            ->sortBy('days_until_stockout')
            ->values();

        $estimatedRestockBudget = $restockRecommendations->sum(function ($pred) {
            return $pred->recommended_restock_qty * ($pred->product->buy_price ?? 0);
        });

        // 3. Data Grafik 14 Hari Terakhir (1 Query Agregasi)
        $startDate = Carbon::today()->subDays(13)->format('Y-m-d');
        $txSummary = StockTransaction::selectRaw('DATE(transaction_date) as tx_date, type, SUM(quantity) as total_qty')
            ->whereDate('transaction_date', '>=', $startDate)
            ->groupBy('tx_date', 'type')
            ->get()
            ->groupBy('tx_date');

        $chartLabels = [];
        $inboundData = [];
        $outboundData = [];

        for ($i = 13; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dateStr = $date->format('Y-m-d');
            $chartLabels[] = $date->format('d M');

            $dayRecords = $txSummary->get($dateStr, collect());
            $inboundData[] = (int) ($dayRecords->firstWhere('type', 'in')->total_qty ?? 0);
            $outboundData[] = (int) ($dayRecords->firstWhere('type', 'out')->total_qty ?? 0);
        }

        // Data Grafik Top 6 Rekomendasi Restock AI
        $topRestock = $restockRecommendations->take(6);
        $aiChartLabels = $topRestock->map(fn ($p) => mb_strimwidth($p->product->name ?? '-', 0, 22, '...'))->values();
        $aiChartQty = $topRestock->pluck('recommended_restock_qty')->values();
        $aiChartCurrent = $topRestock->map(fn ($p) => $p->product->stock ?? 0)->values();

        // 4. Transaksi Terbaru
        $recentTransactions = StockTransaction::with(['product', 'user'])
            ->orderBy('transaction_date', 'desc')
            ->orderBy('id', 'desc')
            ->limit(7)
            ->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalStockUnits',
            'totalAssetValue',
            'lowStockProducts',
            'restockRecommendations',
            'estimatedRestockBudget',
            'chartLabels',
            'inboundData',
            'outboundData',
            'aiChartLabels',
            'aiChartQty',
            'aiChartCurrent',
            'recentTransactions'
        ));
    }
}