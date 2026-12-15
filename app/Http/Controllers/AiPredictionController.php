<?php

namespace App\Http\Controllers;

use App\Models\AiPrediction;
use App\Models\Product;
use App\Services\InventoryAIService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AiPredictionController extends Controller
{
    public function index(Request $request, InventoryAIService $aiService): View
    {
        if (AiPrediction::count() === 0 && Product::count() > 0) {
            $aiService->analyzeAllProducts();
        }

        // Simulator Skenario Lonjakan/Penurunan Permintaan (-30% s/d +60%)
        $growth = (float) $request->input('growth', 0);
        $growth = max(-30, min(60, $growth));

        $products = Product::with(['category', 'supplier', 'latestPrediction'])->get();

        $analysisRows = $products->map(function (Product $product) use ($aiService, $growth) {
            if ($growth != 0.0) {
                $sim = $aiService->simulateProduct($product, $growth);
                return [
                    'product' => $product,
                    'predicted_daily_demand' => $sim['predicted_daily_demand'],
                    'predicted_7day_demand' => $sim['predicted_7day_demand'],
                    'predicted_30day_demand' => $sim['predicted_30day_demand'],
                    'recommended_restock_qty' => $sim['recommended_restock_qty'],
                    'safety_stock' => $sim['safety_stock'],
                    'reorder_point' => $sim['reorder_point'],
                    'days_until_stockout' => $sim['days_until_stockout'],
                    'confidence_score' => $sim['confidence_score'],
                    'trend_direction' => $sim['trend_direction'],
                    'insight_summary' => $sim['insight_summary'],
                    'estimated_cost' => $sim['recommended_restock_qty'] * $product->buy_price,
                ];
            }

            $pred = $product->latestPrediction;
            return [
                'product' => $product,
                'predicted_daily_demand' => $pred->predicted_daily_demand ?? 0,
                'predicted_7day_demand' => $pred->predicted_7day_demand ?? 0,
                'predicted_30day_demand' => $pred->predicted_30day_demand ?? 0,
                'recommended_restock_qty' => $pred->recommended_restock_qty ?? 0,
                'safety_stock' => $pred->safety_stock ?? 0,
                'reorder_point' => $pred->reorder_point ?? 0,
                'days_until_stockout' => $pred->days_until_stockout ?? 99.9,
                'confidence_score' => $pred->confidence_score ?? 85.0,
                'trend_direction' => $pred->trend_direction ?? 'Stabil',
                'insight_summary' => $pred->insight_summary ?? '-',
                'estimated_cost' => ($pred->recommended_restock_qty ?? 0) * $product->buy_price,
            ];
        })->sortBy('days_until_stockout')->values();

        $totalRestockItems = $analysisRows->where('recommended_restock_qty', '>', 0)->count();
        $totalRestockUnits = $analysisRows->sum('recommended_restock_qty');
        $totalEstimatedBudget = $analysisRows->sum('estimated_cost');
        $avgConfidence = round($analysisRows->avg('confidence_score') ?? 0, 1);

        return view('ai.index', compact(
            'analysisRows',
            'growth',
            'totalRestockItems',
            'totalRestockUnits',
            'totalEstimatedBudget',
            'avgConfidence'
        ));
    }

    public function retrainAll(InventoryAIService $aiService): RedirectResponse
    {
        $count = $aiService->analyzeAllProducts();

        return redirect()->route('ai.index')
            ->with('success', "Model Machine Learning berhasil melatih ulang & memperbarui prediksi untuk {$count} produk!");
    }
}
