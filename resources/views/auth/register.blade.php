@extends('layouts.guest')
@section('title', 'Daftar Toko Baru')
@section('content')
<div class="max-w-lg mx-auto bg-white rounded-3xl shadow-2xl p-8 sm:p-10">
    <div class="text-center mb-6">
        <div class="w-12 h-12 rounded-2xl bg-indigo-600 text-white font-extrabold text-xl flex items-center justify-center mx-auto mb-3">
            SC
        </div>
        <h2 class="text-2xl font-extrabold text-slate-900">Daftarkan Toko Anda</h2>
        <p class="text-sm text-slate-500 mt-1">Mulai kelola stok dan prediksi belanja secara otomatis.</p>
    </div>

    @if($errors->any())
        <div class="mb-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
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
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Nama Pemilik</label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Budi Santoso"
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-indigo-600 outline-none text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Nama Toko / UMKM</label>
            <input type="text" name="store_name" value="{{ old('store_name') }}" required placeholder="Contoh: Toko Sembako Makmur"
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-indigo-600 outline-none text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required placeholder="pemilik@toko.id"
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-indigo-600 outline-none text-sm">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Kata Sandi</label>
                <input type="password" name="password" required placeholder="Min. 6 karakter"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-indigo-600 outline-none text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Konfirmasi Sandi</label>
                <input type="password" name="password_confirmation" required placeholder="Ulangi sandi"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-indigo-600 outline-none text-sm">
            </div>
        </div>

        <button type="submit"
                class="w-full py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm shadow-lg transition">
            Buat Akun & Masuk Dashboard
        </button>
    </form>

    <p class="mt-6 text-center text-xs text-slate-500">
        Sudah punya akun? <a href="{{ route('login') }}" class="text-indigo-600 font-bold hover:underline">Kembali ke Login</a>
    </p>
</div>
@endsection
