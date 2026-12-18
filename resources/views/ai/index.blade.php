@extends('layouts.app')
@section('title', 'Restock AI')
@section('page_title', 'Restock AI')
@section('page_subtitle', 'Daftar belanja yang disarankan berdasarkan stok dan penjualan toko')

@section('content')
<!-- Intro + simulasi penjualan -->
<section class="card p-5 sm:p-6 mb-4" data-reveal>
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="max-w-2xl">
            <h2 class="text-lg sm:text-xl font-bold tracking-tight text-ink">Tahu barang apa yang perlu dibeli besok.</h2>
            <p class="text-sm text-ink2 mt-1.5 leading-relaxed">
                Kami melihat sisa stok dan kebiasaan penjualan toko, lalu memberi tahu barang mana yang sebaiknya segera dibeli, berapa banyak, dan perkiraan modalnya.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="#daftar-belanja"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-ink hover:bg-slate-800 text-white text-sm font-semibold">
                Lihat Daftar Belanja
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m0 0l-6-6m6 6l6-6"/></svg>
            </a>
            <form method="POST" action="{{ route('ai.run') }}">
                @csrf
                <button type="submit" title="Hitung ulang saran belanja dari data terbaru"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-white border border-line hover:bg-[#FAFAF9] text-ink text-sm font-semibold">
                    <svg class="w-4 h-4 text-ink2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    Perbarui Analisis
                </button>
            </form>
        </div>
    </div>

    <form method="GET" action="{{ route('ai.index') }}" class="mt-4 pt-4 border-t border-line flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-2.5 min-w-0">
            <span class="w-8 h-8 rounded-lg bg-[#EEF2FF] border border-[#C7D2FE] text-[#4338CA] flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </span>
            <div class="min-w-0">
                <p class="text-[13px] font-semibold text-ink">Kalau penjualan sedang...</p>
                <p class="text-xs text-ink2">Pilih kondisi supaya saran belanjanya ikut menyesuaikan.</p>
            </div>
        </div>
        <select name="growth" onchange="this.form.submit()" aria-label="Kondisi penjualan"
                class="w-full sm:w-auto px-3 py-2 rounded-lg border border-line bg-white text-[13px] text-ink focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-400 transition">
            <option value="-20" {{ $growth == -20 ? 'selected' : '' }}>Sepi (−20%)</option>
            <option value="0" {{ $growth == 0 ? 'selected' : '' }}>Normal</option>
            <option value="15" {{ $growth == 15 ? 'selected' : '' }}>Ramai (+15%)</option>
            <option value="30" {{ $growth == 30 ? 'selected' : '' }}>Musim Lebaran (+30%)</option>
            <option value="50" {{ $growth == 50 ? 'selected' : '' }}>Promo besar (+50%)</option>
        </select>
    </form>
</section>

<!-- Ringkasan (1 strip, pembatas 1px, angka monospace) -->
<section class="card overflow-hidden mb-4" data-reveal>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-px bg-line">
        <div class="stat-cell bg-gradient-to-br from-[#FEE2E2] via-[#FEF2F2] to-white px-4 sm:px-5 py-5">
            <p class="flex items-center gap-2 text-xs font-semibold text-[#991B1B]"><span class="w-2 h-2 rounded-full bg-[#DC2626]"></span>Perlu Dibeli</p>
            <p class="font-mono text-[38px] leading-none font-semibold tracking-tight text-[#DC2626] mt-3 tnum">{{ $totalRestockItems }}<span class="font-sans text-[15px] font-semibold text-[#B91C1C] ml-2">barang</span></p>
            <p class="text-xs font-medium text-[#B91C1C]/80 mt-2">Sebaiknya segera dipesan sebelum habis</p>
        </div>
        <div class="stat-cell bg-gradient-to-br from-[#E0E7FF] via-[#EEF2FF] to-white px-4 sm:px-5 py-5">
            <p class="flex items-center gap-2 text-xs font-semibold text-[#3730A3]"><span class="w-2 h-2 rounded-full bg-[#4F46E5]"></span>Total Disarankan</p>
            <p class="font-mono text-[34px] leading-none font-semibold tracking-tight text-[#4338CA] mt-3 tnum">{{ number_format($totalRestockUnits) }}<span class="font-sans text-[15px] font-semibold text-[#3730A3] ml-2">unit</span></p>
            <p class="text-xs font-medium text-[#3730A3]/75 mt-2">Jumlah barang yang perlu dibeli</p>
        </div>
        <div class="stat-cell bg-gradient-to-br from-[#D1FAE5] via-[#ECFDF5] to-white px-4 sm:px-5 py-5 min-w-0">
            <p class="flex items-center gap-2 text-xs font-semibold text-[#065F46]"><span class="w-2 h-2 rounded-full bg-[#059669]"></span>Perkiraan Modal</p>
            <p class="font-mono text-[24px] sm:text-[28px] leading-none font-semibold tracking-tight text-[#047857] mt-3 tnum">Rp {{ number_format($totalEstimatedBudget, 0, ',', '.') }}</p>
            <p class="text-xs font-medium text-[#065F46]/75 mt-2">Perkiraan belanja, bukan tagihan</p>
        </div>
    </div>
</section>

<!-- Cara kerjanya -->
<section class="card px-5 py-4 mb-4" data-reveal>
    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Cara Kerjanya</p>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6 mt-3">
        <div class="flex items-start gap-2.5">
            <span class="font-mono text-[11px] font-semibold text-[#059669] mt-0.5">01</span>
            <div>
                <p class="text-[13px] font-semibold text-ink">Anda catat barang masuk &amp; keluar</p>
                <p class="text-xs text-ink2 mt-0.5">Lewat menu Barang Masuk &amp; Keluar.</p>
            </div>
        </div>
        <div class="flex items-start gap-2.5">
            <span class="font-mono text-[11px] font-semibold text-[#4F46E5] mt-0.5">02</span>
            <div>
                <p class="text-[13px] font-semibold text-ink">Kami perkirakan kapan stok habis</p>
                <p class="text-xs text-ink2 mt-0.5">Dari sisa stok dan penjualan terakhir.</p>
            </div>
        </div>
        <div class="flex items-start gap-2.5">
            <span class="font-mono text-[11px] font-semibold text-[#D97706] mt-0.5">03</span>
            <div>
                <p class="text-[13px] font-semibold text-ink">Anda dapat daftar belanja</p>
                <p class="text-xs text-ink2 mt-0.5">Tinggal catat pembelian saat barang datang.</p>
            </div>
        </div>
    </div>
</section>

<!-- Daftar belanja -->
<section id="daftar-belanja" class="card overflow-hidden scroll-mt-20" data-reveal>
    <div class="px-4 sm:px-6 py-4 border-b border-line flex flex-wrap items-center justify-between gap-3">
        <div>
            <h3 class="text-[15px] font-semibold text-ink">Daftar Belanja</h3>
            <p class="text-xs text-ink2 mt-0.5">Diurutkan dari yang paling perlu segera dibeli.</p>
        </div>
        @if($growth != 0)
            <span class="px-2.5 py-1 rounded-full border border-[#FDE68A] bg-[#FFFBEB] text-[#B45309] text-xs font-medium tnum">
                Simulasi: {{ $growth > 0 ? 'penjualan naik ' . $growth . '%' : 'penjualan turun ' . abs($growth) . '%' }}
            </span>
        @endif
    </div>

    <div class="divide-y divide-slate-100">
        @forelse($analysisRows as $row)
            @php
                $p = $row['product'];
                $days = (float) ($row['days_until_stockout'] ?? 0);
                $qty = (int) ($row['recommended_restock_qty'] ?? 0);
                $urgent = $days <= 3;
                $soon = !$urgent && $days <= 7;
                $meta = $urgent
                    ? ['label' => 'Beli segera', 'thumb' => 'bg-[#FEF2F2] text-[#DC2626]', 'border' => 'border-[#FECACA]', 'pill' => 'bg-[#FEF2F2] text-[#DC2626] border-[#FECACA]', 'bar' => 'bg-[#DC2626]', 'row' => 'bg-[#FFF7F7] hover:bg-[#FEF2F2]']
                    : ($soon
                        ? ['label' => 'Siapkan stok', 'thumb' => 'bg-[#FFFBEB] text-[#D97706]', 'border' => 'border-[#FDE68A]', 'pill' => 'bg-[#FFFBEB] text-[#D97706] border-[#FDE68A]', 'bar' => 'bg-[#D97706]', 'row' => 'hover:bg-[#FAFAF9]']
                        : ['label' => 'Masih aman', 'thumb' => 'bg-[#ECFDF5] text-[#059669]', 'border' => 'border-[#A7F3D0]', 'pill' => 'bg-[#ECFDF5] text-[#059669] border-[#A7F3D0]', 'bar' => 'bg-[#059669]', 'row' => 'hover:bg-[#FAFAF9]']);
                $stock = (int) $p->stock;
                if ($stock <= 0) {
                    $daysText = 'Stok sudah habis';
                } elseif ($days <= 1) {
                    $daysText = 'Cukup untuk ±1 hari lagi';
                } else {
                    $daysText = 'Cukup untuk ±' . rtrim(rtrim(number_format($days, 1, ',', ''), '0'), ',') . ' hari lagi';
                }
                $pct = $stock <= 0 ? 0 : max(4, min(100, (int) round($stock / max((int) $row['reorder_point'], 1) * 100)));
            @endphp
            <div class="cursor-interactive p-4 sm:px-6 flex flex-col md:flex-row md:items-center justify-between gap-4 transition-colors duration-150 {{ $meta['row'] }}">
                <div class="flex items-center gap-3.5 min-w-0 flex-1">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center font-bold text-xs shrink-0 border {{ $meta['thumb'] }} {{ $meta['border'] }}">
                        {{ strtoupper(mb_substr($p->name, 0, 2)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('products.show', $p) }}" class="text-sm font-semibold text-ink hover:text-[#047857] truncate">{{ $p->name }}</a>
                            <span class="px-2 py-0.5 rounded-full border text-[11px] font-medium {{ $meta['pill'] }}">{{ $meta['label'] }}</span>
                        </div>
                        <p class="text-xs text-ink2 mt-1 tnum">
                            Sisa <strong class="text-ink font-semibold">{{ $stock }} {{ $p->unit }}</strong> · {{ $daysText }}
                        </p>
                        <div class="stock-bar mt-1.5 max-w-[220px]"><span class="{{ $meta['bar'] }}" style="width: {{ $pct }}%"></span></div>
                    </div>
                </div>
                <div class="flex items-center justify-between md:justify-end gap-3 shrink-0 pl-[54px] md:pl-0">
                    @if($qty > 0)
                        <a href="{{ route('transactions.create', ['product_id' => $p->id, 'type' => 'in', 'quantity' => $qty]) }}"
                           title="Catat pembelian dengan saran jumlah {{ $qty }} {{ $p->unit }} (masih bisa diubah)"
                           class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-[#EEF2FF] border border-[#C7D2FE] text-xs font-mono font-medium text-[#4338CA] tnum whitespace-nowrap hover:opacity-80 active:scale-[0.98] transition focus:outline-none focus:ring-2 focus:ring-indigo-500/25">
                            Beli +{{ $qty }} {{ $p->unit }}
                        </a>
                        <div class="text-right">
                            <p class="text-[11px] text-ink2">Perkiraan</p>
                            <p class="text-[13px] font-semibold text-ink font-mono tnum">Rp {{ number_format((float) $row['estimated_cost'], 0, ',', '.') }}</p>
                        </div>
                        <a href="{{ route('transactions.create', ['product_id' => $p->id, 'type' => 'in']) }}"
                           class="px-3.5 py-2 rounded-lg bg-[#059669] hover:bg-[#047857] text-white text-xs font-semibold shadow-sm shadow-emerald-600/20 whitespace-nowrap">
                            Catat Pembelian
                        </a>
                    @else
                        <span class="text-xs font-medium text-[#059669]">Stok masih cukup</span>
                        <a href="{{ route('products.show', $p) }}"
                           class="px-3.5 py-2 rounded-lg border border-line bg-white hover:border-slate-300 hover:bg-[#FAFAF9] text-ink text-xs font-semibold transition-colors duration-150 whitespace-nowrap">
                            Lihat Produk
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <div class="p-10 text-center">
                <p class="text-sm font-semibold text-ink">Belum ada saran belanja.</p>
                <p class="text-xs text-ink2 mt-1">Mulai catat barang masuk dan penjualan supaya kami bisa memberi saran.</p>
                <a href="{{ route('transactions.create') }}"
                   class="inline-flex items-center gap-1.5 mt-4 px-4 py-2 rounded-lg bg-[#059669] hover:bg-[#047857] text-white text-xs font-semibold shadow-sm shadow-emerald-600/20">
                    + Catat Transaksi
                </a>
            </div>
        @endforelse
    </div>

    <div class="px-4 sm:px-6 py-3 bg-[#FAFAF9] border-t border-line flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 text-xs text-ink2">
        <span>Saran ini dihitung ulang setiap kali stok atau penjualan berubah.</span>
        <a href="{{ route('products.index') }}" class="font-semibold text-ink hover:underline shrink-0">Lihat semua produk →</a>
    </div>
</section>
@endsection

@push('scripts')
<script>
(function () {
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (window.gsap && !reduce) {
        gsap.from('[data-reveal]', { y: 14, opacity: 0, duration: 0.5, stagger: 0.06, ease: 'power2.out', clearProps: 'all' });
    }
})();
</script>
@endpush