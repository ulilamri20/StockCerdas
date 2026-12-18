@extends('layouts.app')
@section('title', 'Data Produk & Stok')
@section('page_title', 'Manajemen Produk & Persediaan')
@section('page_subtitle', 'Kelola daftar barang toko, harga modal/jual, batas stok minimum, dan status prediksi AI')

@section('content')
<div class="card p-5 mb-5">
    <form method="GET" action="{{ route('products.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
        <div class="md:col-span-4">
            <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-1.5">Cari Nama / Kode SKU</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Contoh: Beras, Minyak, BRS-001..."
                   class="w-full px-3.5 py-2 rounded-[10px] border border-line bg-white text-sm text-ink placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition">
        </div>
        <div class="md:col-span-3">
            <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-1.5">Kategori</label>
            <select name="category_id" class="w-full px-3.5 py-2 rounded-[10px] border border-line bg-white text-sm text-ink focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-1.5">Status Stok</label>
            <select name="status" class="w-full px-3.5 py-2 rounded-[10px] border border-line bg-white text-sm text-ink focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition">
                <option value="">Semua Status</option>
                <option value="low" {{ request('status') === 'low' ? 'selected' : '' }}>Stok Menipis</option>
                <option value="safe" {{ request('status') === 'safe' ? 'selected' : '' }}>Stok Aman</option>
            </select>
        </div>
        <div class="md:col-span-3 flex flex-wrap gap-2">
            <button type="submit" class="px-4 py-2 rounded-[10px] bg-ink hover:bg-slate-800 text-white text-sm font-semibold transition-colors duration-150">Filter</button>
            <a href="{{ route('products.index') }}" class="px-3.5 py-2 rounded-[10px] border border-line bg-white hover:bg-slate-50 text-ink text-sm font-semibold transition-colors duration-150">Reset</a>
            <a href="{{ route('products.create') }}" class="ml-auto px-3.5 py-2 rounded-[10px] bg-[#059669] hover:bg-[#047857] text-white text-sm font-semibold shadow-sm shadow-emerald-600/20 transition-colors duration-150">+ Produk</a>
        </div>
    </form>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[960px]">
            <thead>
                <tr class="bg-[#F8FAFC] border-b border-line text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    <th class="py-3 px-5">SKU &amp; Nama Barang</th>
                    <th class="py-3 px-4">Kategori &amp; Supplier</th>
                    <th class="py-3 px-4 text-right">Harga Beli / Jual</th>
                    <th class="py-3 px-4 text-center">Stok Saat Ini</th>
                    <th class="py-3 px-4">Rekomendasi AI</th>
                    <th class="py-3 px-5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($products as $product)
                    @php
                        $isLow = $product->isLowStock();
                        $pred = $product->latestPrediction;
                        $stock = (int) $product->stock;
                        $thumbClass = $stock <= 0
                            ? 'bg-[#FEF2F2] text-[#DC2626]'
                            : ($isLow ? 'bg-[#FFFBEB] text-[#D97706]' : 'bg-[#ECFDF5] text-[#059669]');
                        $pillClass = $stock <= 0
                            ? 'bg-[#FEF2F2] text-[#DC2626] border-[#FECACA]'
                            : ($isLow ? 'bg-[#FFFBEB] text-[#D97706] border-[#FDE68A]' : 'bg-[#ECFDF5] text-[#059669] border-[#A7F3D0]');
                    @endphp
                    <tr class="hover:bg-slate-50/70 transition-colors duration-150">
                        <td class="py-3.5 px-5">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-[10px] {{ $thumbClass }} flex items-center justify-center font-bold text-xs shrink-0">
                                    {{ strtoupper(mb_substr($product->name, 0, 2)) }}
                                </div>
                                <div class="min-w-0">
                                    <a href="{{ route('products.show', $product) }}" class="block font-semibold text-ink hover:text-[#047857] truncate max-w-[220px]">
                                        {{ $product->name }}
                                    </a>
                                    <span class="inline-block mt-0.5 text-[11px] text-ink2 font-mono">{{ $product->sku }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border bg-[#EEF2FF] text-[#4F46E5] border-[#C7D2FE]">{{ $product->category->name ?? '—' }}</span>
                            <p class="text-xs text-ink2 mt-1">{{ $product->supplier->name ?? '—' }}</p>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <p class="text-xs text-ink2 tnum">Beli: Rp {{ number_format($product->buy_price, 0, ',', '.') }}</p>
                            <p class="font-semibold text-ink tnum">Jual: Rp {{ number_format($product->sell_price, 0, ',', '.') }}</p>
                            <span class="text-[11px] text-[#059669] font-semibold tnum">Margin {{ $product->profit_margin }}%</span>
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $pillClass }} tnum">
                                {{ $product->stock }} {{ $product->unit }}
                            </span>
                            <p class="text-[11px] text-ink2 mt-1 tnum">Min: {{ $product->min_stock }} {{ $product->unit }}</p>
                        </td>
                        <td class="py-3.5 px-4">
                            @if($pred && $pred->recommended_restock_qty > 0)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border bg-[#EEF2FF] text-[#4F46E5] border-[#C7D2FE] tnum">
                                    Restock +{{ $pred->recommended_restock_qty }} {{ $product->unit }}
                                </span>
                                <p class="text-[11px] text-ink2 mt-1 tnum">Habis dlm ±{{ $pred->days_until_stockout }} hari</p>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border bg-[#ECFDF5] text-[#059669] border-[#A7F3D0]">✓ Stok Tercukupi</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('products.show', $product) }}" class="px-2.5 py-1.5 rounded-lg border border-line bg-white hover:bg-slate-50 text-ink text-xs font-semibold transition-colors duration-150">Detail</a>
                                <a href="{{ route('products.edit', $product) }}" class="px-2.5 py-1.5 rounded-lg border border-line bg-white hover:bg-slate-50 text-ink text-xs font-semibold transition-colors duration-150">Edit</a>
                                <form method="POST" action="{{ route('products.destroy', $product) }}" class="inline" onsubmit="return confirm('Hapus produk ini beserta riwayat transaksinya?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold transition-colors duration-150">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-sm text-ink2">Belum ada data produk yang ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(method_exists($products, 'links'))
        <div class="px-6 py-4 border-t border-line">{{ $products->links() }}</div>
    @endif
</div>
@endsection
