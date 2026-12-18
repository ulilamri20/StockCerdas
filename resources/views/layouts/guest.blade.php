<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Masuk') — StokCerdas</title>
    <script>
        (function () {
            try {
                var t = localStorage.getItem('sc-theme');
                if (!t) t = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                if (t === 'dark') document.documentElement.classList.add('dark');
            } catch (e) {}
        })();
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'ui-monospace', 'monospace'],
                    },
                    colors: {
                        canvas: 'var(--canvas)', ink: 'var(--ink)', ink2: 'var(--ink2)', line: 'var(--line)',
                    },
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { color-scheme: light; --canvas: #F7F8F6; --card: #FFFFFF; --line: #E6E8EB; --ink: #0F172A; --ink2: #64748B; --spot: 52, 211, 153; }
        html.dark { color-scheme: dark; --canvas: #0E1210; --card: #151B18; --line: #242E29; --ink: #F1F5F3; --ink2: #9CA8A1; --spot: 52, 211, 153; }
        html { background: var(--canvas); }
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; color: var(--ink); background: var(--canvas); }
        .card { background: var(--card); border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 1px 2px rgba(15,23,42,.04); }

        html.dark [class~="bg-white"] { background-color: var(--card); }
        html.dark [class~="bg-ink"] { background-color: #132A21; color: #34D399; }
        html.dark [class~="bg-[#F7F8F6]"] { background-color: #1A221E; }
        html.dark [class~="bg-[#FEF2F2]"] { background-color: #2D1517; }
        html.dark [class~="bg-[#ECFDF5]"] { background-color: #122920; }
        html.dark [class~="hover:bg-slate-800"]:hover { background-color: #1F2A24; }
        html.dark [class~="border-[#A7F3D0]"] { border-color: #1F4D3B; }
        html.dark [class~="border-[#FECACA]"] { border-color: #5C2327; }
        html.dark [class~="text-[#059669]"], html.dark [class~="text-[#047857]"], html.dark [class~="text-[#065F46]"] { color: #34D399; }
        html.dark [class~="text-[#991B1B]"] { color: #F87171; }
        html.dark [class~="text-slate-400"] { color: #7E8B84; }
        html.dark [class~="to-[#E7F5EE]"] { --tw-gradient-to: #16211B var(--tw-gradient-to-position); }
        html.dark [class~="from-[#F7F8F6]"] { --tw-gradient-from: #111714 var(--tw-gradient-from-position); }
        html.dark [class~="via-[#F2F8F5]"] { --tw-gradient-stops: var(--tw-gradient-from), #131B17 var(--tw-gradient-via-position), var(--tw-gradient-to); }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: .001ms !important; transition-duration: .001ms !important; }
        }
    </style>
</head>
<body class="min-h-screen bg-canvas text-ink flex items-center justify-center p-4">
    <button type="button" id="themeToggle" onclick="toggleTheme()" title="Mode gelap" aria-label="Ganti mode terang/gelap"
            class="fixed top-4 right-4 z-20 p-2 rounded-[10px] border border-line bg-white text-slate-600 hover:bg-[#F7F8F6] transition-colors duration-150">
        <svg id="iconMoon" class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg>
        <svg id="iconSun" class="w-[18px] h-[18px] hidden" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1.5M12 19.5V21M4.22 4.22l1.06 1.06M18.72 18.72l1.06 1.06M3 12h1.5M19.5 12H21M4.22 19.78l1.06-1.06M18.72 5.28l1.06-1.06M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
    </button>
    <div class="w-full max-w-4xl">
        @yield('content')
    </div>
    <script>
        const rootEl = document.documentElement;
        function syncThemeIcons() {
            const dark = rootEl.classList.contains('dark');
            const sun = document.getElementById('iconSun'), moon = document.getElementById('iconMoon'), btn = document.getElementById('themeToggle');
            if (sun) sun.classList.toggle('hidden', !dark);
            if (moon) moon.classList.toggle('hidden', dark);
            if (btn) { btn.title = dark ? 'Mode terang' : 'Mode gelap'; btn.setAttribute('aria-label', btn.title); }
        }
        function toggleTheme() {
            const dark = !rootEl.classList.contains('dark');
            rootEl.classList.toggle('dark', dark);
            try { localStorage.setItem('sc-theme', dark ? 'dark' : 'light'); } catch (e) {}
            syncThemeIcons();
        }
        syncThemeIcons();
    </script>
    @include('layouts.partials.cursor')
</body>
</html>
