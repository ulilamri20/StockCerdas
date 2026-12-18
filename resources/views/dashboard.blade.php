@extends('layouts.app')
@section('title', 'Dashboard Ringkasan')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Ringkasan stok, prioritas restock, dan aktivitas toko')

@section('content')
@php
    $inventory = collect($products ?? $lowStockProducts);
    $lowCount = $lowStockProducts->count();
    $criticalCount = $lowStockProducts->filter(fn ($p) => (int) $p->stock <= 0)->count();
    $healthyCount = max(((int) $totalProducts) - $lowCount, 0);
    $restockCount = $restockRecommendations->count();
    $topLabels = collect($aiChartLabels ?? [])->values();
    $topName = $topLabels->first() ?? '—';
    $topQty = collect($aiChartQty ?? [])->first() ?? 0;
    $topSellers = $topLabels->take(5)->all();
    $priority = $lowStockProducts
        ->sortBy(fn ($p) => optional($p->latestPrediction)->days_until_stockout ?? 999)
        ->take(8);
    $statusMeta = [
        'critical' => ['label' => 'Kritis', 'text' => 'text-[#DC2626]', 'bg' => 'bg-[#FEF2F2]', 'border' => 'border-[#FECACA]', 'bar' => 'bg-[#DC2626]', 'thumb' => 'bg-[#FEF2F2] text-[#DC2626]'],
        'low'      => ['label' => 'Menipis', 'text' => 'text-[#D97706]', 'bg' => 'bg-[#FFFBEB]', 'border' => 'border-[#FDE68A]', 'bar' => 'bg-[#D97706]', 'thumb' => 'bg-[#FFFBEB] text-[#D97706]'],
        'safe'     => ['label' => 'Stok Aman', 'text' => 'text-[#059669]', 'bg' => 'bg-[#ECFDF5]', 'border' => 'border-[#A7F3D0]', 'bar' => 'bg-[#059669]', 'thumb' => 'bg-[#ECFDF5] text-[#059669]'],
    ];

    // Distribusi kesehatan stok untuk stacked bar tipis
    $invCounts = ['critical' => 0, 'low' => 0, 'safe' => 0];
    foreach ($inventory as $p) {
        $s = (int) $p->stock;
        $m = max((int) $p->min_stock, 1);
        $invCounts[$s <= 0 ? 'critical' : ($s <= $m ? 'low' : 'safe')]++;
    }
    $invTotal = max($inventory->count(), 1);
    $critPct = round($invCounts['critical'] / $invTotal * 100, 2);
    $lowPct = round($invCounts['low'] / $invTotal * 100, 2);
    $safePct = max(0, round(100 - $critPct - $lowPct, 2));
@endphp

<!-- Notifikasi kondisi stok (kiri atas) -->
@if($criticalCount > 0)
    <section class="relative overflow-hidden rounded-xl border border-[#FECACA] bg-gradient-to-r from-[#FEE2E2] via-[#FEF2F2] to-white p-4 sm:px-5 mb-4 flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4" data-reveal>
        <div class="w-11 h-11 rounded-xl bg-[#DC2626] text-white flex items-center justify-center shrink-0 shadow-sm shadow-rose-600/25">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
        </div>
        <div class="min-w-0 flex-1">
            <p class="text-[10px] font-bold uppercase tracking-wider text-[#DC2626]">Perlu perhatian</p>
            <p class="text-base sm:text-[17px] font-bold text-[#7F1D1D] leading-snug mt-0.5">{{ $criticalCount }} produk stoknya habis</p>
            <p class="text-[13px] text-[#B91C1C]/85 mt-0.5">Segera restock supaya penjualan tidak terhambat.</p>
        </div>
        <a href="#prioritas" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-[10px] bg-[#DC2626] hover:bg-[#B91C1C] text-white text-sm font-semibold shadow-sm shadow-rose-600/20 shrink-0">
            Lihat prioritas
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/></svg>
        </a>
    </section>
@elseif($lowCount > 0)
    <section class="relative overflow-hidden rounded-xl border border-[#FDE68A] bg-gradient-to-r from-[#FEF3C7] via-[#FFFBEB] to-white p-4 sm:px-5 mb-4 flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4" data-reveal>
        <div class="w-11 h-11 rounded-xl bg-[#D97706] text-white flex items-center justify-center shrink-0 shadow-sm shadow-amber-600/25">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
        </div>
        <div class="min-w-0 flex-1">
            <p class="text-[10px] font-bold uppercase tracking-wider text-[#B45309]">Perlu perhatian</p>
            <p class="text-base sm:text-[17px] font-bold text-[#78350F] leading-snug mt-0.5">{{ $lowCount }} produk stoknya menipis</p>
            <p class="text-[13px] text-[#92400E]/85 mt-0.5">Siapkan restock sebelum barang habis.</p>
        </div>
        <a href="#prioritas" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-[10px] bg-[#D97706] hover:bg-[#B45309] text-white text-sm font-semibold shadow-sm shadow-amber-600/20 shrink-0">
            Lihat prioritas
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/></svg>
        </a>
    </section>
@else
    <section class="relative overflow-hidden rounded-xl border border-[#A7F3D0] bg-gradient-to-r from-[#D1FAE5] via-[#ECFDF5] to-white p-4 sm:px-5 mb-4 flex items-center gap-3 sm:gap-4" data-reveal>
        <div class="w-11 h-11 rounded-xl bg-[#059669] text-white flex items-center justify-center shrink-0 shadow-sm shadow-emerald-600/25">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        </div>
        <div class="min-w-0">
            <p class="text-base sm:text-[17px] font-bold text-[#065F46] leading-snug">Semua stok aman</p>
            <p class="text-[13px] text-[#065F46]/80 mt-0.5">Tidak ada barang yang perlu segera diorder.</p>
        </div>
    </section>
@endif

<!-- Stat strip (1 kartu, pembatas 1px, angka monospace, sel penting diberi warna) -->
<section class="card overflow-hidden mb-4" data-reveal>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-px bg-line">
        <div class="stat-cell relative bg-gradient-to-br from-[#FEE2E2] via-[#FEF2F2] to-white px-4 sm:px-5 py-5">
            <p class="flex items-center gap-2 text-xs font-semibold text-[#991B1B]"><span class="w-2 h-2 rounded-full bg-[#DC2626]"></span>Perlu Dipesan</p>
            <p class="font-mono text-[38px] leading-none font-semibold tracking-tight text-[#DC2626] mt-3 tnum">{{ $restockCount }}<span class="font-sans text-[15px] font-semibold text-[#B91C1C] ml-2">produk</span></p>
            <p class="text-xs font-medium text-[#B91C1C]/80 mt-2">Rekomendasi restock segera</p>
        </div>
        <div class="stat-cell relative bg-gradient-to-br from-[#FEF3C7] via-[#FFFBEB] to-white px-4 sm:px-5 py-5">
            <p class="flex items-center gap-2 text-xs font-semibold text-[#92400E]"><span class="w-2 h-2 rounded-full bg-[#D97706]"></span>Stok Menipis</p>
            <p class="font-mono text-[34px] leading-none font-semibold tracking-tight text-[#B45309] mt-3 tnum">{{ $lowCount }}<span class="font-sans text-[15px] font-semibold text-[#92400E] ml-2">produk</span></p>
            <p class="text-xs font-medium text-[#92400E]/80 mt-2 tnum">{{ $criticalCount }} habis · di bawah minimum</p>
        </div>
        <div class="stat-cell relative bg-gradient-to-br from-[#E0E7FF] via-[#EEF2FF] to-white px-4 sm:px-5 py-5 min-w-0">
            <p class="flex items-center gap-2 text-xs font-semibold text-[#3730A3]"><span class="w-2 h-2 rounded-full bg-[#4F46E5]"></span>Paling Laris</p>
            <p class="font-mono text-[34px] leading-none font-semibold tracking-tight text-[#4338CA] mt-3 tnum">+{{ $topQty }}<span class="font-sans text-[15px] font-semibold text-[#3730A3] ml-2">unit</span></p>
            <p class="text-xs font-medium text-[#3730A3]/75 mt-2 truncate">{{ $topName }}</p>
        </div>
        <div class="stat-cell relative bg-gradient-to-br from-[#D1FAE5] via-[#ECFDF5] to-white px-4 sm:px-5 py-5">
            <p class="flex items-center gap-2 text-xs font-semibold text-[#065F46]"><span class="w-2 h-2 rounded-full bg-[#059669]"></span>Stok Aman</p>
            <p class="font-mono text-[34px] leading-none font-semibold tracking-tight text-[#047857] mt-3 tnum">{{ $healthyCount }}<span class="text-[17px] text-[#059669]/60">/{{ $totalProducts }}</span><span class="font-sans text-[15px] font-semibold text-[#065F46] ml-2">SKU</span></p>
            <p class="text-xs font-medium text-[#065F46]/75 mt-2 tnum">Total {{ number_format($totalStockUnits) }} unit fisik</p>
        </div>
    </div>
</section>

<!-- Prioritas Hari Ini (full width) + stacked bar + tab filter -->
<section id="prioritas" class="card overflow-hidden mb-6 scroll-mt-20" data-reveal>
    <div class="px-4 sm:px-6 pt-5 pb-4 border-b border-line">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h3 class="text-[15px] font-semibold text-ink">Prioritas Hari Ini</h3>
                <p class="text-xs text-ink2 mt-0.5">Barang yang paling cepat habis, urut dari yang paling mendesak.</p>
            </div>
            <a href="{{ route('ai.index') }}" class="text-xs font-semibold text-[#047857] hover:underline shrink-0">Daftar belanja →</a>
        </div>

        <!-- Horizontal stacked bar kesehatan stok -->
        <div class="mt-4">
            <div class="flex h-1.5 w-full rounded-full overflow-hidden bg-[#EEF0F2]" role="img"
                 aria-label="Kesehatan stok: {{ $invCounts['critical'] }} kritis, {{ $invCounts['low'] }} menipis, {{ $invCounts['safe'] }} aman">
                @if($invCounts['critical'] > 0)<span class="bg-[#DC2626]" style="width: {{ $critPct }}%"></span>@endif
                @if($invCounts['low'] > 0)<span class="bg-[#D97706]" style="width: {{ $lowPct }}%"></span>@endif
                @if($invCounts['safe'] > 0)<span class="bg-[#10B981]" style="width: {{ $safePct }}%"></span>@endif
            </div>
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-2 text-[11px] text-ink2">
                <span class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-[#DC2626]"></span>Kritis <strong class="font-mono font-medium text-ink">{{ $invCounts['critical'] }}</strong></span>
                <span class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-[#D97706]"></span>Menipis <strong class="font-mono font-medium text-ink">{{ $invCounts['low'] }}</strong></span>
                <span class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-[#10B981]"></span>Aman <strong class="font-mono font-medium text-ink">{{ $invCounts['safe'] }}</strong></span>
                <span class="sm:ml-auto">Perkiraan modal restock <strong class="font-mono font-medium text-ink">Rp {{ number_format($estimatedRestockBudget, 0, ',', '.') }}</strong></span>
            </div>
        </div>

        <!-- Tab filter prioritas -->
        <div class="flex items-center gap-1 mt-4 overflow-x-auto" role="tablist" aria-label="Filter prioritas">
            <button type="button" role="tab" data-ptab="all" class="p-tab shrink-0 px-2.5 py-1 rounded-md text-xs font-medium bg-ink text-white transition-colors duration-150">Semua</button>
            <button type="button" role="tab" data-ptab="critical" class="p-tab shrink-0 px-2.5 py-1 rounded-md text-xs font-medium text-ink2 hover:bg-black/[0.05] hover:text-ink transition-colors duration-150">Kritis<span class="font-mono ml-1 opacity-60">{{ $invCounts['critical'] }}</span></button>
            <button type="button" role="tab" data-ptab="low" class="p-tab shrink-0 px-2.5 py-1 rounded-md text-xs font-medium text-ink2 hover:bg-black/[0.05] hover:text-ink transition-colors duration-150">Menipis<span class="font-mono ml-1 opacity-60">{{ $invCounts['low'] }}</span></button>
            <button type="button" role="tab" data-ptab="top" class="p-tab shrink-0 px-2.5 py-1 rounded-md text-xs font-medium text-ink2 hover:bg-black/[0.05] hover:text-ink transition-colors duration-150">Stok Terbanyak</button>
        </div>
    </div>

    <div id="priorityList" class="divide-y divide-slate-100">
        @forelse($priority as $item)
            @php
                $pred = $item->latestPrediction;
                $pStock = (int) $item->stock;
                $pMin = max((int) $item->min_stock, 1);
                $pKey = $pStock <= 0 ? 'critical' : 'low';
                $pMeta = $statusMeta[$pKey];
                $pPct = $pStock <= 0 ? 0 : max(4, min(100, (int) round($pStock / ($pMin * 2) * 100)));
            @endphp
            <div class="p-row p-4 sm:px-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4 transition-colors duration-150 {{ $pKey === 'critical' ? 'bg-[#FFF7F7] hover:bg-[#FEF2F2]' : 'hover:bg-[#FAFAF9]' }}"
                 data-pstatus="{{ $pKey }}" data-stock="{{ $pStock }}" data-order="{{ $loop->index }}">
                <div class="flex items-center gap-3.5 min-w-0 flex-1">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center font-bold text-xs shrink-0 border {{ $pMeta['thumb'] }} {{ $pMeta['border'] }}">
                        {{ strtoupper(mb_substr($item->name, 0, 2)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <p class="text-sm font-semibold text-ink truncate">{{ $item->name }}</p>
                            <span class="text-[11px] text-slate-400 font-mono">{{ $item->sku }}</span>
                        </div>
                        <p class="text-xs text-ink2 mt-0.5 tnum">
                            Sisa <strong class="text-ink font-semibold">{{ $item->stock }} {{ $item->unit }}</strong> · Min {{ $item->min_stock }}
                            @if($pred)
                                · Habis dalam <strong class="font-semibold {{ ($pred->days_until_stockout ?? 99) <= 3 ? 'text-[#DC2626]' : 'text-[#D97706]' }}">{{ number_format((float) $pred->days_until_stockout, 1) }} hari</strong>
                            @endif
                        </p>
                        <div class="stock-bar mt-1.5 max-w-[220px]"><span class="{{ $pMeta['bar'] }}" style="width: {{ $pPct }}%"></span></div>
                    </div>
                    <span class="hidden md:inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium border shrink-0 {{ $pMeta['bg'] }} {{ $pMeta['text'] }} {{ $pMeta['border'] }}">{{ $pMeta['label'] }}</span>
                </div>
                <div class="flex items-center justify-between sm:justify-end gap-2.5 shrink-0 pl-12 sm:pl-0">
                    @if($pred && ($pred->recommended_restock_qty ?? 0) > 0)
                        <span class="px-2 py-1 rounded-md bg-[#EEF2FF] border border-[#C7D2FE] text-[11px] font-mono font-medium text-[#4338CA] tnum">+{{ $pred->recommended_restock_qty }} {{ $item->unit }}</span>
                    @endif
                    <button type="button" data-restock-open
                            data-product-id="{{ $item->id }}"
                            data-product-name="{{ $item->name }}"
                            data-unit="{{ $item->unit }}"
                            data-stock="{{ $item->stock }}"
                            data-min="{{ $item->min_stock }}"
                            data-qty="{{ $pred->recommended_restock_qty ?? max(((int) $item->min_stock * 2) - (int) $item->stock, 1) }}"
                            data-price="{{ (int) ($item->buy_price ?? 0) }}"
                            class="px-3.5 py-2 rounded-lg bg-[#059669] hover:bg-[#047857] text-white text-xs font-semibold shadow-sm shadow-emerald-600/20 whitespace-nowrap">
                        + Restock
                    </button>
                </div>
            </div>
        @empty
            <div class="p-8 text-center">
                <p class="text-sm font-semibold text-[#059669]">✓ Tidak ada barang yang perlu diprioritaskan hari ini.</p>
                <p class="text-xs text-ink2 mt-1">Semua stok berada di atas batas minimum.</p>
            </div>
        @endforelse
    </div>
    <div id="priorityEmpty" class="hidden p-8 text-center text-sm text-ink2">Tidak ada barang di kategori ini.</div>
    <div class="px-4 sm:px-6 py-3 border-t border-line flex items-center justify-between gap-3 text-xs text-ink2">
        <span>{{ $invCounts['critical'] + $invCounts['low'] }} barang di bawah batas minimum · {{ $inventory->count() }} barang dipantau</span>
        <span class="font-mono tnum">{{ round(100 - $critPct - $lowPct) }}% aman</span>
    </div>
</section>

<!-- Slide-over drawer dari kanan: Catat Restock -->
<div id="restockOverlay" class="fixed inset-0 z-[60] hidden">
    <div class="absolute inset-0 bg-slate-900/25" data-restock-close></div>
    <aside id="restockDrawer" class="absolute right-0 top-0 h-full w-full max-w-md bg-white border-l border-line shadow-2xl flex flex-col translate-x-full transition-transform duration-200 ease-out" role="dialog" aria-modal="true" aria-labelledby="restockTitle">
        <div class="px-5 py-4 border-b border-line flex items-start justify-between gap-3">
            <div>
                <h3 id="restockTitle" class="text-[15px] font-semibold text-ink">Catat Restock</h3>
                <p class="text-xs text-ink2 mt-0.5">Barang masuk langsung menambah stok.</p>
            </div>
            <button type="button" data-restock-close class="p-1.5 rounded-lg text-slate-400 hover:bg-black/[0.05] hover:text-ink transition-colors duration-150" aria-label="Tutup">✕</button>
        </div>
        <form id="restockForm" method="POST" action="{{ route('transactions.store') }}" class="flex-1 flex flex-col min-h-0">
            @csrf
            <input type="hidden" name="type" value="in">
            <input type="hidden" name="product_id" id="rfProductId">
            <div class="flex-1 overflow-y-auto p-5 space-y-4" data-lenis-prevent>
                <div class="rounded-lg border border-line bg-[#F7F8F6] px-3.5 py-3">
                    <p id="rfName" class="text-sm font-semibold text-ink truncate">—</p>
                    <p id="rfStock" class="text-xs text-ink2 mt-0.5 tnum">—</p>
                </div>
                <div>
                    <label for="rfQty" class="block text-xs font-medium text-ink2 mb-1.5">Jumlah dibeli</label>
                    <div class="flex items-center gap-2">
                        <input type="number" id="rfQty" name="quantity" min="1" step="1" required value="1"
                               class="w-28 px-3 py-2 rounded-[10px] border border-line bg-white text-sm font-mono text-ink tnum focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-400">
                        <span id="rfUnit" class="text-sm text-ink2">unit</span>
                    </div>
                </div>
                <div>
                    <label for="rfPrice" class="block text-xs font-medium text-ink2 mb-1.5">Harga beli per unit</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-ink2 font-medium">Rp</span>
                        <input type="number" id="rfPrice" name="unit_price" min="0" step="1" required value="0"
                               class="w-full pl-9 pr-3 py-2 rounded-[10px] border border-line bg-white text-sm font-mono text-ink tnum focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-400">
                    </div>
                </div>
                <div>
                    <label for="rfDate" class="block text-xs font-medium text-ink2 mb-1.5">Tanggal</label>
                    <input type="date" id="rfDate" name="transaction_date" value="{{ date('Y-m-d') }}" required
                           class="w-full px-3 py-2 rounded-[10px] border border-line bg-white text-sm text-ink focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-400">
                </div>
                <div>
                    <label for="rfNotes" class="block text-xs font-medium text-ink2 mb-1.5">Catatan <span class="text-slate-400 font-normal">(opsional)</span></label>
                    <input type="text" id="rfNotes" name="notes" value="Restock dari dashboard" maxlength="255"
                           class="w-full px-3 py-2 rounded-[10px] border border-line bg-white text-sm text-ink focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-400">
                </div>
            </div>
            <div class="px-5 py-4 border-t border-line">
                <div class="flex items-center justify-between text-xs text-ink2 mb-3">
                    <span>Perkiraan total</span>
                    <span id="rfTotal" class="font-mono text-sm font-semibold text-ink tnum">Rp 0</span>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" data-restock-close class="flex-1 px-3.5 py-2.5 rounded-[10px] border border-line bg-white hover:bg-[#FAFAF9] text-ink text-xs font-semibold transition-colors duration-150">Batal</button>
                    <button type="submit" class="flex-[1.4] px-3.5 py-2.5 rounded-[10px] bg-[#059669] hover:bg-[#047857] text-white text-xs font-semibold">Simpan Restock</button>
                </div>
            </div>
        </form>
    </aside>
</div>

<!-- Smart Inventory List -->
<section class="card mb-6 overflow-hidden" data-reveal>
    <div class="px-4 sm:px-6 py-4 border-b border-line flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div>
            <h3 class="text-[15px] font-semibold text-ink">Daftar Inventori</h3>
            <p class="text-xs text-ink2 mt-0.5">Semua barang yang tercatat di toko</p>
        </div>
        <div class="flex items-center gap-2">
            <div class="relative">
                <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/></svg>
                <input type="search" id="inventorySearch" placeholder="Cari nama atau SKU..." aria-label="Cari produk"
                       class="w-full sm:w-56 pl-9 pr-3 py-1.5 rounded-lg border border-line bg-white text-[13px] text-ink placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-400 transition">
            </div>
            <div class="flex items-center rounded-lg border border-line p-0.5 bg-[#F7F8F6] shrink-0" role="group" aria-label="Mode tampilan">
                <button type="button" data-view="table" title="Tampilan tabel" aria-label="Tampilan tabel"
                        class="view-btn inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium bg-white text-ink shadow-sm transition-colors duration-150">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    Tabel
                </button>
                <button type="button" data-view="grid" title="Tampilan kartu" aria-label="Tampilan kartu"
                        class="view-btn inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium text-ink2 hover:text-ink transition-colors duration-150">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5h6v6H4V5zm10 0h6v6h-6V5zM4 13h6v6H4v-6zm10 0h6v6h-6v-6z"/></svg>
                    Kartu
                </button>
            </div>
        </div>
    </div>

    <div class="sticky top-14 z-10 glass border-b border-line px-4 sm:px-6 py-2 flex items-center gap-1 overflow-x-auto">
        <button type="button" data-filter="all" class="tab-btn shrink-0 px-2.5 py-1 rounded-md text-xs font-medium bg-ink text-white">Semua Barang</button>
        <button type="button" data-filter="low" class="tab-btn shrink-0 px-2.5 py-1 rounded-md text-xs font-medium text-ink2 hover:bg-black/[0.05] hover:text-ink">Mau Habis</button>
        <button type="button" data-filter="top" class="tab-btn shrink-0 px-2.5 py-1 rounded-md text-xs font-medium text-ink2 hover:bg-black/[0.05] hover:text-ink">Paling Laris</button>
        <button type="button" data-filter="safe" class="tab-btn shrink-0 px-2.5 py-1 rounded-md text-xs font-medium text-ink2 hover:bg-black/[0.05] hover:text-ink">Stok Aman</button>
    </div>

    <!-- Table view -->
    <div id="inventoryTableWrap" class="overflow-x-auto">
        <table class="w-full text-left min-w-[760px]">
            <thead class="bg-[#FAFAF9] border-b border-line">
                <tr class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    <th class="px-6 py-3 font-semibold">Produk</th>
                    <th class="px-4 py-3 font-semibold w-56">Level Stok</th>
                    <th class="px-4 py-3 font-semibold">Status</th>
                    <th class="px-6 py-3 font-semibold text-right">Penyesuaian Cepat</th>
                </tr>
            </thead>
            <tbody id="inventoryBody" class="divide-y divide-slate-100">
                @forelse($inventory as $product)
                    @php
                        $stock = (int) $product->stock;
                        $min = max((int) $product->min_stock, 1);
                        $key = $stock <= 0 ? 'critical' : ($stock <= $min ? 'low' : 'safe');
                        $meta = $statusMeta[$key];
                        $pct = $stock <= 0 ? 0 : max(4, min(100, (int) round($stock / ($min * 2) * 100)));
                        $isTop = in_array($product->name, $topSellers, true);
                        $searchKey = strtolower($product->name . ' ' . $product->sku);
                    @endphp
                    <tr class="inv-item hover:bg-slate-50/70 transition-colors duration-150"
                        data-status="{{ $key }}" data-top="{{ $isTop ? '1' : '0' }}" data-name="{{ $searchKey }}">
                        <td class="px-6 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-[10px] flex items-center justify-center font-bold text-xs shrink-0 {{ $meta['thumb'] }}">
                                    {{ strtoupper(mb_substr($product->name, 0, 2)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm text-ink font-semibold truncate max-w-[240px]">{{ $product->name }}</p>
                                    <p class="text-xs text-ink2 font-mono">{{ $product->sku }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex items-center justify-between text-xs mb-1.5">
                                <span class="font-semibold text-ink tnum">{{ $stock }} {{ $product->unit }}</span>
                                <span class="text-ink2 tnum">min {{ $min }}</span>
                            </div>
                            <div class="stock-bar"><span class="{{ $meta['bar'] }}" data-width="{{ $pct }}"></span></div>
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $meta['bg'] }} {{ $meta['text'] }} {{ $meta['border'] }}">{{ $meta['label'] }}</span>
                                @if($isTop)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border bg-[#EEF2FF] text-[#4F46E5] border-[#C7D2FE]">🔥 Terlaris</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-3.5">
                            <div class="flex items-center justify-end gap-1.5">
                                <form method="POST" action="{{ route('transactions.store') }}">
                                    @csrf
                                    <input type="hidden" name="type" value="out">
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <input type="hidden" name="unit_price" value="{{ (int) ($product->sell_price ?? 0) }}">
                                    <input type="hidden" name="transaction_date" value="{{ date('Y-m-d') }}">
                                    <input type="hidden" name="notes" value="Penyesuaian cepat dashboard">
                                    <button type="submit" title="Kurangi 1 {{ $product->unit }}" aria-label="Kurangi 1 unit {{ $product->name }}"
                                            class="w-8 h-8 rounded-[10px] border border-line bg-white hover:bg-slate-100 text-ink font-bold transition-colors duration-150">−</button>
                                </form>
                                <span class="w-10 text-center font-semibold text-sm text-ink tnum">{{ $stock }}</span>
                                <form method="POST" action="{{ route('transactions.store') }}">
                                    @csrf
                                    <input type="hidden" name="type" value="in">
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <input type="hidden" name="unit_price" value="{{ (int) ($product->buy_price ?? 0) }}">
                                    <input type="hidden" name="transaction_date" value="{{ date('Y-m-d') }}">
                                    <input type="hidden" name="notes" value="Penyesuaian cepat dashboard">
                                    <button type="submit" title="Tambah 1 {{ $product->unit }}" aria-label="Tambah 1 unit {{ $product->name }}"
                                            class="w-8 h-8 rounded-[10px] border border-line bg-white hover:bg-slate-100 text-ink font-bold transition-colors duration-150">+</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-10 text-center text-sm text-ink2">Belum ada produk untuk ditampilkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Grid / card view (Sortly style) -->
    <div id="inventoryGrid" class="hidden p-4 sm:p-6 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
        @forelse($inventory as $product)
            @php
                $stock = (int) $product->stock;
                $min = max((int) $product->min_stock, 1);
                $key = $stock <= 0 ? 'critical' : ($stock <= $min ? 'low' : 'safe');
                $meta = $statusMeta[$key];
                $pct = $stock <= 0 ? 0 : max(4, min(100, (int) round($stock / ($min * 2) * 100)));
                $isTop = in_array($product->name, $topSellers, true);
                $searchKey = strtolower($product->name . ' ' . $product->sku);
            @endphp
            <div class="inv-item rounded-2xl border border-line bg-white p-4 hover:shadow-soft hover:border-slate-300/80 transition duration-150"
                 data-status="{{ $key }}" data-top="{{ $isTop ? '1' : '0' }}" data-name="{{ $searchKey }}">
                <div class="flex items-start justify-between gap-3">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center font-bold text-sm shrink-0 {{ $meta['thumb'] }}">
                        {{ strtoupper(mb_substr($product->name, 0, 2)) }}
                    </div>
                    <div class="flex flex-wrap items-center justify-end gap-1.5">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $meta['bg'] }} {{ $meta['text'] }} {{ $meta['border'] }}">{{ $meta['label'] }}</span>
                        @if($isTop)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border bg-[#EEF2FF] text-[#4F46E5] border-[#C7D2FE]">🔥 Terlaris</span>
                        @endif
                    </div>
                </div>
                <p class="text-sm font-semibold text-ink truncate mt-3">{{ $product->name }}</p>
                <p class="text-xs text-ink2 font-mono">{{ $product->sku }}</p>
                <div class="flex items-center justify-between text-xs mt-3.5 mb-1.5">
                    <span class="font-semibold text-ink tnum">{{ $stock }} {{ $product->unit }}</span>
                    <span class="text-ink2 tnum">min {{ $min }}</span>
                </div>
                <div class="stock-bar"><span class="{{ $meta['bar'] }}" data-width="{{ $pct }}"></span></div>
                <div class="flex items-center justify-between gap-2 mt-4 pt-3 border-t border-slate-100">
                    <span class="text-xs text-ink2">Penyesuaian cepat</span>
                    <div class="flex items-center gap-1.5">
                        <form method="POST" action="{{ route('transactions.store') }}">
                            @csrf
                            <input type="hidden" name="type" value="out">
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <input type="hidden" name="unit_price" value="{{ (int) ($product->sell_price ?? 0) }}">
                            <input type="hidden" name="transaction_date" value="{{ date('Y-m-d') }}">
                            <input type="hidden" name="notes" value="Penyesuaian cepat dashboard">
                            <button type="submit" title="Kurangi 1 {{ $product->unit }}" aria-label="Kurangi 1 unit {{ $product->name }}"
                                    class="w-8 h-8 rounded-[10px] border border-line bg-white hover:bg-slate-100 text-ink font-bold transition-colors duration-150">−</button>
                        </form>
                        <span class="w-9 text-center font-semibold text-sm text-ink tnum">{{ $stock }}</span>
                        <form method="POST" action="{{ route('transactions.store') }}">
                            @csrf
                            <input type="hidden" name="type" value="in">
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <input type="hidden" name="unit_price" value="{{ (int) ($product->buy_price ?? 0) }}">
                            <input type="hidden" name="transaction_date" value="{{ date('Y-m-d') }}">
                            <input type="hidden" name="notes" value="Penyesuaian cepat dashboard">
                            <button type="submit" title="Tambah 1 {{ $product->unit }}" aria-label="Tambah 1 unit {{ $product->name }}"
                                    class="w-8 h-8 rounded-[10px] border border-line bg-white hover:bg-slate-100 text-ink font-bold transition-colors duration-150">+</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full px-6 py-10 text-center text-sm text-ink2">Belum ada produk untuk ditampilkan.</div>
        @endforelse
    </div>

    <div class="px-4 sm:px-6 py-3 bg-[#FAFAF9] border-t border-line flex items-center justify-between gap-3 text-xs text-ink2">
        <span id="inventoryCount" class="font-mono tnum">Menampilkan {{ $inventory->count() }} barang</span>
        <a href="{{ route('products.index') }}" class="font-semibold text-ink hover:underline shrink-0">Kelola Semua Produk →</a>
    </div>
</section>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-6 mb-6">
    <div class="lg:col-span-7 card p-5 sm:p-6" data-reveal>
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-[15px] font-semibold text-ink">Arus Barang Masuk vs Keluar</h2>
                <p class="text-xs text-ink2 mt-0.5">Perbandingan volume kulakan dan penjualan 14 hari terakhir</p>
            </div>
        </div>
        <div class="h-72">
            <canvas id="flowChart"></canvas>
        </div>
    </div>

    <div class="lg:col-span-5 card p-5 sm:p-6" data-reveal>
        <div class="flex items-start justify-between gap-3 mb-4">
            <div>
                <h2 class="text-[15px] font-semibold text-ink">Rekomendasi Belanja AI</h2>
                <p class="text-xs text-ink2 mt-0.5">Stok saat ini vs saran jumlah beli ulang</p>
            </div>
            <a href="{{ route('ai.index') }}" class="text-xs font-semibold text-ink hover:underline shrink-0">Detail →</a>
        </div>
        <div class="h-72">
            <canvas id="aiRestockChart"></canvas>
        </div>
    </div>
</div>

<!-- Recent Transactions -->
<section class="card overflow-hidden" data-reveal>
    <div class="px-4 sm:px-6 py-4 border-b border-line flex items-center justify-between gap-3">
        <div>
            <h3 class="text-[15px] font-semibold text-ink">Aktivitas Terakhir</h3>
            <p class="text-xs text-ink2 mt-0.5">Riwayat barang masuk dan penjualan terbaru</p>
        </div>
        <a href="{{ route('transactions.index') }}" class="text-xs font-semibold text-ink hover:underline shrink-0">Semua Riwayat →</a>
    </div>
    <div class="divide-y divide-slate-100">
        @forelse($recentTransactions as $tx)
            <div class="cursor-interactive p-4 sm:px-6 flex items-center justify-between gap-3 hover:bg-slate-50/70 transition-colors duration-150">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="w-9 h-9 rounded-[10px] font-bold flex items-center justify-center text-[10px] shrink-0 border {{ $tx->type === 'in' ? 'bg-[#ECFDF5] text-[#059669] border-[#A7F3D0]' : 'bg-[#FFFBEB] text-[#D97706] border-[#FDE68A]' }}">
                        {{ $tx->type === 'in' ? 'IN' : 'OUT' }}
                    </span>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-ink truncate">{{ $tx->product->name ?? 'Produk Dihapus' }}</p>
                        <p class="text-xs text-ink2">{{ $tx->transaction_date->format('d M Y') }} · {{ $tx->notes ?: ($tx->type === 'in' ? 'Barang Masuk' : 'Penjualan') }}</p>
                    </div>
                </div>
                <div class="text-right shrink-0">
                    <p class="text-sm font-bold tnum {{ $tx->type === 'in' ? 'text-[#059669]' : 'text-ink' }}">
                        {{ $tx->type === 'in' ? '+' : '−' }}{{ $tx->quantity }} {{ $tx->product->unit ?? '' }}
                    </p>
                    <p class="text-[11px] text-ink2 tnum">Rp {{ number_format($tx->total_price, 0, ',', '.') }}</p>
                </div>
            </div>
        @empty
            <div class="p-8 text-center text-sm text-ink2">Belum ada transaksi tercatat.</div>
        @endforelse
    </div>
</section>
@endsection

@push('scripts')
<script>
(function () {
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // ---------- Charts ----------
    if (window.Chart) {
        Chart.defaults.font.family = "'Plus Jakarta Sans', system-ui, sans-serif";
        const chartPalette = () => {
            const dark = document.documentElement.classList.contains('dark');
            return {
                text: dark ? '#9CA8A1' : '#64748B',
                grid: dark ? '#242E29' : '#EEF2F7',
                indigo: dark ? '#818CF8' : '#4F46E5',
                indigoFill: dark ? 'rgba(129, 140, 248, 0.14)' : 'rgba(79, 70, 229, 0.10)',
                emerald: dark ? '#34D399' : '#059669',
                emeraldFill: dark ? 'rgba(52, 211, 153, 0.12)' : 'rgba(5, 150, 105, 0.10)',
                mutedBar: dark ? '#33413A' : '#CBD5E1',
            };
        };
        let pal = chartPalette();
        Chart.defaults.color = pal.text;
        let flowChart = null, aiChart = null;

        const flowEl = document.getElementById('flowChart');
        if (flowEl) {
            flowChart = new Chart(flowEl.getContext('2d'), {
                type: 'line',
                data: {
                    labels: @json($chartLabels),
                    datasets: [
                        {
                            label: 'Barang Keluar (Terjual)',
                            data: @json($outboundData),
                            borderColor: pal.indigo,
                            backgroundColor: pal.indigoFill,
                            fill: true,
                            tension: 0.35,
                            borderWidth: 2.5,
                            pointRadius: 2
                        },
                        {
                            label: 'Barang Masuk (Restock)',
                            data: @json($inboundData),
                            borderColor: pal.emerald,
                            backgroundColor: pal.emeraldFill,
                            fill: true,
                            tension: 0.35,
                            borderWidth: 2.5,
                            pointRadius: 2
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: reduce ? false : { duration: 700, easing: 'easeOutQuart' },
                    plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, boxHeight: 10, usePointStyle: true } } },
                    scales: {
                        y: { beginAtZero: true, grid: { color: pal.grid }, border: { display: false } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }

        const aiEl = document.getElementById('aiRestockChart');
        if (aiEl) {
            aiChart = new Chart(aiEl.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: @json($aiChartLabels),
                    datasets: [
                        {
                            label: 'Stok Saat Ini',
                            data: @json($aiChartCurrent),
                            backgroundColor: pal.mutedBar,
                            borderRadius: 6
                        },
                        {
                            label: 'Rekomendasi Beli AI',
                            data: @json($aiChartQty),
                            backgroundColor: pal.indigo,
                            borderRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: reduce ? false : { duration: 700, easing: 'easeOutQuart' },
                    plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, boxHeight: 10, usePointStyle: true } } },
                    scales: {
                        y: { beginAtZero: true, grid: { color: pal.grid }, border: { display: false } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }

        window.addEventListener('sc-theme-change', () => {
            pal = chartPalette();
            Chart.defaults.color = pal.text;
            if (flowChart) {
                flowChart.data.datasets[0].borderColor = pal.indigo;
                flowChart.data.datasets[0].backgroundColor = pal.indigoFill;
                flowChart.data.datasets[1].borderColor = pal.emerald;
                flowChart.data.datasets[1].backgroundColor = pal.emeraldFill;
                flowChart.options.scales.y.grid.color = pal.grid;
                flowChart.update();
            }
            if (aiChart) {
                aiChart.data.datasets[0].backgroundColor = pal.mutedBar;
                aiChart.data.datasets[1].backgroundColor = pal.indigo;
                aiChart.options.scales.y.grid.color = pal.grid;
                aiChart.update();
            }
        });
    }

    // ---------- Stock bars ----------
    requestAnimationFrame(() => {
        document.querySelectorAll('.stock-bar > span[data-width]').forEach(el => {
            el.style.width = Math.max(0, Math.min(100, parseFloat(el.dataset.width) || 0)) + '%';
        });
    });

    // ---------- Reveal + counters (GSAP) ----------
    if (window.gsap && !reduce) {
        gsap.from('[data-reveal]', { y: 14, opacity: 0, duration: 0.5, stagger: 0.06, ease: 'power2.out', clearProps: 'all' });
    }
    document.querySelectorAll('[data-count]').forEach(el => {
        const target = parseInt(el.dataset.count, 10) || 0;
        if (reduce || !window.gsap) { el.textContent = target.toLocaleString('id-ID'); return; }
        const obj = { v: 0 };
        gsap.to(obj, {
            v: target, duration: 0.9, ease: 'power2.out',
            onUpdate: () => { el.textContent = Math.round(obj.v).toLocaleString('id-ID'); }
        });
    });

    // ---------- Inventory: filter tabs + search + view toggle ----------
    const tabs = Array.from(document.querySelectorAll('.tab-btn'));
    const viewBtns = Array.from(document.querySelectorAll('.view-btn'));
    const items = Array.from(document.querySelectorAll('.inv-item'));
    const rowItems = Array.from(document.querySelectorAll('#inventoryBody tr.inv-item'));
    const searchInput = document.getElementById('inventorySearch');
    const countEl = document.getElementById('inventoryCount');
    const tableWrap = document.getElementById('inventoryTableWrap');
    const gridWrap = document.getElementById('inventoryGrid');
    const total = rowItems.length;
    const ACTIVE_TAB = ['bg-ink', 'text-white'];
    const IDLE_TAB = ['text-ink2', 'hover:bg-black/[0.05]', 'hover:text-ink'];
    const ACTIVE_VIEW = ['bg-white', 'text-ink', 'shadow-sm'];
    const IDLE_VIEW = ['text-ink2'];
    let activeFilter = 'all';

    function applyFilter() {
        const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
        items.forEach(item => {
            const status = item.dataset.status;
            const top = item.dataset.top === '1';
            const matchesFilter =
                activeFilter === 'all' ||
                (activeFilter === 'low' && (status === 'critical' || status === 'low')) ||
                (activeFilter === 'safe' && status === 'safe') ||
                (activeFilter === 'top' && top);
            const matchesQuery = !query || (item.dataset.name || '').includes(query);
            item.classList.toggle('hidden', !(matchesFilter && matchesQuery));
        });
        let shown = 0;
        rowItems.forEach(row => { if (!row.classList.contains('hidden')) shown++; });
        if (countEl) countEl.textContent = 'Menampilkan ' + shown + ' dari ' + total + ' barang';
    }

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            activeFilter = tab.dataset.filter;
            tabs.forEach(t => { t.classList.remove(...ACTIVE_TAB); t.classList.add(...IDLE_TAB); });
            tab.classList.remove(...IDLE_TAB);
            tab.classList.add(...ACTIVE_TAB);
            applyFilter();
            const visible = items.filter(i => !i.classList.contains('hidden'));
            if (window.motion && !reduce) {
                window.motion.animate(visible, { opacity: [0, 1], y: [6, 0] }, { duration: 0.22, ease: 'ease-out' });
            }
        });
    });

    if (searchInput) searchInput.addEventListener('input', applyFilter);

    viewBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const view = btn.dataset.view;
            viewBtns.forEach(b => { b.classList.remove(...ACTIVE_VIEW); b.classList.add(...IDLE_VIEW); });
            btn.classList.remove(...IDLE_VIEW);
            btn.classList.add(...ACTIVE_VIEW);
            if (tableWrap) tableWrap.classList.toggle('hidden', view !== 'table');
            if (gridWrap) gridWrap.classList.toggle('hidden', view !== 'grid');
            if (view === 'grid' && window.motion && !reduce) {
                const visibleCards = items.filter(i => i.closest('#inventoryGrid') && !i.classList.contains('hidden'));
                window.motion.animate(visibleCards, { opacity: [0, 1], y: [8, 0] }, { duration: 0.25, delay: 0.02, ease: 'ease-out' });
            }
        });
    });

    // ---------- Prioritas: tab filter + urut stok terbanyak ----------
    const pTabs = Array.from(document.querySelectorAll('.p-tab'));
    const pList = document.getElementById('priorityList');
    const pRows = pList ? Array.from(pList.querySelectorAll('.p-row')) : [];
    const pEmpty = document.getElementById('priorityEmpty');
    const P_ACTIVE = ['bg-ink', 'text-white'];
    const P_IDLE = ['text-ink2', 'hover:bg-black/[0.05]', 'hover:text-ink'];
    function applyPriority(filter) {
        if (!pList || !pRows.length) return;
        const sorted = pRows.slice().sort((a, b) => {
            if (filter === 'top') return (parseInt(b.dataset.stock, 10) || 0) - (parseInt(a.dataset.stock, 10) || 0);
            return (parseInt(a.dataset.order, 10) || 0) - (parseInt(b.dataset.order, 10) || 0);
        });
        let shown = 0;
        sorted.forEach(row => {
            const match = filter === 'all' || filter === 'top' || row.dataset.pstatus === filter;
            row.classList.toggle('hidden', !match);
            if (match) shown++;
            pList.appendChild(row);
        });
        if (pEmpty) pEmpty.classList.toggle('hidden', shown > 0);
    }
    pTabs.forEach(tab => tab.addEventListener('click', () => {
        pTabs.forEach(t => {
            t.classList.remove(...P_ACTIVE); t.classList.add(...P_IDLE);
            t.setAttribute('aria-selected', 'false');
        });
        tab.classList.remove(...P_IDLE); tab.classList.add(...P_ACTIVE);
        tab.setAttribute('aria-selected', 'true');
        applyPriority(tab.dataset.ptab);
    }));

    // ---------- Drawer restock (slide-over dari kanan) ----------
    const drawerOverlay = document.getElementById('restockOverlay');
    const drawer = document.getElementById('restockDrawer');
    const rf = {
        id: document.getElementById('rfProductId'), name: document.getElementById('rfName'),
        stock: document.getElementById('rfStock'), qty: document.getElementById('rfQty'),
        unit: document.getElementById('rfUnit'), price: document.getElementById('rfPrice'),
        total: document.getElementById('rfTotal'),
    };
    const rupiah = n => 'Rp ' + Math.max(0, Math.round(n || 0)).toLocaleString('id-ID');
    function updateTotal() {
        if (rf.total) rf.total.textContent = rupiah((parseInt(rf.qty.value, 10) || 0) * (parseInt(rf.price.value, 10) || 0));
    }
    function openDrawer(btn) {
        if (!drawerOverlay || !drawer) return;
        const d = btn.dataset;
        rf.id.value = d.productId || '';
        rf.name.textContent = d.productName || '—';
        rf.stock.textContent = 'Sisa ' + (d.stock || 0) + ' ' + (d.unit || 'unit') + ' · Min ' + (d.min || 0);
        rf.qty.value = Math.max(1, parseInt(d.qty, 10) || 1);
        rf.unit.textContent = d.unit || 'unit';
        rf.price.value = Math.max(0, parseInt(d.price, 10) || 0);
        updateTotal();
        drawerOverlay.classList.remove('hidden');
        requestAnimationFrame(() => drawer.classList.remove('translate-x-full'));
        setTimeout(() => rf.qty.focus(), 210);
    }
    function closeDrawer() {
        if (!drawerOverlay || !drawer) return;
        drawer.classList.add('translate-x-full');
        setTimeout(() => drawerOverlay.classList.add('hidden'), 200);
    }
    document.addEventListener('click', e => {
        const openBtn = e.target.closest('[data-restock-open]');
        if (openBtn) { openDrawer(openBtn); return; }
        if (e.target.closest('[data-restock-close]')) closeDrawer();
    });
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && drawerOverlay && !drawerOverlay.classList.contains('hidden')) closeDrawer();
    });
    if (rf.qty && rf.price) {
        rf.qty.addEventListener('input', updateTotal);
        rf.price.addEventListener('input', updateTotal);
    }
})();
</script>
@endpush
