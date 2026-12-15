@extends('layouts.app')
@section('title', 'Edit Kategori')
@section('page_title', 'Edit Kategori')

@section('content')
<div class="max-w-xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
    @if($errors->any())
        <div class="mb-4 p-3 rounded-xl bg-rose-50 text-rose-700 text-xs font-semibold">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="{{ route('categories.update', $category) }}" class="space-y-4">
        @csrf @method('PUT')
        <div>
            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nama Kategori *</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Deskripsi</label>
            <textarea name="description" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('description', $category->description) }}</textarea>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-bold">Perbarui</button>
            <a href="{{ route('categories.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm font-semibold">Batal</a>
        </div>
    </form>
</div>
@endsection
