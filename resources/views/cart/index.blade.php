<x-layout title="Keranjang Belanja — RuangBaca">

    @php
        $isEn = app()->getLocale() === 'en';
        $items = $cartItems ?? ($cart->items ?? collect());
        $totalQty = $items->sum('quantity');
        $subtotal = $items->sum(fn($item) => ($item->book->price ?? 0) * $item->quantity);
        $shipping = $items->isNotEmpty() ? 15000 : 0;
        $grandTotal = $subtotal + $shipping;

        $coverBackdrops = ['#D8D6C4', '#C9DBC6', '#E5DCBE', '#E8D0C8'];
    @endphp

    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-16">
        <!-- Breadcrumb -->
        <nav class="text-[11px] text-[#586B56] mb-4 flex items-center gap-1.5">
            <a href="{{ url('/') }}" class="hover:text-[#24533D] transition">{{ $isEn ? 'Home' : 'Beranda' }}</a>
            <span>/</span>
            <span class="font-semibold text-[#263B2C]">{{ $isEn ? 'Cart' : 'Keranjang' }}</span>
        </nav>

        <!-- Header -->
        <div class="mb-7">
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#263B2C] tracking-tight">
                {{ $isEn ? 'Shopping cart' : 'Keranjang belanja' }}
            </h1>
            <p class="text-xs sm:text-sm text-[#586B56] mt-1">
                {{ $totalQty }} {{ $isEn ? 'books in your cart.' : 'buku di keranjang kamu.' }}
            </p>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-[#D5E1CE] border border-[#B7C9AC] text-[#24533D] px-4 py-3 rounded-xl text-xs font-semibold flex items-center gap-2.5">
                <span>&#10003;</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-[#F3D8D6] border border-[#E5B8B4] text-[#8E352E] px-4 py-3 rounded-xl text-xs font-semibold">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
            <!-- Kolom Kiri: Daftar Buku di Keranjang -->
            <div class="lg:col-span-8 space-y-4">
                @forelse($items as $item)
                    @php
                        $book = $item->book;
                        $effectiveIndex = max(0, ($book->id ?? 1) - 1);
                        $backdrop = $coverBackdrops[$effectiveIndex % 4];
                        $theme = $book->theme ?? ['plum', 'forest', 'amber', 'terracotta'][$effectiveIndex % 4];
                        $codeNumber = $book->code ?? str_pad($effectiveIndex + 1, 2, '0', STR_PAD_LEFT);
                        $authorName = is_object($book->author) ? $book->author->name : ($book->author ?? '—');
                        $itemTotal = ($book->price ?? 0) * $item->quantity;
                    @endphp

                    <div class="bg-[#FDFBF7] border border-[#D8D6C4] rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <!-- Miniatur Sampul Buku -->
                            <a href="{{ route('books.show', $book) }}"
                               style="background-color: {{ $backdrop }};"
                               class="w-16 h-22 sm:w-20 sm:h-24 rounded-xl p-2 flex items-center justify-center shrink-0">
                                @if(!empty($book->cover))
                                    <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}"
                                         class="w-11 h-16 object-cover rounded shadow-xs">
                                @elseif($theme === 'forest')
                                    <div class="w-11 h-16 bg-[#244434] text-white rounded p-1.5 flex flex-col justify-between shadow-xs">
                                        <span class="text-[4px] uppercase tracking-wider text-[#B7C9AC]">{{ $codeNumber }}</span>
                                        <span class="font-serif text-[7px] font-bold leading-tight line-clamp-2">{{ $book->title }}</span>
                                        <span class="text-[3.5px] text-[#D8D6C4] truncate">{{ $authorName }}</span>
                                    </div>
                                @elseif($theme === 'amber')
                                    <div class="w-11 h-16 bg-[#E5C267] text-[#263B2C] rounded p-1.5 flex flex-col justify-between shadow-xs">
                                        <span class="text-[4px] uppercase tracking-wider text-[#586B56]">{{ $codeNumber }}</span>
                                        <span class="font-serif text-[7px] font-bold leading-tight line-clamp-2">{{ $book->title }}</span>
                                        <span class="text-[3.5px] text-[#263B2C]/80 truncate">{{ $authorName }}</span>
                                    </div>
                                @elseif($theme === 'terracotta')
                                    <div class="w-11 h-16 bg-[#D99B78] text-[#263B2C] rounded p-1.5 flex flex-col justify-between shadow-xs">
                                        <span class="text-[4px] uppercase tracking-wider text-[#4A2525]/80">{{ $codeNumber }}</span>
                                        <span class="font-serif text-[7px] font-bold leading-tight line-clamp-2">{{ $book->title }}</span>
                                        <span class="text-[3.5px] text-[#263B2C]/80 truncate">{{ $authorName }}</span>
                                    </div>
                                @else
                                    <div class="w-11 h-16 bg-[#4A2525] text-white rounded p-1.5 flex flex-col justify-between shadow-xs">
                                        <span class="text-[4px] uppercase tracking-wider text-[#E8D0C8]">{{ $codeNumber }}</span>
                                        <span class="font-serif text-[7px] font-bold leading-tight line-clamp-2">{{ $book->title }}</span>
                                        <span class="text-[3.5px] text-[#E8D0C8] truncate">{{ $authorName }}</span>
                                    </div>
                                @endif
                            </a>

                            <!-- Judul, Penulis & Format -->
                            <div>
                                <a href="{{ route('books.show', $book) }}"
                                   class="font-serif text-base sm:text-lg font-bold text-[#263B2C] hover:text-[#24533D] transition">
                                    {{ $book->title }}
                                </a>
                                <p class="text-xs text-[#586B56] mt-0.5">{{ $authorName }}</p>
                                <p class="text-[11px] text-[#586B56] mt-0.5">{{ $isEn ? 'Paperback' : 'Sampul lunak' }}</p>
                            </div>
                        </div>

                        <!-- Kontrol Jumlah & Harga Kanan -->
                        <div class="flex items-center justify-between sm:justify-end gap-5 pt-2 sm:pt-0 border-t sm:border-0 border-[#EDE9D9]">
                            <form method="POST" action="{{ route('cart.update', $item) }}"
                                  class="inline-flex items-center border border-[#D8D6C4] bg-white rounded-lg overflow-hidden">
                                @csrf
                                @method('PATCH')
                                <button type="submit" name="quantity" value="{{ max(1, $item->quantity - 1) }}"
                                        class="px-2.5 py-1.5 text-xs font-bold text-[#263B2C] hover:bg-[#F5F1E6] transition">
                                    &minus;
                                </button>
                                <span class="px-2.5 text-xs font-semibold text-[#263B2C]">{{ $item->quantity }}</span>
                                <button type="submit" name="quantity" value="{{ min((int) ($book->stock ?? 99), $item->quantity + 1) }}"
                                        class="px-2.5 py-1.5 text-xs font-bold text-[#263B2C] hover:bg-[#F5F1E6] transition">
                                    +
                                </button>
                            </form>

                            <div class="text-right min-w-[92px]">
                                <p class="text-xs sm:text-sm font-bold text-[#263B2C]">
                                    Rp{{ number_format((float) $itemTotal, 0, ',', '.') }}
                                </p>
                                <form method="POST" action="{{ route('cart.destroy', $item) }}" class="mt-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-[11px] font-medium text-[#586B56] hover:text-[#8E352E] transition">
                                        {{ $isEn ? 'Remove' : 'Hapus' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-[#FDFBF7] border border-[#D8D6C4] rounded-2xl p-10 text-center">
                        <p class="font-serif text-lg font-bold text-[#263B2C]">
                            {{ $isEn ? 'Your cart is empty' : 'Keranjang kamu masih kosong' }}
                        </p>
                        <p class="text-xs text-[#586B56] mt-1">
                            {{ $isEn ? 'Browse our curated catalog to find your next read.' : 'Jelajahi katalog buku pilihan kami untuk mulai berbelanja.' }}
                        </p>
                        <a href="{{ route('books.index') }}"
                           class="inline-flex items-center gap-2 bg-[#24533D] hover:bg-[#142318] text-white text-xs font-semibold px-5 py-2.5 rounded-lg mt-5 transition">
                            <span>{{ $isEn ? 'Browse catalog' : 'Lihat katalog' }}</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                @endforelse

                @if($items->isNotEmpty())
                    <div class="pt-1">
                        <a href="{{ route('books.index') }}"
                           class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#263B2C] hover:text-[#24533D] transition">
                            <span>&larr;</span>
                            <span>{{ $isEn ? 'Continue shopping' : 'Lanjut belanja' }}</span>
                        </a>
                    </div>
                @endif
            </div>

            <!-- Kolom Kanan: Ringkasan Pesanan -->
            <div class="lg:col-span-4 bg-[#EFECE0] border border-[#D8D6C4] rounded-2xl p-6">
                <h2 class="font-serif text-xl font-bold text-[#263B2C] mb-4">
                    {{ $isEn ? 'Order summary' : 'Ringkasan pesanan' }}
                </h2>

                <div class="space-y-2.5 text-xs pb-4 border-b border-[#DFDCCB]">
                    <div class="flex items-center justify-between">
                        <span class="text-[#586B56]">Subtotal ({{ $totalQty }} {{ $isEn ? 'books' : 'buku' }})</span>
                        <span class="font-semibold text-[#263B2C]">Rp{{ number_format((float) $subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[#586B56]">{{ $isEn ? 'Estimated shipping' : 'Perkiraan ongkir' }}</span>
                        <span class="font-semibold text-[#263B2C]">Rp{{ number_format((float) $shipping, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="flex items-baseline justify-between py-4">
                    <span class="text-xs font-bold text-[#263B2C]">{{ $isEn ? 'Estimated total' : 'Perkiraan total' }}</span>
                    <span class="font-serif text-xl font-bold text-[#263B2C]">Rp{{ number_format((float) $grandTotal, 0, ',', '.') }}</span>
                </div>

                @if($items->isNotEmpty())
                    <a href="{{ route('checkout.create') }}"
                       class="w-full inline-flex items-center justify-center gap-2 bg-[#24533D] hover:bg-[#142318] text-white text-xs font-semibold px-5 py-3 rounded-lg transition shadow-xs">
                        <span>{{ $isEn ? 'Proceed to checkout' : 'Lanjut ke pembayaran' }}</span>
                        <span>&rarr;</span>
                    </a>
                @else
                    <button type="button" disabled
                            class="w-full inline-flex items-center justify-center gap-2 bg-[#D8D6C4] text-[#586B56] text-xs font-semibold px-5 py-3 rounded-lg cursor-not-allowed">
                        {{ $isEn ? 'Proceed to checkout' : 'Lanjut ke pembayaran' }}
                    </button>
                @endif
            </div>
        </div>
    </section>

</x-layout>