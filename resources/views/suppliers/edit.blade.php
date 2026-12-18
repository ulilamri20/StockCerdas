@extends('layouts.app')
@section('title', 'Edit Supplier')
@section('page_title', 'Edit Data Supplier')
@section('page_subtitle', 'Perbarui kontak atau alamat distributor langganan toko')

@section('content')
<div class="max-w-xl card overflow-hidden">
    <div class="px-6 sm:px-8 py-4 border-b border-line">
        <h3 class="text-[15px] font-semibold text-ink">Informasi Supplier</h3>
    </div>
    <div class="p-6 sm:p-8">
        @if($errors->any())
            <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('suppliers.update', $supplier) }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-1.5">Nama Supplier / Distributor *</label>
                <input type="text" name="name" value="{{ old('name', $supplier->name) }}" required
                       class="w-full px-3.5 py-2.5 rounded-[10px] border border-line bg-white text-sm text-ink focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-1.5">Nama Kontak (PIC) *</label>
                    <input type="text" name="contact_person" value="{{ old('contact_person', $supplier->contact_person) }}" required
                           class="w-full px-3.5 py-2.5 rounded-[10px] border border-line bg-white text-sm text-ink focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-1.5">No. Telepon / WhatsApp *</label>
                    <input type="text" name="phone" value="{{ old('phone', $supplier->phone) }}" required
                           class="w-full px-3.5 py-2.5 rounded-[10px] border border-line bg-white text-sm text-ink focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition">
                </div>
            </div>
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-ink2 mb-1.5">Alamat Lengkap</label>
                <textarea name="address" rows="3"
                          class="w-full px-3.5 py-2.5 rounded-[10px] border border-line bg-white text-sm text-ink focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition">{{ old('address', $supplier->address) }}</textarea>
            </div>
            <div class="flex gap-2.5 pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-[10px] bg-[#059669] hover:bg-[#047857] text-white text-sm font-semibold shadow-sm shadow-emerald-600/20 transition-colors duration-150">Perbarui</button>
                <a href="{{ route('suppliers.index') }}" class="px-5 py-2.5 rounded-[10px] border border-line bg-white hover:bg-slate-50 text-ink text-sm font-semibold transition-colors duration-150">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
