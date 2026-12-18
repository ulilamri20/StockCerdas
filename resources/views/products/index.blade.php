@extends('layouts.app')
@section('title', 'Data Produk & Stok')
@section('page_title', 'Manajemen Produk & Persediaan')
@section('page_subtitle', 'Kelola daftar barang toko, harga modal/jual, batas stok minimum, dan status prediksi AI')

@section('content')
@php
    $isEmptyProducts = method_exists($products, 'count') ? $products->count() === 0 : count($products) === 0;
@endphp
<div class="card p-5 mb-5">
    <form id="productFilterForm" method="GET" action="{{ route('products.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
        <div class="md:col-span-4">
            <label for="productSearch" class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-1.5">Cari Produk atau SKU</label>
            <div class="relative">
                <input type="text" id="productSearch" name="search" value="{{ request('search') }}" autocomplete="off"
                       placeholder="Ketik nama produk atau kode SKU (mis. Gula Pasir, GLA-003)..."
                       class="w-full pl-3.5 pr-10 py-2 rounded-[10px] border border-line bg-white text-sm text-ink placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition">
                <button type="button" id="productSearchClear" title="Hapus pencarian" aria-label="Hapus pencarian"
                        class="cursor-interactive absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-ink {{ request('search') ? '' : 'hidden' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
        <div class="md:col-span-3">
            <label for="productCategory" class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-1.5">Kategori</label>
            <select id="productCategory" name="category_id" class="cursor-interactive w-full px-3.5 py-2 rounded-[10px] border border-line bg-white text-sm text-ink focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-2">
            <label for="productStatus" class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-1.5">Status Stok</label>
            <select id="productStatus" name="status" class="cursor-interactive w-full px-3.5 py-2 rounded-[10px] border border-line bg-white text-sm text-ink focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition">
                <option value="">Semua Status</option>
                <option value="safe" {{ request('status') === 'safe' ? 'selected' : '' }}>Stok Aman</option>
                <option value="low" {{ request('status') === 'low' ? 'selected' : '' }}>Stok Menipis</option>
                <option value="out" {{ request('status') === 'out' ? 'selected' : '' }}>Stok Habis</option>
            </select>
        </div>
        <div class="md:col-span-3 flex flex-wrap gap-2">
            <button type="submit" class="cursor-interactive px-4 py-2 rounded-[10px] bg-ink hover:bg-slate-800 text-white text-sm font-semibold">Filter</button>
            <button type="button" id="productReset" class="cursor-interactive px-3.5 py-2 rounded-[10px] border border-line bg-white hover:bg-slate-50 text-ink text-sm font-semibold">Reset</button>
            <a href="{{ route('products.create') }}" class="ml-auto px-3.5 py-2 rounded-[10px] bg-[#059669] hover:bg-[#047857] text-white text-sm font-semibold shadow-sm shadow-emerald-600/20 transition-colors duration-150">+ Produk</a>
        </div>
    </form>
</div>

<div class="card overflow-hidden">
    {{-- Hanya scroll vertikal, tanpa transisi/hover/spotlight di container: overflow-x-hidden mencegah scrollbar horizontal saat baris di-hover (scale 1.01). --}}
    <div id="productTableScroll" class="overflow-y-auto overflow-x-hidden transition-none max-h-[calc(100vh-17rem)]">
        <table class="w-full table-fixed text-left border-collapse">
            <thead>
                <tr class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    <th class="sticky top-0 z-10 bg-[#F8FAFC] border-b border-line py-3 pl-4 pr-3 w-[39%] min-[1200px]:w-[22%]">SKU &amp; Nama Barang</th>
                    <th class="sticky top-0 z-10 bg-[#F8FAFC] border-b border-line py-3 px-3 hidden min-[1200px]:table-cell min-[1200px]:w-[16%]">Kategori &amp; Supplier</th>
                    <th class="sticky top-0 z-10 bg-[#F8FAFC] border-b border-line py-3 px-3 text-right hidden min-[1200px]:table-cell min-[1200px]:w-[15%]">Harga Beli / Jual</th>
                    <th class="sticky top-0 z-10 bg-[#F8FAFC] border-b border-line py-3 px-3 text-center w-[26%] min-[1200px]:w-[12%]">Stok Saat Ini</th>
                    <th class="sticky top-0 z-10 bg-[#F8FAFC] border-b border-line py-3 px-3 hidden min-[1200px]:table-cell min-[1200px]:w-[16%]">Rekomendasi AI</th>
                    <th class="sticky top-0 z-10 bg-[#F8FAFC] border-b border-line py-3 pl-3 pr-4 text-right w-[35%] min-[1200px]:w-[19%]">Aksi</th>
                </tr>
            </thead>
            <tbody id="productTableBody" class="divide-y divide-slate-100 text-sm">
                @forelse($products as $product)
                    @php
                        $isLow = $product->isLowStock();
                        $pred = $product->latestPrediction;
                        $stock = (int) $product->stock;
                        $minStock = (int) $product->min_stock;
                        $thumbClass = $stock <= 0
                            ? 'bg-[#FEF2F2] text-[#DC2626]'
                            : ($isLow ? 'bg-[#FFFBEB] text-[#D97706]' : 'bg-[#ECFDF5] text-[#059669]');
                        $pillClass = $stock <= 0
                            ? 'bg-[#FEF2F2] text-[#DC2626] border-[#FECACA]'
                            : ($isLow ? 'bg-[#FFFBEB] text-[#D97706] border-[#FDE68A]' : 'bg-[#ECFDF5] text-[#059669] border-[#A7F3D0]');
                    @endphp
                    <tr class="product-row hover:bg-slate-50/70 transition-colors duration-150"
                        data-name="{{ mb_strtolower($product->name) }}"
                        data-sku="{{ mb_strtolower($product->sku) }}"
                        data-category="{{ $product->category_id ?? '' }}"
                        data-stock="{{ $stock }}"
                        data-min="{{ $minStock }}">
                        <td class="py-3.5 pl-4 pr-3">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-9 h-9 rounded-[10px] {{ $thumbClass }} flex items-center justify-center font-bold text-xs shrink-0">
                                    {{ strtoupper(mb_substr($product->name, 0, 2)) }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <a href="{{ route('products.show', $product) }}" title="{{ $product->name }}" class="block font-semibold text-ink hover:text-[#047857] truncate">
                                        {{ $product->name }}
                                    </a>
                                    <span title="{{ $product->sku }}" class="block mt-0.5 text-[11px] text-ink2 font-mono truncate">{{ $product->sku }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-3 hidden min-[1200px]:table-cell">
                            <span title="{{ $product->category->name ?? '—' }}" class="inline-block max-w-full truncate align-middle px-2 py-0.5 rounded-full text-xs font-medium border bg-[#EEF2FF] text-[#4F46E5] border-[#C7D2FE]">{{ $product->category->name ?? '—' }}</span>
                            <p title="{{ $product->supplier->name ?? '—' }}" class="text-xs text-ink2 mt-1 truncate">{{ $product->supplier->name ?? '—' }}</p>
                        </td>
                        <td class="py-3.5 px-3 text-right hidden min-[1200px]:table-cell">
                            <p title="Beli: Rp {{ number_format($product->buy_price, 0, ',', '.') }}" class="text-xs text-ink2 tnum truncate">Beli: Rp {{ number_format($product->buy_price, 0, ',', '.') }}</p>
                            <p title="Jual: Rp {{ number_format($product->sell_price, 0, ',', '.') }}" class="font-semibold text-ink tnum truncate">Jual: Rp {{ number_format($product->sell_price, 0, ',', '.') }}</p>
                            <span class="block text-[11px] text-[#059669] font-semibold tnum truncate">Margin {{ $product->profit_margin }}%</span>
                        </td>
                        <td class="py-3.5 px-3 text-center">
                            <span title="{{ $product->stock }} {{ $product->unit }}" class="inline-block max-w-full truncate align-middle px-2 py-0.5 rounded-full text-xs font-medium border {{ $pillClass }} tnum">
                                {{ $product->stock }} {{ $product->unit }}
                            </span>
                            <p title="Min: {{ $product->min_stock }} {{ $product->unit }}" class="text-[11px] text-ink2 mt-1 tnum truncate">Min: {{ $product->min_stock }} {{ $product->unit }}</p>
                        </td>
                        <td class="py-3.5 px-3 hidden min-[1200px]:table-cell">
                            @if($pred && $pred->recommended_restock_qty > 0)
                                <span title="Restock +{{ $pred->recommended_restock_qty }} {{ $product->unit }}" class="inline-block max-w-full truncate align-middle px-2 py-0.5 rounded-full text-xs font-medium border bg-[#EEF2FF] text-[#4F46E5] border-[#C7D2FE] tnum">
                                    Restock +{{ $pred->recommended_restock_qty }} {{ $product->unit }}
                                </span>
                                <p class="text-[11px] text-ink2 mt-1 tnum truncate">Habis dlm ±{{ $pred->days_until_stockout }} hari</p>
                            @else
                                <span class="inline-block max-w-full truncate align-middle px-2 py-0.5 rounded-full text-xs font-medium border bg-[#ECFDF5] text-[#059669] border-[#A7F3D0]">✓ Stok Tercukupi</span>
                            @endif
                        </td>
                        <td class="py-3.5 pl-3 pr-4">
                            <div class="flex flex-wrap items-center justify-end gap-1">
                                <a href="{{ route('products.show', $product) }}" class="px-2 py-1.5 rounded-lg border border-line bg-white hover:bg-slate-50 text-ink text-[11px] font-semibold whitespace-nowrap transition-colors duration-150">Detail</a>
                                <a href="{{ route('products.edit', $product) }}" class="px-2 py-1.5 rounded-lg border border-line bg-white hover:bg-slate-50 text-ink text-[11px] font-semibold whitespace-nowrap transition-colors duration-150">Edit</a>
                                <form method="POST" action="{{ route('products.destroy', $product) }}" class="inline-flex" onsubmit="return confirm('Hapus produk ini beserta riwayat transaksinya?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-2 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-[11px] font-semibold whitespace-nowrap transition-colors duration-150">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                @endforelse
                <tr id="productEmptyRow" class="{{ $isEmptyProducts ? '' : 'hidden' }}">
                    <td colspan="6" class="py-10 text-center text-sm text-ink2">Belum ada data produk yang ditemukan.</td>
                </tr>
            </tbody>
        </table>
    </div>
    @if(method_exists($products, 'links'))
        <div class="px-6 py-4 border-t border-line">{{ $products->links() }}</div>
    @endif
</div>
@endsection

@push('scripts')
<script>
(function () {
    const form = document.getElementById('productFilterForm');
    if (!form) return;
    const search = document.getElementById('productSearch');
    const clearBtn = document.getElementById('productSearchClear');
    const category = document.getElementById('productCategory');
    const status = document.getElementById('productStatus');
    const resetBtn = document.getElementById('productReset');
    const rows = Array.from(document.querySelectorAll('#productTableBody tr.product-row'));
    const emptyRow = document.getElementById('productEmptyRow');

    function applyProductFilters() {
        const q = (search.value || '').trim().toLowerCase();
        const cat = category.value;
        const st = status.value;
        let shown = 0;
        rows.forEach(function (row) {
            const stock = parseInt(row.dataset.stock, 10) || 0;
            const min = parseInt(row.dataset.min, 10) || 0;
            // Samakan dengan aturan status di dashboard: habis (0), menipis (<= min), sisanya aman.
            const stokStatus = stock <= 0 ? 'out' : (stock <= min ? 'low' : 'safe');
            const cocok = (!q || row.dataset.name.indexOf(q) !== -1 || row.dataset.sku.indexOf(q) !== -1)
                && (!cat || row.dataset.category === cat)
                && (!st || stokStatus === st);
            row.classList.toggle('hidden', !cocok);
            if (cocok) shown++;
        });
        clearBtn.classList.toggle('hidden', !search.value);
        if (emptyRow) {
            emptyRow.classList.toggle('hidden', shown > 0);
            emptyRow.querySelector('td').textContent = (q || cat || st)
                ? 'Tidak ada produk yang cocok dengan filter.'
                : 'Belum ada data produk yang ditemukan.';
        }
    }

    search.addEventListener('input', applyProductFilters);
    category.addEventListener('change', applyProductFilters);
    status.addEventListener('change', applyProductFilters);
    clearBtn.addEventListener('click', function () {
        search.value = '';
        applyProductFilters();
        search.focus();
    });
    resetBtn.addEventListener('click', function () {
        search.value = '';
        category.value = '';
        status.value = '';
        applyProductFilters();
    });
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        applyProductFilters();
    });
    applyProductFilters();
})();
</script>
@endpush
