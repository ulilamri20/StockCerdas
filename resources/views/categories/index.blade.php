@extends('layouts.app')
@section('title', 'Kategori Barang')
@section('page_title', 'Master Kategori Barang')
@section('page_subtitle', 'Kelompokkan produk toko agar mudah dipantau')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <p class="text-sm text-ink2"><strong class="text-ink tnum">{{ $categories->total() ?? $categories->count() }}</strong> kategori terdaftar</p>
    <a href="{{ route('categories.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-[10px] bg-[#059669] hover:bg-[#047857] text-white text-sm font-semibold shadow-sm shadow-emerald-600/20 transition-colors duration-150">
        <span class="text-base leading-none">+</span> Tambah Kategori
    </a>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[640px]">
            <thead>
                <tr class="bg-[#F8FAFC] border-b border-line text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    <th class="py-3 px-6">Nama Kategori</th>
                    <th class="py-3 px-6">Deskripsi</th>
                    <th class="py-3 px-6 text-center">Jumlah Produk</th>
                    <th class="py-3 px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($categories as $category)
                    <tr class="hover:bg-slate-50/70 transition-colors duration-150">
                        <td class="py-3.5 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-[10px] bg-[#ECFDF5] text-[#059669] flex items-center justify-center font-bold text-xs shrink-0">
                                    {{ strtoupper(mb_substr($category->name, 0, 2)) }}
                                </div>
                                <span class="font-semibold text-ink">{{ $category->name }}</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-6 text-ink2">{{ $category->description ?: '—' }}</td>
                        <td class="py-3.5 px-6 text-center">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border bg-[#EEF2FF] text-[#4F46E5] border-[#C7D2FE] tnum">{{ $category->products_count }} Produk</span>
                        </td>
                        <td class="py-3.5 px-6 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('categories.edit', $category) }}" class="px-3 py-1.5 rounded-lg border border-line bg-white hover:bg-slate-50 text-ink text-xs font-semibold transition-colors duration-150">Edit</a>
                                <form method="POST" action="{{ route('categories.destroy', $category) }}" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold transition-colors duration-150">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-10 text-center text-sm text-ink2">Belum ada kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(method_exists($categories, 'links'))
        <div class="px-6 py-4 border-t border-line">{{ $categories->links() }}</div>
    @endif
</div>
@endsection
