@extends('layouts.app')
@section('title', 'Tambah Supplier')
@section('page_title', 'Tambah Supplier Baru')

@section('content')
<div class="max-w-xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
    @if($errors->any())
        <div class="mb-4 p-3 rounded-xl bg-rose-50 text-rose-700 text-xs font-semibold">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="{{ route('suppliers.store') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nama Supplier / Distributor *</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nama Kontak (PIC) *</label>
                <input type="text" name="contact_person" value="{{ old('contact_person') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">No. Telepon / WhatsApp *</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Alamat Lengkap</label>
            <textarea name="address" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('address') }}</textarea>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-bold">Simpan</button>
            <a href="{{ route('suppliers.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm font-semibold">Batal</a>
        </div>
    </form>
</div>
@endsection
