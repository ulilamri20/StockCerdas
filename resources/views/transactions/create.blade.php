@extends('layouts.app')
@section('title', 'Catat Transaksi Stok')
@section('page_title', 'Catat Barang Masuk / Barang Keluar')
@section('page_subtitle', 'Stok barang dan model prediksi AI akan diperbarui secara otomatis')

@section('content')
<div class="max-w-2xl card overflow-hidden">
    <div class="px-6 sm:px-8 py-4 border-b border-line">
        <h3 class="text-[15px] font-semibold text-ink">Form Transaksi</h3>
        <p class="text-xs text-ink2 mt-0.5">Pilih jenis transaksi lalu isi detail barang</p>
    </div>
    <div class="p-6 sm:p-8">
        @if($errors->any())
            <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('transactions.store') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-2">Jenis Transaksi *</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="type" value="in" id="typeIn" class="peer hidden" {{ old('type', $defaultType) === 'in' ? 'checked' : '' }} onchange="updatePrice()">
                        <div class="p-4 rounded-xl border-2 border-line bg-white peer-checked:border-[#059669] peer-checked:bg-[#ECFDF5] transition-colors duration-150 text-center">
                            <p class="font-semibold text-sm text-[#059669]">↓ Barang Masuk (Restock)</p>
                            <p class="text-xs text-ink2 mt-0.5">Menambah stok dari supplier</p>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="type" value="out" id="typeOut" class="peer hidden" {{ old('type', $defaultType) === 'out' ? 'checked' : '' }} onchange="updatePrice()">
                        <div class="p-4 rounded-xl border-2 border-line bg-white peer-checked:border-[#D97706] peer-checked:bg-[#FFFBEB] transition-colors duration-150 text-center">
                            <p class="font-semibold text-sm text-[#D97706]">↑ Barang Keluar (Penjualan)</p>
                            <p class="text-xs text-ink2 mt-0.5">Mengurangi stok terjual ke pelanggan</p>
                        </div>
                    </label>
                </div>
            </div>

            <div>
                <label for="productSelect" class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-1.5">Pilih Produk *</label>
                <select name="product_id" id="productSelect" required onchange="updatePrice()"
                        class="w-full px-3.5 py-2.5 rounded-[10px] border border-line bg-white text-sm text-ink focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition">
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
                <p id="stockHint" class="text-xs text-[#4F46E5] font-medium mt-1.5 tnum"></p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="qtyInput" class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-1.5">Jumlah Kuantitas *</label>
                    <input type="number" name="quantity" id="qtyInput" value="{{ old('quantity', $defaultQty ?? 1) }}" required min="1" oninput="calcTotal()"
                           class="w-full px-3.5 py-2.5 rounded-[10px] border border-line bg-white text-sm font-semibold text-ink tnum focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition">
                    @if(!empty($suggestedQty))
                        <p id="aiQtyHint" class="text-[11px] text-[#4338CA] font-medium mt-1.5 tnum">
                            Saran AI: +{{ $suggestedQty }} — bebas diubah
                        </p>
                    @endif
                </div>
                <div>
                    <label for="priceInput" class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-1.5">Harga Satuan (Rp) *</label>
                    <input type="number" name="unit_price" id="priceInput" value="{{ old('unit_price', 0) }}" required min="0" oninput="calcTotal()"
                           class="w-full px-3.5 py-2.5 rounded-[10px] border border-line bg-white text-sm text-ink tnum focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition">
                </div>
                <div>
                    <label for="transactionDate" class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-1.5">Tanggal Transaksi *</label>
                    <input type="date" id="transactionDate" name="transaction_date" value="{{ old('transaction_date', date('Y-m-d')) }}" required
                           class="w-full px-3.5 py-2.5 rounded-[10px] border border-line bg-white text-sm text-ink focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition">
                </div>
            </div>

            <div class="p-4 rounded-xl bg-[#F8FAFC] border border-line flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-ink2">Total Nilai Transaksi</span>
                <span id="totalDisplay" class="text-lg font-bold text-ink tnum">Rp 0</span>
            </div>

            <div>
                <label for="notesInput" class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-1.5">Catatan (Opsional)</label>
                <input type="text" id="notesInput" name="notes" value="{{ old('notes') }}" placeholder="Contoh: Penjualan harian / Kulakan dari supplier"
                       class="w-full px-3.5 py-2.5 rounded-[10px] border border-line bg-white text-sm text-ink placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition">
            </div>

            <div class="pt-2 flex items-center gap-2.5">
                <button type="submit" class="px-6 py-2.5 rounded-[10px] bg-[#059669] hover:bg-[#047857] text-white font-semibold text-sm shadow-sm shadow-emerald-600/20 transition-colors duration-150">
                    Simpan Transaksi
                </button>
                <a href="{{ route('transactions.index') }}" class="px-5 py-2.5 rounded-[10px] border border-line bg-white hover:bg-slate-50 text-ink text-sm font-semibold transition-colors duration-150">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    const initialProductId = @json((string) old('product_id', $selectedProductId ?? ''));

    function updatePrice() {
        const sel = document.getElementById('productSelect');
        const opt = sel.options[sel.selectedIndex];
        const isIn = document.getElementById('typeIn').checked;
        const aiHint = document.getElementById('aiQtyHint');

        if (aiHint) {
            aiHint.classList.toggle('hidden', !isIn || sel.value !== initialProductId);
        }

        if (!opt || !opt.value) {
            document.getElementById('stockHint').textContent = '';
            calcTotal();
            return;
        }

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