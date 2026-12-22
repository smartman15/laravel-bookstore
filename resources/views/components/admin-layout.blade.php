@props(['title' => 'Panel Admin — RuangBaca', 'breadcrumb' => 'Dasbor'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>

    <!-- Google Fonts: Lora & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,500;0,600;0,700;1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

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
<body class="bg-[#FAF7F0] text-[#263B2C] font-sans antialiased" x-data="{ sidebarOpen: false }">

    @php
        $isEn = app()->getLocale() === 'en';
        $navItems = [
            [
                'label' => $isEn ? 'Dashboard' : 'Dasbor',
                'url' => url('/dashboard'),
                'active' => request()->is('dashboard*'),
                'icon' => 'M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z',
            ],
            [
                'label' => $isEn ? 'Books' : 'Buku',
                'url' => url('/admin/books'),
                'active' => request()->is('admin/books*') || request()->is('books/create') || request()->is('books/*/edit'),
                'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
            ],
            [
                'label' => $isEn ? 'Categories' : 'Kategori',
                'url' => url('/categories'),
                'active' => request()->is('categories*'),
                'icon' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z',
            ],
            [
                'label' => $isEn ? 'Authors' : 'Penulis',
                'url' => url('/authors'),
                'active' => request()->is('authors*'),
                'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
            ],
            [
                'label' => $isEn ? 'Publishers' : 'Penerbit',
                'url' => url('/publishers'),
                'active' => request()->is('publishers*'),
                'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
            ],
            [
                'label' => $isEn ? 'Orders' : 'Pesanan',
                'url' => url('/admin/orders'),
                'active' => request()->is('admin/orders*'),
                'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z',
            ],
            [
                'label' => $isEn ? 'Reviews' : 'Ulasan',
                'url' => url('/reviews'),
                'active' => request()->is('reviews*'),
                'icon' => 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z',
            ],
        ];

        $breadcrumbEnMap = [
            'dasbor' => 'Dashboard',
            'buku' => 'Books',
            'tambah buku' => 'Add Book',
            'edit buku' => 'Edit Book',
            'kategori' => 'Categories',
            'tambah kategori' => 'Add Category',
            'edit kategori' => 'Edit Category',
            'penulis' => 'Authors',
            'tambah penulis' => 'Add Author',
            'edit penulis' => 'Edit Author',
            'penerbit' => 'Publishers',
            'tambah penerbit' => 'Add Publisher',
            'edit penerbit' => 'Edit Publisher',
            'pesanan' => 'Orders',
            'detail pesanan' => 'Order Detail',
            'ulasan' => 'Reviews',
            'edit ulasan' => 'Edit Review',
        ];
        $displayBreadcrumb = $isEn
            ? ($breadcrumbEnMap[strtolower(trim($breadcrumb))] ?? $breadcrumb)
            : $breadcrumb;
    @endphp

    <div class="min-h-screen flex">

        <!-- Overlay Gelap Mobile -->
        <div x-show="sidebarOpen"
             x-transition.opacity
             @click="sidebarOpen = false"
             class="fixed inset-0 bg-[#142318]/40 z-40 lg:hidden"></div>

        <!-- ================= SIDEBAR KIRI ================= -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               class="fixed lg:static inset-y-0 left-0 z-50 w-60 bg-[#FAF7F0] border-r border-[#D8D6C4] flex flex-col justify-between transition-transform duration-200 ease-in-out lg:translate-x-0 shrink-0">

            <div>
                <!-- Brand Logo -->
                <div class="px-5 pt-6 pb-5 flex items-center justify-between">
                    <a href="{{ url('/dashboard') }}" class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-[#24533D] text-white flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </span>
                        <div>
                            <span class="block font-serif font-bold text-base text-[#142318] leading-none">RuangBaca</span>
                            <span class="block text-[9px] font-bold uppercase tracking-[0.14em] text-[#586B56] mt-1">
                                {{ $isEn ? 'ADMIN PANEL' : 'PANEL ADMIN' }}
                            </span>
                        </div>
                    </a>

                    <button @click="sidebarOpen = false" class="lg:hidden p-1 text-[#586B56] hover:text-[#142318]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Menu Navigasi Ruang Kerja -->
                <div class="px-3.5 mt-2">
                    <span class="block px-3 mb-2 text-[9px] font-bold uppercase tracking-[0.14em] text-[#586B56]">
                        {{ $isEn ? 'WORKSPACE' : 'RUANG KERJA' }}
                    </span>

                    <nav class="space-y-1">
                        @foreach($navItems as $item)
                            <a href="{{ $item['url'] }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] transition
                                      {{ $item['active']
                                          ? 'bg-[#DFD8BF] text-[#142318] font-bold'
                                          : 'text-[#586B56] font-medium hover:bg-[#EDE9D9]/70 hover:text-[#142318]' }}">
                                <svg class="w-4 h-4 shrink-0 {{ $item['active'] ? 'text-[#24533D]' : 'text-[#586B56]' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                                </svg>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </nav>
                </div>
            </div>

            <!-- Footer Sidebar: Keluar -->
            <div class="p-4 border-t border-[#D8D6C4]">
                <form method="POST" action="{{ Route::has('logout') ? route('logout') : url('/logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-[13px] font-medium text-[#586B56] hover:text-red-700 hover:bg-red-50/60 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>{{ $isEn ? 'Logout' : 'Keluar' }}</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- ================= AREA KANAN (TOPBAR + KONTEN) ================= -->
        <div class="flex-1 flex flex-col min-w-0">

            <!-- Topbar -->
            <header class="min-h-14 py-2 border-b border-[#D8D6C4] bg-[#FAF7F0] px-4 sm:px-8 flex items-center justify-between gap-2 sm:gap-4 sticky top-0 z-30">
                <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                    <!-- Tombol Hamburger Mobile -->
                    <button @click="sidebarOpen = true"
                            class="lg:hidden p-1.5 rounded-md border border-[#D8D6C4] bg-[#EDE9D9] text-[#263B2C] shrink-0"
                            aria-label="Menu">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <!-- Breadcrumb -->
                    <nav class="text-xs font-medium flex items-center gap-1.5 min-w-0">
                        <a href="{{ url('/dashboard') }}" class="text-[#586B56] hover:text-[#142318] shrink-0">Admin</a>
                        <span class="text-[#586B56] shrink-0">/</span>
                        <span class="text-[#142318] font-bold truncate">{{ $displayBreadcrumb }}</span>
                    </nav>
                </div>

                <!-- Kanan: Switcher ID / EN & Badge Akses admin -->
                <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                    <div class="flex items-center bg-[#EDE9D9] border border-[#D8D6C4] rounded-md px-2 sm:px-2.5 py-1 text-[11px] font-semibold">
                        <a href="{{ Route::has('lang.switch') ? route('lang.switch', 'id') : '#' }}"
                           class="{{ app()->getLocale() === 'id' ? 'text-[#142318] font-bold' : 'text-[#586B56] hover:text-[#142318]' }}">ID</a>
                        <span class="mx-1 text-[#D8D6C4]">/</span>
                        <a href="{{ Route::has('lang.switch') ? route('lang.switch', 'en') : '#' }}"
                           class="{{ app()->getLocale() === 'en' ? 'text-[#142318] font-bold' : 'text-[#586B56] hover:text-[#142318]' }}">EN</a>
                    </div>

                    <span class="px-2.5 sm:px-3 py-1 rounded-md bg-[#E6E8D6] border border-[#D8D6C4] text-[10px] sm:text-[11px] font-medium text-[#263B2C] whitespace-nowrap">
                        {{ $isEn ? 'Admin access' : 'Akses admin' }}
                    </span>
                </div>
            </header>

            <!-- Isi Halaman Admin -->
            <main class="flex-1 px-4 sm:px-8 py-7 max-w-6xl w-full">
                {{ $slot }}
            </main>

        </div>
    </div>

</body>
</html>