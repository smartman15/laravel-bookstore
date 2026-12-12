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

    <!-- Tailwind CSS & Alpine.js (Tanpa Livewire/Filament) -->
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
                                <a href="{{ url('/categories') }}"
                                   class="{{ request()->is('categories*') ? 'text-[#142318] font-bold' : 'text-[#586B56] font-medium hover:text-[#142318]' }} transition">
                                    {{ $isEn ? 'Categories' : 'Kategori' }}
                                </a>
                                <a href="{{ url('/authors') }}"
                                   class="{{ request()->is('authors*') ? 'text-[#142318] font-bold' : 'text-[#586B56] font-medium hover:text-[#142318]' }} transition">
                                    {{ $isEn ? 'Authors' : 'Penulis' }}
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

                <!-- Kanan: Keranjang, Masuk, ID / EN -->
                <div class="hidden md:flex items-center gap-5 text-[13px] shrink-0">
                    <a href="{{ Route::has('cart.index') ? route('cart.index') : url('/cart') }}"
                       class="flex items-center gap-1.5 {{ request()->is('cart*') ? 'text-[#142318] font-bold' : 'text-[#586B56] font-medium hover:text-[#142318]' }} transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        <span>{{ $isEn ? 'Cart' : 'Keranjang' }}</span>
                        <span class="inline-flex items-center justify-center w-4 h-4 text-[10px] font-semibold rounded-full bg-[#24533D] text-white">
                            {{ session('cart') ? count(session('cart')) : 0 }}
                        </span>
                    </a>

                    @guest
                        <a href="{{ route('login') }}"
                           class="{{ request()->is('login') ? 'text-[#142318] font-bold' : 'text-[#586B56] font-medium hover:text-[#142318]' }} transition">
                            {{ $isEn ? 'Sign In' : 'Masuk' }}
                        </a>
                    @else
                        <div class="flex items-center gap-3 font-medium">
                            <span class="text-xs text-[#586B56]">
                                {{ auth()->user()->name }}
                                @if(auth()->user()->role === 'admin')
                                    <span class="ml-1 px-1.5 py-0.5 text-[10px] font-bold uppercase rounded bg-[#C9DBC6] text-[#263B2C]">Admin</span>
                                @endif
                            </span>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-xs text-[#586B56] hover:text-red-700 transition">
                                    {{ $isEn ? 'Logout' : 'Keluar' }}
                                </button>
                            </form>
                        </div>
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
                    <a href="{{ Route::has('cart.index') ? route('cart.index') : url('/cart') }}" class="relative {{ request()->is('cart*') ? 'text-[#142318]' : 'text-[#586B56]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        <span class="absolute -top-1.5 -right-2 w-4 h-4 text-[10px] font-semibold rounded-full bg-[#24533D] text-white flex items-center justify-center">
                            {{ session('cart') ? count(session('cart')) : 0 }}
                        </span>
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
        <div x-show="mobileMenuOpen" x-transition class="md:hidden bg-[#FAF7F0] border-t border-[#D8D6C4] px-4 pt-3 pb-5 space-y-3">
            <form action="{{ url('/books') }}" method="GET">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="{{ $isEn ? 'Search title, author, or ISBN...' : 'Cari judul, penulis, atau ISBN...' }}"
                       class="w-full px-3 py-2 text-xs bg-[#EDE9D9] border border-[#D8D6C4] rounded-lg focus:outline-none focus:border-[#24533D]">
            </form>

            <div class="flex flex-col space-y-2 text-sm">
                <a href="{{ url('/') }}" class="py-1 {{ request()->is('/') ? 'text-[#142318] font-bold' : 'text-[#586B56] font-medium' }}">{{ $isEn ? 'Home' : 'Beranda' }}</a>
                <a href="{{ url('/books') }}" class="py-1 {{ request()->is('books*') ? 'text-[#142318] font-bold' : 'text-[#586B56] font-medium' }}">{{ $isEn ? 'Catalog' : 'Katalog' }}</a>
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ url('/categories') }}" class="py-1 {{ request()->is('categories*') ? 'text-[#142318] font-bold' : 'text-[#586B56] font-medium' }}">{{ $isEn ? 'Categories' : 'Kategori' }}</a>
                        <a href="{{ url('/authors') }}" class="py-1 {{ request()->is('authors*') ? 'text-[#142318] font-bold' : 'text-[#586B56] font-medium' }}">{{ $isEn ? 'Authors' : 'Penulis' }}</a>
                    @endif
                @endauth
            </div>

            <div class="pt-3 border-t border-[#D8D6C4] flex items-center justify-between text-xs">
                <div class="flex items-center gap-1.5">
                    <a href="{{ Route::has('lang.switch') ? route('lang.switch', 'id') : '#' }}" class="px-2.5 py-1 rounded {{ app()->getLocale() === 'id' ? 'bg-[#24533D] text-white font-bold' : 'bg-[#EDE9D9] border border-[#D8D6C4] text-[#586B56]' }}">ID</a>
                    <a href="{{ Route::has('lang.switch') ? route('lang.switch', 'en') : '#' }}" class="px-2.5 py-1 rounded {{ app()->getLocale() === 'en' ? 'bg-[#24533D] text-white font-bold' : 'bg-[#EDE9D9] border border-[#D8D6C4] text-[#586B56]' }}">EN</a>
                </div>

                @guest
                    <a href="{{ route('login') }}" class="px-4 py-1.5 rounded-lg bg-[#24533D] text-white font-semibold">Masuk</a>
                @else
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-red-300 bg-white text-red-700 font-semibold">Keluar</button>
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
    <footer class="bg-[#E6E8D6] border-t border-[#D8D6C4] mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="flex flex-col md:flex-row justify-between gap-8">
                <div class="space-y-2.5">
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded bg-[#24533D] text-white flex items-center justify-center">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </span>
                        <span class="font-serif font-bold text-base text-[#263B2C]">RuangBaca</span>
                    </div>
                    <p class="text-xs text-[#586B56]">
                        Toko buku independen untuk pembaca Indonesia.
                    </p>
                </div>

                <div class="flex gap-14 sm:gap-20">
                    <div>
                        <h4 class="text-[10px] font-bold tracking-widest uppercase text-[#59685A] mb-3">JELAJAHI</h4>
                        <ul class="space-y-2 text-xs text-[#263B2C] font-medium">
                            <li><a href="{{ url('/') }}" class="hover:text-[#24533D] transition">Beranda</a></li>
                            <li><a href="{{ url('/books') }}" class="hover:text-[#24533D] transition">Katalog</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="text-[10px] font-bold tracking-widest uppercase text-[#59685A] mb-3">BANTUAN</h4>
                        <ul class="space-y-2 text-xs text-[#263B2C] font-medium">
                            <li><a href="#" class="hover:text-[#24533D] transition">Pengiriman & retur</a></li>
                            <li><a href="#" class="hover:text-[#24533D] transition">Hubungi kami</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mt-10 pt-5 border-t border-[#263B2C]/10 text-[11px] text-[#59685A]">
                &copy; {{ date('Y') }} RuangBaca
            </div>
        </div>
    </footer>

</body>
</html>