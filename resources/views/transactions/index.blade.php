@extends('layouts.app')
@section('title', 'Barang Masuk & Keluar')
@section('page_title', 'Riwayat Barang Masuk & Keluar')
@section('page_subtitle', 'Setiap transaksi otomatis memperbarui stok barang dan melatih ulang prediksi AI')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
        <span class="text-xs font-bold uppercase text-slate-400">Total Barang Masuk</span>
        <p class="text-2xl font-extrabold text-emerald-600 mt-1">+{{ number_format($totalIn) }} <span class="text-xs font-semibold text-slate-400">Unit</span></p>
    </div>
    <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
        <span class="text-xs font-bold uppercase text-slate-400">Total Barang Keluar (Terjual)</span>
        <p class="text-2xl font-extrabold text-amber-600 mt-1">-{{ number_format($totalOut) }} <span class="text-xs font-semibold text-slate-400">Unit</span></p>
    </div>
    <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
        <span class="text-xs font-bold uppercase text-slate-400">Total Omzet Penjualan</span>
        <p class="text-2xl font-extrabold text-indigo-600 mt-1">Rp {{ number_format($revenueOut, 0, ',', '.') }}</p>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 mb-6">
    <form method="GET" action="{{ route('transactions.index') }}" class="flex flex-wrap items-end gap-3">
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Jenis Transaksi</label>
            <select name="type" class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                <option value="">Semua Jenis</option>
                <option value="in" {{ request('type') === 'in' ? 'selected' : '' }}>Barang Masuk (Restock)</option>
                <option value="out" {{ request('type') === 'out' ? 'selected' : '' }}>Barang Keluar (Penjualan)</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Filter Produk</label>
            <select name="product_id" class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                <option value="">Semua Produk</option>
                @foreach($products as $p)
                    <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-sm font-bold">Filter</button>
        <a href="{{ route('transactions.index') }}" class="px-3.5 py-2 rounded-xl border border-slate-300 text-slate-600 text-sm font-semibold">Reset</a>
        <a href="{{ route('transactions.create') }}" class="ml-auto px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold shadow-sm">
            + Catat Transaksi Baru
        </a>
    </form>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                    <th class="py-3.5 px-4">Tanggal</th>
                    <th class="py-3.5 px-4">Jenis</th>
                    <th class="py-3.5 px-4">Nama Produk</th>
                    <th class="py-3.5 px-4 text-center">Jumlah</th>
                    <th class="py-3.5 px-4 text-right">Total Nilai</th>
                    <th class="py-3.5 px-4">Catatan & Operator</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($transactions as $tx)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3.5 px-4 whitespace-nowrap font-medium text-slate-700">{{ $tx->transaction_date->format('d M Y') }}</td>
                        <td class="py-3.5 px-4">
                            @if($tx->type === 'in')
                                <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-extrabold">↓ Barang Masuk</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-extrabold">↑ Barang Keluar</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 font-bold text-slate-900">{{ $tx->product->name ?? '-' }}</td>
                        <td class="py-3.5 px-4 text-center font-extrabold {{ $tx->type === 'in' ? 'text-emerald-600' : 'text-amber-700' }}">
                            {{ $tx->type === 'in' ? '+' : '-' }}{{ $tx->quantity }} {{ $tx->product->unit ?? '' }}
                        </td>
                        <td class="py-3.5 px-4 text-right font-semibold">Rp {{ number_format($tx->total_price, 0, ',', '.') }}</td>
                        <td class="py-3.5 px-4 text-xs text-slate-500">
                            <p>{{ $tx->notes ?: '-' }}</p>
                            <span class="text-[11px] text-slate-400">Oleh: {{ $tx->user->name ?? 'System' }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <form method="POST" action="{{ route('transactions.destroy', $tx) }}" onsubmit="return confirm('Hapus transaksi ini? Stok barang akan dikembalikan otomatis.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold">Batalkan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-8 text-center text-slate-500">Belum ada riwayat transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-slate-100">{{ $transactions->links() }}</div>
</div>
@endsection
