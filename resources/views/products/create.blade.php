@extends('layouts.app')
@section('title', 'Tambah Produk Baru')
@section('page_title', 'Tambah Produk Baru')
@section('page_subtitle', 'Daftarkan barang baru ke dalam sistem inventaris toko')

@section('content')
<div class="max-w-3xl card overflow-hidden">
    <div class="px-6 sm:px-8 py-4 border-b border-line">
        <h3 class="text-[15px] font-semibold text-ink">Informasi Produk</h3>
        <p class="text-xs text-ink2 mt-0.5">Isi identitas barang, harga, dan batas stok minimum</p>
    </div>
    <div class="p-6 sm:p-8">
        @if($errors->any())
            <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('products.store') }}" class="space-y-5">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-1.5">Kode SKU *</label>
                    <input type="text" name="sku" value="{{ old('sku') }}" required placeholder="BRS-015"
                           class="w-full px-3.5 py-2.5 rounded-[10px] border border-line bg-white text-sm font-mono text-ink placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-1.5">Nama Produk *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Beras Ramos Setra 5kg"
                           class="w-full px-3.5 py-2.5 rounded-[10px] border border-line bg-white text-sm text-ink placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-1.5">Kategori *</label>
                    <select name="category_id" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-line bg-white text-sm text-ink focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-1.5">Supplier Utama *</label>
                    <select name="supplier_id" required class="w-full px-3.5 py-2.5 rounded-[10px] border border-line bg-white text-sm text-ink focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition">
                        <option value="">-- Pilih Supplier --</option>
                        @foreach($suppliers as $sup)
                            <option value="{{ $sup->id }}" {{ old('supplier_id') == $sup->id ? 'selected' : '' }}>{{ $sup->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-1.5">Satuan *</label>
                    <input type="text" name="unit" value="{{ old('unit', 'Pcs') }}" required placeholder="Pcs / Karung / Dus / Pouch"
                           class="w-full px-3.5 py-2.5 rounded-[10px] border border-line bg-white text-sm text-ink placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-1.5">Harga Beli Modal (Rp) *</label>
                    <input type="number" name="buy_price" value="{{ old('buy_price') }}" required min="0" step="100"
                           class="w-full px-3.5 py-2.5 rounded-[10px] border border-line bg-white text-sm text-ink tnum focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-1.5">Harga Jual Toko (Rp) *</label>
                    <input type="number" name="sell_price" value="{{ old('sell_price') }}" required min="0" step="100"
                           class="w-full px-3.5 py-2.5 rounded-[10px] border border-line bg-white text-sm text-ink tnum focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-1.5">Stok Awal *</label>
                    <input type="number" name="stock" value="{{ old('stock', 10) }}" required min="0"
                           class="w-full px-3.5 py-2.5 rounded-[10px] border border-line bg-white text-sm text-ink tnum focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-1.5">Batas Stok Minimum *</label>
                    <input type="number" name="min_stock" value="{{ old('min_stock', 10) }}" required min="0"
                           class="w-full px-3.5 py-2.5 rounded-[10px] border border-line bg-white text-sm text-ink tnum focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-1.5">Lead Time Supplier (Hari) *</label>
                    <input type="number" name="lead_time_days" value="{{ old('lead_time_days', 2) }}" required min="1" max="60"
                           class="w-full px-3.5 py-2.5 rounded-[10px] border border-line bg-white text-sm text-ink tnum focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition">
                </div>
            </div>

            <div class="pt-3 flex items-center gap-2.5">
                <button type="submit" class="px-6 py-2.5 rounded-[10px] bg-[#059669] hover:bg-[#047857] text-white font-semibold text-sm shadow-sm shadow-emerald-600/20 transition-colors duration-150">
                    Simpan Produk
                </button>
                <a href="{{ route('products.index') }}" class="px-5 py-2.5 rounded-[10px] border border-line bg-white hover:bg-slate-50 text-ink text-sm font-semibold transition-colors duration-150">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
