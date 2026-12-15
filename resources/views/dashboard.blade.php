@extends('layouts.app')
@section('title', 'Dashboard Ringkasan')
@section('page_title', 'Dashboard Persediaan & AI')
@section('page_subtitle', 'Ringkasan kesehatan stok toko, peringatan barang menipis, dan rekomendasi pembelian AI')

@section('content')
<!-- KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Jenis Produk</span>
            <span class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold">📦</span>
        </div>
        <p class="text-3xl font-extrabold text-slate-900 mt-3">{{ number_format($totalProducts) }} <span class="text-sm font-semibold text-slate-400">SKU</span></p>
        <p class="text-xs text-slate-500 mt-1">Total fisik: <strong>{{ number_format($totalStockUnits) }}</strong> unit barang</p>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Nilai Aset Persediaan</span>
            <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">💰</span>
        </div>
        <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-3">Rp {{ number_format($totalAssetValue, 0, ',', '.') }}</p>
        <p class="text-xs text-emerald-600 font-semibold mt-1">Berdasarkan harga modal beli</p>
    </div>

    <div class="bg-white rounded-2xl p-5 border {{ $lowStockProducts->count() > 0 ? 'border-rose-300 bg-rose-50/30' : 'border-slate-200' }} shadow-sm">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold uppercase tracking-wider text-rose-600">Stok Hampir Habis</span>
            <span class="w-9 h-9 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center font-bold">⚠️</span>
        </div>
        <p class="text-3xl font-extrabold text-rose-600 mt-3">{{ $lowStockProducts->count() }} <span class="text-sm font-semibold text-rose-400">Produk</span></p>
        <p class="text-xs text-slate-600 mt-1">Menyentuh atau di bawah batas minimum</p>
    </div>

    <div class="bg-gradient-to-br from-indigo-600 to-purple-700 rounded-2xl p-5 text-white shadow-md">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold uppercase tracking-wider text-indigo-200">Estimasi Restock AI</span>
            <span class="px-2 py-0.5 rounded bg-white/20 text-[10px] font-bold">ML FORECAST</span>
        </div>
        <p class="text-2xl sm:text-3xl font-extrabold mt-3">Rp {{ number_format($estimatedRestockBudget, 0, ',', '.') }}</p>
        <p class="text-xs text-indigo-100 mt-1">{{ $restockRecommendations->count() }} item disarankan belanja ulang</p>
    </div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">
    <div class="lg:col-span-7 bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-base font-extrabold text-slate-900">Arus Barang Masuk vs Keluar (14 Hari Terakhir)</h2>
                <p class="text-xs text-slate-500">Perbandingan volume kulakan dan penjualan harian</p>
            </div>
        </div>
        <div class="h-72">
            <canvas id="flowChart"></canvas>
        </div>
    </div>

    <div class="lg:col-span-5 bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-base font-extrabold text-slate-900">Rekomendasi Belanja AI Teratas</h2>
                <p class="text-xs text-slate-500">Stok saat ini vs saran kuantitas beli ulang</p>
            </div>
            <a href="{{ route('ai.index') }}" class="text-xs font-bold text-indigo-600 hover:underline">Detail AI →</a>
        </div>
        <div class="h-72">
            <canvas id="aiRestockChart"></canvas>
        </div>
    </div>
</div>

<!-- Alerts & Recent Transactions -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Urgent Low Stock & AI Restock Alerts -->
    <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Peringatan Stok Menipis & Rekomendasi AI</h3>
                <p class="text-xs text-slate-500">Prioritas barang yang segera perlu dipesan ke supplier</p>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-rose-100 text-rose-700 text-xs font-bold">{{ $lowStockProducts->count() }} Peringatan</span>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($lowStockProducts->take(5) as $item)
                @php $pred = $item->latestPrediction; @endphp
                <div class="p-4 sm:px-6 hover:bg-slate-50 transition flex items-center justify-between gap-4">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 font-mono text-[11px] font-bold">{{ $item->sku }}</span>
                            <p class="text-sm font-bold text-slate-900 truncate">{{ $item->name }}</p>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">
                            Sisa: <strong class="text-rose-600">{{ $item->stock }} {{ $item->unit }}</strong> (Min: {{ $item->min_stock }})
                            @if($pred)
                                • Estimasi habis: <strong class="text-amber-600">{{ $pred->days_until_stockout }} hari</strong>
                            @endif
                        </p>
                        @if($pred && $pred->recommended_restock_qty > 0)
                            <p class="text-xs text-indigo-600 font-bold mt-1">
                                🤖 Saran AI: Beli +{{ $pred->recommended_restock_qty }} {{ $item->unit }} ({{ $item->supplier->name ?? '-' }})
                            </p>
                        @endif
                    </div>
                    <a href="{{ route('transactions.create', ['product_id' => $item->id, 'type' => 'in']) }}"
                       class="px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shrink-0 shadow-sm">
                        + Restock
                    </a>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-500">
                    Tidak ada barang yang kekurangan stok saat ini.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Aktivitas Transaksi Terakhir</h3>
                <p class="text-xs text-slate-500">Riwayat barang masuk dan penjualan terbaru</p>
            </div>
            <a href="{{ route('transactions.index') }}" class="text-xs font-bold text-indigo-600 hover:underline">Semua Riwayat →</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($recentTransactions as $tx)
                <div class="p-4 sm:px-6 flex items-center justify-between gap-3 hover:bg-slate-50">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-9 h-9 rounded-xl flex items-center justify-center text-xs font-extrabold shrink-0 {{ $tx->type === 'in' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ $tx->type === 'in' ? 'IN' : 'OUT' }}
                        </span>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-slate-900 truncate">{{ $tx->product->name ?? 'Produk Dihapus' }}</p>
                            <p class="text-xs text-slate-500">{{ $tx->transaction_date->format('d M Y') }} • {{ $tx->notes ?: ($tx->type === 'in' ? 'Barang Masuk' : 'Penjualan') }}</p>
                        </div>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="text-sm font-extrabold {{ $tx->type === 'in' ? 'text-emerald-600' : 'text-slate-800' }}">
                            {{ $tx->type === 'in' ? '+' : '-' }}{{ $tx->quantity }} {{ $tx->product->unit ?? '' }}
                        </p>
                        <p class="text-[11px] text-slate-400">Rp {{ number_format($tx->total_price, 0, ',', '.') }}</p>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-500">Belum ada transaksi tercatat.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const flowCtx = document.getElementById('flowChart').getContext('2d');
    new Chart(flowCtx, {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [
                {
                    label: 'Barang Keluar (Terjual)',
                    data: @json($outboundData),
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79, 70, 229, 0.12)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 2.5
                },
                {
                    label: 'Barang Masuk (Restock)',
                    data: @json($inboundData),
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.10)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 2.5
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } },
            scales: { y: { beginAtZero: true } }
        }
    });

    const aiCtx = document.getElementById('aiRestockChart').getContext('2d');
    new Chart(aiCtx, {
        type: 'bar',
        data: {
            labels: @json($aiChartLabels),
            datasets: [
                {
                    label: 'Stok Saat Ini',
                    data: @json($aiChartCurrent),
                    backgroundColor: '#94a3b8',
                    borderRadius: 6
                },
                {
                    label: 'Rekomendasi Beli AI',
                    data: @json($aiChartQty),
                    backgroundColor: '#7c3aed',
                    borderRadius: 6
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } },
            scales: { y: { beginAtZero: true } }
        }
    });
</script>
@endpush
