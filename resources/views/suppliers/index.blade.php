@extends('layouts.app')
@section('title', 'Data Supplier')
@section('page_title', 'Master Data Supplier / Pemasok')
@section('page_subtitle', 'Daftar distributor & grosir tempat belanja kulakan toko')

@section('content')
<div class="flex justify-end mb-5">
    <a href="{{ route('suppliers.create') }}" class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold shadow-sm">
        + Tambah Supplier
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                    <th class="py-3.5 px-6">Nama Perusahaan / Grosir</th>
                    <th class="py-3.5 px-6">Kontak PIC</th>
                    <th class="py-3.5 px-6">Alamat</th>
                    <th class="py-3.5 px-6 text-center">Produk Dipasok</th>
                    <th class="py-3.5 px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($suppliers as $supplier)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3.5 px-6 font-bold text-slate-900">{{ $supplier->name }}</td>
                        <td class="py-3.5 px-6">
                            <p class="font-semibold text-slate-800">{{ $supplier->contact_person }}</p>
                            <p class="text-xs text-emerald-600 font-mono">{{ $supplier->phone }}</p>
                        </td>
                        <td class="py-3.5 px-6 text-slate-500 text-xs">{{ $supplier->address ?: '-' }}</td>
                        <td class="py-3.5 px-6 text-center">
                            <span class="px-2.5 py-1 rounded-full bg-sky-50 text-sky-700 text-xs font-bold">{{ $supplier->products_count }} Item</span>
                        </td>
                        <td class="py-3.5 px-6 text-right whitespace-nowrap">
                            <a href="{{ route('suppliers.edit', $supplier) }}" class="px-3 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-bold">Edit</a>
                            <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}" class="inline" onsubmit="return confirm('Hapus supplier ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold ml-1">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-slate-500">Belum ada data supplier.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-slate-100">{{ $suppliers->links() }}</div>
</div>
@endsection
