<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ (app()->getLocale() === 'en' ? 'Book Catalog' : 'Katalog Buku') . ' — RuangBaca' }}</title>

    <!-- Google Fonts: Lora & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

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
                    },
                    colors: {
                        rb: {
                            navbar: '#FAF7F0',
                            cream: '#EDE9D9',
                            footer: '#E6E8D6',
                            beige: '#D8D6C4',
                            primary: '#24533D',
                            dark: '#263B2C',
                            sage: '#586B56',
                            sageAlt: '#59685A',
                            mint: '#B7C9AC',
                            mintLight: '#C9DBC6',
                            white: '#FFFFFF',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#EDE9D9] text-[#263B2C] font-sans flex flex-col min-h-screen antialiased" x-data="{ mobileMenuOpen: false }">

    @php
        $isEn = app()->getLocale() === 'en';
        $coverBackdrops = ['#D8D6C4', '#C9DBC6', '#E5DCBE', '#E8D0C8'];
    @endphp

    <!-- ================= NAVBAR PALING ATAS (#FAF7F0) ================= -->
    <header class="bg-[#FAF7F0] border-b border-[#D8D6C4] sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-6">

                <!-- Kiri: Logo + Beranda + Katalog -->
                <div class="flex items-center gap-7 shrink-0">
                    <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-md bg-[#24533D] text-white flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </span>
                        <span class="font-serif font-bold text-lg text-[#263B2C] tracking-tight">RuangBaca</span>
                    </a>

                    <nav class="hidden md:flex items-center gap-6 text-[13px]">
                        <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'font-bold text-[#263B2C]' : 'font-medium text-[#586B56] hover:text-[#263B2C]' }} transition">
                            {{ $isEn ? 'Home' : 'Beranda' }}
                        </a>
                        <a href="{{ url('/books') }}" class="{{ request()->is('books*') ? 'font-bold text-[#263B2C]' : 'font-medium text-[#586B56] hover:text-[#263B2C]' }} transition">
                            {{ $isEn ? 'Catalog' : 'Katalog' }}
                        </a>
                        @auth
                            @if(auth()->user()->role === 'admin')
                                <a href="{{ url('/categories') }}" class="font-medium text-[#586B56] hover:text-[#263B2C] transition">
                                    {{ $isEn ? 'Categories' : 'Kategori' }}
                                </a>
                                <a href="{{ url('/authors') }}" class="font-medium text-[#586B56] hover:text-[#263B2C] transition">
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

                <!-- Kanan: Keranjang + Badge, Masuk, ID / EN -->
                <div class="hidden md:flex items-center gap-5 text-[13px] shrink-0">
                    <a href="{{ Route::has('cart.index') ? route('cart.index') : url('/cart') }}" class="flex items-center gap-1.5 font-medium text-[#263B2C] hover:text-[#24533D] transition">
                        <svg class="w-4 h-4 text-[#59685A]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        <span>{{ $isEn ? 'Cart' : 'Keranjang' }}</span>
                        <span class="inline-flex items-center justify-center w-4 h-4 text-[10px] font-bold rounded-full bg-[#24533D] text-white">
                            {{ session('cart') ? count(session('cart')) : 0 }}
                        </span>
                    </a>

                    @guest
                        <a href="{{ route('login') }}" class="font-semibold text-[#263B2C] hover:text-[#24533D] transition">
                            {{ $isEn ? 'Sign In' : 'Masuk' }}
                        </a>
                    @else
                        <div class="flex items-center gap-3">
                            <span class="text-xs font-medium text-[#586B56]">
                                {{ auth()->user()->name }}
                                @if(auth()->user()->role === 'admin')
                                    <span class="ml-1 px-1.5 py-0.5 text-[10px] font-bold uppercase rounded bg-[#C9DBC6] text-[#263B2C]">Admin</span>
                                @endif
                            </span>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-xs font-semibold text-red-700 hover:text-red-800 transition">
                                    {{ $isEn ? 'Logout' : 'Keluar' }}
                                </button>
                            </form>
                        </div>
                    @endguest

                    <!-- ID / EN Switcher -->
                    <div class="flex items-center bg-[#EDE9D9] border border-[#D8D6C4] rounded-md px-2.5 py-1 text-[11px] font-semibold">
                        <a href="{{ route('lang.switch', 'id') }}" class="{{ app()->getLocale() === 'id' ? 'text-[#24533D] font-bold' : 'text-[#59685A] hover:text-[#263B2C]' }}">ID</a>
                        <span class="mx-1 text-[#D8D6C4]">/</span>
                        <a href="{{ route('lang.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'text-[#24533D] font-bold' : 'text-[#59685A] hover:text-[#263B2C]' }}">EN</a>
                    </div>
                </div>

                <!-- Tombol Mobile (HP) -->
                <div class="md:hidden flex items-center gap-3">
                    <a href="{{ Route::has('cart.index') ? route('cart.index') : url('/cart') }}" class="relative text-[#263B2C]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        <span class="absolute -top-1.5 -right-2 w-4 h-4 text-[10px] font-bold rounded-full bg-[#24533D] text-white flex items-center justify-center">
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

            <div class="flex flex-col space-y-2 text-sm font-medium">
                <a href="{{ url('/') }}" class="py-1 text-[#263B2C]">{{ $isEn ? 'Home' : 'Beranda' }}</a>
                <a href="{{ url('/books') }}" class="py-1 text-[#263B2C]">{{ $isEn ? 'Catalog' : 'Katalog' }}</a>
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ url('/categories') }}" class="py-1 text-[#24533D] font-semibold">{{ $isEn ? 'Categories' : 'Kategori' }}</a>
                        <a href="{{ url('/authors') }}" class="py-1 text-[#24533D] font-semibold">{{ $isEn ? 'Authors' : 'Penulis' }}</a>
                    @endif
                @endauth
            </div>

            <div class="pt-3 border-t border-[#D8D6C4] flex items-center justify-between text-xs">
                <div class="flex items-center gap-1.5">
                    <a href="{{ route('lang.switch', 'id') }}" class="px-2.5 py-1 rounded {{ app()->getLocale() === 'id' ? 'bg-[#24533D] text-white font-bold' : 'bg-[#EDE9D9] border border-[#D8D6C4]' }}">ID</a>
                    <a href="{{ route('lang.switch', 'en') }}" class="px-2.5 py-1 rounded {{ app()->getLocale() === 'en' ? 'bg-[#24533D] text-white font-bold' : 'bg-[#EDE9D9] border border-[#D8D6C4]' }}">EN</a>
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

        <!-- Alert Sukses/Error -->
        @if (session('success') || session('error') || $errors->any())
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                <x-alert />
            </div>
        @endif

        <!-- HEADER BANNER KATALOG -->
        <section class="bg-[#D8D6C4]/75 border-b border-[#D8D6C4]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
                <!-- Breadcrumb -->
                <nav class="text-[11px] font-medium text-[#586B56] mb-2.5 flex items-center gap-1.5">
                    <a href="{{ url('/') }}" class="hover:text-[#263B2C] transition">
                        {{ $isEn ? 'Home' : 'Beranda' }}
                    </a>
                    <span>/</span>
                    <span class="text-[#263B2C]">{{ $isEn ? 'Catalog' : 'Katalog' }}</span>
                </nav>

                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div>
                        <h1 class="font-serif text-3xl sm:text-[38px] font-bold text-[#263B2C] leading-tight tracking-tight">
                            {{ $isEn ? 'Book catalog' : 'Katalog buku' }}
                        </h1>
                        <p class="mt-2 text-xs sm:text-sm text-[#586B56]">
                            {{ $isEn
                                ? 'From Indonesian novels to insightful reads.'
                                : 'Dari novel Indonesia hingga bacaan untuk menambah wawasan.' }}
                        </p>
                    </div>

                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ url('/books/create') }}"
                               class="inline-flex items-center gap-1.5 bg-[#24533D] text-white text-xs font-semibold px-4 py-2.5 rounded-lg hover:bg-[#263B2C] transition self-start sm:self-auto">
                                <span>+ {{ $isEn ? 'Add Book' : 'Tambah Buku' }}</span>
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </section>

        <!-- FILTER & GRID KATALOG -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-7 pb-10">

            <!-- Baris Filter Kategori (Kiri) & Urutkan (Kanan) -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <!-- Tombol Filter Kategori -->
                <div class="flex items-center gap-2 overflow-x-auto pb-1">
                    <a href="{{ url('/books') }}"
                       class="px-3.5 py-1.5 rounded-md text-xs font-semibold whitespace-nowrap transition
                              {{ !request('category') && !request('category_id')
                                  ? 'bg-[#24533D] text-white'
                                  : 'bg-white text-[#263B2C] border border-[#D8D6C4] hover:border-[#24533D]' }}">
                        {{ $isEn ? 'All books' : 'Semua buku' }}
                    </a>

                    @if(isset($categories) && count($categories) > 0)
                        @foreach($categories as $category)
                            @php
                                $activeCat = request('category') == $category->id || request('category_id') == $category->id;
                            @endphp
                            <a href="{{ url('/books?category=' . $category->id) }}"
                               class="px-3.5 py-1.5 rounded-md text-xs font-medium whitespace-nowrap transition
                                      {{ $activeCat
                                          ? 'bg-[#24533D] text-white font-semibold'
                                          : 'bg-white text-[#263B2C] border border-[#D8D6C4] hover:border-[#24533D]' }}">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    @endif
                </div>

                <!-- Dropdown Urutkan: Rekomendasi -->
                <form action="{{ url('/books') }}" method="GET" class="shrink-0">
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif

                    <div class="relative inline-block">
                        <select name="sort" onchange="this.form.submit()"
                                class="appearance-none bg-white border border-[#D8D6C4] text-[#263B2C] text-xs font-medium rounded-md pl-3.5 pr-8 py-1.5 focus:outline-none focus:border-[#24533D] cursor-pointer">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>
                                {{ $isEn ? 'Sort: Recommended' : 'Urutkan: Rekomendasi' }}
                            </option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>
                                {{ $isEn ? 'Price: Low to High' : 'Harga: Terendah' }}
                            </option>
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>
                                {{ $isEn ? 'Price: High to Low' : 'Harga: Tertinggi' }}
                            </option>
                        </select>
                        <span class="pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[#59685A] text-[10px]">▾</span>
                    </div>
                </form>
            </div>

            <!-- Teks: Menampilkan X buku -->
            <p class="mt-4 mb-5 text-xs text-[#586B56]">
                {{ $isEn
                    ? 'Showing ' . $books->count() . ' books'
                    : 'Menampilkan ' . $books->count() . ' buku' }}
            </p>

            <!-- Grid Kartu Buku (4 Kolom Desktop, 2 Kolom Tablet, 1 Kolom HP) -->
            @if($books->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($books as $index => $book)
                        @php
                            $backdrop = $coverBackdrops[$index % count($coverBackdrops)];
                            $authorName = is_object($book->author) ? $book->author->name : ($book->author ?? '-');
                            $categoryName = is_object($book->category) ? $book->category->name : ($book->category ?? 'Fiksi');
                        @endphp

                        <article class="group bg-white rounded-xl border border-[#D8D6C4]/90 overflow-hidden flex flex-col shadow-[0_1px_3px_rgba(38,59,44,0.05)] hover:shadow-md transition duration-200">

                            <!-- Bagian Atas: Background Pastel + Sampul Buku di Tengah -->
                            <a href="{{ url('/books/' . $book->id) }}"
                               style="background-color: {{ $backdrop }};"
                               class="relative h-60 flex items-center justify-center p-6 overflow-hidden">

                                @if(!empty($book->cover))
                                    <img src="{{ asset('storage/' . $book->cover) }}"
                                         alt="{{ $book->title }}"
                                         class="h-44 w-32 object-cover rounded-[3px] shadow-[0_8px_18px_rgba(0,0,0,0.18)] group-hover:scale-105 transition duration-300">
                                @else
                                    <!-- Sampul Default Jika Belum Upload Gambar -->
                                    <div class="h-44 w-32 bg-[#24533D] text-white rounded-[3px] shadow-[0_8px_18px_rgba(0,0,0,0.18)] p-3.5 flex flex-col justify-between group-hover:scale-105 transition duration-300">
                                        <span class="text-[7px] uppercase tracking-widest text-[#B7C9AC]">RUANGBACA</span>
                                        <h3 class="font-serif text-xs font-bold leading-snug line-clamp-3">{{ $book->title }}</h3>
                                        <span class="text-[8px] uppercase tracking-wider text-[#D8D6C4] truncate">{{ $authorName }}</span>
                                    </div>
                                @endif

                                @if(isset($book->stock) && $book->stock <= 0)
                                    <span class="absolute top-3 right-3 bg-red-700 text-white text-[10px] font-bold px-2 py-0.5 rounded">
                                        {{ $isEn ? 'Out of Stock' : 'Habis' }}
                                    </span>
                                @endif
                            </a>

                            <!-- Bagian Bawah: Info Buku (Kategori, Judul, Penulis, Harga & Detail ->) -->
                            <div class="p-4 flex flex-col flex-grow justify-between">
                                <div>
                                    <span class="block text-[10px] font-bold uppercase tracking-wider text-[#586B56] mb-1">
                                        {{ $categoryName }}
                                    </span>

                                    <h2 class="font-serif text-[15px] font-bold text-[#263B2C] leading-snug line-clamp-1 group-hover:text-[#24533D] transition">
                                        <a href="{{ url('/books/' . $book->id) }}">{{ $book->title }}</a>
                                    </h2>

                                    <p class="text-xs text-[#59685A] mt-0.5 line-clamp-1">
                                        {{ $authorName }}
                                    </p>
                                </div>

                                <div class="mt-4 pt-3 border-t border-[#EDE9D9] flex items-center justify-between gap-2">
                                    <span class="text-xs sm:text-[13px] font-bold text-[#263B2C]">
                                        Rp{{ number_format($book->price, 0, ',', '.') }}
                                    </span>

                                    <div class="flex items-center gap-1.5">
                                        <a href="{{ url('/books/' . $book->id) }}"
                                           class="inline-flex items-center gap-1 text-[11px] font-semibold text-[#263B2C] bg-[#EDE9D9] hover:bg-[#C9DBC6] px-2.5 py-1 rounded transition">
                                            <span>Detail</span>
                                            <span>&rarr;</span>
                                        </a>

                                        @auth
                                            @if(auth()->user()->role === 'admin')
                                                <a href="{{ url('/books/' . $book->id . '/edit') }}"
                                                   title="Edit"
                                                   class="px-2 py-1 text-[11px] rounded border border-[#D8D6C4] text-[#586B56] hover:text-[#263B2C] hover:bg-[#EDE9D9] transition">
                                                    Edit
                                                </a>
                                            @endif
                                        @endauth
                                    </div>
                                </div>
                            </div>

                        </article>
                    @endforeach
                </div>

                @if(method_exists($books, 'links'))
                    <div class="mt-8">
                        {{ $books->withQueryString()->links() }}
                    </div>
                @endif
            @else
                <div class="bg-white border border-[#D8D6C4] rounded-xl p-12 text-center">
                    <p class="font-serif text-lg font-bold text-[#263B2C]">
                        {{ $isEn ? 'No books found' : 'Buku tidak ditemukan' }}
                    </p>
                    <p class="text-xs text-[#586B56] mt-1">
                        {{ $isEn ? 'Try another keyword or reset category filter.' : 'Coba kata kunci lain atau pilih semua kategori.' }}
                    </p>
                    <a href="{{ url('/books') }}"
                       class="inline-block mt-4 bg-[#24533D] text-white text-xs font-semibold px-4 py-2 rounded-lg hover:bg-[#263B2C] transition">
                        {{ $isEn ? 'Show all books' : 'Lihat semua buku' }}
                    </a>
                </div>
            @endif

        </section>

    </main>

    <!-- ================= FOOTER (#E6E8D6) ================= -->
    <footer class="bg-[#E6E8D6] border-t border-[#D8D6C4] mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="flex flex-col md:flex-row justify-between gap-8">
                <!-- Kiri: Brand & Tagline -->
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

                <!-- Kanan: 2 Kolom Link (JELAJAHI & BANTUAN) -->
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