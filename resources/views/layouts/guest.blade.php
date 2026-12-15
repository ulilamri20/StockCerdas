<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Masuk') — StokCerdas AI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-slate-950 text-slate-800 flex items-center justify-center p-4 relative overflow-x-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,#312e81_0%,transparent_45%),radial-gradient(circle_at_bottom_left,#065f46_0%,transparent_45%)] opacity-60 pointer-events-none"></div>
    <div class="relative z-10 w-full max-w-5xl">
        @yield('content')
    </div>
</body>
</html>
