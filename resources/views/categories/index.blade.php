@extends('layouts.app')
@section('title', 'Kategori Barang')
@section('page_title', 'Master Kategori Barang')
@section('page_subtitle', 'Kelompokkan produk toko agar mudah dipantau')

@section('content')
<div class="flex justify-end mb-5">
    <a href="{{ route('categories.create') }}" class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold shadow-sm">
        + Tambah Kategori
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                <th class="py-3.5 px-6">Nama Kategori</th>
                <th class="py-3.5 px-6">Deskripsi</th>
                <th class="py-3.5 px-6 text-center">Jumlah Produk</th>
                <th class="py-3.5 px-6 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-sm">
            @forelse($categories as $category)
                <tr class="hover:bg-slate-50">
                    <td class="py-3.5 px-6 font-bold text-slate-900">{{ $category->name }}</td>
                    <td class="py-3.5 px-6 text-slate-500">{{ $category->description ?: '-' }}</td>
                    <td class="py-3.5 px-6 text-center">
                        <span class="px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-bold">{{ $category->products_count }} Produk</span>
                    </td>
                    <td class="py-3.5 px-6 text-right whitespace-nowrap">
                        <a href="{{ route('categories.edit', $category) }}" class="px-3 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-bold">Edit</a>
                        <form method="POST" action="{{ route('categories.destroy', $category) }}" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold ml-1">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="py-8 text-center text-slate-500">Belum ada kategori.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-slate-100">{{ $categories->links() }}</div>
</div>
@endsection
