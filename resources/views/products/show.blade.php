@extends('layouts.app')
@section('title', $product->name)
@section('page_title', $product->name)
@section('page_subtitle', 'Analisis riwayat penjualan 30 hari & parameter prediksi Machine Learning')

@section('content')
@php $pred = $product->latestPrediction; @endphp

<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('products.index') }}" class="text-xs font-bold text-slate-600 hover:text-indigo-600">← Kembali ke Daftar Produk</a>
    <div class="flex gap-2">
        <a href="{{ route('transactions.create', ['product_id' => $product->id, 'type' => 'in']) }}" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">+ Barang Masuk</a>
        <a href="{{ route('transactions.create', ['product_id' => $product->id, 'type' => 'out']) }}" class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold">- Catat Penjualan</a>
        <a href="{{ route('products.edit', $product) }}" class="px-4 py-2 rounded-xl border border-slate-300 bg-white text-slate-700 text-xs font-bold">Edit Produk</a>
    </div>
</div>

<!-- AI Diagnostic Banner -->
@if($pred)
<div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-purple-950 rounded-2xl p-6 text-white mb-6 shadow-lg">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-indigo-500/20 border border-indigo-400/30 text-indigo-200 text-[11px] font-bold mb-2">
                <span>🤖 {{ $pred->model_name }}</span>
                <span>•</span>
                <span>Confidence: {{ $pred->confidence_score }}%</span>
            </div>
            <h3 class="text-lg font-extrabold">Diagnosis Persediaan AI</h3>
            <p class="text-sm text-slate-200 mt-1 leading-relaxed">{{ $pred->insight_summary }}</p>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 shrink-0">
            <div class="bg-white/10 rounded-xl p-3 text-center">
                <span class="text-[10px] uppercase text-indigo-200 block">Prediksi / Hari</span>
                <span class="text-lg font-extrabold">{{ $pred->predicted_daily_demand }}</span>
            </div>
            <div class="bg-white/10 rounded-xl p-3 text-center">
                <span class="text-[10px] uppercase text-indigo-200 block">Safety Stock</span>
                <span class="text-lg font-extrabold">{{ $pred->safety_stock }}</span>
            </div>
            <div class="bg-white/10 rounded-xl p-3 text-center">
                <span class="text-[10px] uppercase text-indigo-200 block">Reorder Point</span>
                <span class="text-lg font-extrabold">{{ $pred->reorder_point }}</span>
            </div>
            <div class="bg-emerald-500/20 border border-emerald-400/40 rounded-xl p-3 text-center">
                <span class="text-[10px] uppercase text-emerald-200 block">Saran Beli</span>
                <span class="text-lg font-extrabold text-emerald-300">+{{ $pred->recommended_restock_qty }}</span>
            </div>
        </div>
    </div>
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-8 bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
        <h3 class="text-base font-extrabold text-slate-900 mb-1">Grafik Penjualan Harian (30 Hari Terakhir)</h3>
        <p class="text-xs text-slate-500 mb-4">Data deret waktu yang digunakan model AI untuk menghitung regresi tren</p>
        <div class="h-72">
            <canvas id="productSalesChart"></canvas>
        </div>
    </div>

    <div class="lg:col-span-4 bg-white rounded-2xl p-6 border border-slate-200 shadow-sm space-y-3 text-sm">
        <h3 class="text-base font-extrabold text-slate-900 border-b border-slate-100 pb-2">Spesifikasi Barang</h3>
        <div class="flex justify-between"><span class="text-slate-500">Kode SKU</span><span class="font-mono font-bold">{{ $product->sku }}</span></div>
        <div class="flex justify-between"><span class="text-slate-500">Kategori</span><span class="font-semibold">{{ $product->category->name ?? '-' }}</span></div>
        <div class="flex justify-between"><span class="text-slate-500">Supplier</span><span class="font-semibold">{{ $product->supplier->name ?? '-' }}</span></div>
        <div class="flex justify-between"><span class="text-slate-500">Stok Tersedia</span><span class="font-extrabold text-indigo-600">{{ $product->stock }} {{ $product->unit }}</span></div>
        <div class="flex justify-between"><span class="text-slate-500">Stok Minimum</span><span class="font-semibold">{{ $product->min_stock }} {{ $product->unit }}</span></div>
        <div class="flex justify-between"><span class="text-slate-500">Lead Time Kirim</span><span class="font-semibold">{{ $product->lead_time_days }} Hari</span></div>
        <div class="flex justify-between"><span class="text-slate-500">Harga Modal</span><span class="font-semibold">Rp {{ number_format($product->buy_price, 0, ',', '.') }}</span></div>
        <div class="flex justify-between"><span class="text-slate-500">Harga Jual</span><span class="font-bold text-emerald-600">Rp {{ number_format($product->sell_price, 0, ',', '.') }}</span></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    new Chart(document.getElementById('productSalesChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: @json($dayLabels),
            datasets: [{
                label: 'Unit Terjual ({{ $product->unit }})',
                data: @json($series30),
                backgroundColor: 'rgba(79, 70, 229, 0.75)',
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true } }
        }
    });
</script>
@endpush
