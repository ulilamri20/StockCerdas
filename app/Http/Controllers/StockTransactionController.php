<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;
use App\Services\InventoryAIService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StockTransactionController extends Controller
{
    public function index(Request $request): View
    {
        $query = StockTransaction::with(['product.category', 'user']);

        if ($request->filled('type') && in_array($request->input('type'), ['in', 'out'], true)) {
            $query->where('type', $request->input('type'));
        }

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->input('product_id'));
        }

        $transactions = $query->orderBy('transaction_date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(12)
            ->withQueryString();

        $products = Product::orderBy('name')->get();

        // 3 query sum() digabung jadi 1 query (kompatibel PostgreSQL Supabase & MySQL/SQLite lokal)
        $summary = StockTransaction::query()
            ->selectRaw("
                COALESCE(SUM(CASE WHEN type = 'in' THEN quantity ELSE 0 END), 0) AS total_in,
                COALESCE(SUM(CASE WHEN type = 'out' THEN quantity ELSE 0 END), 0) AS total_out,
                COALESCE(SUM(CASE WHEN type = 'out' THEN total_price ELSE 0 END), 0) AS revenue_out
            ")
            ->first();

        $totalIn = (int) ($summary->total_in ?? 0);
        $totalOut = (int) ($summary->total_out ?? 0);
        $revenueOut = (float) ($summary->revenue_out ?? 0);

        return view('transactions.index', compact(
            'transactions',
            'products',
            'totalIn',
            'totalOut',
            'revenueOut'
        ));
    }

    public function create(Request $request): View
    {
        $products = Product::with('category')->orderBy('name')->get();
        $selectedProductId = $request->input('product_id');
        $defaultType = in_array($request->input('type'), ['in', 'out'], true)
            ? $request->input('type')
            : 'out';

        $rawQty = $request->input('quantity');
        $suggestedQty = (is_numeric($rawQty) && (int) $rawQty > 0)
            ? (int) $rawQty
            : null;
        $defaultQty = $suggestedQty ?? 1;

        return view('transactions.create', compact(
            'products',
            'selectedProductId',
            'defaultType',
            'defaultQty',
            'suggestedQty'
        ));
    }

    public function store(Request $request, InventoryAIService $aiService): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'type' => ['required', 'in:in,out'],
            'quantity' => ['required', 'integer', 'min:1'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'transaction_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($validated['type'] === 'out' && $validated['quantity'] > $product->stock) {
            return back()
                ->withErrors(['quantity' => "Stok tidak mencukupi! Stok tersedia saat ini hanya {$product->stock} {$product->unit}."])
                ->withInput();
        }

        DB::transaction(function () use ($validated, $product, $aiService) {
            StockTransaction::create([
                'product_id' => $product->id,
                'user_id' => auth()->id(),
                'type' => $validated['type'],
                'quantity' => $validated['quantity'],
                'unit_price' => $validated['unit_price'],
                'total_price' => $validated['quantity'] * $validated['unit_price'],
                'notes' => $validated['notes'],
                'transaction_date' => $validated['transaction_date'],
            ]);

            if ($validated['type'] === 'in') {
                $product->increment('stock', $validated['quantity']);
            } else {
                $product->decrement('stock', $validated['quantity']);
            }

            $product->refresh();
            $aiService->analyzeProduct($product);
        });

        $label = $validated['type'] === 'in' ? 'Barang Masuk (Restock)' : 'Barang Keluar (Penjualan)';
        return redirect()->route('transactions.index')
            ->with('success', "Transaksi {$label} untuk '{$product->name}' berhasil dicatat & prediksi AI telah diperbarui.");
    }

    public function destroy(StockTransaction $transaction, InventoryAIService $aiService): RedirectResponse
    {
        $product = $transaction->product;

        DB::transaction(function () use ($transaction, $product, $aiService) {
            if ($product) {
                if ($transaction->type === 'in') {
                    $newStock = max(0, $product->stock - $transaction->quantity);
                    $product->update(['stock' => $newStock]);
                } else {
                    $product->increment('stock', $transaction->quantity);
                }
            }

            $transaction->delete();

            if ($product) {
                $product->refresh();
                $aiService->analyzeProduct($product);
            }
        });

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus dan stok produk telah disesuaikan kembali.');
    }
}