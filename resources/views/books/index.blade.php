<x-layout :title="(app()->getLocale() === 'en' ? 'Book Catalog' : 'Katalog Buku') . ' — RuangBaca'">

    @php
        $isEn = app()->getLocale() === 'en';
        $desiredOrder = ['Fiksi', 'Nonfiksi', 'Pengembangan diri', 'Anak', 'Sejarah'];
        $categoryEnMap = [
            'fiksi' => 'Fiction',
            'nonfiksi' => 'Non-fiction',
            'pengembangan diri' => 'Self-improvement',
            'anak' => 'Children',
            'sejarah' => 'History',
        ];
        $allCategories = ($categories ?? \App\Models\Category::all())
            ->sortBy(function ($cat) use ($desiredOrder) {
                $pos = array_search($cat->name, $desiredOrder, true);
                return $pos === false ? 999 : $pos;
            })
            ->values();
    @endphp

    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-16">
        <!-- Header Katalog -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
            <div>
                <span class="block text-[10px] font-bold uppercase tracking-[0.14em] text-[#586B56] mb-1.5">
                    {{ $isEn ? 'OUR COLLECTION' : 'KOLEKSI KAMI' }}
                </span>
                <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#263B2C] tracking-tight">
                    {{ $isEn ? 'Book Catalog' : 'Katalog Buku' }}
                </h1>
                <p class="text-xs sm:text-sm text-[#586B56] mt-1">
                    {{ $isEn ? 'Explore curated titles across fiction, history, and self-development.' : 'Jelajahi koleksi pilihan mulai dari fiksi, sejarah, hingga pengembangan diri.' }}
                </p>
            </div>

            <span class="text-xs font-semibold text-[#586B56]">
                {{ $books->count() }} {{ $isEn ? 'titles available' : 'judul tersedia' }}
            </span>
        </div>

        <!-- Filter Kategori & Pencarian -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8 pb-5 border-b border-[#E5E2D3]">
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('books.index') }}"
                   class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition
                   {{ !request('category') ? 'bg-[#24533D] text-white' : 'bg-[#EFECE0] text-[#263B2C] hover:bg-[#E2DEC9]' }}">
                    {{ $isEn ? 'All' : 'Semua' }}
                </a>
                @foreach($allCategories as $cat)
                    @php
                        $catLabel = $isEn
                            ? ($categoryEnMap[strtolower(trim($cat->name))] ?? $cat->name)
                            : $cat->name;
                    @endphp
                    <a href="{{ route('books.index', ['category' => $cat->id]) }}"
                       class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition
                       {{ (string) request('category') === (string) $cat->id ? 'bg-[#24533D] text-white' : 'bg-[#EFECE0] text-[#263B2C] hover:bg-[#E2DEC9]' }}">
                        {{ $catLabel }}
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('books.index') }}" class="w-full sm:w-64 relative">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="{{ $isEn ? 'Search title or author...' : 'Cari judul atau penulis...' }}"
                       class="w-full pl-3.5 pr-8 py-2 text-xs bg-white border border-[#D8D6C4] rounded-lg text-[#263B2C] placeholder:text-[#59685A]/60 focus:outline-none focus:border-[#24533D]">
            </form>
        </div>

        <!-- Grid Kartu Buku -->
        @if($books->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($books as $book)
                    <x-book-card :book="$book" :index="$loop->index" />
                @endforeach
            </div>
        @else
            <div class="bg-[#FDFBF7] border border-[#D8D6C4] rounded-2xl p-12 text-center">
                <p class="font-serif text-lg font-bold text-[#263B2C]">
                    {{ $isEn ? 'No books match your search' : 'Buku tidak ditemukan' }}
                </p>
                <p class="text-xs text-[#586B56] mt-1">
                    {{ $isEn ? 'Try another keyword or reset the category filter.' : 'Coba kata kunci lain atau tampilkan semua kategori.' }}
                </p>
                <a href="{{ route('books.index') }}"
                   class="inline-block mt-4 bg-[#24533D] text-white text-xs font-semibold px-4 py-2 rounded-lg">
                    {{ $isEn ? 'Reset filter' : 'Tampilkan semua buku' }}
                </a>
            </div>
        @endif
    </section>

</x-layout>