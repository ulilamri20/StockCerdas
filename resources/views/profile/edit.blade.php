@extends('layouts.app')
@section('title', 'Profil & Pengaturan Toko')
@section('page_title', 'Profil & Pengaturan Toko')
@section('page_subtitle', 'Kelola identitas pemilik, nama toko, dan keamanan kata sandi akun')

@section('content')
@php
    $initials = collect(explode(' ', trim($user->name)))
        ->filter()
        ->take(2)
        ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
        ->implode('');
@endphp

<div class="space-y-5">
    <!-- Ringkasan Profil & Toko -->
    <div class="card p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
        <div class="flex items-center gap-4 min-w-0">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-200 text-[#059669] font-bold text-lg flex items-center justify-center shrink-0">
                {{ $initials ?: 'SC' }}
            </div>
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-base font-semibold text-ink truncate">{{ $user->name }}</h2>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold uppercase tracking-wide bg-emerald-50 text-emerald-700 border border-emerald-200">
                        {{ $user->role ?? 'owner' }}
                    </span>
                    @if($isDemoAccount)
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-[#FFFBEB] text-[#92400E] border border-[#FDE68A]">
                            Akun Demo
                        </span>
                    @endif
                </div>
                <p class="text-xs text-ink2 mt-1 truncate">{{ $user->store_name }} · {{ $user->email }}</p>
                <p class="text-[11px] text-slate-400 mt-0.5">
                    Bergabung sejak {{ $user->created_at?->translatedFormat('d F Y') ?? '-' }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3 sm:min-w-[250px] shrink-0">
            <div class="rounded-xl border border-line bg-[#F7F8F6] px-4 py-3">
                <p class="text-[11px] font-medium text-ink2">Total Produk</p>
                <p class="text-xl font-bold text-[#059669] tnum mt-0.5">{{ number_format($totalProducts) }}</p>
            </div>
            <div class="rounded-xl border border-line bg-[#F7F8F6] px-4 py-3">
                <p class="text-[11px] font-medium text-ink2">Total Transaksi</p>
                <p class="text-xl font-bold text-[#4338CA] tnum mt-0.5">{{ number_format($totalTransactions) }}</p>
            </div>
        </div>
    </div>

    @if($isDemoAccount)
        <div class="rounded-xl border border-[#FDE68A] bg-[#FFFBEB] px-4 py-3 text-xs text-[#92400E]">
            Anda sedang membuka akun demo publik (<code class="font-mono font-semibold text-[#B45309]">admin@stokcerdas.id</code>). Perubahan email dan kata sandi dikunci agar akses demo tetap aktif; daftar akun baru untuk menguji perubahan keamanan secara penuh.
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <!-- Card 1: Edit Nama, Nama Toko, dan Email -->
        <div class="card p-5 sm:p-6">
            <div class="mb-5">
                <h3 class="text-sm font-semibold text-ink">Informasi Akun &amp; Toko</h3>
                <p class="text-xs text-ink2 mt-1">Perbarui nama pemilik, nama toko di sidebar, dan alamat email login.</p>
            </div>

            @if(session('success_profile'))
                <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-xs font-semibold text-emerald-800">
                    {{ session('success_profile') }}
                </div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-xs font-medium text-slate-600 mb-1.5">Nama Lengkap Pemilik</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full px-3.5 py-2.5 rounded-lg bg-[#F7F8F6] border border-line text-sm text-ink placeholder:text-slate-400 focus:border-[#059669] focus:ring-2 focus:ring-[#059669]/20 outline-none">
                    @error('name')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="store_name" class="block text-xs font-medium text-slate-600 mb-1.5">Nama Toko</label>
                    <input type="text" id="store_name" name="store_name" value="{{ old('store_name', $user->store_name) }}" maxlength="150" required
                           class="w-full px-3.5 py-2.5 rounded-lg bg-[#F7F8F6] border border-line text-sm text-ink placeholder:text-slate-400 focus:border-[#059669] focus:ring-2 focus:ring-[#059669]/20 outline-none">
                    @error('store_name')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-medium text-slate-600 mb-1.5">Alamat Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                           @if($isDemoAccount) readonly @endif
                           class="w-full px-3.5 py-2.5 rounded-lg bg-[#F7F8F6] border border-line text-sm text-ink placeholder:text-slate-400 focus:border-[#059669] focus:ring-2 focus:ring-[#059669]/20 outline-none @if($isDemoAccount) opacity-60 cursor-not-allowed @endif">
                    @error('email')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-1">
                    <button type="submit"
                            class="w-full sm:w-auto px-4 py-2 rounded-lg bg-[#059669] hover:bg-[#047857] text-white text-xs font-semibold transition-colors duration-150">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <!-- Card 2: Ganti Kata Sandi -->
        <div class="card p-5 sm:p-6">
            <div class="mb-5">
                <h3 class="text-sm font-semibold text-ink">Ubah Kata Sandi</h3>
                <p class="text-xs text-ink2 mt-1">Gunakan minimal 8 karakter yang berbeda dari kata sandi sebelumnya.</p>
            </div>

            @if(session('success_password'))
                <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-xs font-semibold text-emerald-800">
                    {{ session('success_password') }}
                </div>
            @endif

            <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-xs font-medium text-slate-600 mb-1.5">Kata Sandi Saat Ini</label>
                    <div class="relative">
                        <input type="password" id="current_password" name="current_password" required autocomplete="current-password"
                               @if($isDemoAccount) disabled @endif
                               placeholder="Masukkan kata sandi lama"
                               class="w-full pl-3.5 pr-10 py-2.5 rounded-lg bg-[#F7F8F6] border border-line text-sm text-ink placeholder:text-slate-400 focus:border-[#059669] focus:ring-2 focus:ring-[#059669]/20 outline-none disabled:opacity-60 disabled:cursor-not-allowed">
                        <button type="button" onclick="toggleProfilePassword('current_password', 'eye-open-cur', 'eye-closed-cur')"
                                @if($isDemoAccount) disabled @endif
                                aria-label="Lihat atau sembunyikan kata sandi saat ini"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-[#059669] disabled:opacity-40">
                            <svg id="eye-open-cur" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg id="eye-closed-cur" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                    @error('current_password')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="new_password" class="block text-xs font-medium text-slate-600 mb-1.5">Kata Sandi Baru</label>
                    <div class="relative">
                        <input type="password" id="new_password" name="password" required autocomplete="new-password"
                               @if($isDemoAccount) disabled @endif
                               placeholder="Minimal 8 karakter"
                               class="w-full pl-3.5 pr-10 py-2.5 rounded-lg bg-[#F7F8F6] border border-line text-sm text-ink placeholder:text-slate-400 focus:border-[#059669] focus:ring-2 focus:ring-[#059669]/20 outline-none disabled:opacity-60 disabled:cursor-not-allowed">
                        <button type="button" onclick="toggleProfilePassword('new_password', 'eye-open-new', 'eye-closed-new')"
                                @if($isDemoAccount) disabled @endif
                                aria-label="Lihat atau sembunyikan kata sandi baru"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-[#059669] disabled:opacity-40">
                            <svg id="eye-open-new" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg id="eye-closed-new" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-medium text-slate-600 mb-1.5">Konfirmasi Kata Sandi Baru</label>
                    <div class="relative">
                        <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password"
                               @if($isDemoAccount) disabled @endif
                               placeholder="Ulangi kata sandi baru"
                               class="w-full pl-3.5 pr-10 py-2.5 rounded-lg bg-[#F7F8F6] border border-line text-sm text-ink placeholder:text-slate-400 focus:border-[#059669] focus:ring-2 focus:ring-[#059669]/20 outline-none disabled:opacity-60 disabled:cursor-not-allowed">
                        <button type="button" onclick="toggleProfilePassword('password_confirmation', 'eye-open-conf', 'eye-closed-conf')"
                                @if($isDemoAccount) disabled @endif
                                aria-label="Lihat atau sembunyikan konfirmasi kata sandi"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-[#059669] disabled:opacity-40">
                            <svg id="eye-open-conf" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg id="eye-closed-conf" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="pt-1">
                    <button type="submit"
                            @if($isDemoAccount) disabled @endif
                            class="w-full sm:w-auto px-4 py-2 rounded-lg bg-white border border-line hover:bg-slate-50 text-ink text-xs font-semibold transition-colors duration-150 disabled:opacity-50 disabled:cursor-not-allowed">
                        Perbarui Kata Sandi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleProfilePassword(inputId, openId, closedId) {
        const input = document.getElementById(inputId);
        const eyeOpen = document.getElementById(openId);
        const eyeClosed = document.getElementById(closedId);

        if (!input || input.disabled) return;

        if (input.type === 'password') {
            input.type = 'text';
            eyeOpen.classList.add('hidden');
            eyeClosed.classList.remove('hidden');
        } else {
            input.type = 'password';
            eyeOpen.classList.remove('hidden');
            eyeClosed.classList.add('hidden');
        }
    }
</script>
@endsection