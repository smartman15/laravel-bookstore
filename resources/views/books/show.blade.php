<x-layout :title="$book->title . ' — RuangBaca'">

    @php
        $isEn = app()->getLocale() === 'en';
        $dbReviews = $book->reviews ?? collect();
        $isDummyReviews = $dbReviews->isEmpty();

        $reviews = $isDummyReviews ? collect([
            (object) [
                'id' => null,
                'user_id' => null,
                'rating' => 5,
                'user' => (object) ['name' => 'Alya Putri'],
                'date_label' => '12 Mei 2026',
                'comment' => $isEn
                    ? 'A warm story that feels close to everyday life. Hard to put down.'
                    : 'Cerita yang hangat dan dekat dengan keseharian. Sulit berhenti membaca.',
            ],
            (object) [
                'id' => null,
                'user_id' => null,
                'rating' => 5,
                'user' => (object) ['name' => 'Rizky Ananta'],
                'date_label' => '8 Mei 2026',
                'comment' => $isEn
                    ? 'Beautifully written, with a family story that feels honest and heartfelt.'
                    : 'Bahasanya indah, dengan kisah keluarga yang terasa jujur.',
            ],
            (object) [
                'id' => null,
                'user_id' => null,
                'rating' => 4,
                'user' => (object) ['name' => 'Nadia Maharani'],
                'date_label' => '2 Mei 2026',
                'comment' => $isEn
                    ? 'The pacing feels calm and reflective, perfect for weekend reading.'
                    : 'Alurnya tenang dan reflektif, pas sekali dibaca di akhir pekan.',
            ],
            (object) [
                'id' => null,
                'user_id' => null,
                'rating' => 5,
                'user' => (object) ['name' => 'Bagas Pratama'],
                'date_label' => '27 Apr 2026',
                'comment' => $isEn
                    ? 'Well-printed edition with comfortable typography and memorable characters.'
                    : 'Kualitas cetaknya rapi, nyaman dibaca, dan karakternya mudah diingat.',
            ],
        ]) : $dbReviews;

        $reviewCount = $isDummyReviews ? 42 : $reviews->count();
        $avgRating = $isDummyReviews ? '4,8' : number_format($reviews->avg('rating'), 1, ',', '.');
        $stock = (int) ($book->stock ?? 0);

        $effectiveIndex = max(0, ($book->id ?? 1) - 1);
        $coverBackdrops = ['#D8D6C4', '#C9DBC6', '#E5DCBE', '#E8D0C8'];
        $backdrop = $coverBackdrops[$effectiveIndex % count($coverBackdrops)];

        $authorName = is_object($book->author) ? $book->author->name : ($book->author ?? '—');
        $rawCategoryName = is_object($book->category) ? $book->category->name : ($book->category ?? 'UMUM');

        $categoryEnMap = [
            'fiksi' => 'Fiction',
            'nonfiksi' => 'Non-fiction',
            'pengembangan diri' => 'Self-improvement',
            'anak' => 'Children',
            'sejarah' => 'History',
        ];
        $displayCategory = $isEn
            ? ($categoryEnMap[strtolower(trim($rawCategoryName))] ?? $rawCategoryName)
            : $rawCategoryName;

        $codeNumber = $book->code ?? str_pad($effectiveIndex + 1, 2, '0', STR_PAD_LEFT);
        $theme = $book->theme ?? ['plum', 'forest', 'amber', 'terracotta'][$effectiveIndex % 4];
    @endphp

    <!-- Section Atas: Breadcrumb, Sampul Besar & Info Utama Buku -->
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-12">
        <!-- Breadcrumb -->
        <nav class="text-[11px] text-[#586B56] mb-6 flex items-center gap-1.5 flex-wrap">
            <a href="{{ url('/') }}" class="hover:text-[#24533D] transition">{{ $isEn ? 'Home' : 'Beranda' }}</a>
            <span>/</span>
            <a href="{{ route('books.index') }}" class="hover:text-[#24533D] transition">{{ $isEn ? 'Catalog' : 'Katalog' }}</a>
            <span>/</span>
            <span class="font-semibold text-[#263B2C]">{{ $book->title }}</span>
        </nav>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 lg:gap-12 items-start">
            <!-- Kolom Kiri: Kartu Sampul Depan -->
            <div style="background-color: {{ $backdrop }};"
                 class="md:col-span-5 border border-[#D8D6C4] rounded-2xl p-8 sm:p-10 flex flex-col items-center">

                @if(!empty($book->cover))
                    <div class="w-full max-w-[230px] aspect-[2/3] rounded-md shadow-[0_14px_28px_rgba(20,35,24,0.22)] overflow-hidden">
                        <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                    </div>
                @elseif($theme === 'forest')
                    <div class="w-full max-w-[230px] aspect-[2/3] bg-[#244434] text-white rounded-md shadow-[0_14px_28px_rgba(20,35,24,0.22)] p-5 flex flex-col justify-between">
                        <div>
                            <span class="block text-[7px] font-bold uppercase tracking-[0.18em] text-[#B7C9AC]">RUANGBACA / {{ $codeNumber }}</span>
                            <h2 class="font-serif text-xl sm:text-2xl font-bold leading-tight mt-2">{{ $book->title }}</h2>
                        </div>
                        <div class="flex items-end justify-center gap-2 opacity-85 my-auto py-4">
                            <span class="w-[1.5px] h-12 bg-[#B7C9AC] rotate-12"></span>
                            <span class="w-[1.5px] h-16 bg-[#E5C267] rotate-12"></span>
                            <span class="w-[1.5px] h-10 bg-[#B7C9AC] rotate-12"></span>
                            <span class="w-[1.5px] h-14 bg-[#B7C9AC] rotate-12"></span>
                        </div>
                        <span class="text-[7px] font-bold uppercase tracking-[0.15em] text-[#D8D6C4] border-t border-white/15 pt-2 truncate">{{ $authorName }}</span>
                    </div>
                @elseif($theme === 'amber')
                    <div class="w-full max-w-[230px] aspect-[2/3] bg-[#E5C267] text-[#263B2C] rounded-md shadow-[0_14px_28px_rgba(20,35,24,0.18)] p-5 flex flex-col justify-between">
                        <div>
                            <span class="block text-[7px] font-bold uppercase tracking-[0.18em] text-[#586B56]">RUANGBACA / {{ $codeNumber }}</span>
                            <h2 class="font-serif text-xl sm:text-2xl font-bold leading-tight mt-2">{{ $book->title }}</h2>
                        </div>
                        <div class="flex items-center justify-center my-auto py-4">
                            <div class="w-20 h-20 rounded-full border border-[#263B2C]/30 flex items-center justify-center">
                                <div class="w-12 h-12 rounded-full border border-[#263B2C]/40"></div>
                            </div>
                        </div>
                        <span class="text-[7px] font-bold uppercase tracking-[0.15em] text-[#263B2C]/80 border-t border-[#263B2C]/15 pt-2 truncate">{{ $authorName }}</span>
                    </div>
                @elseif($theme === 'terracotta')
                    <div class="w-full max-w-[230px] aspect-[2/3] bg-[#D99B78] text-[#263B2C] rounded-md shadow-[0_14px_28px_rgba(20,35,24,0.18)] p-5 flex flex-col justify-between">
                        <div>
                            <span class="block text-[7px] font-bold uppercase tracking-[0.18em] text-[#4A2525]/80">RUANGBACA / {{ $codeNumber }}</span>
                            <h2 class="font-serif text-xl sm:text-2xl font-bold leading-tight mt-2">{{ $book->title }}</h2>
                        </div>
                        <div class="flex items-center justify-center gap-2.5 opacity-85 my-auto py-4">
                            <span class="w-5 h-5 rounded-full bg-[#4A2525]"></span>
                            <span class="w-7 h-4 rounded-full bg-[#8B3E2F] rotate-45"></span>
                            <span class="w-4 h-4 rounded-full bg-[#24533D]"></span>
                        </div>
                        <span class="text-[7px] font-bold uppercase tracking-[0.15em] text-[#263B2C]/80 border-t border-[#263B2C]/15 pt-2 truncate">{{ $authorName }}</span>
                    </div>
                @else
                    <!-- Default: Plum -->
                    <div class="w-full max-w-[230px] aspect-[2/3] bg-[#4A2525] text-white rounded-md shadow-[0_14px_28px_rgba(20,35,24,0.22)] p-5 flex flex-col justify-between overflow-hidden">
                        <div>
                            <span class="block text-[7px] font-bold uppercase tracking-[0.18em] text-[#E8D0C8]/80">RUANGBACA / {{ $codeNumber }}</span>
                            <h2 class="font-serif text-xl sm:text-2xl font-bold leading-tight mt-2">{{ $book->title }}</h2>
                        </div>
                        <div class="h-24 flex items-end justify-center overflow-hidden my-auto">
                            <div class="w-36 h-36 rounded-full border border-[#E5C267]/50 translate-y-16 flex items-center justify-center">
                                <div class="w-24 h-24 rounded-full bg-[#C98A63]/35 border border-[#E8D0C8]/40"></div>
                            </div>
                        </div>
                        <span class="text-[7px] font-bold uppercase tracking-[0.15em] text-[#E8D0C8] border-t border-white/15 pt-2 truncate">{{ $authorName }}</span>
                    </div>
                @endif

                <span class="block text-[9px] font-bold uppercase tracking-[0.16em] text-[#586B56] mt-5">
                    {{ $isEn ? 'FRONT COVER' : 'SAMPUL DEPAN' }}
                </span>
            </div>

            <!-- Kolom Kanan: Detail Judul, Penulis, Harga, Stok, Tombol Keranjang -->
            <div class="md:col-span-7 pt-1">
                <span class="block text-[10px] font-bold uppercase tracking-[0.14em] text-[#586B56] mb-2">
                    {{ $isEn ? "EDITOR'S PICK" : 'PILIHAN EDITOR' }} / {{ strtoupper($displayCategory) }}
                </span>

                <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#263B2C] leading-tight tracking-tight">
                    {{ $book->title }}
                </h1>

                <p class="text-xs sm:text-sm text-[#586B56] mt-1.5">
                    {{ $isEn ? 'by' : 'oleh' }} <span class="font-medium text-[#263B2C]">{{ $authorName }}</span>
                </p>

                <!-- Rating Singkat -->
                <div class="flex items-center gap-1.5 text-xs text-[#263B2C] mt-3">
                    <span class="text-[#263B2C]">&#9733;</span>
                    <span class="font-bold">{{ $avgRating }}</span>
                    <span class="text-[#586B56]">&middot; {{ $reviewCount }} {{ $isEn ? 'reviews' : 'ulasan' }}</span>
                </div>

                <!-- Harga & Stok -->
                <div class="flex items-baseline gap-3 mt-6">
                    <span class="font-serif text-2xl sm:text-3xl font-bold text-[#263B2C]">
                        Rp{{ number_format((float) $book->price, 0, ',', '.') }}
                    </span>
                    <span class="text-xs text-[#586B56]">
                        @if($stock > 0)
                            {{ $isEn ? 'In stock' : 'Stok tersedia' }} &middot; {{ $stock }} {{ $isEn ? 'books' : 'buku' }}
                        @else
                            <span class="text-red-600 font-semibold">{{ $isEn ? 'Out of stock' : 'Stok habis' }}</span>
                        @endif
                    </span>
                </div>

                <!-- Kontrol Jumlah & Tombol Tambah ke Keranjang -->
                @if($stock > 0)
                    <form method="POST" action="{{ route('cart.store', $book) }}" class="flex flex-wrap items-center gap-3 mt-7">
                        @csrf
                        <div class="inline-flex items-center border border-[#D8D6C4] bg-white rounded-lg overflow-hidden">
                            <button type="button"
                                onclick="const el=document.getElementById('book-qty'); if(parseInt(el.value)>1) el.value = parseInt(el.value)-1;"
                                class="px-3 py-2 text-xs font-bold text-[#263B2C] hover:bg-[#F5F1E6] transition">
                                &minus;
                            </button>
                            <input id="book-qty" type="number" name="quantity" value="1" min="1" max="{{ max(1, $stock) }}"
                                class="w-10 text-center text-xs font-semibold text-[#263B2C] border-0 focus:ring-0 bg-transparent [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                            <button type="button"
                                onclick="const el=document.getElementById('book-qty'); if(parseInt(el.value)<{{ max(1, $stock) }}) el.value = parseInt(el.value)+1;"
                                class="px-3 py-2 text-xs font-bold text-[#263B2C] hover:bg-[#F5F1E6] transition">
                                +
                            </button>
                        </div>

                        <button type="submit"
                            class="inline-flex items-center gap-2 bg-[#24533D] hover:bg-[#142318] text-white text-xs font-semibold px-5 py-2.5 rounded-lg transition">
                            <span>{{ $isEn ? 'Add to cart' : 'Tambah ke keranjang' }}</span>
                            <span>&rarr;</span>
                        </button>
                    </form>
                @else
                    <div class="mt-7">
                        <button type="button" disabled
                            class="inline-flex items-center gap-2 bg-[#D8D6C4] text-[#586B56] text-xs font-semibold px-5 py-2.5 rounded-lg cursor-not-allowed">
                            {{ $isEn ? 'Out of stock' : 'Stok habis' }}
                        </button>
                    </div>
                @endif

                <p class="text-[11px] text-[#586B56] mt-4">
                    {{ $isEn ? 'Paperback' : 'Sampul lunak' }} &middot; {{ $book->pages ?? '264' }} {{ $isEn ? 'pages' : 'halaman' }} &middot; {{ $isEn ? 'Indonesian' : 'Bahasa Indonesia' }}
                </p>
            </div>
        </div>
    </section>

    <!-- Section Tengah: Tentang Buku & Kartu Edisi Cetak -->
    <section class="border-t border-[#E5E2D3] bg-[#F7F4EA]/60">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Sinopsis Lengkap -->
                <div class="lg:col-span-7">
                    <h2 class="font-serif text-2xl font-bold text-[#263B2C] mb-4">
                        {{ $isEn ? 'About the book' : 'Tentang buku' }}
                    </h2>

                    @php
                        $enDescriptions = [
                            'Di Antara Jeda' => "An intimate reflection on quiet moments between life's turning points. Following characters navigating loss, memory, and quiet resilience in a bustling city, Nara Wicaksana crafts a tender story about finding meaning in stillness.",
                            'Kota Setelah Hujan' => "When a sudden downpour reshapes the rhythm of a coastal town, two estranged acquaintances cross paths in an old neighborhood bookshop. A contemplative novel about second chances, urban solitude, and unspoken histories.",
                            'Seni Memulai Lagi' => "A practical and compassionate guide to rebuilding routines, clarity, and creative momentum after burnout or major life transitions. Written with grounded exercises for everyday reflection.",
                            'Atlas Rasa Nusantara' => "A richly illustrated culinary and cultural journey tracing spice routes, heirloom recipes, and regional cooking traditions across the Indonesian archipelago.",
                        ];

                        $displayDescription = ($isEn && isset($enDescriptions[$book->title]))
                            ? $enDescriptions[$book->title]
                            : $book->description;
                    @endphp

                    <div class="text-xs sm:text-sm text-[#586B56] leading-relaxed space-y-4">
                        @if(!empty($displayDescription))
                            {!! nl2br(e($displayDescription)) !!}
                        @else
                            <p>{{ $isEn ? 'No description available for this book yet.' : 'Belum ada deskripsi lengkap untuk buku ini.' }}</p>
                        @endif
                    </div>
                </div>

                <!-- Kartu Edisi Cetak -->
                <div class="lg:col-span-5 bg-[#EFECE0] border border-[#D8D6C4] rounded-2xl p-6">
                    <h3 class="font-serif text-base font-bold text-[#263B2C] mb-4">
                        {{ $isEn ? 'Print edition' : 'Edisi cetak' }}
                    </h3>

                    <dl class="divide-y divide-[#DFDCCB] text-xs">
                        <div class="py-2.5 flex items-center justify-between">
                            <dt class="text-[#586B56]">{{ $isEn ? 'Publisher' : 'Penerbit' }}</dt>
                            <dd class="font-semibold text-[#263B2C]">{{ $book->publisher ?? 'Ruang Aksara' }}</dd>
                        </div>
                        <div class="py-2.5 flex items-center justify-between">
                            <dt class="text-[#586B56]">{{ $isEn ? 'Publication year' : 'Tahun terbit' }}</dt>
                            <dd class="font-semibold text-[#263B2C]">{{ $book->published_year ?? ($book->created_at?->format('Y') ?? '2025') }}</dd>
                        </div>
                        <div class="py-2.5 flex items-center justify-between">
                            <dt class="text-[#586B56]">{{ $isEn ? 'Page count' : 'Jumlah halaman' }}</dt>
                            <dd class="font-semibold text-[#263B2C]">{{ $book->pages ?? '264' }} {{ $isEn ? 'pages' : 'halaman' }}</dd>
                        </div>
                        <div class="py-2.5 flex items-center justify-between">
                            <dt class="text-[#586B56]">{{ $isEn ? 'Language' : 'Bahasa' }}</dt>
                            <dd class="font-semibold text-[#263B2C]">{{ $isEn ? 'Indonesian' : 'Indonesia' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Bawah: Ulasan Pembaca & Form Tulis Ulasan -->
    <section id="ulasan-pembaca" class="border-t border-[#E5E2D3]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <!-- Header Ulasan -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                <div>
                    <h2 class="font-serif text-2xl font-bold text-[#263B2C]">
                        {{ $isEn ? 'Reader reviews' : 'Ulasan pembaca' }}
                    </h2>
                    <p class="text-xs text-[#586B56] mt-1">
                        <span class="text-[#263B2C]">&#9733;</span>
                        <strong class="text-[#263B2C]">{{ $avgRating }} {{ $isEn ? 'out of 5' : 'dari 5' }}</strong>
                        &middot; {{ $reviewCount }} {{ $isEn ? 'reviews' : 'ulasan' }}
                    </p>
                </div>

                @if($reviews->count() > 2)
                    <button type="button"
                            id="toggle-reviews-btn"
                            onclick="
                                const extras = document.querySelectorAll('.extra-review-card');
                                const isHidden = extras[0]?.classList.contains('hidden');
                                extras.forEach(el => el.classList.toggle('hidden'));
                                this.querySelector('span:first-child').textContent = isHidden
                                    ? '{{ $isEn ? 'Show fewer reviews' : 'Sembunyikan ulasan' }}'
                                    : '{{ $isEn ? 'See all reviews' : 'Lihat semua ulasan' }}';
                            "
                            class="inline-flex items-center gap-1.5 bg-[#24533D] hover:bg-[#142318] text-white text-xs font-semibold px-4 py-2 rounded-lg transition self-start sm:self-auto">
                        <span>{{ $isEn ? 'See all reviews' : 'Lihat semua ulasan' }}</span>
                        <span>&rarr;</span>
                    </button>
                @endif
            </div>

            <!-- Grid Kartu Ulasan -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                @foreach($reviews as $review)
                    <div class="{{ $loop->index >= 2 ? 'extra-review-card hidden' : '' }} bg-[#FDFBF7] border border-[#D8D6C4] rounded-xl p-5 flex flex-col justify-between">
                        <div>
                            <div class="text-xs text-[#263B2C] tracking-wider mb-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <span>{{ $i <= ($review->rating ?? 5) ? '★' : '☆' }}</span>
                                @endfor
                            </div>

                            <p class="text-xs font-bold text-[#263B2C]">
                                {{ $review->user->name ?? 'Pembaca' }}
                                <span class="font-normal text-[#586B56] ml-1">
                                    &middot; {{ $review->date_label ?? $review->created_at?->translatedFormat('d M Y') }}
                                </span>
                            </p>

                            <p class="text-xs text-[#586B56] mt-2 leading-relaxed">
                                {{ $review->comment }}
                            </p>
                        </div>

                        @if(!empty($review->id) && auth()->check() && (auth()->id() === $review->user_id || auth()->user()->role === 'admin'))
                            <div class="flex items-center gap-3 mt-4 pt-3 border-t border-[#EDE9D9] text-[11px] font-semibold">
                                @if(auth()->id() === $review->user_id)
                                    <a href="{{ route('reviews.edit', $review) }}" class="text-[#24533D] hover:underline">
                                        {{ $isEn ? 'Edit review' : 'Edit ulasan' }}
                                    </a>
                                @endif
                                <form method="POST" action="{{ route('reviews.destroy', $review) }}"
                                      onsubmit="return confirm('{{ $isEn ? 'Delete this review?' : 'Hapus ulasan ini?' }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-[#8E352E] hover:underline">
                                        {{ $isEn ? 'Delete review' : 'Hapus ulasan' }}
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <!-- Form Tulis Ulasan -->
            <div id="form-ulasan" class="bg-[#FDFBF7] border border-[#D8D6C4] rounded-2xl p-6">
                <h3 class="font-serif text-base font-bold text-[#263B2C]">
                    {{ $isEn ? 'Write your review' : 'Tulis ulasanmu' }}
                </h3>

                @auth
                    <form method="POST" action="{{ route('reviews.store', $book) }}" class="mt-3 space-y-4">
                        @csrf

                        <div>
                            <label class="block text-xs font-semibold text-[#263B2C] mb-1.5">
                                Rating <span class="text-red-600">*</span>
                            </label>
                            <div class="flex flex-wrap items-center gap-2">
                                @for($r = 5; $r >= 1; $r--)
                                    <label class="inline-flex items-center gap-1 text-xs text-[#263B2C] cursor-pointer bg-[#F5F1E6] px-2.5 py-1 rounded-md border border-[#D8D6C4] hover:border-[#24533D] shrink-0">
                                        <input type="radio" name="rating" value="{{ $r }}" {{ old('rating', 5) == $r ? 'checked' : '' }} class="text-[#24533D] focus:ring-[#24533D]">
                                        <span>{{ $r }} &#9733;</span>
                                    </label>
                                @endfor
                            </div>
                            @error('rating')
                                <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <textarea name="comment" rows="2" required
                                      placeholder="{{ $isEn ? 'Share your reading experience...' : 'Bagikan pengalaman membaca buku ini...' }}"
                                      class="w-full px-3.5 py-2.5 text-xs bg-white border border-[#D8D6C4] rounded-lg text-[#263B2C] placeholder:text-[#59685A]/60 focus:outline-none focus:border-[#24533D] transition">{{ old('comment') }}</textarea>
                            @error('comment')
                                <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <button type="submit"
                                    class="bg-[#24533D] hover:bg-[#142318] text-white text-xs font-semibold px-4 py-2 rounded-lg transition">
                                {{ $isEn ? 'Submit review' : 'Kirim ulasan' }}
                            </button>
                            <span class="text-[11px] text-[#586B56]">
                                {{ $isEn ? 'You can edit or delete your review anytime.' : 'Kamu dapat mengedit atau menghapus ulasanmu.' }}
                            </span>
                        </div>
                    </form>
                @else
                    <p class="text-xs text-[#586B56] mt-2">
                        {{ $isEn ? 'Please' : 'Silakan' }}
                        <a href="{{ route('login') }}" class="font-bold text-[#24533D] hover:underline">{{ $isEn ? 'sign in' : 'masuk' }}</a>
                        {{ $isEn ? 'to write a review.' : 'terlebih dahulu untuk menulis ulasan.' }}
                    </p>
                @endauth
            </div>
        </div>
    </section>

</x-layout>