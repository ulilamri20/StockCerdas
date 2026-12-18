@extends('layouts.guest')
@section('title', 'Login Pemilik Toko')
@section('content')
<div class="card overflow-hidden grid grid-cols-1 lg:grid-cols-12" style="border-radius: 14px;">
    <!-- Left Branding Panel -->
    <div class="lg:col-span-6 bg-gradient-to-br from-[#F7F8F6] via-[#F2F8F5] to-[#E7F5EE] border-b lg:border-b-0 lg:border-r border-line p-8 sm:p-10 flex flex-col justify-between">
        <div>
            <div class="inline-flex items-center gap-2.5 mb-8">
                <div class="w-7 h-7 rounded-md bg-ink text-white flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <div>
                    <span class="text-[17px] font-semibold tracking-tight block leading-none text-ink">StokCerdas</span>
                    <span class="text-[10px] text-[#059669] font-semibold uppercase tracking-wider">Manajemen Stok Toko</span>
                </div>
            </div>

            <h2 class="text-[22px] sm:text-[26px] font-bold tracking-tight text-ink leading-tight">
                Tahu barang apa yang perlu dibeli besok.
            </h2>
            <p class="text-ink2 text-sm mt-3 leading-relaxed">
                Dirancang untuk pemilik toko sembako, kelontong, dan UMKM agar tidak kehabisan barang laris atau kelebihan belanja stok.
            </p>

            <div class="mt-7 space-y-2.5 text-[13px] text-ink">
                <div class="flex items-center gap-2.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#059669] shrink-0"></span>
                    <span>Catat barang masuk &amp; keluar</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#D97706] shrink-0"></span>
                    <span>Peringatan otomatis saat stok menipis</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#4F46E5] shrink-0"></span>
                    <span>Daftar belanja yang disarankan</span>
                </div>
            </div>
        </div>

        <div class="mt-10 pt-5 border-t border-line text-[11px] text-ink2">
            Sistem Informasi Inventaris UMKM
        </div>
    </div>

    <!-- Right Login Form -->
    <div class="lg:col-span-6 p-8 sm:p-10 flex flex-col justify-center bg-white">
        <div class="mb-6">
            <h3 class="text-xl font-bold tracking-tight text-ink">Masuk ke Dashboard</h3>
            <p class="text-sm text-ink2 mt-1">Masukkan akun pemilik toko atau kasir Anda.</p>
        </div>

        @if(session('success'))
            <div class="mb-4 p-3 rounded-lg bg-[#ECFDF5] border border-[#A7F3D0] text-[#065F46] text-xs font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-3 rounded-lg bg-[#FEF2F2] border border-[#FECACA] text-[#991B1B] text-xs font-semibold">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any() && !session('error'))
            <div class="mb-4 p-3 rounded-lg bg-[#FEF2F2] border border-[#FECACA] text-[#991B1B] text-xs font-semibold">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-medium text-ink2 mb-1.5">Alamat Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', 'admin@stokcerdas.id') }}" required
                       class="w-full px-3.5 py-2.5 rounded-[10px] border border-line bg-white text-sm text-ink focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-400 transition">
            </div>

            <div>
                <label for="password" class="block text-xs font-medium text-ink2 mb-1.5">Kata Sandi</label>
                <div class="relative">
                    <input type="password" id="password" name="password" value="password" required
                           class="w-full pl-3.5 pr-11 py-2.5 rounded-[10px] border border-line bg-white text-sm text-ink focus:outline-none focus:ring-2 focus:ring-emerald-500/25 focus:border-emerald-400 transition">
                    <button type="button" onclick="togglePassword()"
                            title="Lihat / Sembunyikan Kata Sandi"
                            class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-ink transition focus:outline-none">
                        <svg id="eyeOpen" class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg id="eyeClosed" class="w-[18px] h-[18px] hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="inline-flex items-center gap-2 text-ink2 cursor-pointer">
                    <input type="checkbox" name="remember" checked class="rounded border-line text-emerald-600">
                    <span>Ingat sesi saya</span>
                </label>
                <button type="button" onclick="fillDemo()" class="text-[#047857] hover:underline font-semibold">
                    Isi Akun Demo
                </button>
            </div>

            <button type="submit"
                    class="w-full py-2.5 rounded-[10px] bg-[#059669] hover:bg-[#047857] text-white font-semibold text-sm">
                Masuk Sekarang →
            </button>
        </form>

        <!-- Demo Credentials Box -->
        <div class="mt-5 p-3.5 rounded-lg bg-[#F7F8F6] border border-line text-xs text-ink2">
            <p class="font-semibold text-ink mb-1">Akun Demo:</p>
            <p>Email: <code class="px-1.5 py-0.5 bg-white border border-line rounded font-mono text-ink">admin@stokcerdas.id</code></p>
            <p class="mt-1">Password: <code class="px-1.5 py-0.5 bg-white border border-line rounded font-mono text-ink">password</code></p>
        </div>

        <p class="mt-5 text-center text-xs text-ink2">
            Belum memiliki akun toko?
            <a href="{{ route('register') }}" class="text-[#047857] font-semibold hover:underline">Daftar Toko Baru</a>
        </p>
    </div>
</div>
<script>
    function fillDemo() {
        document.getElementById('email').value = 'admin@stokcerdas.id';
        document.getElementById('password').value = 'password';
    }

    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const eyeOpen = document.getElementById('eyeOpen');
        const eyeClosed = document.getElementById('eyeClosed');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeOpen.classList.add('hidden');
            eyeClosed.classList.remove('hidden');
        } else {
            passwordInput.type = 'password';
            eyeOpen.classList.remove('hidden');
            eyeClosed.classList.add('hidden');
        }
    }

    const loginForm = document.querySelector('form[action="{{ route('login.post') }}"]');
    const loginBtn = loginForm?.querySelector('button[type="submit"]');

    if (loginForm && loginBtn) {
        let isSubmitting = false;

        loginForm.addEventListener('submit', (e) => {
            if (isSubmitting) {
                e.preventDefault();
                return;
            }
            isSubmitting = true;
            loginBtn.disabled = true;
            loginBtn.classList.add('opacity-70', 'cursor-not-allowed');
            loginBtn.textContent = 'Memproses...';
        });

        window.addEventListener('pageshow', () => {
            isSubmitting = false;
            loginBtn.disabled = false;
            loginBtn.classList.remove('opacity-70', 'cursor-not-allowed');
            loginBtn.textContent = 'Masuk Sekarang →';
        });
    }
</script>
@endsection