<?php

namespace App\Http\Controllers;

use App\Models\AiPrediction;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Services\InventoryAIService;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(InventoryAIService $aiService): View
    {
        // Pastikan prediksi AI tersedia jika tabel masih kosong
        if (AiPrediction::count() === 0 && Product::count() > 0) {
            $aiService->analyzeAllProducts();
        }

        $products = Product::with(['category', 'supplier', 'latestPrediction'])->get();

        $totalProducts = $products->count();
        $totalStockUnits = $products->sum('stock');
        $totalAssetValue = $products->sum(fn ($p) => $p->stock * $p->buy_price);
        $lowStockProducts = $products->filter(fn ($p) => $p->stock <= $p->min_stock)->sortBy('stock');

        // Estimasi anggaran restock rekomendasi AI
        $restockRecommendations = AiPrediction::with(['product.supplier'])
            ->where('recommended_restock_qty', '>', 0)
            ->orderBy('days_until_stockout', 'asc')
            ->get();

        $estimatedRestockBudget = $restockRecommendations->sum(function ($pred) {
            return $pred->recommended_restock_qty * ($pred->product->buy_price ?? 0);
        });

        
        // Data Grafik 14 Hari Terakhir (1 Query Agregasi - Cepat)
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

        // Transaksi Terbaru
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
