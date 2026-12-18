@extends('layouts.guest')
@section('title', 'Daftar Toko Baru')
@section('content')
<div class="card max-w-lg mx-auto p-8 sm:p-10" style="border-radius: 14px;">
    <div class="mb-6">
        <div class="w-7 h-7 rounded-md bg-ink text-white flex items-center justify-center mb-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
        </div>
        <h2 class="text-xl font-bold tracking-tight text-ink">Daftarkan Toko Anda</h2>
        <p class="text-sm text-ink2 mt-1">Mulai kelola stok dan daftar belanja secara otomatis.</p>
    </div>

    @if($errors->any())
        <div class="mb-4 p-3.5 rounded-lg bg-[#FEF2F2] border border-[#FECACA] text-[#991B1B] text-xs font-semibold">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-medium text-ink2 mb-1.5">Nama Pemilik</label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Budi Santoso"
                   class="w-full px-3.5 py-2.5 rounded-[10px] border border-line bg-white text-sm text-ink focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-400 transition">
        </div>
        <div>
            <label class="block text-xs font-medium text-ink2 mb-1.5">Nama Toko / UMKM</label>
            <input type="text" name="store_name" value="{{ old('store_name') }}" required placeholder="Contoh: Toko Sembako Makmur"
                   class="w-full px-3.5 py-2.5 rounded-[10px] border border-line bg-white text-sm text-ink focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-400 transition">
        </div>
        <div>
            <label class="block text-xs font-medium text-ink2 mb-1.5">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required placeholder="pemilik@toko.id"
                   class="w-full px-3.5 py-2.5 rounded-[10px] border border-line bg-white text-sm text-ink focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-400 transition">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-medium text-ink2 mb-1.5">Kata Sandi</label>
                <input type="password" name="password" required placeholder="Min. 6 karakter"
                       class="w-full px-3.5 py-2.5 rounded-[10px] border border-line bg-white text-sm text-ink focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-400 transition">
            </div>
            <div>
                <label class="block text-xs font-medium text-ink2 mb-1.5">Konfirmasi Sandi</label>
                <input type="password" name="password_confirmation" required placeholder="Ulangi sandi"
                       class="w-full px-3.5 py-2.5 rounded-[10px] border border-line bg-white text-sm text-ink focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-400 transition">
            </div>
        </div>

        <button type="submit"
                class="w-full py-2.5 rounded-[10px] bg-[#059669] hover:bg-[#047857] text-white font-semibold text-sm">
            Buat Akun &amp; Masuk Dashboard
        </button>
    </form>

    <p class="mt-5 text-center text-xs text-ink2">
        Sudah punya akun? <a href="{{ route('login') }}" class="text-[#047857] font-semibold hover:underline">Kembali ke Login</a>
    </p>
</div>
@endsection
