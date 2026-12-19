@extends('layouts.app')

@section('title', 'Login Portal — Velour Coffee')

@section('content')
<div class="min-h-screen flex flex-col md:flex-row bg-[#1B0F0A]">
    {{-- Left Brand Showcase --}}
    <div class="hidden md:flex md:w-1/2 relative overflow-hidden items-end p-8 lg:p-12 bg-[#261710]">
        <img src="{{ asset('images/hero-barista.jpg') }}" alt="Velour Coffee Barista"
             class="absolute inset-0 w-full h-full object-cover opacity-55">
        <div class="absolute inset-0 bg-gradient-to-t from-[#1B0F0A] via-[#1B0F0A]/50 to-transparent"></div>

        <div class="relative z-10 max-w-lg text-[#F7F1E8]">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-full bg-[#C48B52]/20 border border-[#C48B52]/50 flex items-center justify-center text-[#E6C594]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 1v3M10 1v3M14 1v3"/>
                    </svg>
                </div>
                <span class="font-serif tracking-[0.2em] text-sm uppercase text-[#E6C594]">Velour Coffee</span>
            </div>
            <h1 class="font-serif text-4xl xl:text-5xl font-semibold leading-tight mb-4">
                Crafting Warmth &amp; <span class="italic text-[#C48B52]">Premium Flavor</span> in Every Cup.
            </h1>
            <p class="text-[#EFE5D8]/80 text-sm leading-relaxed">
                Portal terpadu untuk manajemen operasional, pengelolaan menu, pemantauan pesanan online, serta sistem kasir (POS) Velour Coffee.
            </p>
        </div>
    </div>

    {{-- Right Login Form --}}
    <div class="flex-1 flex items-center justify-center p-6 sm:p-10 bg-[#F7F1E8]">
        <div class="w-full max-w-md">
            <div class="mb-8 flex items-center justify-between">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-medium text-[#4F3326] hover:text-[#C48B52] transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Kembali ke Beranda
                </a>
                <span class="font-serif font-semibold text-lg tracking-wider text-[#261710]">VELOUR COFFEE</span>
            </div>

            <div class="bg-white rounded-3xl shadow-xl shadow-[#261710]/5 border border-[#E2D3BF]/70 p-8">
                <div class="mb-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#C48B52] mb-1">Staff Portal</p>
                    <h2 class="font-serif text-3xl font-bold text-[#261710]">Masuk ke Sistem</h2>
                    <p class="text-sm text-[#4F3326]/75 mt-1">Pilih peran Anda (Admin atau Kasir) untuk melanjutkan.</p>
                </div>

                {{-- Role Switcher Tabs --}}
                <div class="grid grid-cols-2 gap-2 p-1.5 bg-[#F7F1E8] rounded-2xl mb-6 border border-[#E2D3BF]/60">
                    <button type="button" onclick="selectPortal('admin')" id="tab-admin"
                            class="py-2.5 px-4 rounded-xl text-sm font-semibold transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        Login Admin
                    </button>
                    <button type="button" onclick="selectPortal('kasir')" id="tab-kasir"
                            class="py-2.5 px-4 rounded-xl text-sm font-semibold transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                        Login Kasir
                    </button>
                </div>

                @if ($errors->any())
                    <div class="mb-5 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="portal" id="portal-input" value="{{ old('portal', $portal) }}">

                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-[#4F3326] mb-1.5">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                               placeholder="nama@velourcoffee.my.id"
                               class="w-full rounded-xl border border-[#E2D3BF] bg-[#FCFAF7] px-4 py-3 text-sm text-[#261710] focus:border-[#C48B52] focus:outline-none focus:ring-2 focus:ring-[#C48B52]/20">
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-[#4F3326] mb-1.5">Password</label>
                        <input type="password" id="password" name="password" required
                               placeholder="••••••••"
                               class="w-full rounded-xl border border-[#E2D3BF] bg-[#FCFAF7] px-4 py-3 text-sm text-[#261710] focus:border-[#C48B52] focus:outline-none focus:ring-2 focus:ring-[#C48B52]/20">
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <label class="inline-flex items-center gap-2 text-[#4F3326] cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-[#E2D3BF] text-[#C48B52] focus:ring-[#C48B52]">
                            <span>Ingat saya</span>
                        </label>
                    </div>

                    <button type="submit"
                            class="w-full rounded-xl bg-[#261710] hover:bg-[#382319] text-[#F7F1E8] font-semibold py-3.5 text-sm transition shadow-lg shadow-[#261710]/15 cursor-pointer">
                        Masuk Sekarang
                    </button>
                </form>

                {{-- Quick Demo Credentials --}}
                <div class="mt-6 pt-5 border-t border-[#E2D3BF]/70">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-[#4F3326]/70 mb-2.5">Akun Demo (Klik untuk isi otomatis)</p>
                    <div class="grid grid-cols-2 gap-2.5">
                        <button type="button" onclick="fillDemo('admin')"
                                class="text-left p-2.5 rounded-xl border border-[#E2D3BF] bg-[#FCFAF7] hover:border-[#C48B52] transition cursor-pointer">
                            <div class="text-xs font-bold text-[#261710]">Admin</div>
                            <div class="text-[11px] text-[#4F3326]/75 truncate">admin@velourcoffee.my.id</div>
                        </button>
                        <button type="button" onclick="fillDemo('kasir')"
                                class="text-left p-2.5 rounded-xl border border-[#E2D3BF] bg-[#FCFAF7] hover:border-[#C48B52] transition cursor-pointer">
                            <div class="text-xs font-bold text-[#261710]">Kasir (POS)</div>
                            <div class="text-[11px] text-[#4F3326]/75 truncate">kasir@velourcoffee.my.id</div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function selectPortal(role) {
        document.getElementById('portal-input').value = role;
        const tabAdmin = document.getElementById('tab-admin');
        const tabKasir = document.getElementById('tab-kasir');

        if (role === 'admin') {
            tabAdmin.className = 'py-2.5 px-4 rounded-xl text-sm font-semibold transition flex items-center justify-center gap-2 bg-[#261710] text-[#F7F1E8] shadow-sm cursor-pointer';
            tabKasir.className = 'py-2.5 px-4 rounded-xl text-sm font-semibold transition flex items-center justify-center gap-2 text-[#4F3326] hover:text-[#261710] cursor-pointer';
        } else {
            tabKasir.className = 'py-2.5 px-4 rounded-xl text-sm font-semibold transition flex items-center justify-center gap-2 bg-[#C48B52] text-white shadow-sm cursor-pointer';
            tabAdmin.className = 'py-2.5 px-4 rounded-xl text-sm font-semibold transition flex items-center justify-center gap-2 text-[#4F3326] hover:text-[#261710] cursor-pointer';
        }
    }

    function fillDemo(role) {
        selectPortal(role);
        document.getElementById('email').value = role === 'admin'
            ? 'admin@velourcoffee.my.id'
            : 'kasir@velourcoffee.my.id';
        document.getElementById('password').value = 'password';
    }

    selectPortal(@json(old('portal', $portal)));
</script>
@endpush
