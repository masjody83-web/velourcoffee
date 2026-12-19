<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel — Velour Coffee')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F7F1E8] text-[#261710] font-sans antialiased">
<div class="min-h-screen flex relative">
    {{-- Mobile Backdrop --}}
    <div id="admin-backdrop" onclick="toggleAdminSidebar()" class="hidden fixed inset-0 z-30 bg-black/50 md:hidden"></div>

    {{-- Sidebar (Desktop & iPad fixed, Mobile drawer) --}}
    <aside id="admin-sidebar" class="fixed md:static inset-y-0 left-0 z-40 w-64 bg-[#261710] text-[#EFE5D8] flex flex-col shrink-0 -translate-x-full md:translate-x-0 transition-transform duration-200">
        <div class="h-20 px-6 flex items-center gap-3 border-b border-white/10">
            <div class="w-9 h-9 rounded-full bg-[#C48B52]/20 border border-[#C48B52]/60 flex items-center justify-center text-[#E6C594]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z"/>
                </svg>
            </div>
            <div>
                <div class="font-serif font-bold tracking-wider text-sm text-[#F7F1E8]">VELOUR</div>
                <div class="text-[10px] tracking-[0.2em] uppercase text-[#C48B52]">Admin Panel</div>
            </div>
        </div>

        <nav class="flex-1 p-4 space-y-1.5 text-sm">
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#C48B52] text-white font-semibold' : 'text-[#EFE5D8]/80 hover:bg-white/10' }}">
                Dashboard
            </a>
            <a href="{{ route('admin.menus') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('admin.menus*') ? 'bg-[#C48B52] text-white font-semibold' : 'text-[#EFE5D8]/80 hover:bg-white/10' }}">
                Kelola Menu
            </a>
            <a href="{{ route('admin.orders') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('admin.orders*') ? 'bg-[#C48B52] text-white font-semibold' : 'text-[#EFE5D8]/80 hover:bg-white/10' }}">
                Pesanan &amp; Transaksi
            </a>
            <a href="{{ route('admin.feedbacks') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('admin.feedbacks*') ? 'bg-[#C48B52] text-white font-semibold' : 'text-[#EFE5D8]/80 hover:bg-white/10' }}">
                Kritik &amp; Saran
            </a>
            <a href="{{ route('admin.users') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('admin.users*') ? 'bg-[#C48B52] text-white font-semibold' : 'text-[#EFE5D8]/80 hover:bg-white/10' }}">
                Akun Staf
            </a>

            <div class="pt-4 mt-4 border-t border-white/10 space-y-1.5">
                <a href="{{ route('kasir.pos') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-[#E6C594] hover:bg-white/10 transition">
                    Buka Kasir (POS)
                </a>
                <a href="{{ route('home') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-[#EFE5D8]/70 hover:bg-white/10 transition">
                    Lihat Website
                </a>
            </div>
        </nav>

        <div class="p-4 border-t border-white/10">
            <div class="text-xs text-[#E6C594] font-semibold mb-0.5">{{ auth()->user()->name }}</div>
            <div class="text-[11px] text-[#EFE5D8]/60 mb-3">{{ auth()->user()->email }}</div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full py-2 rounded-xl bg-white/10 hover:bg-red-500/80 text-xs font-semibold transition cursor-pointer">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
    <main class="flex-1 min-w-0">
        <header class="h-16 md:h-20 bg-white border-b border-[#E2D3BF]/70 px-4 sm:px-6 md:px-8 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <button type="button" onclick="toggleAdminSidebar()" class="md:hidden p-2 rounded-lg text-[#261710] hover:bg-[#F7F1E8] cursor-pointer" aria-label="Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h1 class="font-serif text-lg sm:text-xl md:text-2xl font-bold text-[#261710] truncate">@yield('heading', 'Dashboard')</h1>
            </div>
            <span class="hidden sm:inline text-xs font-medium text-[#4F3326]/75">{{ now()->translatedFormat('l, d F Y') }}</span>
        </header>

        <div class="p-4 sm:p-6 md:p-8">
            @if (session('success'))
                <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-6 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>
@stack('scripts')
<script>
    function toggleAdminSidebar() {
        document.getElementById('admin-sidebar').classList.toggle('-translate-x-full');
        document.getElementById('admin-backdrop').classList.toggle('hidden');
    }
</script>
</body>
</html>
