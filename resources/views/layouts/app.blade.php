<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — StokCerdas AI</title>
    <!-- Terapkan tema tersimpan sebelum render supaya tidak berkedip -->
    <script>
        (function () {
            try {
                var t = localStorage.getItem('sc-theme');
                if (!t) t = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                if (t === 'dark') document.documentElement.classList.add('dark');
            } catch (e) {}
        })();
    </script>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'ui-monospace', 'SFMono-Regular', 'monospace'],
                    },
                    colors: {
                        canvas: 'var(--canvas)',
                        ink: 'var(--ink)',
                        ink2: 'var(--ink2)',
                        line: 'var(--line)',
                    },
                    boxShadow: {
                        soft: '0 1px 3px rgba(15,23,42,.04), 0 10px 30px -18px rgba(15,23,42,.12)',
                    },
                }
            }
        }
    </script>
    {{-- Optimasi: muat Chart.js hanya di halaman yang memakai grafik --}}
    @if(request()->routeIs('dashboard', 'products.show', 'ai.*'))
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    @endif
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    {{-- Lenis dinonaktifkan agar scroll native browser Windows lebih responsif (tanpa autoRaf loop) --}}
    <style>
        :root {
            color-scheme: light;
            --canvas: #F7F8F6; --card: #FFFFFF; --line: #E6E8EB; --ink: #0F172A; --ink2: #64748B;
            --spot: 52, 211, 153;
        }
        html.dark {
            color-scheme: dark;
            --canvas: #0E1210; --card: #151B18; --line: #242E29; --ink: #F1F5F3; --ink2: #9CA8A1;
            --spot: 52, 211, 153;
        }
        html { background: var(--canvas); }
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; color: var(--ink); background: var(--canvas); }
        .tnum { font-variant-numeric: tabular-nums; }
        .card {
            background: var(--card); border: 1px solid var(--line); border-radius: 12px;
            box-shadow: 0 1px 2px rgba(15,23,42,.04);
        }
        /* Tanpa backdrop-filter: blur di elemen sticky bikin scroll tersendat di browser Windows. */
        .glass { background: rgba(255,255,255,.96); }
        html.dark .glass { background: rgba(14,18,16,.96); }
        .stock-bar { height: 5px; border-radius: 9999px; background: #EEF0F2; overflow: hidden; }
        .stock-bar > span { display: block; height: 100%; width: 0; border-radius: 9999px; transition: width .5s ease-out; }
        @keyframes livePulse { 0%,100% { opacity: 1; transform: scale(1); } 50% { opacity: .35; transform: scale(.75); } }
        .live-dot { animation: livePulse 1.8s ease-in-out infinite; }
        .nav-link { display: flex; align-items: center; gap: .625rem; padding: .45rem .625rem; border-radius: 8px; font-size: .8125rem; font-weight: 500; line-height: 1.25rem; transition: transform .12s ease-out, background-color .15s ease-out, color .15s ease-out, border-color .15s ease-out; }
        .tab-btn { transition: background-color .15s ease-out, color .15s ease-out; }
        input[type="search"]::-webkit-search-cancel-button { cursor: pointer; }

        /* Dark mode: override kelas warna terang yang dipakai lintas halaman */
        html.dark [class~="bg-white"] { background-color: var(--card); }
        html.dark [class~="bg-ink"] { background-color: #132A21; color: #34D399; }
        html.dark [class~="bg-[#F7F8F6]"] { background-color: var(--canvas); }
        html.dark [class~="bg-[#F7F8F6]/95"] { background-color: rgba(14,18,16,.95); }
        html.dark [class~="bg-[#FAFAF9]"], html.dark [class~="bg-[#F8FAFC]"], html.dark [class~="bg-slate-50"] { background-color: #1A221E; }
        html.dark [class~="bg-slate-100"] { background-color: #1F2925; }
        html.dark [class~="bg-[#EEF0F2]"] { background-color: #242E29; }
        html.dark [class~="bg-[#ECFDF5]"], html.dark [class~="bg-emerald-50"] { background-color: #122920; }
        html.dark [class~="bg-[#FEF2F2]"], html.dark [class~="bg-rose-50"] { background-color: #2D1517; }
        html.dark [class~="bg-[#FFF7F7]"] { background-color: #211517; }
        html.dark [class~="bg-[#FFFBEB]"] { background-color: #2B2112; }
        html.dark [class~="bg-[#EEF2FF]"] { background-color: #1B2238; }
        html.dark [class~="bg-rose-100"] { background-color: #5C2327; }
        html.dark [class~="bg-slate-900/20"], html.dark [class~="bg-slate-900/25"], html.dark [class~="bg-slate-900/30"] { background-color: rgba(0,0,0,.55); }
        html.dark [class~="hover:bg-[#FAFAF9]"]:hover, html.dark [class~="hover:bg-slate-50"]:hover, html.dark [class~="hover:bg-slate-100"]:hover, html.dark [class~="hover:bg-[#F7F8F6]"]:hover, html.dark [class~="hover:bg-black/[0.04]"]:hover, html.dark [class~="hover:bg-black/[0.05]"]:hover { background-color: rgba(255,255,255,.05) !important; }
        html.dark [class~="hover:bg-slate-50/70"]:hover { background-color: rgba(255,255,255,.04); }
        html.dark [class~="hover:bg-[#FEF2F2]"]:hover { background-color: #2D1517; }
        html.dark [class~="hover:bg-emerald-100"]:hover { background-color: #1A3A2E; }
        html.dark [class~="hover:bg-rose-100"]:hover { background-color: #4A1F22; }
        html.dark [class~="hover:bg-slate-800"]:hover { background-color: #1F2A24; }
        html.dark [class~="hover:border-slate-300"]:hover, html.dark [class~="hover:border-slate-300/80"]:hover { border-color: #3A4A41; }
        html.dark [class~="border-[#A7F3D0]"], html.dark [class~="border-emerald-200"] { border-color: #1F4D3B; }
        html.dark [class~="border-[#FECACA]"], html.dark [class~="border-rose-100"], html.dark [class~="border-rose-200"] { border-color: #5C2327; }
        html.dark [class~="border-[#FDE68A]"] { border-color: #59411B; }
        html.dark [class~="border-[#C7D2FE]"] { border-color: #2E3A5C; }
        html.dark [class~="border-slate-100"], html.dark [class~="border-slate-200"] { border-color: #242E29; }
        html.dark [class~="divide-slate-100"] > :not([hidden]) ~ :not([hidden]) { border-color: #242E29; }
        html.dark [class~="text-[#0F172A]"] { color: var(--ink); }
        html.dark [class~="text-slate-400"], html.dark [class~="placeholder:text-slate-400"]::placeholder { color: #7E8B84; }
        html.dark [class~="text-slate-500"] { color: #9CA8A1; }
        html.dark [class~="text-slate-600"] { color: #B7C2BC; }
        html.dark [class~="text-[#059669]"], html.dark [class~="text-[#059669]/60"], html.dark [class~="text-[#047857]"], html.dark [class~="text-[#065F46]"], html.dark [class~="text-[#065F46]/75"], html.dark [class~="text-[#065F46]/80"], html.dark [class~="text-emerald-600"], html.dark [class~="text-emerald-700"], html.dark [class~="text-emerald-800"], html.dark [class~="hover:text-[#047857]"]:hover { color: #34D399; }
        html.dark [class~="text-[#DC2626]"], html.dark [class~="text-[#B91C1C]"], html.dark [class~="text-[#B91C1C]/80"], html.dark [class~="text-[#B91C1C]/85"], html.dark [class~="text-[#991B1B]"], html.dark [class~="text-[#7F1D1D]"], html.dark [class~="text-rose-600"], html.dark [class~="text-rose-700"], html.dark [class~="text-rose-800"] { color: #F87171; }
        html.dark [class~="hover:text-rose-900"]:hover { color: #FCA5A5; }
        html.dark [class~="text-[#D97706]"], html.dark [class~="text-[#92400E]"], html.dark [class~="text-[#92400E]/75"], html.dark [class~="text-[#92400E]/80"], html.dark [class~="text-[#92400E]/85"], html.dark [class~="text-[#B45309]"], html.dark [class~="text-[#78350F]"] { color: #FBBF24; }
        html.dark [class~="text-[#4F46E5]"], html.dark [class~="text-[#4338CA]"], html.dark [class~="text-[#3730A3]"], html.dark [class~="text-[#3730A3]/75"], html.dark [class~="text-indigo-600"] { color: #A5B4FC; }
        html.dark [class~="to-white"] { --tw-gradient-to: var(--card) var(--tw-gradient-to-position); }
        html.dark [class~="from-[#FEE2E2]"] { --tw-gradient-from: #2D1517 var(--tw-gradient-from-position); }
        html.dark [class~="via-[#FEF2F2]"] { --tw-gradient-stops: var(--tw-gradient-from), #2D1517 var(--tw-gradient-via-position), var(--tw-gradient-to); }
        html.dark [class~="from-[#FEF3C7]"] { --tw-gradient-from: #2B2112 var(--tw-gradient-from-position); }
        html.dark [class~="via-[#FFFBEB]"] { --tw-gradient-stops: var(--tw-gradient-from), #2B2112 var(--tw-gradient-via-position), var(--tw-gradient-to); }
        html.dark [class~="from-[#D1FAE5]"] { --tw-gradient-from: #122920 var(--tw-gradient-from-position); }
        html.dark [class~="via-[#ECFDF5]"] { --tw-gradient-stops: var(--tw-gradient-from), #122920 var(--tw-gradient-via-position), var(--tw-gradient-to); }
        html.dark [class~="from-[#E0E7FF]"] { --tw-gradient-from: #1B2238 var(--tw-gradient-from-position); }
        html.dark [class~="via-[#EEF2FF]"] { --tw-gradient-stops: var(--tw-gradient-from), #1B2238 var(--tw-gradient-via-position), var(--tw-gradient-to); }
        html.dark [class~="from-[#F7F8F6]"] { --tw-gradient-from: #111714 var(--tw-gradient-from-position); }
        html.dark [class~="via-[#F2F8F5]"] { --tw-gradient-stops: var(--tw-gradient-from), #131B17 var(--tw-gradient-via-position), var(--tw-gradient-to); }
        html.dark [class~="to-[#E7F5EE]"] { --tw-gradient-to: #16211B var(--tw-gradient-to-position); }
        html.dark .nav-link[class~="bg-white"] { background-color: #132A21; border-color: #1F4D3B; }

        /* Collapsible sidebar: 220px <-> 64px, 200ms. Aturan hanya aktif di desktop; mobile tetap 220px. */
        #sidebar { width: 220px; transition: width .2s ease, transform .2s ease; }
        .sb-tip { display: none; }
        @media (min-width: 1024px) {
            #sidebar.collapsed { width: 64px; }
            #sidebar.collapsed .sb-label { display: none !important; }
            #sidebar.collapsed .sb-heading { height: 6px; padding: 0; margin: 0; overflow: hidden; color: transparent; }
            #sidebar.collapsed .sb-brand { justify-content: center; padding-left: 0; padding-right: 0; }
            #sidebar.collapsed .sb-brand a { justify-content: center; }
            #sidebar.collapsed .sb-item { justify-content: center; padding-left: 0; padding-right: 0; }
            #sidebar.collapsed .sb-nav { overflow: visible; padding-left: .75rem; padding-right: .75rem; }
            #sidebar.collapsed .nav-link { justify-content: center; padding-left: 0; padding-right: 0; }
            #sidebar.collapsed .sb-badge { display: none; }
            #sidebar.collapsed .sb-tip {
                display: block; position: absolute; left: calc(100% + 10px); top: 50%; transform: translateY(-50%);
                z-index: 60; white-space: nowrap; pointer-events: none; opacity: 0;
                background: #0F172A; color: #fff; font-size: 11px; font-weight: 500; line-height: 1;
                padding: 6px 8px; border-radius: 6px; transition: opacity .15s ease-out;
            }
            #sidebar.collapsed .group:hover > .sb-tip { opacity: 1; }
            #sidebar.collapsed .sb-store-wrap { display: none; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: .001ms !important; transition-duration: .001ms !important; }
        }
    </style>
</head>
<body class="antialiased bg-canvas text-ink">
<div class="h-screen overflow-hidden flex">
    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebarBackdrop" onclick="toggleMobileSidebar()" class="fixed inset-0 bg-slate-900/30 z-30 hidden lg:hidden"></div>

    <!-- Sidebar (collapsible: 220px <-> 64px) -->
    <aside id="sidebar" class="fixed lg:sticky top-0 h-screen inset-y-0 left-0 z-40 bg-[#F7F8F6] border-r border-line flex flex-col transition-transform duration-200 -translate-x-full lg:translate-x-0 shrink-0">
        <!-- Brand -->
        <div class="sb-brand h-14 px-4 flex items-center justify-between shrink-0">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 min-w-0" title="StokCerdas">
                <div class="w-6 h-6 rounded-md bg-ink flex items-center justify-center text-white shrink-0">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <span class="sb-label text-ink font-semibold text-[15px] tracking-tight truncate">StokCerdas</span>
            </a>
            <button type="button" onclick="toggleMobileSidebar()" class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-ink hover:bg-black/[0.04] transition-colors duration-150" aria-label="Tutup menu">✕</button>
        </div>

        <!-- Search trigger (⌘K) -->
        <div class="px-3 mb-2 shrink-0">
            <button type="button" onclick="openCmdk()" title="Cari (Ctrl+K)"
                    class="sb-item w-full flex items-center gap-2 rounded-lg border border-line bg-white px-2.5 py-1.5 text-[13px] text-ink2 hover:border-slate-300 hover:text-ink transition-colors duration-150">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/></svg>
                <span class="sb-label flex-1 text-left">Cari...</span>
                <kbd class="sb-label font-mono text-[10px] px-1.5 py-0.5 rounded border border-line bg-[#F7F8F6] text-ink2 leading-none">⌘K</kbd>
            </button>
        </div>

        <!-- Store dropdown (menyatu dengan background sidebar) -->
        <div class="sb-store-wrap relative px-3 mb-3 shrink-0">
            <button type="button" id="storeMenuBtn" onclick="toggleStoreMenu(event)" aria-haspopup="true" aria-expanded="false"
                    class="w-full flex items-center justify-between gap-2 rounded-lg px-2 py-1.5 text-left hover:bg-black/[0.04] transition-colors duration-150">
                <span class="min-w-0 flex-1 text-left">
                    <span title="{{ auth()->user()->store_name }}" class="block text-[13px] font-semibold text-ink truncate leading-tight">{{ auth()->user()->store_name }}</span>
                    <span class="flex items-center gap-1.5 text-[11px] text-ink2 mt-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 live-dot"></span> Tersinkron otomatis
                    </span>
                </span>
                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg>
            </button>
            <div id="storeMenu" class="hidden absolute left-3 right-3 top-full mt-1 bg-white border border-line rounded-xl shadow-lg p-1.5 z-50">
                <div class="px-2.5 py-2">
                    <p class="text-[13px] font-semibold text-ink truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[11px] text-ink2 truncate">{{ auth()->user()->email }}</p>
                </div>
                <div class="border-t border-line my-1"></div>
                <a href="{{ route('profile.edit') }}"
                   class="w-full flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-[13px] text-ink2 hover:bg-black/[0.04] hover:text-ink transition-colors duration-150">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Profil &amp; Pengaturan
                </a>
                <button type="button" onclick="openCmdk()" class="w-full flex items-center justify-between px-2.5 py-1.5 rounded-lg text-[13px] text-ink2 hover:bg-black/[0.04] hover:text-ink transition-colors duration-150">
                    Cari menu <kbd class="font-mono text-[10px] text-slate-400">⌘K</kbd>
                </button>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="sb-nav flex-1 px-3 pb-2 overflow-y-auto space-y-0.5">
            <p class="sb-heading px-2 pt-2 pb-1.5 text-[11px] font-medium text-slate-400">Operasional</p>

            <a href="{{ route('dashboard') }}" title="Dashboard"
               class="nav-link group relative border {{ request()->routeIs('dashboard') ? 'bg-white border-line text-ink font-semibold shadow-[0_1px_2px_rgba(15,23,42,.05)]' : 'border-transparent text-slate-600 hover:bg-black/[0.04] hover:text-ink' }}">
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dashboard') ? 'text-[#059669]' : 'text-slate-400 group-hover:text-ink' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span class="sb-label truncate">Dashboard</span>
                <span class="sb-tip">Dashboard</span>
            </a>

            <a href="{{ route('ai.index') }}" title="Restock AI"
               class="nav-link group relative border {{ request()->routeIs('ai.*') ? 'bg-white border-line text-ink font-semibold shadow-[0_1px_2px_rgba(15,23,42,.05)]' : 'border-transparent text-slate-600 hover:bg-black/[0.04] hover:text-ink' }}">
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('ai.*') ? 'text-[#059669]' : 'text-slate-400 group-hover:text-ink' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                <span class="sb-label truncate">Restock AI</span>
                <span class="sb-tip">Restock AI</span>
            </a>

            <a href="{{ route('transactions.index') }}" title="Barang Masuk &amp; Keluar"
               class="nav-link group relative border {{ request()->routeIs('transactions.*') ? 'bg-white border-line text-ink font-semibold shadow-[0_1px_2px_rgba(15,23,42,.05)]' : 'border-transparent text-slate-600 hover:bg-black/[0.04] hover:text-ink' }}">
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('transactions.*') ? 'text-[#059669]' : 'text-slate-400 group-hover:text-ink' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                <span class="sb-label truncate">Barang Masuk &amp; Keluar</span>
                <span class="sb-tip">Barang Masuk &amp; Keluar</span>
            </a>

            <p class="sb-heading px-2 pt-4 pb-1.5 text-[11px] font-medium text-slate-400">Data Toko</p>

            <a href="{{ route('products.index') }}" title="Produk &amp; Stok"
               class="nav-link group relative justify-between border {{ request()->routeIs('products.*') ? 'bg-white border-line text-ink font-semibold shadow-[0_1px_2px_rgba(15,23,42,.05)]' : 'border-transparent text-slate-600 hover:bg-black/[0.04] hover:text-ink' }}">
                <span class="flex items-center gap-2.5 min-w-0">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('products.*') ? 'text-[#059669]' : 'text-slate-400 group-hover:text-ink' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    <span class="sb-label truncate">Produk &amp; Stok</span>
                </span>
                @if($lowStockCount > 0)
                    <span class="sb-badge px-1.5 py-0.5 text-[11px] font-mono rounded bg-rose-100 text-rose-700 leading-none">{{ $lowStockCount }}</span>
                @endif
                <span class="sb-tip">Produk &amp; Stok</span>
            </a>

            <a href="{{ route('categories.index') }}" title="Kategori Barang"
               class="nav-link group relative border {{ request()->routeIs('categories.*') ? 'bg-white border-line text-ink font-semibold shadow-[0_1px_2px_rgba(15,23,42,.05)]' : 'border-transparent text-slate-600 hover:bg-black/[0.04] hover:text-ink' }}">
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('categories.*') ? 'text-[#059669]' : 'text-slate-400 group-hover:text-ink' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                <span class="sb-label truncate">Kategori Barang</span>
                <span class="sb-tip">Kategori Barang</span>
            </a>

            <a href="{{ route('suppliers.index') }}" title="Data Supplier"
               class="nav-link group relative border {{ request()->routeIs('suppliers.*') ? 'bg-white border-line text-ink font-semibold shadow-[0_1px_2px_rgba(15,23,42,.05)]' : 'border-transparent text-slate-600 hover:bg-black/[0.04] hover:text-ink' }}">
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('suppliers.*') ? 'text-[#059669]' : 'text-slate-400 group-hover:text-ink' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                <span class="sb-label truncate">Data Supplier</span>
                <span class="sb-tip">Data Supplier</span>
            </a>
        </nav>

        <!-- Profil & Logout (tetap tampil saat sidebar dilipat 64px) -->
        <div class="px-3 py-3 border-t border-line shrink-0 space-y-0.5">
            <a href="{{ route('profile.edit') }}" title="Profil &amp; Akun"
               class="nav-link group relative border {{ request()->routeIs('profile.*') ? 'bg-white border-line text-ink font-semibold shadow-[0_1px_2px_rgba(15,23,42,.05)]' : 'border-transparent text-slate-500 hover:bg-black/[0.04] hover:text-ink' }}">
                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('profile.*') ? 'text-[#059669]' : 'text-slate-400 group-hover:text-ink' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <span class="sb-label truncate">Profil &amp; Akun</span>
                <span class="sb-tip">Profil &amp; Akun</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" title="Keluar"
                        class="sb-item group relative w-full flex items-center gap-2.5 px-2.5 py-[7px] rounded-lg text-[13px] font-medium text-slate-500 hover:bg-black/[0.04] hover:text-ink transition-colors duration-150">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span class="sb-label">Keluar</span>
                    <span class="sb-tip">Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Column: satu-satunya area yang scroll vertikal -->
    <div id="mainScroll" class="flex-1 flex flex-col min-w-0 h-screen overflow-y-auto">
        <!-- Top Header -->
        <header class="bg-[#F7F8F6] border-b border-line px-4 sm:px-6 h-14 shrink-0 flex items-center justify-between gap-3 sticky top-0 z-20">
            <div class="flex items-center gap-2 sm:gap-2.5 min-w-0">
                <button type="button" onclick="handleSidebarToggle()" title="Lipat sidebar (Ctrl+B)" aria-label="Lipat sidebar"
                        class="p-1.5 rounded-lg text-slate-500 hover:bg-black/[0.05] hover:text-ink transition-colors duration-150 shrink-0">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16a1 1 0 011 1v12a1 1 0 01-1 1H4a1 1 0 01-1-1V6a1 1 0 011-1zm5 0v14"/></svg>
                </button>
                <div class="min-w-0">
                    <h1 class="text-[15px] font-semibold text-ink truncate leading-tight">@yield('page_title', 'Dashboard')</h1>
                    <p class="text-[11px] text-ink2 hidden md:block truncate mt-0.5">@yield('page_subtitle', 'Pantau persediaan barang dan rekomendasi pembelian')</p>
                </div>
            </div>

            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                <!-- Live clock -->
                <div class="hidden xl:flex items-center gap-2 pr-3 mr-1 border-r border-line text-xs text-ink2">
                    <span id="sysClock" class="font-mono font-medium text-ink tnum">--:--:--</span>
                    <span id="sysDate">—</span>
                </div>

                <!-- Toggle Light / Dark Mode -->
                <button type="button" id="themeToggle" onclick="toggleTheme()" title="Mode gelap" aria-label="Ganti mode terang/gelap"
                        class="relative p-2 rounded-[10px] border border-line text-slate-600 hover:bg-slate-100">
                    <svg id="iconMoon" class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg>
                    <svg id="iconSun" class="w-[18px] h-[18px] hidden" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1.5M12 19.5V21M4.22 4.22l1.06 1.06M18.72 18.72l1.06 1.06M3 12h1.5M19.5 12H21M4.22 19.78l1.06-1.06M18.72 5.28l1.06-1.06M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </button>

                <!-- Quick Actions -->
                <a href="{{ route('transactions.create', ['type' => 'in']) }}" title="Barang Masuk"
                   class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1.5 rounded-lg bg-[#059669] hover:bg-[#047857] text-white text-xs font-semibold">
                    <span class="font-bold leading-none">+</span>
                    <span class="hidden sm:inline">Barang Masuk</span>
                </a>
                <a href="{{ route('transactions.create', ['type' => 'out']) }}" title="Barang Keluar"
                   class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1.5 rounded-lg bg-white border border-line hover:bg-slate-50 text-ink text-xs font-semibold">
                    <span class="text-ink2 font-bold leading-none">−</span>
                    <span class="hidden sm:inline">Barang Keluar</span>
                </a>

                <!-- Notification Bell Dropdown -->
                <div class="relative">
                    <button onclick="toggleNotif()" class="relative p-2 rounded-[10px] border border-line text-slate-600 hover:bg-slate-100 transition-colors duration-150" aria-label="Peringatan stok">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        @if($lowStockCount > 0)
                            <span class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-rose-600 text-white text-[10px] font-extrabold flex items-center justify-center tnum">
                                {{ $lowStockCount }}
                            </span>
                        @endif
                    </button>

                    <div id="notifDropdown" class="hidden absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-2xl shadow-xl border border-line overflow-hidden z-50">
                        <div class="px-4 py-3 border-b border-line flex items-center justify-between">
                            <span class="text-sm font-semibold text-ink">Peringatan Stok Menipis</span>
                            <span class="px-2 py-0.5 rounded-full bg-rose-50 text-rose-600 border border-rose-100 text-[11px] font-semibold tnum">{{ $lowStockCount }} Item</span>
                        </div>
                        <div class="max-h-80 overflow-y-auto divide-y divide-slate-100" data-lenis-prevent>
                            @forelse($lowStockAlerts as $alert)
                                <div class="p-3.5 hover:bg-slate-50 transition-colors duration-150">
                                    <div class="flex items-start justify-between gap-2">
                                        <div>
                                            <p class="text-sm font-semibold text-ink">{{ $alert->name }}</p>
                                            <p class="text-xs text-rose-600 font-medium mt-0.5 tnum">
                                                Sisa stok: {{ $alert->stock }} {{ $alert->unit }} (Min: {{ $alert->min_stock }})
                                            </p>
                                            @if($alert->latestPrediction)
                                                <p class="text-[11px] text-indigo-600 font-medium mt-1 tnum">
                                                    AI Rekomendasi Restock: +{{ $alert->latestPrediction->recommended_restock_qty }} {{ $alert->unit }}
                                                </p>
                                            @endif
                                        </div>
                                        <a href="{{ route('transactions.create', ['product_id' => $alert->id, 'type' => 'in']) }}"
                                           class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 text-xs font-semibold shrink-0 transition-colors duration-150">
                                            Restock
                                        </a>
                                    </div>
                                </div>
                            @empty
                                <div class="p-6 text-center text-sm text-ink2">
                                    Semua stok barang dalam kondisi aman!
                                </div>
                            @endforelse
                        </div>
                        <a href="{{ route('ai.index') }}" class="block text-center py-2.5 bg-slate-50 hover:bg-slate-100 text-xs font-semibold text-[#047857] border-t border-line transition-colors duration-150">
                            Lihat Semua Rekomendasi Pembelian AI →
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Body -->
        <main class="flex-1 px-4 sm:px-6 lg:px-8 py-6 max-w-[1480px] w-full mx-auto">
            @if(session('success'))
                <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-full bg-emerald-600 text-white flex items-center justify-center text-xs font-bold">✓</span>
                        <span class="text-sm font-semibold">{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-bold" aria-label="Tutup">✕</button>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-full bg-rose-600 text-white flex items-center justify-center text-xs font-bold">!</span>
                        <span class="text-sm font-semibold">{{ session('error') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900 font-bold" aria-label="Tutup">✕</button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="shrink-0 px-6 lg:px-8 py-3.5 border-t border-line text-[11px] text-ink2 flex flex-col sm:flex-row items-center justify-between gap-1">
            <span><strong class="text-ink font-semibold">StokCerdas</strong> — Manajemen stok &amp; restock untuk toko</span>
            <span class="font-mono tnum">v2.0</span>
        </footer>
    </div>
</div>

<!-- Command palette (⌘K) -->
<div id="cmdk" class="fixed inset-0 z-[70] hidden" role="dialog" aria-modal="true" aria-label="Cari menu">
    <div class="absolute inset-0 bg-slate-900/20" onclick="closeCmdk()"></div>
    <div class="relative mx-auto mt-[12vh] w-[92%] max-w-lg bg-white border border-line rounded-xl shadow-2xl overflow-hidden">
        <div class="flex items-center gap-2.5 px-3.5 border-b border-line">
            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/></svg>
            <input id="cmdkInput" type="text" placeholder="Cari halaman, produk, atau aksi..." autocomplete="off"
                   class="flex-1 py-3 text-sm text-ink placeholder:text-slate-400 bg-transparent outline-none">
            <button type="button" id="cmdkClose" onclick="closeCmdk()" title="Tutup (Esc)" aria-label="Tutup pencarian"
                    class="cursor-interactive cursor-pointer font-mono text-[10px] px-1.5 py-0.5 rounded border border-line bg-[#F7F8F6] text-ink2 hover:bg-slate-100 hover:text-ink hover:border-slate-300 transition-colors duration-150">Esc</button>
        </div>
        <div id="cmdkList" class="max-h-72 overflow-y-auto p-1.5" data-lenis-prevent></div>
    </div>
</div>

<script>
    // Sidebar: mobile = drawer, desktop = collapse 220px <-> 64px (disimpan di localStorage)
    const sidebarEl = document.getElementById('sidebar');
    const SIDEBAR_KEY = 'sc-sidebar-collapsed';
    if (window.innerWidth >= 1024 && localStorage.getItem(SIDEBAR_KEY) === '1') {
        sidebarEl.classList.add('collapsed');
    }
    function toggleMobileSidebar() {
        sidebarEl.classList.toggle('-translate-x-full');
        document.getElementById('sidebarBackdrop').classList.toggle('hidden');
    }
    function handleSidebarToggle() {
        if (window.innerWidth < 1024) { toggleMobileSidebar(); return; }
        const collapsed = sidebarEl.classList.toggle('collapsed');
        localStorage.setItem(SIDEBAR_KEY, collapsed ? '1' : '0');
    }
    function toggleStoreMenu(e) {
        e.stopPropagation();
        const sm = document.getElementById('storeMenu');
        const btn = document.getElementById('storeMenuBtn');
        const isOpen = !sm.classList.toggle('hidden');
        if (btn) btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    }
    function toggleNotif() {
        document.getElementById('notifDropdown').classList.toggle('hidden');
    }
    document.addEventListener('click', function(e) {
        const dd = document.getElementById('notifDropdown');
        if (dd && !dd.parentElement.contains(e.target)) dd.classList.add('hidden');
        const sm = document.getElementById('storeMenu');
        const btn = document.getElementById('storeMenuBtn');
        if (sm && !sm.parentElement.contains(e.target)) {
            sm.classList.add('hidden');
            if (btn) btn.setAttribute('aria-expanded', 'false');
        }
    });
    document.addEventListener('keydown', function(e) {
        if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); openCmdk(); }
        else if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'b' && window.innerWidth >= 1024) { e.preventDefault(); handleSidebarToggle(); }
    });

    // Command palette: cari halaman, aksi, dan produk dari data yang sedang dimuat halaman
    @php
        $cmdkSeen = [];
        $cmdkProducts = [];
        $cmdkAiProducts = collect($analysisRows ?? [])->map(fn ($row) => $row['product'] ?? null)->all();
        foreach ([$inventory ?? [], $products ?? [], $lowStockProducts ?? [], $lowStockAlerts ?? [], $cmdkAiProducts] as $cmdkSource) {
            foreach ($cmdkSource as $cmdkP) {
                if (!is_object($cmdkP) || !isset($cmdkP->id) || isset($cmdkSeen[$cmdkP->id])) continue;
                $cmdkSeen[$cmdkP->id] = true;
                $cmdkProducts[] = [
                    'name' => (string) $cmdkP->name,
                    'sku' => (string) ($cmdkP->sku ?? ''),
                    'meta' => trim(($cmdkP->sku ?? '') . ' · sisa ' . ($cmdkP->stock ?? 0) . ' ' . ($cmdkP->unit ?? ''), ' ·'),
                    'url' => route('products.show', $cmdkP),
                ];
            }
        }
        $cmdkProducts = array_slice($cmdkProducts, 0, 200);
    @endphp
    const CMDK_PAGES = [
        { group: 'Halaman', label: 'Dashboard', hint: 'Ringkasan stok & prioritas', href: "{{ route('dashboard') }}" },
        { group: 'Halaman', label: 'Restock AI', hint: 'Daftar belanja yang disarankan', href: "{{ route('ai.index') }}" },
        { group: 'Halaman', label: 'Barang Masuk & Keluar', hint: 'Riwayat transaksi', href: "{{ route('transactions.index') }}" },
        { group: 'Halaman', label: 'Produk & Stok', hint: 'Semua produk toko', href: "{{ route('products.index') }}" },
        { group: 'Halaman', label: 'Kategori Barang', hint: 'Kelompok produk', href: "{{ route('categories.index') }}" },
        { group: 'Halaman', label: 'Data Supplier', hint: 'Pemasok barang', href: "{{ route('suppliers.index') }}" },
        { group: 'Halaman', label: 'Profil & Akun', hint: 'Ubah nama, toko & kata sandi', href: "{{ route('profile.edit') }}" },
        { group: 'Aksi', label: '+ Barang Masuk', hint: 'Catat pembelian / restock', href: "{{ route('transactions.create', ['type' => 'in']) }}" },
        { group: 'Aksi', label: '− Barang Keluar', hint: 'Catat penjualan', href: "{{ route('transactions.create', ['type' => 'out']) }}" },
        { group: 'Aksi', label: '+ Tambah Produk', hint: 'Produk baru', href: "{{ route('products.create') }}" },
        { group: 'Aksi', label: '+ Tambah Kategori', hint: 'Kategori baru', href: "{{ route('categories.create') }}" },
        { group: 'Aksi', label: '+ Tambah Supplier', hint: 'Supplier baru', href: "{{ route('suppliers.create') }}" },
    ];
    const CMDK_PRODUCTS = @json($cmdkProducts, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    const CMDK_PRODUCTS_URL = "{{ route('products.index') }}";
    const cmdkEl = document.getElementById('cmdk');
    const cmdkInput = document.getElementById('cmdkInput');
    const cmdkList = document.getElementById('cmdkList');
    let cmdkIndex = 0;
    function cmdkLinks() { return cmdkList.querySelectorAll('a[data-cmdk]'); }
    function cmdkHighlight() {
        cmdkLinks().forEach((el, j) => {
            el.classList.toggle('bg-[#F7F8F6]', j === cmdkIndex);
            el.classList.toggle('text-ink', j === cmdkIndex);
            el.classList.toggle('text-ink2', j !== cmdkIndex);
        });
    }
    function renderCmdk(q) {
        const raw = (q || '').trim();
        const words = raw.toLowerCase().split(/\s+/).filter(Boolean);
        const match = text => words.every(w => text.toLowerCase().includes(w));
        const pages = CMDK_PAGES.filter(it => !words.length || match(it.label + ' ' + it.hint));
        const prods = words.length
            ? CMDK_PRODUCTS.filter(p => match(p.name + ' ' + p.sku)).slice(0, 8).map(p => ({ group: 'Produk', label: p.name, hint: p.meta, href: p.url }))
            : [];
        const items = pages.concat(prods);
        if (words.length) {
            items.push({ group: 'Cari', label: 'Cari "' + raw + '" di semua produk', hint: 'Buka Produk & Stok', href: CMDK_PRODUCTS_URL + '?search=' + encodeURIComponent(raw) });
        }
        if (cmdkIndex >= items.length) cmdkIndex = 0;
        cmdkList.innerHTML = '';
        if (!items.length) {
            const empty = document.createElement('p');
            empty.className = 'px-3 py-6 text-center text-sm text-ink2';
            empty.textContent = 'Tidak ada yang cocok.';
            cmdkList.appendChild(empty);
            return;
        }
        let lastGroup = '';
        items.forEach((it, i) => {
            if (it.group !== lastGroup) {
                const heading = document.createElement('p');
                heading.className = 'px-3 pt-2 pb-1 text-[10px] font-semibold uppercase tracking-wider text-slate-400';
                heading.textContent = it.group;
                cmdkList.appendChild(heading);
                lastGroup = it.group;
            }
            const a = document.createElement('a');
            a.href = it.href;
            a.dataset.cmdk = '1';
            a.className = 'cursor-interactive flex items-center justify-between gap-3 px-3 py-2 rounded-lg text-[13px] ' + (i === cmdkIndex ? 'bg-[#F7F8F6] text-ink' : 'text-ink2 hover:bg-[#F7F8F6] hover:text-ink');
            const left = document.createElement('span');
            left.className = 'font-medium truncate';
            left.textContent = it.label;
            const right = document.createElement('span');
            right.className = 'text-[11px] text-slate-400 truncate shrink-0 max-w-[45%]';
            right.textContent = it.hint;
            a.append(left, right);
            a.addEventListener('mouseenter', () => { cmdkIndex = i; cmdkHighlight(); });
            cmdkList.appendChild(a);
        });
    }
    function moveCmdk(step) {
        const links = cmdkLinks();
        if (!links.length) return;
        cmdkIndex = (cmdkIndex + step + links.length) % links.length;
        cmdkHighlight();
        links[cmdkIndex].scrollIntoView({ block: 'nearest' });
    }
    // Esc hanya aktif selama command palette terbuka.
    function cmdkOnKeydown(e) {
        if (e.key === 'Escape') { e.preventDefault(); closeCmdk(); }
    }
    function openCmdk() {
        cmdkEl.classList.remove('hidden');
        document.addEventListener('keydown', cmdkOnKeydown);
        cmdkIndex = 0;
        cmdkInput.value = '';
        renderCmdk('');
        setTimeout(() => cmdkInput.focus(), 0);
    }
    function closeCmdk() {
        if (!cmdkEl) return;
        cmdkEl.classList.add('hidden');
        document.removeEventListener('keydown', cmdkOnKeydown);
    }
    if (cmdkInput) {
        cmdkInput.addEventListener('input', () => { cmdkIndex = 0; renderCmdk(cmdkInput.value); });
        cmdkInput.addEventListener('keydown', function(e) {
            const links = cmdkLinks();
            if (!links.length) return;
            if (e.key === 'ArrowDown') { e.preventDefault(); moveCmdk(1); }
            else if (e.key === 'ArrowUp') { e.preventDefault(); moveCmdk(-1); }
            else if (e.key === 'Enter') { e.preventDefault(); links[cmdkIndex].click(); }
        });
    }

    // Tema terang / gelap (disimpan di localStorage)
    const rootEl = document.documentElement;
    function syncThemeIcons() {
        const dark = rootEl.classList.contains('dark');
        const sun = document.getElementById('iconSun'), moon = document.getElementById('iconMoon'), btn = document.getElementById('themeToggle');
        if (sun) sun.classList.toggle('hidden', !dark);
        if (moon) moon.classList.toggle('hidden', dark);
        if (btn) { btn.title = dark ? 'Mode terang' : 'Mode gelap'; btn.setAttribute('aria-label', btn.title); }
    }
    function setTheme(theme) {
        rootEl.classList.toggle('dark', theme === 'dark');
        try { localStorage.setItem('sc-theme', theme); } catch (e) {}
        syncThemeIcons();
        window.dispatchEvent(new CustomEvent('sc-theme-change', { detail: theme }));
    }
    function toggleTheme() { setTheme(rootEl.classList.contains('dark') ? 'light' : 'dark'); }
    syncThemeIcons();

    // Live clock
    (function () {
        const timeEl = document.getElementById('sysClock');
        const dateEl = document.getElementById('sysDate');
        if (!timeEl) return;
        const tick = () => {
            const now = new Date();
            timeEl.textContent = now.toLocaleTimeString('id-ID', { hour12: false });
            dateEl.textContent = now.toLocaleDateString('id-ID', { weekday: 'short', day: '2-digit', month: 'short', year: 'numeric' });
        };
        tick();
        setInterval(tick, 1000);
    })();

    // Prefetch internal links (desktop hover & mobile touchstart)
    document.querySelectorAll('a[href^="' + window.location.origin + '"]').forEach(link => {
        const prefetch = () => {
            if (!link.href || link.href === window.location.href || link.href.includes('#') || link.href.includes('logout')) return;
            const tag = document.createElement('link');
            tag.rel = 'prefetch';
            tag.href = link.href;
            document.head.appendChild(tag);
        };
        link.addEventListener('mouseenter', prefetch, { passive: true, once: true });
        link.addEventListener('touchstart', prefetch, { passive: true, once: true });
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.15.1/dist/gsap.min.js"></script>
<script type="module">
    import { animate, scroll, inView } from 'https://cdn.jsdelivr.net/npm/motion@15.0.3/+esm';
    window.motion = { animate, scroll, inView };
</script>
@include('layouts.partials.cursor')
@stack('scripts')
</body>
</html>