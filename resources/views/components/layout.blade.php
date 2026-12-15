<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'RuangBaca — Toko Buku Independen' }}</title>

    <!-- Google Fonts: Lora & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,500;0,600;0,700;1,500;1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS & Alpine.js -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['Lora', 'Georgia', 'serif'],
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#FAF7F0] text-[#263B2C] font-sans flex flex-col min-h-screen" x-data="{ mobileMenuOpen: false }">

    @php
        $isEn = app()->getLocale() === 'en';
        $cartCount = (auth()->check() && auth()->user()->role === 'customer')
            ? \App\Models\CartItem::where('user_id', auth()->id())->sum('quantity')
            : 0;
    @endphp

    <!-- ================= NAVBAR GLOBAL (#FAF7F0) ================= -->
    <header class="bg-[#FAF7F0] border-b border-[#D8D6C4] sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-6">

                <!-- Kiri: Logo + Navigasi Utama -->
                <div class="flex items-center gap-7 shrink-0">
                    <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-md bg-[#24533D] text-white flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </span>
                        <span class="font-serif font-bold text-lg text-[#142318] tracking-tight">RuangBaca</span>
                    </a>

                    <nav class="hidden md:flex items-center gap-6 text-[13px]">
                        <a href="{{ url('/') }}"
                           class="{{ request()->is('/') ? 'text-[#142318] font-bold' : 'text-[#586B56] font-medium hover:text-[#142318]' }} transition">
                            {{ $isEn ? 'Home' : 'Beranda' }}
                        </a>
                        <a href="{{ url('/books') }}"
                           class="{{ request()->is('books*') ? 'text-[#142318] font-bold' : 'text-[#586B56] font-medium hover:text-[#142318]' }} transition">
                            {{ $isEn ? 'Catalog' : 'Katalog' }}
                        </a>
                        @auth
                            @if(auth()->user()->role === 'admin')
                                <a href="{{ url('/dashboard') }}"
                                   class="{{ request()->is('dashboard*') ? 'text-[#142318] font-bold' : 'text-[#586B56] font-medium hover:text-[#142318]' }} transition">
                                    Dashboard
                                </a>
                            @endif
                        @endauth
                    </nav>
                </div>

                <!-- Tengah: Search Bar (#EDE9D9) -->
                <form action="{{ url('/books') }}" method="GET" class="hidden md:flex flex-1 max-w-lg">
                    <div class="relative w-full">
                        <span class="absolute inset-y-0 left-3.5 flex items-center text-[#59685A]">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/>
                            </svg>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="{{ $isEn ? 'Search title, author, or ISBN...' : 'Cari judul, penulis, atau ISBN...' }}"
                               class="w-full pl-9 pr-4 py-1.5 text-xs bg-[#EDE9D9] border border-[#D8D6C4] rounded-lg text-[#263B2C] placeholder:text-[#59685A]/80 focus:outline-none focus:border-[#24533D] focus:bg-white transition">
                    </div>
                </form>

                <!-- Kanan: Keranjang, Akun Saya / Masuk, ID / EN -->
                <div class="hidden md:flex items-center gap-5 text-[13px] shrink-0">
                    @guest
                        <a href="{{ route('login') }}"
                           class="flex items-center gap-1.5 text-[#586B56] font-medium hover:text-[#142318] transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                            <span>{{ $isEn ? 'Cart' : 'Keranjang' }}</span>
                        </a>

                        <a href="{{ route('login') }}"
                           class="{{ request()->is('login') ? 'text-[#142318] font-bold' : 'text-[#586B56] font-medium hover:text-[#142318]' }} transition">
                            {{ $isEn ? 'Sign In' : 'Masuk' }}
                        </a>
                    @else
                        @if(auth()->user()->role === 'customer')
                            <a href="{{ route('cart.index') }}"
                               class="flex items-center gap-1.5 {{ request()->is('cart*') ? 'text-[#142318] font-bold' : 'text-[#586B56] font-medium hover:text-[#142318]' }} transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                                <span>{{ $isEn ? 'Cart' : 'Keranjang' }}</span>
                                @if($cartCount > 0)
                                    <span class="inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 text-[10px] font-bold rounded-full bg-[#24533D] text-white">
                                        {{ $cartCount }}
                                    </span>
                                @endif
                            </a>

                            <div class="relative" x-data="{ accountOpen: false }" @click.outside="accountOpen = false">
                                <button type="button"
                                        @click="accountOpen = !accountOpen"
                                        class="inline-flex items-center gap-1 {{ request()->is('orders*') ? 'text-[#142318] font-bold' : 'text-[#586B56] font-medium hover:text-[#142318]' }} transition">
                                    <span>{{ $isEn ? 'My Account' : 'Akun saya' }}</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>

                                <div x-show="accountOpen"
                                     x-transition
                                     style="display: none;"
                                     class="absolute right-0 mt-2.5 w-48 bg-[#FDFBF7] border border-[#D8D6C4] rounded-xl shadow-md py-1.5 z-50">
                                    <div class="px-3.5 py-2 border-b border-[#EDE9D9]">
                                        <p class="text-xs font-bold text-[#263B2C] truncate">{{ auth()->user()->name }}</p>
                                        <p class="text-[10px] text-[#586B56] truncate">{{ auth()->user()->email }}</p>
                                    </div>
                                    <a href="{{ route('orders.index') }}"
                                       class="block px-3.5 py-2 text-xs text-[#263B2C] hover:bg-[#F5F1E6] transition">
                                        {{ $isEn ? 'My Orders' : 'Pesanan saya' }}
                                    </a>
                                    <form method="POST" action="{{ route('logout') }}" class="border-t border-[#EDE9D9] mt-1 pt-1">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-3.5 py-2 text-xs text-[#8E352E] hover:bg-[#F3D8D6]/50 transition">
                                            {{ $isEn ? 'Logout' : 'Keluar' }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <div class="flex items-center gap-3 font-medium">
                                <span class="text-xs text-[#586B56]">
                                    {{ auth()->user()->name }}
                                    <span class="ml-1 px-1.5 py-0.5 text-[10px] font-bold uppercase rounded bg-[#C9DBC6] text-[#263B2C]">Admin</span>
                                </span>
                                <form method="POST" action="{{ route('logout') }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-xs text-[#586B56] hover:text-red-700 transition">
                                        {{ $isEn ? 'Logout' : 'Keluar' }}
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endguest

                    <!-- ID / EN Switcher -->
                    <div class="flex items-center bg-[#EDE9D9] border border-[#D8D6C4] rounded-md px-2.5 py-1 text-[11px] font-semibold">
                        <a href="{{ Route::has('lang.switch') ? route('lang.switch', 'id') : '#' }}" class="{{ app()->getLocale() === 'id' ? 'text-[#142318] font-bold' : 'text-[#586B56] hover:text-[#142318]' }}">ID</a>
                        <span class="mx-1 text-[#D8D6C4]">/</span>
                        <a href="{{ Route::has('lang.switch') ? route('lang.switch', 'en') : '#' }}" class="{{ app()->getLocale() === 'en' ? 'text-[#142318] font-bold' : 'text-[#586B56] hover:text-[#142318]' }}">EN</a>
                    </div>
                </div>

                <!-- Tombol Mobile (HP) -->
                <div class="md:hidden flex items-center gap-3">
                    <a href="{{ auth()->check() && auth()->user()->role === 'customer' ? route('cart.index') : route('login') }}"
                       class="relative {{ request()->is('cart*') ? 'text-[#142318]' : 'text-[#586B56]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        @if($cartCount > 0)
                            <span class="absolute -top-1.5 -right-2 min-w-[16px] h-4 px-1 text-[10px] font-semibold rounded-full bg-[#24533D] text-white flex items-center justify-center">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="p-1.5 rounded-lg border border-[#D8D6C4] bg-[#EDE9D9] text-[#263B2C]" aria-label="Menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>

            </div>
        </div>

        <!-- Dropdown Menu Mobile -->
        <div x-show="mobileMenuOpen" x-transition style="display: none;" class="md:hidden bg-[#FAF7F0] border-t border-[#D8D6C4] px-4 pt-3 pb-5 space-y-3">
            <form action="{{ url('/books') }}" method="GET">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="{{ $isEn ? 'Search title, author, or ISBN...' : 'Cari judul, penulis, atau ISBN...' }}"
                       class="w-full px-3 py-2 text-xs bg-[#EDE9D9] border border-[#D8D6C4] rounded-lg focus:outline-none focus:border-[#24533D]">
            </form>

            <div class="flex flex-col space-y-2 text-sm">
                <a href="{{ url('/') }}" class="py-1 {{ request()->is('/') ? 'text-[#142318] font-bold' : 'text-[#586B56] font-medium' }}">{{ $isEn ? 'Home' : 'Beranda' }}</a>
                <a href="{{ url('/books') }}" class="py-1 {{ request()->is('books*') ? 'text-[#142318] font-bold' : 'text-[#586B56] font-medium' }}">{{ $isEn ? 'Catalog' : 'Katalog' }}</a>
                @auth
                    @if(auth()->user()->role === 'customer')
                        <a href="{{ route('orders.index') }}" class="py-1 {{ request()->is('orders*') ? 'text-[#142318] font-bold' : 'text-[#586B56] font-medium' }}">
                            {{ $isEn ? 'My Orders' : 'Pesanan saya' }}
                        </a>
                    @elseif(auth()->user()->role === 'admin')
                        <a href="{{ url('/dashboard') }}" class="py-1 text-[#586B56] font-medium">Dashboard Admin</a>
                    @endif
                @endauth
            </div>

            <div class="pt-3 border-t border-[#D8D6C4] flex items-center justify-between gap-2 text-xs">
                <div class="flex items-center gap-1.5">
                    <a href="{{ Route::has('lang.switch') ? route('lang.switch', 'id') : '#' }}" class="px-2.5 py-1 rounded {{ app()->getLocale() === 'id' ? 'bg-[#24533D] text-white font-bold' : 'bg-[#EDE9D9] border border-[#D8D6C4] text-[#586B56]' }}">ID</a>
                    <a href="{{ Route::has('lang.switch') ? route('lang.switch', 'en') : '#' }}" class="px-2.5 py-1 rounded {{ app()->getLocale() === 'en' ? 'bg-[#24533D] text-white font-bold' : 'bg-[#EDE9D9] border border-[#D8D6C4] text-[#586B56]' }}">EN</a>
                </div>

                @guest
                    <div class="flex items-center gap-2">
                        <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-lg font-semibold text-[#263B2C] bg-[#EDE9D9] border border-[#D8D6C4]">
                            {{ $isEn ? 'Sign In' : 'Masuk' }}
                        </a>
                        <a href="{{ route('register') }}" class="px-3 py-1.5 rounded-lg font-semibold bg-[#24533D] text-white">
                            {{ $isEn ? 'Register' : 'Daftar' }}
                        </a>
                    </div>
                @else
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-lg font-semibold text-[#8E352E] bg-[#F3D8D6]/60 border border-[#E5B8B4]">
                            {{ $isEn ? 'Logout' : 'Keluar' }}
                        </button>
                    </form>
                @endguest
            </div>
        </div>
    </header>

    <!-- ================= KONTEN UTAMA ================= -->
    <main class="flex-grow w-full">
        @if (session('success') || session('error') || $errors->any())
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                <x-alert />
            </div>
        @endif

        @if(isset($contained) && $contained)
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                {{ $slot }}
            </div>
        @else
            {{ $slot }}
        @endif
    </main>

    <!-- ================= FOOTER GLOBAL (#E6E8D6) ================= -->
    <footer class="bg-[#E6E8D6] text-[#263B2C] border-t border-[#D8D6C4] mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-md bg-[#24533D] text-white flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </span>
                        <span class="font-serif text-xl font-bold text-[#142318] tracking-tight">RuangBaca</span>
                    </a>
                    <p class="mt-3 text-xs text-[#586B56] leading-relaxed max-w-xs">
                        {{ $isEn
                            ? 'Curated books from independent publishers and authors to accompany your reading space.'
                            : 'Kurasi buku pilihan dari penerbit dan penulis independen untuk menemani ruang bacamu.' }}
                    </p>
                </div>

                <div>
                    <h3 class="text-[11px] font-bold uppercase tracking-wider text-[#142318] mb-3">
                        {{ $isEn ? 'Navigation' : 'Navigasi' }}
                    </h3>
                    <ul class="space-y-2 text-xs text-[#586B56]">
                        <li><a href="{{ url('/') }}" class="hover:text-[#142318] transition">{{ $isEn ? 'Home' : 'Beranda' }}</a></li>
                        <li><a href="{{ url('/books') }}" class="hover:text-[#142318] transition">{{ $isEn ? 'Catalog' : 'Katalog' }}</a></li>
                        @auth
                            @if(auth()->user()->role === 'customer')
                                <li><a href="{{ route('cart.index') }}" class="hover:text-[#142318] transition">{{ $isEn ? 'Cart' : 'Keranjang' }}</a></li>
                            @endif
                        @endauth
                    </ul>
                </div>

                <div>
                    <h3 class="text-[11px] font-bold uppercase tracking-wider text-[#142318] mb-3">
                        {{ $isEn ? 'Account & Services' : 'Akun & Layanan' }}
                    </h3>
                    <ul class="space-y-2 text-xs text-[#586B56]">
                        @guest
                            <li><a href="{{ route('login') }}" class="hover:text-[#142318] transition">{{ $isEn ? 'Sign In' : 'Masuk' }}</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-[#142318] transition">{{ $isEn ? 'Register' : 'Daftar' }}</a></li>
                        @else
                            @if(auth()->user()->role === 'customer')
                                <li><a href="{{ route('orders.index') }}" class="hover:text-[#142318] transition">{{ $isEn ? 'My Orders' : 'Pesanan saya' }}</a></li>
                            @elseif(auth()->user()->role === 'admin')
                                <li><a href="{{ url('/dashboard') }}" class="hover:text-[#142318] transition">Dashboard Admin</a></li>
                            @endif
                        @endguest
                    </ul>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-[#D8D6C4] flex flex-col sm:flex-row justify-between items-center text-[11px] text-[#586B56]">
                <p>&copy; {{ date('Y') }} RuangBaca. {{ $isEn ? 'All rights reserved.' : 'Seluruh hak cipta dilindungi.' }}</p>
                <p class="mt-1 sm:mt-0">{{ $isEn ? 'Independent Bookstore Platform' : 'Platform Toko Buku Independen' }}</p>
            </div>
        </div>
    </footer>

</body>
</html>