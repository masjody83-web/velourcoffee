@extends('layouts.app')

@section('title', 'Velour Coffee — Nikmati Kopi Terbaik Setiap Hari')

@section('content')
{{-- Navbar --}}
<header class="sticky top-0 z-40 bg-[#261710]/95 backdrop-blur-md border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
        {{-- Logo --}}
        <a href="#home" class="flex items-center gap-3 group shrink-0">
            <div class="w-10 h-10 rounded-full border border-[#C48B52]/60 bg-[#382319] flex items-center justify-center text-[#E6C594] group-hover:bg-[#C48B52] group-hover:text-white transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 1v3M10 1v3M14 1v3"/>
                </svg>
            </div>
            <div class="leading-tight">
                <span class="block font-serif text-base tracking-[0.18em] font-semibold text-[#F7F1E8]">VELOUR</span>
                <span class="block text-[10px] tracking-[0.28em] text-[#E6C594] uppercase">Coffee</span>
            </div>
        </a>

        {{-- Navigation Links (Visible on iPad & Desktop: md+) --}}
        <nav class="hidden md:flex items-center gap-4 lg:gap-7 text-xs lg:text-sm font-medium text-[#EFE5D8]/85">
            <a href="#home" class="text-[#C48B52] hover:text-[#E6C594] transition whitespace-nowrap">Home</a>
            <a href="#about" class="hover:text-[#E6C594] transition whitespace-nowrap">About Us</a>
            <a href="#menu" class="hover:text-[#E6C594] transition whitespace-nowrap">Menu</a>
            <a href="#gallery" class="hover:text-[#E6C594] transition whitespace-nowrap">Gallery</a>
            <a href="#testimonials" class="hover:text-[#E6C594] transition whitespace-nowrap">Testimonials</a>
            <a href="#kritik-saran" class="hover:text-[#E6C594] transition whitespace-nowrap">Kritik &amp; Saran</a>
            <a href="#contact" class="hover:text-[#E6C594] transition whitespace-nowrap">Contact</a>
        </nav>

        {{-- Right Actions --}}
        <div class="flex items-center gap-2 sm:gap-3">
            {{-- Cart Button --}}
            <button type="button" onclick="openCartModal()" class="relative p-2 sm:p-2.5 rounded-full text-[#EFE5D8] hover:bg-white/10 transition cursor-pointer" title="Keranjang Pesanan">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                <span id="cart-badge" class="hidden absolute -top-0.5 -right-0.5 w-5 h-5 rounded-full bg-[#C48B52] text-white text-[11px] font-bold flex items-center justify-center">0</span>
            </button>

            {{-- Staff Login Links --}}
            @auth
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('kasir.pos') }}"
                   class="hidden md:inline-flex items-center gap-1.5 px-3 py-2 rounded-full border border-[#E6C594]/35 text-xs font-semibold text-[#E6C594] hover:bg-white/10 transition whitespace-nowrap">
                    {{ auth()->user()->isAdmin() ? 'Dashboard Admin' : 'Kasir POS' }}
                </a>
            @else
                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('login', ['portal' => 'admin']) }}"
                       class="px-2.5 py-1.5 rounded-full text-xs font-medium text-[#EFE5D8]/80 hover:text-[#E6C594] transition">
                        Admin
                    </a>
                    <span class="text-white/20">|</span>
                    <a href="{{ route('login', ['portal' => 'kasir']) }}"
                       class="px-2.5 py-1.5 rounded-full text-xs font-medium text-[#EFE5D8]/80 hover:text-[#E6C594] transition">
                        Kasir
                    </a>
                </div>
            @endauth

            <button type="button" onclick="openCartModal()"
                    class="px-3.5 sm:px-5 py-2 sm:py-2.5 rounded-full bg-[#C48B52] hover:bg-[#AD753D] text-white text-xs sm:text-sm font-semibold transition shadow-lg shadow-black/20 cursor-pointer whitespace-nowrap">
                Pesan Online
            </button>

            {{-- Mobile Hamburger (< md) --}}
            <button type="button" onclick="toggleMobileMenu()" class="md:hidden p-2 rounded-lg text-[#EFE5D8] hover:bg-white/10 cursor-pointer" aria-label="Menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Dropdown Menu --}}
    <div id="mobile-menu" class="hidden md:hidden bg-[#1B0F0A] border-t border-white/10 px-4 py-4 space-y-2 text-sm text-[#EFE5D8]">
        <a href="#home" onclick="toggleMobileMenu()" class="block py-2 text-[#C48B52] font-medium">Home</a>
        <a href="#about" onclick="toggleMobileMenu()" class="block py-2 hover:text-[#E6C594]">About Us</a>
        <a href="#menu" onclick="toggleMobileMenu()" class="block py-2 hover:text-[#E6C594]">Menu</a>
        <a href="#gallery" onclick="toggleMobileMenu()" class="block py-2 hover:text-[#E6C594]">Gallery</a>
        <a href="#testimonials" onclick="toggleMobileMenu()" class="block py-2 hover:text-[#E6C594]">Testimonials</a>
        <a href="#kritik-saran" onclick="toggleMobileMenu()" class="block py-2 hover:text-[#E6C594]">Kritik &amp; Saran</a>
        <a href="#contact" onclick="toggleMobileMenu()" class="block py-2 hover:text-[#E6C594]">Contact</a>
        <div class="pt-3 mt-2 border-t border-white/10 flex items-center gap-3">
            @auth
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('kasir.pos') }}"
                   class="px-4 py-2 rounded-full bg-[#C48B52] text-white text-xs font-semibold">
                    {{ auth()->user()->isAdmin() ? 'Dashboard Admin' : 'Kasir POS' }}
                </a>
            @else
                <a href="{{ route('login', ['portal' => 'admin']) }}" class="px-4 py-2 rounded-full border border-white/20 text-xs font-semibold">Login Admin</a>
                <a href="{{ route('login', ['portal' => 'kasir']) }}" class="px-4 py-2 rounded-full border border-[#C48B52] text-[#E6C594] text-xs font-semibold">Login Kasir</a>
            @endauth
        </div>
    </div>
</header>

{{-- Hero Section --}}
<section id="home" class="relative bg-[#261710] text-[#F7F1E8] overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-12 items-center min-h-[500px] md:min-h-[560px] lg:min-h-[620px]">
            {{-- Left Copy --}}
            <div class="md:col-span-6 py-12 sm:py-16 lg:py-24 relative z-10">
                <h1 class="font-serif text-3xl sm:text-4xl md:text-[42px] lg:text-[56px] font-bold leading-[1.12] tracking-tight mb-4 sm:mb-5">
                    Nikmati Kopi<br>
                    Terbaik <span class="italic font-medium text-[#C48B52]">Setiap Hari</span>
                </h1>
                <p class="text-sm sm:text-base lg:text-lg font-medium text-[#E6C594] mb-3">
                    Velour Coffee — Crafting Warmth and Premium Flavor in Every Cup
                </p>
                <p class="text-xs sm:text-sm lg:text-base text-[#EFE5D8]/80 max-w-lg leading-relaxed mb-7 sm:mb-8">
                    Kopi premium dengan biji pilihan Nusantara dan suasana hangat yang membuat setiap momen lebih istimewa.
                </p>

                <div class="flex flex-wrap items-center gap-3 sm:gap-4 mb-8 sm:mb-10">
                    <a href="#menu"
                       class="px-6 sm:px-7 py-3 sm:py-3.5 rounded-full bg-[#C48B52] hover:bg-[#AD753D] text-white text-xs sm:text-sm font-semibold transition shadow-lg shadow-black/25">
                        Lihat Menu
                    </a>
                    <a href="#kritik-saran"
                       class="px-6 sm:px-7 py-3 sm:py-3.5 rounded-full border border-[#C48B52]/70 hover:bg-[#C48B52]/15 text-[#E6C594] text-xs sm:text-sm font-semibold transition">
                        Beri Masukan
                    </a>
                </div>

                {{-- Feature Badges --}}
                <div class="flex flex-wrap items-center gap-4 sm:gap-6 text-xs sm:text-sm text-[#EFE5D8]/85 pt-3 border-t border-white/10">
                    <span class="inline-flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-[#C48B52]"></span>
                        100% Arabica
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-[#E6C594]"></span>
                        Freshly Roasted
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-[#8CB369]"></span>
                        Single Origin
                    </span>
                </div>
            </div>

            {{-- Right Barista Image --}}
            <div class="md:col-span-6 relative h-72 sm:h-80 md:h-[560px] lg:h-[620px] -mx-4 sm:-mx-6 md:mx-0">
                <img src="{{ asset('images/hero-barista.jpg') }}" alt="Barista menuangkan latte art di Velour Coffee"
                     class="w-full h-full object-cover object-center">
                <div class="hidden md:block absolute inset-y-0 left-0 w-32 lg:w-40 bg-gradient-to-r from-[#261710] to-transparent"></div>
                <div class="md:hidden absolute inset-0 bg-gradient-to-t from-[#261710] via-transparent to-[#261710]/60"></div>
            </div>
        </div>
    </div>
</section>

{{-- About Us Section --}}
<section id="about" class="py-16 md:py-24 bg-[#F7F1E8]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-12 gap-10 lg:gap-16 items-center">
            {{-- Text --}}
            <div class="md:col-span-6">
                <p class="text-xs font-bold uppercase tracking-[0.22em] text-[#C48B52] mb-2">About Us</p>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#261710] leading-tight mb-6 sm:mb-8">
                    Tentang Kami —<br>Cerita Kami &amp; Visi
                </h2>

                <div class="space-y-5 sm:space-y-6">
                    <div>
                        <h3 class="font-serif text-lg sm:text-xl font-semibold text-[#261710] mb-2">Cerita Kami</h3>
                        <p class="text-sm sm:text-base text-[#4F3326]/85 leading-relaxed">
                            Velour Coffee berdiri dari kecintaan terhadap kopi berkualitas tinggi dan pengalaman ngopi yang berkesan. Setiap cangkir kami seduh dengan biji pilihan dari petani Nusantara untuk menghadirkan kehangatan di setiap tegukan.
                        </p>
                    </div>
                    <div>
                        <h3 class="font-serif text-lg sm:text-xl font-semibold text-[#261710] mb-2">Visi</h3>
                        <p class="text-sm sm:text-base text-[#4F3326]/85 leading-relaxed">
                            Menjadi coffee shop premium pilihan utama pecinta kopi, dengan menghadirkan ruang yang nyaman untuk bekerja, berbincang, dan menikmati cita rasa autentik.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Tilted Photo Cards --}}
            <div class="md:col-span-6 relative flex items-center justify-center py-6">
                <div class="relative w-full max-w-sm lg:max-w-md h-72 sm:h-80 lg:h-96">
                    <div class="absolute inset-4 rounded-3xl bg-[#EFE5D8] -rotate-3"></div>
                    <div class="absolute left-2 top-4 sm:top-6 w-44 sm:w-52 lg:w-64 h-52 sm:h-60 lg:h-72 rounded-2xl overflow-hidden bg-white p-2 shadow-xl -rotate-6 z-10">
                        <img src="{{ asset('images/about-pourover.jpg') }}" alt="Manual Brew V60" class="w-full h-full object-cover rounded-xl">
                    </div>
                    <div class="absolute right-2 bottom-2 w-44 sm:w-52 lg:w-64 h-52 sm:h-60 lg:h-72 rounded-2xl overflow-hidden bg-white p-2 shadow-xl rotate-3 z-20">
                        <img src="{{ asset('images/about-interior.jpg') }}" alt="Interior Velour Coffee" class="w-full h-full object-cover rounded-xl">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Menu Favorit Kami Section --}}
<section id="menu" class="py-16 md:py-24 bg-[#FCFAF7] border-y border-[#E2D3BF]/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-10">
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-[#C48B52] mb-2">Menu Kami</p>
            <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#261710]">Menu Favorit Kami</h2>
        </div>

        {{-- Category Filter Pills --}}
        <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-2.5 mb-10 sm:mb-12" id="menu-filters">
            <button type="button" data-category="all"
                    class="filter-pill px-4 sm:px-5 py-2 rounded-full text-xs sm:text-sm font-semibold transition bg-[#261710] text-[#F7F1E8] cursor-pointer">
                All
            </button>
            @foreach ($categories as $category)
                <button type="button" data-category="{{ $category->slug }}"
                        class="filter-pill px-4 sm:px-5 py-2 rounded-full text-xs sm:text-sm font-semibold transition bg-white border border-[#E2D3BF] text-[#4F3326] hover:border-[#C48B52] cursor-pointer">
                    {{ $category->name }}
                </button>
            @endforeach
        </div>

        {{-- Menu Grid (2 cols on mobile, 4 cols on iPad & Desktop) --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6" id="menu-grid">
            @foreach ($menus as $menu)
                <div class="menu-card group bg-white rounded-2xl border border-[#E2D3BF]/70 p-4 shadow-sm hover:shadow-xl hover:shadow-[#261710]/5 transition flex flex-col"
                     data-category="{{ $menu->category->slug }}">
                    <div class="aspect-square rounded-xl overflow-hidden bg-[#EFE5D8] mb-4 relative">
                        <img src="{{ asset($menu->image ?? 'images/menu/latte.jpg') }}" alt="{{ $menu->name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <span class="absolute top-2.5 left-2.5 px-2.5 py-1 rounded-full bg-[#261710]/80 text-[#E6C594] text-[10px] font-semibold backdrop-blur-sm">
                            {{ $menu->category->name }}
                        </span>
                    </div>
                    <div class="flex-1 flex flex-col">
                        <h3 class="font-serif text-lg font-bold text-[#261710]">{{ $menu->name }}</h3>
                        <p class="text-sm font-bold text-[#C48B52] mt-0.5 mb-2">{{ $menu->formatted_price }}</p>
                        <p class="text-xs text-[#4F3326]/75 leading-relaxed mb-4 flex-1">{{ $menu->description }}</p>

                        <button type="button"
                                onclick="addToCart({{ $menu->id }}, @js($menu->name), {{ $menu->price }}, @js(asset($menu->image ?? 'images/menu/latte.jpg')))"
                                class="w-full py-2.5 rounded-xl bg-[#F7F1E8] hover:bg-[#C48B52] text-[#261710] hover:text-white text-xs font-semibold transition flex items-center justify-center gap-1.5 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                            </svg>
                            Tambah ke Pesanan
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Gallery & Testimonials Section --}}
<section id="gallery" class="py-16 md:py-24 bg-[#F7F1E8]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10 sm:mb-12">
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-[#C48B52] mb-2">Gallery &amp; Testimonials</p>
            <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#261710]">Galeri &amp; Testimoni Pelanggan</h2>
        </div>

        <div class="grid md:grid-cols-12 gap-8 items-start">
            {{-- Photo Collage --}}
            <div class="md:col-span-7 grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4">
                <div class="col-span-2 row-span-2 rounded-2xl overflow-hidden shadow-md h-56 sm:h-72 lg:h-80">
                    <img src="{{ asset('images/about-interior.jpg') }}" alt="Suasana Velour Coffee" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                </div>
                <div class="rounded-2xl overflow-hidden shadow-md h-28 sm:h-36 lg:h-[152px]">
                    <img src="{{ asset('images/menu/latte.jpg') }}" alt="Latte Art" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                </div>
                <div class="rounded-2xl overflow-hidden shadow-md h-28 sm:h-36 lg:h-[152px]">
                    <img src="{{ asset('images/about-pourover.jpg') }}" alt="Manual Brew" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                </div>
                <div class="rounded-2xl overflow-hidden shadow-md h-28 sm:h-36">
                    <img src="{{ asset('images/menu/cappuccino.jpg') }}" alt="Cappuccino" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                </div>
                <div class="rounded-2xl overflow-hidden shadow-md h-28 sm:h-36">
                    <img src="{{ asset('images/menu/croissant.jpg') }}" alt="Butter Croissant" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                </div>
                <div class="rounded-2xl overflow-hidden shadow-md h-28 sm:h-36 col-span-2 sm:col-span-1">
                    <img src="{{ asset('images/hero-barista.jpg') }}" alt="Barista Velour" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                </div>
            </div>

            {{-- Testimonials --}}
            <div id="testimonials" class="md:col-span-5 space-y-4">
                @forelse ($testimonials as $item)
                    <div class="bg-white rounded-2xl border border-[#E2D3BF]/70 p-5 shadow-sm">
                        <div class="flex items-center justify-between mb-2">
                            <div class="font-serif font-bold text-[#261710]">{{ $item->name }}</div>
                            <div class="flex items-center gap-0.5 text-[#C48B52]">
                                @for ($i = 0; $i < $item->rating; $i++)
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                        </div>
                        <p class="text-sm text-[#4F3326]/85 italic leading-relaxed">"{{ $item->message }}"</p>
                    </div>
                @empty
                    <div class="bg-white rounded-2xl border border-[#E2D3BF]/70 p-6 text-center text-sm text-[#4F3326]/70">
                        Belum ada testimoni yang ditampilkan.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>

{{-- Contact & Kritik & Saran Section --}}
<section id="contact" class="py-16 md:py-24 bg-[#EFE5D8]/60 border-t border-[#E2D3BF]/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-12 gap-8 lg:gap-10 items-start">
            {{-- Contact Info & Map --}}
            <div class="md:col-span-5 space-y-6">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.22em] text-[#C48B52] mb-2">Hubungi Kami</p>
                    <h2 class="font-serif text-3xl font-bold text-[#261710]">Kunjungi Velour Coffee</h2>
                </div>

                <div class="space-y-4">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-full bg-white border border-[#E2D3BF] flex items-center justify-center text-[#C48B52] shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-xs font-bold uppercase tracking-wider text-[#4F3326]/70">Alamat</div>
                            <div class="text-sm font-medium text-[#261710]">Komplek GBA 2, Ciganitri, Kab. Bandung</div>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-full bg-white border border-[#E2D3BF] flex items-center justify-center text-[#C48B52] shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-xs font-bold uppercase tracking-wider text-[#4F3326]/70">Telepon</div>
                            <div class="text-sm font-medium text-[#261710]">+62 838-7716-2144</div>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-full bg-white border border-[#E2D3BF] flex items-center justify-center text-[#C48B52] shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-xs font-bold uppercase tracking-wider text-[#4F3326]/70">Email</div>
                            <div class="text-sm font-medium text-[#261710]">velourcoffee2@gmail.com</div>
                        </div>
                    </div>
                </div>

                {{-- Map Card --}}
                <div class="rounded-2xl overflow-hidden border border-[#E2D3BF] bg-white shadow-sm">
                    <iframe
                        title="Lokasi Velour Coffee"
                        src="https://maps.google.com/maps?q=Komplek%20GBA%202%20Ciganitri%20Bandung&t=&z=14&ie=UTF8&iwloc=&output=embed"
                        class="w-full h-52 border-0"
                        loading="lazy"></iframe>
                </div>
            </div>

            {{-- Kritik & Saran Form --}}
            <div id="kritik-saran" class="md:col-span-7 bg-white rounded-3xl border border-[#E2D3BF]/80 p-6 sm:p-8 shadow-lg shadow-[#261710]/5">
                <h3 class="font-serif text-2xl font-bold text-[#261710] mb-1">Kritik &amp; Saran</h3>
                <p class="text-sm text-[#4F3326]/75 mb-6">Masukan Anda membantu kami menyajikan kopi dan pelayanan yang lebih baik.</p>

                @if (session('feedback_success'))
                    <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                        {{ session('feedback_success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('feedback.store') }}" class="space-y-4">
                    @csrf
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-[#4F3326] mb-1.5">Nama Anda</label>
                            <input type="text" name="name" required placeholder="Nama lengkap"
                                   class="w-full rounded-xl border border-[#E2D3BF] bg-[#FCFAF7] px-4 py-3 text-sm focus:border-[#C48B52] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-[#4F3326] mb-1.5">Email</label>
                            <input type="email" name="email" required placeholder="email@contoh.com"
                                   class="w-full rounded-xl border border-[#E2D3BF] bg-[#FCFAF7] px-4 py-3 text-sm focus:border-[#C48B52] focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-[#4F3326] mb-1.5">Penilaian</label>
                        <select name="rating" class="w-full rounded-xl border border-[#E2D3BF] bg-[#FCFAF7] px-4 py-3 text-sm focus:border-[#C48B52] focus:outline-none">
                            <option value="5">★★★★★ (5 - Sangat Puas)</option>
                            <option value="4">★★★★☆ (4 - Puas)</option>
                            <option value="3">★★★☆☆ (3 - Cukup)</option>
                            <option value="2">★★☆☆☆ (2 - Kurang)</option>
                            <option value="1">★☆☆☆☆ (1 - Perlu Perbaikan)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-[#4F3326] mb-1.5">Kritik atau Saran</label>
                        <textarea name="message" rows="4" required placeholder="Tuliskan kritik atau saran Anda..."
                                  class="w-full rounded-xl border border-[#E2D3BF] bg-[#FCFAF7] px-4 py-3 text-sm focus:border-[#C48B52] focus:outline-none"></textarea>
                    </div>

                    <button type="submit"
                            class="w-full rounded-xl bg-[#C48B52] hover:bg-[#AD753D] text-white font-semibold py-3.5 text-sm transition shadow-md cursor-pointer">
                        Kirim Masukan
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

{{-- Footer --}}
<footer class="bg-[#1B0F0A] text-[#EFE5D8]/80 py-10 border-t border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
        <div class="flex items-center gap-2">
            <span class="font-serif tracking-[0.18em] text-sm font-semibold text-[#F7F1E8]">VELOUR COFFEE</span>
            <span class="text-white/30">•</span>
            <span>&copy; {{ date('Y') }} All Rights Reserved.</span>
        </div>
        <div class="flex items-center gap-5">
            <a href="{{ route('login', ['portal' => 'admin']) }}" class="hover:text-[#E6C594] transition">Login Admin</a>
            <a href="{{ route('login', ['portal' => 'kasir']) }}" class="hover:text-[#E6C594] transition">Login Kasir</a>
        </div>
    </div>
</footer>

{{-- Online Order Cart Modal --}}
<div id="cart-modal" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full max-h-[90vh] flex flex-col overflow-hidden shadow-2xl">
        <div class="px-6 py-4 bg-[#261710] text-[#F7F1E8] flex items-center justify-between">
            <div>
                <h3 class="font-serif text-xl font-bold">Pesanan Online</h3>
                <p class="text-xs text-[#E6C594]">Ambil di kasir atau nikmati di tempat</p>
            </div>
            <button type="button" onclick="closeCartModal()" class="text-[#EFE5D8]/70 hover:text-white cursor-pointer">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="p-6 overflow-y-auto space-y-5 flex-1">
            <div id="cart-items-container" class="space-y-3"></div>

            <div id="cart-empty" class="text-center py-8 text-sm text-[#4F3326]/70">
                Keranjang Anda masih kosong. Silakan pilih menu favorit terlebih dahulu.
            </div>

            <div id="cart-form" class="hidden space-y-4 pt-4 border-t border-[#E2D3BF]">
                <div class="flex items-center justify-between text-base font-bold text-[#261710]">
                    <span>Total Pembayaran</span>
                    <span id="cart-total" class="text-[#C48B52]">Rp 0</span>
                </div>

                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-[#4F3326] mb-1">Nama Pemesan</label>
                        <input type="text" id="online-name" placeholder="Nama Anda"
                               class="w-full rounded-xl border border-[#E2D3BF] px-3.5 py-2.5 text-sm focus:border-[#C48B52] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#4F3326] mb-1">No. WhatsApp</label>
                        <input type="text" id="online-phone" placeholder="08xxxxxxxxxx"
                               class="w-full rounded-xl border border-[#E2D3BF] px-3.5 py-2.5 text-sm focus:border-[#C48B52] focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#4F3326] mb-1">Metode Pembayaran</label>
                    <select id="online-payment" class="w-full rounded-xl border border-[#E2D3BF] px-3.5 py-2.5 text-sm focus:border-[#C48B52] focus:outline-none">
                        <option value="cash">Bayar di Kasir (Cash)</option>
                        <option value="qris">QRIS</option>
                        <option value="debit">Kartu Debit</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#4F3326] mb-1">Catatan (Opsional)</label>
                    <input type="text" id="online-notes" placeholder="Contoh: Less sugar, es sedikit"
                           class="w-full rounded-xl border border-[#E2D3BF] px-3.5 py-2.5 text-sm focus:border-[#C48B52] focus:outline-none">
                </div>

                <button type="button" onclick="submitOnlineOrder()" id="online-submit-btn"
                        class="w-full rounded-xl bg-[#C48B52] hover:bg-[#AD753D] text-white font-semibold py-3 text-sm transition cursor-pointer">
                    Kirim Pesanan Sekarang
                </button>
            </div>

            <div id="order-success-box" class="hidden rounded-2xl bg-emerald-50 border border-emerald-200 p-5 text-center space-y-2">
                <div class="font-serif text-lg font-bold text-emerald-900">Pesanan Diterima!</div>
                <p class="text-sm text-emerald-800">Kode Pesanan Anda: <strong id="success-order-number"></strong></p>
                <p class="text-xs text-emerald-700">Pesanan Anda telah masuk ke antrean Kasir Velour Coffee.</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleMobileMenu() {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    }

    // Category Filter
    document.querySelectorAll('.filter-pill').forEach(btn => {
        btn.addEventListener('click', () => {
            const cat = btn.dataset.category;
            document.querySelectorAll('.filter-pill').forEach(p => {
                p.className = 'filter-pill px-5 py-2 rounded-full text-xs sm:text-sm font-semibold transition bg-white border border-[#E2D3BF] text-[#4F3326] hover:border-[#C48B52] cursor-pointer';
            });
            btn.className = 'filter-pill px-5 py-2 rounded-full text-xs sm:text-sm font-semibold transition bg-[#261710] text-[#F7F1E8] cursor-pointer';

            document.querySelectorAll('.menu-card').forEach(card => {
                card.style.display = (cat === 'all' || card.dataset.category === cat) ? 'flex' : 'none';
            });
        });
    });

    // Cart State
    let cart = [];

    function formatRupiah(num) {
        return 'Rp ' + num.toLocaleString('id-ID');
    }

    function addToCart(id, name, price, image) {
        const existing = cart.find(item => item.menu_id === id);
        if (existing) {
            existing.quantity += 1;
        } else {
            cart.push({ menu_id: id, name, price, image, quantity: 1 });
        }
        renderCart();
        openCartModal();
    }

    function updateCartQty(id, delta) {
        const item = cart.find(i => i.menu_id === id);
        if (!item) return;
        item.quantity += delta;
        if (item.quantity <= 0) {
            cart = cart.filter(i => i.menu_id !== id);
        }
        renderCart();
    }

    function renderCart() {
        const badge = document.getElementById('cart-badge');
        const container = document.getElementById('cart-items-container');
        const emptyEl = document.getElementById('cart-empty');
        const formEl = document.getElementById('cart-form');
        const totalEl = document.getElementById('cart-total');

        const totalQty = cart.reduce((sum, i) => sum + i.quantity, 0);
        if (totalQty > 0) {
            badge.textContent = totalQty;
            badge.classList.remove('hidden');
        } else {
            badge.classList.add('hidden');
        }

        if (cart.length === 0) {
            container.innerHTML = '';
            emptyEl.classList.remove('hidden');
            formEl.classList.add('hidden');
            return;
        }

        emptyEl.classList.add('hidden');
        formEl.classList.remove('hidden');

        let total = 0;
        container.innerHTML = cart.map(item => {
            total += item.price * item.quantity;
            return `
                <div class="flex items-center justify-between gap-3 p-3 rounded-2xl bg-[#FCFAF7] border border-[#E2D3BF]/70">
                    <div class="flex items-center gap-3">
                        <img src="${item.image}" class="w-12 h-12 rounded-xl object-cover">
                        <div>
                            <div class="text-sm font-bold text-[#261710]">${item.name}</div>
                            <div class="text-xs text-[#C48B52] font-semibold">${formatRupiah(item.price)}</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="updateCartQty(${item.menu_id}, -1)" class="w-7 h-7 rounded-lg bg-white border border-[#E2D3BF] text-sm font-bold cursor-pointer">-</button>
                        <span class="text-sm font-semibold w-5 text-center">${item.quantity}</span>
                        <button type="button" onclick="updateCartQty(${item.menu_id}, 1)" class="w-7 h-7 rounded-lg bg-white border border-[#E2D3BF] text-sm font-bold cursor-pointer">+</button>
                    </div>
                </div>
            `;
        }).join('');

        totalEl.textContent = formatRupiah(total);
    }

    function openCartModal() {
        document.getElementById('order-success-box').classList.add('hidden');
        document.getElementById('cart-modal').classList.remove('hidden');
    }

    function closeCartModal() {
        document.getElementById('cart-modal').classList.add('hidden');
    }

    async function submitOnlineOrder() {
        const name = document.getElementById('online-name').value.trim();
        const phone = document.getElementById('online-phone').value.trim();
        const payment = document.getElementById('online-payment').value;
        const notes = document.getElementById('online-notes').value.trim();

        if (!name || !phone) {
            alert('Mohon lengkapi nama pemesan dan nomor WhatsApp.');
            return;
        }

        const btn = document.getElementById('online-submit-btn');
        btn.disabled = true;
        btn.textContent = 'Mengirim...';

        try {
            const res = await fetch(@json(route('order.online')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    customer_name: name,
                    customer_phone: phone,
                    payment_method: payment,
                    notes: notes,
                    items: cart.map(i => ({ menu_id: i.menu_id, quantity: i.quantity }))
                })
            });

            const data = await res.json();
            if (!res.ok) {
                alert(data.message || 'Gagal mengirim pesanan.');
                return;
            }

            cart = [];
            renderCart();
            document.getElementById('success-order-number').textContent = data.order.order_number;
            document.getElementById('order-success-box').classList.remove('hidden');
        } catch (err) {
            alert('Terjadi kesalahan jaringan.');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Kirim Pesanan Sekarang';
        }
    }
</script>
@endpush
