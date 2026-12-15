@extends('layouts.app')
@section('title', 'Catat Transaksi Stok')
@section('page_title', 'Catat Barang Masuk / Barang Keluar')
@section('page_subtitle', 'Stok barang dan model prediksi AI akan diperbarui secara otomatis')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
    @if($errors->any())
        <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('transactions.store') }}" class="space-y-5">
        @csrf

        <div>
            <label class="block text-xs font-bold uppercase text-slate-600 mb-2">Jenis Transaksi *</label>
            <div class="grid grid-cols-2 gap-3">
                <label class="cursor-pointer">
                    <input type="radio" name="type" value="in" id="typeIn" class="peer hidden" {{ old('type', $defaultType) === 'in' ? 'checked' : '' }} onchange="updatePrice()">
                    <div class="p-4 rounded-2xl border-2 border-slate-200 peer-checked:border-emerald-600 peer-checked:bg-emerald-50 transition text-center">
                        <p class="font-extrabold text-sm text-emerald-700">↓ Barang Masuk (Restock)</p>
                        <p class="text-xs text-slate-500 mt-0.5">Menambah stok dari supplier</p>
                    </div>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="type" value="out" id="typeOut" class="peer hidden" {{ old('type', $defaultType) === 'out' ? 'checked' : '' }} onchange="updatePrice()">
                    <div class="p-4 rounded-2xl border-2 border-slate-200 peer-checked:border-amber-600 peer-checked:bg-amber-50 transition text-center">
                        <p class="font-extrabold text-sm text-amber-700">↑ Barang Keluar (Penjualan)</p>
                        <p class="text-xs text-slate-500 mt-0.5">Mengurangi stok terjual ke pelanggan</p>
                    </div>
                </label>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Pilih Produk *</label>
            <select name="product_id" id="productSelect" required onchange="updatePrice()"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                <option value="">-- Pilih Barang --</option>
                @foreach($products as $p)
                    <option value="{{ $p->id }}"
                            data-buy="{{ (int) $p->buy_price }}"
                            data-sell="{{ (int) $p->sell_price }}"
                            data-stock="{{ $p->stock }}"
                            data-unit="{{ $p->unit }}"
                            {{ old('product_id', $selectedProductId) == $p->id ? 'selected' : '' }}>
                        [{{ $p->sku }}] {{ $p->name }} (Sisa Stok: {{ $p->stock }} {{ $p->unit }})
                    </option>
                @endforeach
            </select>
            <p id="stockHint" class="text-xs text-indigo-600 font-semibold mt-1"></p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Jumlah Kuantitas *</label>
                <input type="number" name="quantity" id="qtyInput" value="{{ old('quantity', 1) }}" required min="1" oninput="calcTotal()"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-bold">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Harga Satuan (Rp) *</label>
                <input type="number" name="unit_price" id="priceInput" value="{{ old('unit_price', 0) }}" required min="0" oninput="calcTotal()"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Tanggal Transaksi *</label>
                <input type="date" name="transaction_date" value="{{ old('transaction_date', date('Y-m-d')) }}" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
        </div>

        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
            <span class="text-xs font-bold uppercase text-slate-500">Total Nilai Transaksi</span>
            <span id="totalDisplay" class="text-lg font-extrabold text-slate-900">Rp 0</span>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Catatan (Opsional)</label>
            <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Contoh: Penjualan harian / Kulakan dari supplier"
                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
        </div>

        <div class="pt-2 flex items-center gap-3">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm shadow">
                Simpan Transaksi
            </button>
            <a href="{{ route('transactions.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm font-semibold">
                Batal
            </a>
        </div>
    </form>
</div>

<script>
    function updatePrice() {
        const sel = document.getElementById('productSelect');
        const opt = sel.options[sel.selectedIndex];
        if (!opt || !opt.value) return;
        const isIn = document.getElementById('typeIn').checked;
        const price = isIn ? opt.dataset.buy : opt.dataset.sell;
        document.getElementById('priceInput').value = price;
        document.getElementById('stockHint').textContent = `Stok tersedia saat ini: ${opt.dataset.stock} ${opt.dataset.unit}`;
        calcTotal();
    }
    function calcTotal() {
        const qty = parseFloat(document.getElementById('qtyInput').value) || 0;
        const price = parseFloat(document.getElementById('priceInput').value) || 0;
        const total = qty * price;
        document.getElementById('totalDisplay').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }
    window.addEventListener('DOMContentLoaded', updatePrice);
</script>
@endsection
