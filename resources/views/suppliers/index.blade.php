@extends('layouts.app')
@section('title', 'Data Supplier')
@section('page_title', 'Master Data Supplier / Pemasok')
@section('page_subtitle', 'Daftar distributor & grosir tempat belanja kulakan toko')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <p class="text-sm text-ink2"><strong class="text-ink tnum">{{ $suppliers->total() ?? $suppliers->count() }}</strong> supplier terdaftar</p>
    <a href="{{ route('suppliers.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-[10px] bg-[#059669] hover:bg-[#047857] text-white text-sm font-semibold shadow-sm shadow-emerald-600/20 transition-colors duration-150">
        <span class="text-base leading-none">+</span> Tambah Supplier
    </a>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[760px]">
            <thead>
                <tr class="bg-[#F8FAFC] border-b border-line text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    <th class="py-3 px-6">Nama Perusahaan / Grosir</th>
                    <th class="py-3 px-6">Kontak PIC</th>
                    <th class="py-3 px-6">Alamat</th>
                    <th class="py-3 px-6 text-center">Produk Dipasok</th>
                    <th class="py-3 px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($suppliers as $supplier)
                    <tr class="hover:bg-slate-50/70 transition-colors duration-150">
                        <td class="py-3.5 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-[10px] bg-[#ECFDF5] text-[#059669] flex items-center justify-center font-bold text-xs shrink-0">
                                    {{ strtoupper(mb_substr($supplier->name, 0, 2)) }}
                                </div>
                                <span class="font-semibold text-ink">{{ $supplier->name }}</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-6">
                            <p class="font-medium text-ink">{{ $supplier->contact_person }}</p>
                            <p class="text-xs text-[#059669] font-medium mt-0.5">{{ $supplier->phone }}</p>
                        </td>
                        <td class="py-3.5 px-6 text-ink2 text-xs max-w-xs">{{ $supplier->address ?: '—' }}</td>
                        <td class="py-3.5 px-6 text-center">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border bg-[#EEF2FF] text-[#4F46E5] border-[#C7D2FE] tnum">{{ $supplier->products_count }} Item</span>
                        </td>
                        <td class="py-3.5 px-6 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('suppliers.edit', $supplier) }}" class="px-3 py-1.5 rounded-lg border border-line bg-white hover:bg-slate-50 text-ink text-xs font-semibold transition-colors duration-150">Edit</a>
                                <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}" class="inline" onsubmit="return confirm('Hapus supplier ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold transition-colors duration-150">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-10 text-center text-sm text-ink2">Belum ada data supplier.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(method_exists($suppliers, 'links'))
        <div class="px-6 py-4 border-t border-line">{{ $suppliers->links() }}</div>
    @endif
</div>
@endsection
