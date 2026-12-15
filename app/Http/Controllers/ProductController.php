<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Services\InventoryAIService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::with(['category', 'supplier', 'latestPrediction']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->input('status') === 'low') {
            $query->whereColumn('stock', '<=', 'min_stock');
        } elseif ($request->input('status') === 'safe') {
            $query->whereColumn('stock', '>', 'min_stock');
        }

        $products = $query->orderBy('name')->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();
        return view('products.create', compact('categories', 'suppliers'));
    }

    public function store(Request $request, InventoryAIService $aiService): RedirectResponse
    {
        $userId = $request->user()->id;

        $validated = $request->validate([
            'category_id' => ['required', Rule::exists('categories', 'id')->where('user_id', $userId)],
            'supplier_id' => ['required', Rule::exists('suppliers', 'id')->where('user_id', $userId)],
            'sku' => [
                'required',
                'string',
                'max:50',
                Rule::unique('products', 'sku')->where('user_id', $userId),
            ],
            'name' => ['required', 'string', 'max:150'],
            'unit' => ['required', 'string', 'max:30'],
            'buy_price' => ['required', 'numeric', 'min:0'],
            'sell_price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock' => ['required', 'integer', 'min:0'],
            'lead_time_days' => ['required', 'integer', 'min:1', 'max:60'],
        ]);

        $product = Product::create($validated);
        $aiService->analyzeProduct($product);

        return redirect()->route('products.index')
            ->with('success', "Produk '{$product->name}' berhasil ditambahkan dan dianalisis oleh AI.");
    }

    public function show(Product $product, InventoryAIService $aiService): View
    {
        $product->load(['category', 'supplier', 'latestPrediction']);

        if (!$product->latestPrediction) {
            $aiService->analyzeProduct($product);
            $product->load('latestPrediction');
        }

        $series30 = $aiService->getDailyOutboundSeries($product->id, 30);
        $dayLabels = [];
        for ($i = 29; $i >= 0; $i--) {
            $dayLabels[] = now()->subDays($i)->format('d/m');
        }

        $transactions = $product->stockTransactions()
            ->with('user')
            ->orderBy('transaction_date', 'desc')
            ->orderBy('id', 'desc')
            ->limit(15)
            ->get();

        return view('products.show', compact('product', 'series30', 'dayLabels', 'transactions'));
    }

    public function edit(Product $product): View
    {
        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();
        return view('products.edit', compact('product', 'categories', 'suppliers'));
    }

    public function update(Request $request, Product $product, InventoryAIService $aiService): RedirectResponse
    {
        $userId = $request->user()->id;

        $validated = $request->validate([
            'category_id' => ['required', Rule::exists('categories', 'id')->where('user_id', $userId)],
            'supplier_id' => ['required', Rule::exists('suppliers', 'id')->where('user_id', $userId)],
            'sku' => [
                'required',
                'string',
                'max:50',
                Rule::unique('products', 'sku')
                    ->where('user_id', $userId)
                    ->ignore($product->id),
            ],
            'name' => ['required', 'string', 'max:150'],
            'unit' => ['required', 'string', 'max:30'],
            'buy_price' => ['required', 'numeric', 'min:0'],
            'sell_price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock' => ['required', 'integer', 'min:0'],
            'lead_time_days' => ['required', 'integer', 'min:1', 'max:60'],
        ]);

        $product->update($validated);
        $aiService->analyzeProduct($product);

        return redirect()->route('products.index')
            ->with('success', "Data produk '{$product->name}' berhasil diperbarui.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', "Produk '{$name}' berhasil dihapus dari sistem.");
    }
}