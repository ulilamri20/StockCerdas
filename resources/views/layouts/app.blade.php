<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — StokCerdas AI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<script>
document.querySelectorAll('a[href^="' + window.location.origin + '"]').forEach(link => {
    link.addEventListener('mouseenter', () => {
        if (link.dataset.prefetched || link.href.includes('logout')) return;
        const tag = document.createElement('link');
        tag.rel = 'prefetch';
        tag.href = link.href;
        document.head.appendChild(tag);
        link.dataset.prefetched = '1';
    }, { passive: true });
});
</script>
<body class="bg-slate-50 text-slate-800 antialiased">
<div class="min-h-screen flex">
    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebarBackdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/50 z-30 hidden lg:hidden"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-40 w-68 bg-slate-900 text-slate-200 flex flex-col transition-transform duration-200 -translate-x-full lg:translate-x-0 shrink-0" style="width: 17rem;">
        <!-- Brand Header -->
        <div class="px-6 py-5 border-b border-slate-800 flex items-center justify-between">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-emerald-500 flex items-center justify-center text-white font-extrabold text-lg shadow-lg">
                    SC
                </div>
                <div>
                    <span class="text-white font-extrabold text-lg tracking-tight block leading-none">StokCerdas</span>
                    <span class="text-[11px] font-semibold text-emerald-400 tracking-wider uppercase">AI Inventory System</span>
                </div>
            </a>
            <button onclick="toggleSidebar()" class="lg:hidden text-slate-400 hover:text-white">
                ✕
            </button>
        </div>

        <!-- Store Info Pill -->
        <div class="px-4 pt-4">
            <div class="bg-slate-800/80 border border-slate-700/80 rounded-xl p-3">
                <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Unit Usaha / Toko</p>
                <p class="text-sm font-bold text-white truncate mt-0.5">{{ auth()->user()->store_name }}</p>
            </div>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 px-4 py-5 space-y-1.5 overflow-y-auto">
            <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2">Menu Utama</p>

            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Dashboard Ringkasan</span>
            </a>

            <a href="{{ route('ai.index') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('ai.*') ? 'bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-md' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span>Prediksi & Restock AI</span>
                </div>
                <span class="px-1.5 py-0.5 text-[10px] font-bold rounded bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">ML</span>
            </a>

            <a href="{{ route('transactions.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('transactions.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                <span>Barang Masuk & Keluar</span>
            </a>

            <p class="px-3 pt-4 text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2">Master Data</p>

            <a href="{{ route('products.index') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('products.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    <span>Data Produk & Stok</span>
                </div>
                @if($lowStockCount > 0)
                    <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-rose-500 text-white">{{ $lowStockCount }}</span>
                @endif
            </a>

            <a href="{{ route('categories.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('categories.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                <span>Kategori Barang</span>
            </a>

            <a href="{{ route('suppliers.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('suppliers.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                <span>Data Supplier</span>
            </a>
        </nav>

        <!-- User Footer -->
        <div class="p-4 border-t border-slate-800">
            <div class="flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <p class="text-sm font-bold text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-400 truncate">{{ auth()->user()->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Keluar (Logout)"
                            class="p-2 rounded-lg bg-slate-800 hover:bg-rose-600 text-slate-300 hover:text-white transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content Column -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Top Header -->
        <header class="bg-white border-b border-slate-200 px-4 sm:px-8 py-4 flex items-center justify-between sticky top-0 z-20">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div>
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-900">@yield('page_title', 'Dashboard')</h1>
                    <p class="text-xs text-slate-500 hidden sm:block">@yield('page_subtitle', 'Pantau persediaan barang dan rekomendasi pembelian berbasis AI')</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <!-- Quick Transaction Button -->
                <a href="{{ route('transactions.create') }}"
                   class="hidden sm:inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-sm transition">
                    <span>+ Catat Transaksi</span>
                </a>

                <!-- Notification Bell Dropdown -->
                <div class="relative">
                    <button onclick="toggleNotif()" class="relative p-2.5 rounded-xl border border-slate-200 hover:bg-slate-100 text-slate-600 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        @if($lowStockCount > 0)
                            <span class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-rose-600 text-white text-[10px] font-extrabold flex items-center justify-center animate-pulse">
                                {{ $lowStockCount }}
                            </span>
                        @endif
                    </button>

                    <div id="notifDropdown" class="hidden absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden z-50">
                        <div class="px-4 py-3 bg-slate-900 text-white flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider">Peringatan Stok Menipis</span>
                            <span class="px-2 py-0.5 rounded-full bg-rose-500 text-[11px] font-bold">{{ $lowStockCount }} Item</span>
                        </div>
                        <div class="max-h-80 overflow-y-auto divide-y divide-slate-100">
                            @forelse($lowStockAlerts as $alert)
                                <div class="p-3.5 hover:bg-slate-50 transition">
                                    <div class="flex items-start justify-between gap-2">
                                        <div>
                                            <p class="text-sm font-bold text-slate-900">{{ $alert->name }}</p>
                                            <p class="text-xs text-rose-600 font-semibold mt-0.5">
                                                Sisa stok: {{ $alert->stock }} {{ $alert->unit }} (Min: {{ $alert->min_stock }})
                                            </p>
                                            @if($alert->latestPrediction)
                                                <p class="text-[11px] text-indigo-600 font-medium mt-1">
                                                    AI Rekomendasi Restock: +{{ $alert->latestPrediction->recommended_restock_qty }} {{ $alert->unit }}
                                                </p>
                                            @endif
                                        </div>
                                        <a href="{{ route('transactions.create', ['product_id' => $alert->id, 'type' => 'in']) }}"
                                           class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 text-xs font-bold shrink-0">
                                            Restock
                                        </a>
                                    </div>
                                </div>
                            @empty
                                <div class="p-6 text-center text-sm text-slate-500">
                                    Semua stok barang dalam kondisi aman!
                                </div>
                            @endforelse
                        </div>
                        <a href="{{ route('ai.index') }}" class="block text-center py-2.5 bg-slate-50 hover:bg-slate-100 text-xs font-bold text-indigo-600 border-t border-slate-200">
                            Lihat Semua Rekomendasi Pembelian AI →
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Body -->
        <main class="flex-1 p-4 sm:p-8 max-w-7xl w-full mx-auto">
            @if(session('success'))
                <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-full bg-emerald-600 text-white flex items-center justify-center text-xs font-bold">✓</span>
                        <span class="text-sm font-semibold">{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-bold">✕</button>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-full bg-rose-600 text-white flex items-center justify-center text-xs font-bold">!</span>
                        <span class="text-sm font-semibold">{{ session('error') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900 font-bold">✕</button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="px-8 py-4 border-t border-slate-200 bg-white text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-2">
            <span><strong>StokCerdas AI</strong> — Aplikasi Manajemen & Prediksi Persediaan Barang UMKM</span>
            <span>Project Akhir Praktikum Laravel • Powered by Machine Learning Forecasting</span>
        </footer>
    </div>
</div>

<script>
    function toggleSidebar() {
        const sb = document.getElementById('sidebar');
        const bd = document.getElementById('sidebarBackdrop');
        sb.classList.toggle('-translate-x-full');
        bd.classList.toggle('hidden');
    }
    function toggleNotif() {
        document.getElementById('notifDropdown').classList.toggle('hidden');
    }
    document.addEventListener('click', function(e) {
        const dd = document.getElementById('notifDropdown');
        if (dd && !dd.parentElement.contains(e.target)) {
            dd.classList.add('hidden');
        }
    });
</script>
@stack('scripts')
</body>
</html>
