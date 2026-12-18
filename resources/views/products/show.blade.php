@extends('layouts.app')
@section('title', $product->name)
@section('page_title', $product->name)
@section('page_subtitle', 'Analisis riwayat penjualan 30 hari & parameter prediksi Machine Learning')

@section('content')
@php $pred = $product->latestPrediction; @endphp

<div class="mb-5 flex flex-wrap items-center justify-between gap-3" data-reveal>
    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-ink2 hover:text-[#047857] transition-colors duration-150">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        Kembali ke Daftar Produk
    </a>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('transactions.create', ['product_id' => $product->id, 'type' => 'in']) }}" class="px-3.5 py-2 rounded-[10px] bg-[#059669] hover:bg-[#047857] text-white text-xs font-semibold shadow-sm shadow-emerald-600/20 transition-colors duration-150">+ Barang Masuk</a>
        <a href="{{ route('transactions.create', ['product_id' => $product->id, 'type' => 'out']) }}" class="px-3.5 py-2 rounded-[10px] bg-[#D97706] hover:bg-[#b45309] text-white text-xs font-semibold shadow-sm transition-colors duration-150">− Catat Penjualan</a>
        <a href="{{ route('products.edit', $product) }}" class="px-3.5 py-2 rounded-[10px] border border-line bg-white hover:bg-slate-50 text-ink text-xs font-semibold transition-colors duration-150">Edit Produk</a>
    </div>
</div>

<!-- AI Diagnostic Card -->
@if($pred)
<div class="card p-5 sm:p-6 mb-4" data-reveal>
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
        <div class="min-w-0">
            <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-[#EEF2FF] border border-[#C7D2FE] text-[#4338CA] text-[11px] font-semibold">
                <span>🤖 {{ $pred->model_name }}</span>
                <span class="opacity-40">•</span>
                <span class="tnum">Confidence: {{ $pred->confidence_score }}%</span>
            </div>
            <h3 class="text-[15px] font-semibold text-ink mt-2">Diagnosis Persediaan AI</h3>
            <p class="text-sm text-ink2 mt-1 leading-relaxed max-w-2xl">{{ $pred->insight_summary }}</p>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-px bg-line border border-line rounded-lg overflow-hidden shrink-0">
            <div class="stat-cell bg-[#FAFAF9] px-3 py-3 text-center">
                <span class="text-[10px] font-semibold uppercase tracking-wider text-ink2 block">Prediksi / Hari</span>
                <span class="font-mono text-lg font-semibold text-ink tnum">{{ $pred->predicted_daily_demand }}</span>
            </div>
            <div class="stat-cell bg-[#FFFBEB] px-3 py-3 text-center">
                <span class="text-[10px] font-semibold uppercase tracking-wider text-[#92400E] block">Safety Stock</span>
                <span class="font-mono text-lg font-semibold text-[#B45309] tnum">{{ $pred->safety_stock }}</span>
            </div>
            <div class="stat-cell bg-[#FEF2F2] px-3 py-3 text-center">
                <span class="text-[10px] font-semibold uppercase tracking-wider text-[#991B1B] block">Reorder Point</span>
                <span class="font-mono text-lg font-semibold text-[#DC2626] tnum">{{ $pred->reorder_point }}</span>
            </div>
            <div class="stat-cell bg-[#ECFDF5] px-3 py-3 text-center">
                <span class="text-[10px] font-semibold uppercase tracking-wider text-[#065F46] block">Saran Beli</span>
                <span class="font-mono text-lg font-semibold text-[#047857] tnum">+{{ $pred->recommended_restock_qty }}</span>
            </div>
        </div>
    </div>
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-8 card p-6" data-reveal>
        <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Sales Trend</p>
        <h3 class="text-[15px] font-semibold text-ink">Grafik Penjualan Harian (30 Hari Terakhir)</h3>
        <p class="text-xs text-ink2 mt-0.5 mb-4">Data deret waktu yang digunakan model AI untuk menghitung regresi tren</p>
        <div class="h-72">
            <canvas id="productSalesChart"></canvas>
        </div>
    </div>

    <div class="lg:col-span-4 card p-6" data-reveal>
        <div class="flex items-center gap-3 pb-4 border-b border-line">
            <div class="w-10 h-10 rounded-[10px] bg-[#ECFDF5] text-[#059669] flex items-center justify-center font-bold text-xs shrink-0">
                {{ strtoupper(mb_substr($product->name, 0, 2)) }}
            </div>
            <div class="min-w-0">
                <h3 class="text-[15px] font-semibold text-ink truncate">{{ $product->name }}</h3>
                <p class="text-xs text-ink2 font-mono">{{ $product->sku }}</p>
            </div>
        </div>
        <div class="space-y-3 text-sm pt-4 tnum">
            <div class="flex justify-between gap-3"><span class="text-ink2">Kategori</span><span class="font-medium text-ink">{{ $product->category->name ?? '—' }}</span></div>
            <div class="flex justify-between gap-3"><span class="text-ink2">Supplier</span><span class="font-medium text-ink">{{ $product->supplier->name ?? '—' }}</span></div>
            <div class="flex justify-between gap-3"><span class="text-ink2">Stok Tersedia</span><span class="font-bold {{ $product->isLowStock() ? 'text-[#D97706]' : 'text-[#059669]' }}">{{ $product->stock }} {{ $product->unit }}</span></div>
            <div class="flex justify-between gap-3"><span class="text-ink2">Stok Minimum</span><span class="font-medium text-ink">{{ $product->min_stock }} {{ $product->unit }}</span></div>
            <div class="flex justify-between gap-3"><span class="text-ink2">Lead Time Kirim</span><span class="font-medium text-ink">{{ $product->lead_time_days }} Hari</span></div>
            <div class="flex justify-between gap-3"><span class="text-ink2">Harga Modal</span><span class="font-medium text-ink">Rp {{ number_format($product->buy_price, 0, ',', '.') }}</span></div>
            <div class="flex justify-between gap-3"><span class="text-ink2">Harga Jual</span><span class="font-bold text-[#059669]">Rp {{ number_format($product->sell_price, 0, ',', '.') }}</span></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (window.Chart) {
        Chart.defaults.font.family = "'Plus Jakarta Sans', system-ui, sans-serif";
        Chart.defaults.color = '#64748B';
        const el = document.getElementById('productSalesChart');
        if (el) {
            new Chart(el.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: @json($dayLabels),
                    datasets: [{
                        label: 'Unit Terjual ({{ $product->unit }})',
                        data: @json($series30),
                        backgroundColor: 'rgba(5, 150, 105, 0.75)',
                        hoverBackgroundColor: '#047857',
                        borderRadius: 6,
                        maxBarThickness: 22
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: reduce ? false : { duration: 700, easing: 'easeOutQuart' },
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#EEF2F7' }, border: { display: false } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }
    }
    if (window.gsap && !reduce) {
        gsap.from('[data-reveal]', { y: 14, opacity: 0, duration: 0.5, stagger: 0.06, ease: 'power2.out', clearProps: 'all' });
    }
})();
</script>
@endpush
