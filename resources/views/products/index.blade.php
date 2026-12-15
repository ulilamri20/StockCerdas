@extends('layouts.app')
@section('title', 'Data Produk & Stok')
@section('page_title', 'Manajemen Produk & Persediaan')
@section('page_subtitle', 'Kelola daftar barang toko, harga modal/jual, batas stok minimum, dan status prediksi AI')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 mb-6">
    <form method="GET" action="{{ route('products.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
        <div class="md:col-span-4">
            <label class="block text-xs font-bold text-slate-600 mb-1">Cari Nama / Kode SKU</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Contoh: Beras, Minyak, BRS-001..."
                   class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:border-indigo-600 outline-none">
        </div>
        <div class="md:col-span-3">
            <label class="block text-xs font-bold text-slate-600 mb-1">Kategori</label>
            <select name="category_id" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:border-indigo-600 outline-none">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-bold text-slate-600 mb-1">Status Stok</label>
            <select name="status" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:border-indigo-600 outline-none">
                <option value="">Semua Status</option>
                <option value="low" {{ request('status') === 'low' ? 'selected' : '' }}>Stok Menipis</option>
                <option value="safe" {{ request('status') === 'safe' ? 'selected' : '' }}>Stok Aman</option>
            </select>
        </div>
        <div class="md:col-span-3 flex gap-2">
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-sm font-bold">Filter</button>
            <a href="{{ route('products.index') }}" class="px-3.5 py-2 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-sm font-semibold">Reset</a>
            <a href="{{ route('products.create') }}" class="ml-auto px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold shadow-sm">+ Produk</a>
        </div>
    </form>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                    <th class="py-3.5 px-4">SKU & Nama Barang</th>
                    <th class="py-3.5 px-4">Kategori & Supplier</th>
                    <th class="py-3.5 px-4 text-right">Harga Beli / Jual</th>
                    <th class="py-3.5 px-4 text-center">Stok Saat Ini</th>
                    <th class="py-3.5 px-4">Rekomendasi AI</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($products as $product)
                    @php
                        $isLow = $product->isLowStock();
                        $pred = $product->latestPrediction;
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-3.5 px-4">
                            <span class="inline-block px-2 py-0.5 rounded bg-slate-100 text-slate-600 font-mono text-xs font-bold">{{ $product->sku }}</span>
                            <a href="{{ route('products.show', $product) }}" class="block font-bold text-slate-900 hover:text-indigo-600 mt-1">
                                {{ $product->name }}
                            </a>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="text-xs font-semibold text-indigo-700 bg-indigo-50 px-2.5 py-0.5 rounded-full">{{ $product->category->name ?? '-' }}</span>
                            <p class="text-xs text-slate-500 mt-1">{{ $product->supplier->name ?? '-' }}</p>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <p class="text-xs text-slate-500">Beli: Rp {{ number_format($product->buy_price, 0, ',', '.') }}</p>
                            <p class="font-bold text-slate-900">Jual: Rp {{ number_format($product->sell_price, 0, ',', '.') }}</p>
                            <span class="text-[11px] text-emerald-600 font-semibold">Margin {{ $product->profit_margin }}%</span>
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold {{ $isLow ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                {{ $product->stock }} {{ $product->unit }}
                            </span>
                            <p class="text-[11px] text-slate-400 mt-1">Min: {{ $product->min_stock }} {{ $product->unit }}</p>
                        </td>
                        <td class="py-3.5 px-4">
                            @if($pred && $pred->recommended_restock_qty > 0)
                                <span class="inline-block px-2.5 py-1 rounded-lg bg-purple-50 border border-purple-200 text-purple-700 text-xs font-bold">
                                    Restock +{{ $pred->recommended_restock_qty }} {{ $product->unit }}
                                </span>
                                <p class="text-[11px] text-slate-500 mt-0.5">Habis dlm ±{{ $pred->days_until_stockout }} hari</p>
                            @else
                                <span class="text-xs font-semibold text-emerald-600">✓ Stok Tercukupi</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('products.show', $product) }}" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">Detail</a>
                                <a href="{{ route('products.edit', $product) }}" class="px-2.5 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-bold">Edit</a>
                                <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini beserta riwayat transaksinya?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-slate-500">Belum ada data produk yang ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-slate-100">
        {{ $products->links() }}
    </div>
</div>
@endsection
