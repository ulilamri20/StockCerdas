@extends('layouts.guest')
@section('title', 'Login Pemilik Toko')
@section('content')
<div class="bg-white rounded-3xl shadow-2xl overflow-hidden grid grid-cols-1 lg:grid-cols-12">
    <!-- Left Branding Panel -->
    <div class="lg:col-span-6 bg-gradient-to-br from-indigo-900 via-slate-900 to-emerald-900 p-8 sm:p-12 text-white flex flex-col justify-between">
        <div>
            <div class="inline-flex items-center gap-3 mb-8">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-indigo-400 to-emerald-400 text-slate-950 font-extrabold text-xl flex items-center justify-center shadow-lg">
                    SC
                </div>
                <div>
                    <span class="text-2xl font-extrabold tracking-tight block leading-none">StokCerdas</span>
                    <span class="text-xs text-emerald-300 font-semibold uppercase tracking-widest">AI Inventory System</span>
                </div>
            </div>

            <h2 class="text-2xl sm:text-3xl font-extrabold leading-tight">
                Kelola Stok Toko Lebih Cerdas dengan Prediksi AI.
            </h2>
            <p class="text-slate-300 text-sm mt-4 leading-relaxed">
                Dirancang khusus untuk pemilik toko kelontong, toko sembako, minimarket, dan UMKM agar tidak lagi kehabisan barang laris atau kelebihan belanja stok.
            </p>

            <div class="mt-8 space-y-3 text-sm">
                <div class="flex items-center gap-3">
                    <span class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-300 flex items-center justify-center text-xs font-bold">✓</span>
                    <span>Pencatatan Barang Masuk & Keluar Real-Time</span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-300 flex items-center justify-center text-xs font-bold">✓</span>
                    <span>Notifikasi Otomatis Saat Persediaan Menipis</span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-300 flex items-center justify-center text-xs font-bold">✓</span>
                    <span>Machine Learning Prediksi Permintaan & Rekomendasi Restock</span>
                </div>
            </div>
        </div>

        <div class="mt-10 pt-6 border-t border-white/10 text-xs text-slate-400">
            Project Akhir Praktikum Laravel • Sistem Informasi Inventaris UMKM
        </div>
    </div>

    <!-- Right Login Form -->
    <div class="lg:col-span-6 p-8 sm:p-12 flex flex-col justify-center">
        <div class="mb-6">
            <h3 class="text-2xl font-extrabold text-slate-900">Masuk ke Dashboard</h3>
            <p class="text-sm text-slate-500 mt-1">Silakan masukkan akun pemilik toko atau kasir Anda.</p>
        </div>

        @if(session('success'))
            <div class="mb-4 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Alamat Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', 'admin@stokcerdas.id') }}" required
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20 outline-none text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Kata Sandi</label>
                <input type="password" id="password" name="password" value="password" required
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20 outline-none text-sm">
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" checked class="rounded border-slate-300 text-indigo-600">
                    <span>Ingat sesi saya</span>
                </label>
                <button type="button" onclick="fillDemo()" class="text-indigo-600 hover:text-indigo-800 font-bold">
                    Isi Akun Demo
                </button>
            </div>

            <button type="submit"
                    class="w-full py-3.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm shadow-lg shadow-indigo-600/30 transition">
                Masuk Sekarang →
            </button>
        </form>

        <!-- Demo Credentials Box -->
        <div class="mt-6 p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-600">
            <p class="font-bold text-slate-800 mb-1">Akun Demo Siap Pakai:</p>
            <p>Email: <code class="px-1.5 py-0.5 bg-white border rounded font-mono text-indigo-700">admin@stokcerdas.id</code></p>
            <p class="mt-1">Password: <code class="px-1.5 py-0.5 bg-white border rounded font-mono text-indigo-700">password</code></p>
        </div>

        <p class="mt-6 text-center text-xs text-slate-500">
            Belum memiliki akun toko?
            <a href="{{ route('register') }}" class="text-indigo-600 font-bold hover:underline">Daftar Toko Baru</a>
        </p>
    </div>
</div>
<script>
    function fillDemo() {
        document.getElementById('email').value = 'admin@stokcerdas.id';
        document.getElementById('password').value = 'password';
    }
</script>
@endsection
