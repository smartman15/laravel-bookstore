<x-layout :title="(app()->getLocale() === 'en' ? 'Home' : 'Beranda') . ' — RuangBaca'">

    @php
        $isEn = app()->getLocale() === 'en';
        $defaultGenres = [
            ['id' => 1, 'slug' => 'Fiksi', 'id_label' => 'Fiksi', 'en_label' => 'Fiction'],
            ['id' => 2, 'slug' => 'Nonfiksi', 'id_label' => 'Nonfiksi', 'en_label' => 'Non-fiction'],
            ['id' => 3, 'slug' => 'Pengembangan diri', 'id_label' => 'Pengembangan diri', 'en_label' => 'Self-improvement'],
            ['id' => 4, 'slug' => 'Anak', 'id_label' => 'Anak', 'en_label' => 'Children'],
            ['id' => 5, 'slug' => 'Sejarah', 'id_label' => 'Sejarah', 'en_label' => 'History'],
        ];

        $fallbackEditorBooks = [
            (object)['id' => 1, 'code' => '01', 'title' => 'Di Antara Jeda', 'author' => 'Nara Wicaksana', 'category' => 'FIKSI', 'price' => 129000, 'cover' => null, 'theme' => 'plum'],
            (object)['id' => 2, 'code' => '02', 'title' => 'Kota Setelah Hujan', 'author' => 'Rani Prameswari', 'category' => 'FIKSI', 'price' => 112000, 'cover' => null, 'theme' => 'forest'],
            (object)['id' => 3, 'code' => '03', 'title' => 'Seni Memulai Lagi', 'author' => 'Aditya Sasmita', 'category' => 'PENGEMBANGAN DIRI', 'price' => 145000, 'cover' => null, 'theme' => 'amber'],
            (object)['id' => 4, 'code' => '04', 'title' => 'Atlas Rasa Nusantara', 'author' => 'Mira Larasati', 'category' => 'NONFIKSI', 'price' => 189000, 'cover' => null, 'theme' => 'terracotta'],
        ];

        $editorBooks = (isset($featuredBooks) && count($featuredBooks) > 0)
            ? $featuredBooks->take(4)
            : ((isset($books) && count($books) > 0) ? $books->take(4) : collect($fallbackEditorBooks));
    @endphp

    <!-- 1. HERO SECTION -->
    <section class="bg-[#DFD8BF] border-b border-[#D8D6C4] overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Kiri: Teks & CTA -->
                <div class="lg:col-span-6 space-y-6">
                    <div class="flex items-center gap-2.5 text-[10px] font-bold uppercase tracking-[0.16em] text-[#586B56]">
                        <span class="w-4 h-[1px] bg-[#586B56]"></span>
                        <span>{{ $isEn ? 'INDEPENDENT BOOKSTORE' : 'TOKO BUKU INDEPENDEN' }}</span>
                    </div>

                    <h1 class="font-serif text-4xl sm:text-5xl lg:text-[52px] font-bold text-[#263B2C] leading-[1.12] tracking-tight">
                        {{ $isEn ? 'A new world on' : 'Dunia baru di' }}
                        <span class="block italic font-bold text-[#24533D]">
                            {{ $isEn ? 'every page' : 'setiap halaman' }}
                        </span>
                    </h1>

                    <p class="text-xs sm:text-sm text-[#586B56] leading-relaxed max-w-md">
                        {{ $isEn
                            ? 'Discover Indonesian novels, non-fiction reads, and children\'s books handpicked by the RuangBaca team'
                            : 'Temukan novel Indonesia, bacaan nonfiksi, dan buku anak yang dipilih langsung oleh tim RuangBaca' }}
                    </p>

                    <div class="pt-1 flex flex-wrap items-center gap-4">
                        <a href="{{ url('/books') }}"
                           class="inline-flex items-center gap-2 bg-[#E5C267] hover:bg-[#dcb552] text-[#263B2C] text-xs font-semibold px-4 py-2.5 rounded-md shadow-xs transition">
                            <span>{{ $isEn ? 'Explore catalog' : 'Jelajahi katalog' }}</span>
                            <span>&rarr;</span>
                        </a>

                        <a href="#pilihan-editor"
                           class="inline-flex items-center gap-1.5 text-xs font-medium text-[#263B2C] hover:text-[#24533D] transition">
                            <span>{{ $isEn ? 'See editor\'s picks' : 'Lihat pilihan editor' }}</span>
                            <span>&darr;</span>
                        </a>
                    </div>
                </div>

                <!-- Kanan: Tumpukan 3 Buku Presisi Seperti Figma -->
                <div class="lg:col-span-6 flex flex-col items-center lg:items-end">
                    <div class="relative w-[340px] sm:w-[420px] h-[290px] sm:h-[320px]">

                        <!-- Ornamen Bintang Kiri -->
                        <svg class="w-3.5 h-3.5 text-[#24533D] absolute left-2 sm:left-4 top-[54%] z-30" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z"/>
                        </svg>

                        <!-- Ornamen Bintang Kanan -->
                        <svg class="w-5 h-5 text-[#24533D] absolute right-4 sm:right-6 top-11 z-30" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z"/>
                        </svg>

                        <!-- Buku 2 (Kiri Belakang, Miring -12deg): Kota Setelah Hujan -->
                        <a href="{{ url('/books') }}"
                           class="group absolute left-6 sm:left-9 top-9 w-[148px] sm:w-[165px] h-[210px] sm:h-[235px] bg-[#244434] text-white rounded-[3px] shadow-[0_14px_28px_rgba(20,35,24,0.28)] p-4 flex flex-col justify-between -rotate-12 origin-bottom-right hover:-translate-y-1.5 transition duration-300 z-10 overflow-hidden">
                            <div>
                                <span class="block text-[7px] uppercase tracking-widest text-[#B7C9AC]">RUANGBACA / 02</span>
                                <h3 class="font-serif text-[13px] sm:text-sm font-bold leading-snug mt-2">Kota Setelah<br>Hujan</h3>
                            </div>
                            <div class="my-auto flex items-end justify-center gap-1.5 opacity-85">
                                <span class="w-[1.5px] h-10 bg-[#B7C9AC] rotate-12"></span>
                                <span class="w-[1.5px] h-12 bg-[#E5C267] rotate-12"></span>
                                <span class="w-[1.5px] h-9 bg-[#B7C9AC] rotate-12"></span>
                                <span class="w-[1.5px] h-12 bg-[#B7C9AC] rotate-12"></span>
                                <span class="w-[1.5px] h-10 bg-[#E5C267] rotate-12"></span>
                            </div>
                            <span class="text-[7px] uppercase tracking-wider text-[#D8D6C4] border-t border-white/15 pt-1.5">RANI PRAMESWARI</span>
                        </a>

                        <!-- Buku 3 (Kanan Belakang, Miring +12deg): Seni Memulai Lagi -->
                        <a href="{{ url('/books') }}"
                           class="group absolute right-6 sm:right-9 top-10 w-[148px] sm:w-[165px] h-[210px] sm:h-[235px] bg-[#E5C267] text-[#263B2C] rounded-[3px] shadow-[0_14px_28px_rgba(20,35,24,0.22)] p-4 flex flex-col justify-between rotate-12 origin-bottom-left hover:-translate-y-1.5 transition duration-300 z-10 overflow-hidden">
                            <div>
                                <span class="block text-[7px] uppercase tracking-widest text-[#586B56]">RUANGBACA / 03</span>
                                <h3 class="font-serif text-[13px] sm:text-sm font-bold leading-snug mt-2">Seni Memulai<br>Lagi</h3>
                            </div>
                            <div class="my-auto flex items-center justify-center">
                                <div class="w-16 h-16 rounded-full border border-[#263B2C]/30 flex items-center justify-center">
                                    <div class="w-10 h-10 rounded-full border border-[#263B2C]/40"></div>
                                </div>
                            </div>
                            <span class="text-[7px] uppercase tracking-wider text-[#263B2C]/80 border-t border-[#263B2C]/15 pt-1.5">ADITYA SASMITA</span>
                        </a>

                        <!-- Buku 1 (Tengah Depan Utama, Tegak): Di Antara Jeda -->
                        <a href="{{ url('/books') }}"
                           class="group absolute left-1/2 -translate-x-1/2 top-2 w-[178px] sm:w-[200px] h-[258px] sm:h-[288px] bg-[#4A2525] text-white rounded-[4px] shadow-[0_22px_38px_rgba(20,35,24,0.34)] p-5 flex flex-col justify-between -rotate-2 hover:scale-[1.03] transition duration-300 z-20 overflow-hidden">
                            <div>
                                <span class="block text-[8px] uppercase tracking-widest text-[#E8D0C8]/80">RUANGBACA / 01</span>
                                <h3 class="font-serif text-lg sm:text-xl font-bold leading-snug mt-3">Di Antara<br>Jeda</h3>
                            </div>
                            <div class="relative h-24 w-full flex items-end justify-center overflow-hidden my-1">
                                <div class="w-32 h-32 rounded-full border border-[#E5C267]/50 translate-y-14 flex items-center justify-center">
                                    <div class="w-24 h-24 rounded-full bg-[#C98A63]/35 border border-[#E8D0C8]/40"></div>
                                </div>
                            </div>
                            <div class="border-t border-white/20 pt-2">
                                <span class="block text-[8px] uppercase tracking-widest text-[#E8D0C8]">NARA WICAKSANA</span>
                            </div>
                        </a>
                    </div>

                    <!-- Label Bawah Tumpukan Buku -->
                    <div class="w-[340px] sm:w-[420px] text-right pr-6 sm:pr-9 mt-2">
                        <span class="text-[9px] font-bold uppercase tracking-[0.16em] text-[#586B56]">
                            01 / {{ $isEn ? 'EDITOR\'S PICKS' : 'PILIHAN EDITOR' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. JELAJAHI GENRE (Tanpa garis pemisah bawah) -->
    <section>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-4">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <h2 class="font-serif text-xl sm:text-2xl font-bold text-[#263B2C] tracking-tight">
                    {{ $isEn ? 'Browse genres' : 'Jelajahi genre' }}
                </h2>

                <div class="flex items-center gap-2 overflow-x-auto pb-1">
                    <a href="{{ url('/books') }}"
                       class="px-3.5 py-1.5 rounded-md text-xs font-medium whitespace-nowrap transition bg-[#24533D] text-white border border-[#24533D]">
                        {{ $isEn ? 'All books' : 'Semua buku' }}
                    </a>

                    @if(isset($categories) && count($categories) > 0)
                        @foreach($categories as $category)
                            <a href="{{ url('/books?category=' . $category->id) }}"
                               class="px-3.5 py-1.5 rounded-md text-xs font-medium whitespace-nowrap transition bg-transparent border border-[#D8D6C4] text-[#24533D] hover:bg-[#EDE9D9]/60">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    @else
                        @foreach($defaultGenres as $genre)
                            <a href="{{ url('/books?category=' . $genre['id']) }}"
                               class="px-3.5 py-1.5 rounded-md text-xs font-medium whitespace-nowrap transition bg-transparent border border-[#D8D6C4] text-[#24533D] hover:bg-[#EDE9D9]/60">
                                {{ $isEn ? $genre['en_label'] : $genre['id_label'] }}
                            </a>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- 3. PILIHAN EDITOR -->
    <section id="pilihan-editor" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-12">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-7">
            <div>
                <span class="block text-[10px] font-bold uppercase tracking-[0.14em] text-[#586B56] mb-1.5">
                    {{ $isEn ? 'RUANGBACA COLLECTION' : 'KOLEKSI RUANGBACA' }}
                </span>
                <h2 class="font-serif text-2xl sm:text-3xl font-bold text-[#263B2C] tracking-tight">
                    {{ $isEn ? 'Editor\'s picks' : 'Pilihan editor' }}
                </h2>
                <p class="text-xs sm:text-sm text-[#586B56] mt-1">
                    {{ $isEn
                        ? 'Four books that will make you want to read one more page.'
                        : 'Empat buku yang akan membuatmu ingin membaca satu halaman lagi.' }}
                </p>
            </div>

            <a href="{{ url('/books') }}"
               class="inline-flex items-center gap-1.5 text-xs font-medium text-[#24533D] bg-transparent border border-[#D8D6C4] hover:bg-[#EDE9D9]/60 px-3.5 py-2 rounded-md transition self-start sm:self-auto">
                <span>{{ $isEn ? 'View all books' : 'Lihat semua buku' }}</span>
                <span>&rarr;</span>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($editorBooks as $index => $book)
                <x-book-card :book="$book" :index="$index" />
            @endforeach
        </div>
    </section>

    <!-- 4. NEWSLETTER BANNER -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-2 pb-6">
        <div class="bg-[#C9DBC6] border border-[#b8ceb5] rounded-xl px-6 py-8 sm:px-10 sm:py-9 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="space-y-1.5">
                <span class="block text-[10px] font-bold uppercase tracking-[0.14em] text-[#24533D]">
                    {{ $isEn ? 'RUANGBACA LETTER' : 'SURAT RUANGBACA' }}
                </span>
                <h2 class="font-serif text-xl sm:text-2xl font-bold text-[#263B2C] tracking-tight">
                    {{ $isEn ? 'Good reads, straight to your inbox' : 'Bacaan bagus, langsung ke kotak masukmu' }}
                </h2>
                <p class="text-xs text-[#586B56]">
                    {{ $isEn
                        ? 'Get monthly book recommendations and event updates'
                        : 'Dapatkan rekomendasi buku dan kabar acara sebulan sekali' }}
                </p>
            </div>

            <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Terima kasih telah berlangganan Surat RuangBaca!');"
                  class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full lg:w-auto">
                @csrf
                <input type="email" name="email" required
                       placeholder="{{ $isEn ? 'Your email address' : 'Alamat email kamu' }}"
                       class="w-full sm:w-64 px-3.5 py-2 text-xs bg-[#FAF7F0] border border-[#D8D6C4] rounded-md text-[#263B2C] placeholder:text-[#59685A]/80 focus:outline-none focus:border-[#24533D]">
                <button type="submit"
                        class="inline-flex items-center justify-center gap-1.5 bg-[#24533D] hover:bg-[#263B2C] text-white text-xs font-semibold px-4 py-2 rounded-md transition shrink-0">
                    <span>{{ $isEn ? 'Subscribe' : 'Daftar' }}</span>
                    <span>&rarr;</span>
                </button>
            </form>
        </div>
    </section>

</x-layout>