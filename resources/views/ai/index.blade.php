@extends('layouts.app')
@section('title', 'Prediksi & Restock AI')
@section('page_title', 'Pusat Prediksi Persediaan Berbasis AI & Machine Learning')
@section('page_subtitle', 'Analisis deret waktu penjualan (OLS Linear Regression + Weighted Moving Average) untuk rekomendasi kulakan optimal')

@section('content')
<!-- Model Info & Retrain Banner -->
<div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-purple-950 rounded-3xl p-6 sm:p-8 text-white mb-6 shadow-xl">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="max-w-2xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 text-xs font-bold mb-3">
                <span>🧠 ENGINE MACHINE LEARNING AKTIF</span>
                <span>•</span>
                <span>Akurasi Rata-rata: {{ $avgConfidence }}%</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-extrabold">Rekomendasi Pembelian Ulang (Smart Restock AI)</h2>
            <p class="text-sm text-slate-300 mt-2 leading-relaxed">
                Sistem menganalisis riwayat transaksi keluar 30 hari terakhir menggunakan <strong>Hybrid OLS Linear Regression &amp; Weighted Moving Average</strong>, lalu menghitung <em>Safety Stock</em> (95% Service Level) dan <em>Reorder Point</em> berdasarkan waktu kirim supplier.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row lg:flex-col gap-3 shrink-0">
            <form method="POST" action="{{ route('ai.run') }}">
                @csrf
                <button type="submit"
                        class="w-full px-5 py-3 rounded-2xl bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-extrabold text-sm shadow-lg transition flex items-center justify-center gap-2">
                    <span>⚡ Latih Ulang Model AI Sekarang</span>
                </button>
            </form>
        </div>
    </div>

    <!-- What-If Demand Scenario Simulator -->
    <div class="mt-6 pt-6 border-t border-white/15">
        <form method="GET" action="{{ route('ai.index') }}" class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-wider text-indigo-300">Simulator Skenario Musiman / Promo (What-If AI)</p>
                <p class="text-xs text-slate-300">Simulasikan dampak lonjakan permintaan (misal menjelang Ramadhan / Hari Raya / Akhir Bulan)</p>
            </div>
            <div class="flex items-center gap-3">
                <select name="growth" onchange="this.form.submit()"
                        class="px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-600 text-white text-sm font-bold outline-none">
                    <option value="-20" {{ $growth == -20 ? 'selected' : '' }}>Penurunan Permintaan (-20%)</option>
                    <option value="0" {{ $growth == 0 ? 'selected' : '' }}>Kondisi Normal (0% Baseline)</option>
                    <option value="15" {{ $growth == 15 ? 'selected' : '' }}>Ramai Akhir Bulan (+15%)</option>
                    <option value="30" {{ $growth == 30 ? 'selected' : '' }}>Lonjakan Ramadhan / Lebaran (+30%)</option>
                    <option value="50" {{ $growth == 50 ? 'selected' : '' }}>Promo Besar / Hari Raya (+50%)</option>
                </select>
            </div>
        </form>
    </div>
</div>

<!-- Summary KPIs -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
        <span class="text-xs font-bold uppercase text-slate-400">Produk Perlu Belanja Ulang</span>
        <p class="text-3xl font-extrabold text-purple-700 mt-1">{{ $totalRestockItems }} <span class="text-sm font-semibold text-slate-400">Item</span></p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
        <span class="text-xs font-bold uppercase text-slate-400">Total Kuantitas Disarankan</span>
        <p class="text-3xl font-extrabold text-indigo-600 mt-1">{{ number_format($totalRestockUnits) }} <span class="text-sm font-semibold text-slate-400">Unit</span></p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
        <span class="text-xs font-bold uppercase text-slate-400">Estimasi Modal Belanja Supplier</span>
        <p class="text-2xl sm:text-3xl font-extrabold text-emerald-600 mt-1">Rp {{ number_format($totalEstimatedBudget, 0, ',', '.') }}</p>
    </div>
</div>

<!-- Detailed AI Prediction Table -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
        <div>
            <h3 class="text-base font-extrabold text-slate-900">Tabel Analisis Prediksi & Rekomendasi Pembelian per Produk</h3>
            <p class="text-xs text-slate-500">Diurutkan berdasarkan tingkat urgensi (estimasi hari hingga stok habis tercepat)</p>
        </div>
        @if($growth != 0)
            <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-extrabold">
                Mode Simulasi: {{ $growth > 0 ? '+' . $growth : $growth }}%
            </span>
        @endif
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                    <th class="py-3.5 px-4">Produk & Tren</th>
                    <th class="py-3.5 px-4 text-center">Stok / ROP</th>
                    <th class="py-3.5 px-4 text-center">Prediksi Laku</th>
                    <th class="py-3.5 px-4 text-center">Estimasi Habis</th>
                    <th class="py-3.5 px-4 text-center">Saran Beli AI</th>
                    <th class="py-3.5 px-4 text-right">Estimasi Biaya</th>
                    <th class="py-3.5 px-4 text-right">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @foreach($analysisRows as $row)
                    @php
                        $p = $row['product'];
                        $urgent = $row['days_until_stockout'] <= 3.0;
                    @endphp
                    <tr class="hover:bg-slate-50 transition">
                        <td class="py-4 px-4 max-w-xs">
                            <a href="{{ route('products.show', $p) }}" class="font-bold text-slate-900 hover:text-indigo-600">
                                {{ $p->name }}
                            </a>
                            <div class="flex flex-wrap items-center gap-2 mt-1">
                                <span class="text-[11px] px-2 py-0.5 rounded bg-slate-100 text-slate-600 font-semibold">
                                    Tren: {{ $row['trend_direction'] }}
                                </span>
                                <span class="text-[11px] text-indigo-600 font-bold">
                                    Akurasi {{ $row['confidence_score'] }}%
                                </span>
                            </div>
                        </td>
                        <td class="py-4 px-4 text-center">
                            <span class="font-extrabold {{ $p->stock <= $row['reorder_point'] ? 'text-rose-600' : 'text-slate-800' }}">
                                {{ $p->stock }} {{ $p->unit }}
                            </span>
                            <p class="text-[11px] text-slate-400">ROP: {{ $row['reorder_point'] }} | SS: {{ $row['safety_stock'] }}</p>
                        </td>
                        <td class="py-4 px-4 text-center">
                            <p class="font-bold text-slate-800">{{ $row['predicted_daily_demand'] }} / hari</p>
                            <p class="text-[11px] text-slate-500">7 hr: {{ $row['predicted_7day_demand'] }} | 30 hr: {{ $row['predicted_30day_demand'] }}</p>
                        </td>
                        <td class="py-4 px-4 text-center">
                            <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-extrabold {{ $urgent ? 'bg-rose-100 text-rose-700' : ($row['days_until_stockout'] <= 7 ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700') }}">
                                ± {{ $row['days_until_stockout'] }} Hari
                            </span>
                        </td>
                        <td class="py-4 px-4 text-center">
                            @if($row['recommended_restock_qty'] > 0)
                                <span class="inline-block px-3 py-1 rounded-xl bg-purple-600 text-white text-xs font-extrabold shadow-sm">
                                    +{{ $row['recommended_restock_qty'] }} {{ $p->unit }}
                                </span>
                            @else
                                <span class="text-xs font-semibold text-slate-400">0 (Aman)</span>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-right font-bold text-slate-800">
                            @if($row['estimated_cost'] > 0)
                                Rp {{ number_format($row['estimated_cost'], 0, ',', '.') }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="py-4 px-4 text-right whitespace-nowrap">
                            @if($row['recommended_restock_qty'] > 0)
                                <a href="{{ route('transactions.create', ['product_id' => $p->id, 'type' => 'in']) }}"
                                   class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm">
                                    Order Sekarang
                                </a>
                            @else
                                <a href="{{ route('products.show', $p) }}" class="text-xs font-bold text-indigo-600 hover:underline">Lihat Grafik</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
