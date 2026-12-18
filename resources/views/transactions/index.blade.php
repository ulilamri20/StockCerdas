@extends('layouts.app')
@section('title', 'Barang Masuk & Keluar')
@section('page_title', 'Riwayat Barang Masuk & Keluar')
@section('page_subtitle', 'Setiap transaksi otomatis memperbarui stok barang dan melatih ulang prediksi AI')

@section('content')
<section class="card overflow-hidden mb-4" data-reveal>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-px bg-line">
        <div class="stat-cell bg-gradient-to-br from-[#D1FAE5] via-[#ECFDF5] to-white px-4 sm:px-5 py-5">
            <p class="flex items-center gap-2 text-xs font-semibold text-[#065F46]"><span class="w-2 h-2 rounded-full bg-[#059669]"></span>Total Barang Masuk</p>
            <p class="font-mono text-[34px] leading-none font-semibold tracking-tight text-[#047857] mt-3 tnum">+{{ number_format($totalIn) }}<span class="font-sans text-[15px] font-semibold text-[#065F46] ml-2">unit</span></p>
            <p class="text-xs font-medium text-[#065F46]/75 mt-2">Barang masuk (restock)</p>
        </div>
        <div class="stat-cell bg-gradient-to-br from-[#FEF3C7] via-[#FFFBEB] to-white px-4 sm:px-5 py-5">
            <p class="flex items-center gap-2 text-xs font-semibold text-[#92400E]"><span class="w-2 h-2 rounded-full bg-[#D97706]"></span>Total Barang Keluar</p>
            <p class="font-mono text-[34px] leading-none font-semibold tracking-tight text-[#B45309] mt-3 tnum">−{{ number_format($totalOut) }}<span class="font-sans text-[15px] font-semibold text-[#92400E] ml-2">unit</span></p>
            <p class="text-xs font-medium text-[#92400E]/75 mt-2">Barang keluar (terjual)</p>
        </div>
        <div class="stat-cell bg-gradient-to-br from-[#E0E7FF] via-[#EEF2FF] to-white px-4 sm:px-5 py-5 min-w-0">
            <p class="flex items-center gap-2 text-xs font-semibold text-[#3730A3]"><span class="w-2 h-2 rounded-full bg-[#4F46E5]"></span>Total Omzet Penjualan</p>
            <p class="font-mono text-[24px] sm:text-[28px] leading-none font-semibold tracking-tight text-[#4338CA] mt-3 tnum">Rp {{ number_format($revenueOut, 0, ',', '.') }}</p>
            <p class="text-xs font-medium text-[#3730A3]/75 mt-2">Dari seluruh barang keluar</p>
        </div>
    </div>
</section>

<div class="card p-5 mb-5" data-reveal>
    <form method="GET" action="{{ route('transactions.index') }}" class="flex flex-wrap items-end gap-3">
        <div>
            <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-1.5">Jenis Transaksi</label>
            <select name="type" class="px-3.5 py-2 rounded-[10px] border border-line bg-white text-sm text-ink focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition">
                <option value="">Semua Jenis</option>
                <option value="in" {{ request('type') === 'in' ? 'selected' : '' }}>Barang Masuk (Restock)</option>
                <option value="out" {{ request('type') === 'out' ? 'selected' : '' }}>Barang Keluar (Penjualan)</option>
            </select>
        </div>
        <div>
            <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-1.5">Filter Produk</label>
            <select name="product_id" class="px-3.5 py-2 rounded-[10px] border border-line bg-white text-sm text-ink focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition">
                <option value="">Semua Produk</option>
                @foreach($products as $p)
                    <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-4 py-2 rounded-[10px] bg-ink hover:bg-slate-800 text-white text-sm font-semibold transition-colors duration-150">Filter</button>
        <a href="{{ route('transactions.index') }}" class="px-3.5 py-2 rounded-[10px] border border-line bg-white hover:bg-slate-50 text-ink text-sm font-semibold transition-colors duration-150">Reset</a>
        <a href="{{ route('transactions.create') }}" class="ml-auto px-3.5 py-2 rounded-[10px] bg-[#059669] hover:bg-[#047857] text-white text-sm font-semibold shadow-sm shadow-emerald-600/20 transition-colors duration-150">
            + Catat Transaksi Baru
        </a>
    </form>
</div>

<div class="card overflow-hidden" data-reveal>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[900px]">
            <thead>
                <tr class="bg-[#F8FAFC] border-b border-line text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                    <th class="py-3 px-4">Tanggal</th>
                    <th class="py-3 px-4">Jenis</th>
                    <th class="py-3 px-4">Nama Produk</th>
                    <th class="py-3 px-4 text-center">Jumlah</th>
                    <th class="py-3 px-4 text-right">Total Nilai</th>
                    <th class="py-3 px-4">Catatan &amp; Operator</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($transactions as $tx)
                    <tr class="hover:bg-slate-50/70 transition-colors duration-150">
                        <td class="py-3.5 px-4 whitespace-nowrap text-ink2 tnum">{{ $tx->transaction_date->format('d M Y') }}</td>
                        <td class="py-3.5 px-4">
                            @if($tx->type === 'in')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border bg-[#ECFDF5] text-[#059669] border-[#A7F3D0]">↓ Barang Masuk</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border bg-[#FFFBEB] text-[#D97706] border-[#FDE68A]">↑ Barang Keluar</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 font-semibold text-ink">{{ $tx->product->name ?? '—' }}</td>
                        <td class="py-3.5 px-4 text-center font-bold tnum {{ $tx->type === 'in' ? 'text-[#059669]' : 'text-[#D97706]' }}">
                            {{ $tx->type === 'in' ? '+' : '−' }}{{ $tx->quantity }} {{ $tx->product->unit ?? '' }}
                        </td>
                        <td class="py-3.5 px-4 text-right font-semibold text-ink tnum">Rp {{ number_format($tx->total_price, 0, ',', '.') }}</td>
                        <td class="py-3.5 px-4 text-xs text-ink2">
                            <p class="text-ink">{{ $tx->notes ?: '—' }}</p>
                            <span class="text-[11px]">Oleh: {{ $tx->user->name ?? 'System' }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <form method="POST" action="{{ route('transactions.destroy', $tx) }}" onsubmit="return confirm('Hapus transaksi ini? Stok barang akan dikembalikan otomatis.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold transition-colors duration-150">Batalkan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-10 text-center text-sm text-ink2">Belum ada riwayat transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(method_exists($transactions, 'links'))
        <div class="px-6 py-4 border-t border-line">{{ $transactions->links() }}</div>
    @endif
</div>
@endsection
