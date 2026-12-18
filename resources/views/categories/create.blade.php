@extends('layouts.app')
@section('title', 'Tambah Kategori')
@section('page_title', 'Tambah Kategori Baru')
@section('page_subtitle', 'Buat kelompok produk baru agar inventori lebih terstruktur')

@section('content')
<div class="max-w-xl card overflow-hidden">
    <div class="px-6 sm:px-8 py-4 border-b border-line">
        <h3 class="text-[15px] font-semibold text-ink">Informasi Kategori</h3>
    </div>
    <div class="p-6 sm:p-8">
        @if($errors->any())
            <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('categories.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-1.5">Nama Kategori *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Minuman & Kopi"
                       class="w-full px-3.5 py-2.5 rounded-[10px] border border-line bg-white text-sm text-ink placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition">
            </div>
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-1.5">Deskripsi</label>
                <textarea name="description" rows="3" placeholder="Opsional — penjelasan singkat kategori"
                          class="w-full px-3.5 py-2.5 rounded-[10px] border border-line bg-white text-sm text-ink placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition">{{ old('description') }}</textarea>
            </div>
            <div class="flex gap-2.5 pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-[10px] bg-[#059669] hover:bg-[#047857] text-white text-sm font-semibold shadow-sm shadow-emerald-600/20 transition-colors duration-150">Simpan</button>
                <a href="{{ route('categories.index') }}" class="px-5 py-2.5 rounded-[10px] border border-line bg-white hover:bg-slate-50 text-ink text-sm font-semibold transition-colors duration-150">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
