<x-admin-layout title="Kelola Buku — RuangBaca" breadcrumb="Buku">

    @php
        $isEn = app()->getLocale() === 'en';

        // Data fallback sesuai desain Figma jika controller belum mengirim $books
        $fallbackBooks = collect([
            (object)['id' => 1, 'title' => 'Di Antara Jeda', 'category' => 'Fiksi', 'price' => 129000, 'stock' => 24],
            (object)['id' => 2, 'title' => 'Kota Setelah Hujan', 'category' => 'Fiksi', 'price' => 112000, 'stock' => 3],
            (object)['id' => 3, 'title' => 'Seni Memulai Lagi', 'category' => 'Pengembangan diri', 'price' => 145000, 'stock' => 19],
            (object)['id' => 4, 'title' => 'Atlas Rasa Nusantara', 'category' => 'Nonfiksi', 'price' => 189000, 'stock' => 12],
            (object)['id' => 5, 'title' => 'Rumah di Ujung Peta', 'category' => 'Fiksi', 'price' => 108000, 'stock' => 16],
            (object)['id' => 6, 'title' => 'Waktu untuk Tumbuh', 'category' => 'Pengembangan diri', 'price' => 119000, 'stock' => 11],
            (object)['id' => 7, 'title' => 'Bintang untuk Nala', 'category' => 'Anak', 'price' => 89000, 'stock' => 4],
            (object)['id' => 8, 'title' => 'Catatan Sebuah Pulau', 'category' => 'Sejarah', 'price' => 158000, 'stock' => 21],
        ]);

        $bookList = (isset($books) && count($books) > 0) ? $books : $fallbackBooks;
    @endphp

    <!-- Heading + Tombol Tambah Buku -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-5">
        <div>
            <span class="block text-[10px] font-bold uppercase tracking-[0.14em] text-[#586B56] mb-1">
                {{ $isEn ? 'MANAGE CATALOG' : 'KELOLA KATALOG' }}
            </span>
            <h1 class="font-serif text-3xl font-bold text-[#263B2C] tracking-tight">
                {{ $isEn ? 'Books' : 'Buku' }}
            </h1>
            <p class="text-xs text-[#586B56] mt-1">
                {{ $isEn
                    ? 'Manage titles, prices, and stock displayed in the store.'
                    : 'Kelola judul, harga, dan stok yang tampil di toko.' }}
            </p>
        </div>

        <a href="{{ url('/books/create') }}"
           class="inline-flex items-center gap-1.5 bg-[#24533D] hover:bg-[#142318] text-white text-xs font-semibold px-4 py-2.5 rounded-lg transition self-start sm:self-auto">
            <span>+ {{ $isEn ? 'Add book' : 'Tambah buku' }}</span>
        </a>
    </div>

    <!-- Banner Alert Sukses -->
    @if(session('success'))
        <div class="mb-4 px-4 py-2.5 rounded-lg bg-[#C9DBC6] border border-[#b4ccb0] text-xs font-medium text-[#24533D] flex items-center gap-2">
            <span>&#10003;</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Bar Pencarian & Jumlah Buku -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
        <form action="{{ url()->current() }}" method="GET" class="w-full sm:w-72">
            <div class="relative">
                <span class="absolute inset-y-0 left-3 flex items-center text-[#586B56]">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/>
                    </svg>
                </span>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="{{ $isEn ? 'Search books...' : 'Cari buku...' }}"
                       class="w-full pl-9 pr-3 py-1.5 text-xs bg-[#FDFBF7] border border-[#D8D6C4] rounded-lg text-[#263B2C] placeholder:text-[#59685A]/80 focus:outline-none focus:border-[#24533D]">
            </div>
        </form>

        <span class="text-xs text-[#586B56]">
            {{ $bookList->count() }} {{ $isEn ? 'books' : 'buku' }}
        </span>
    </div>

    <!-- Tabel Daftar Buku -->
    <div class="bg-[#FDFBF7] border border-[#D8D6C4] rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#EDE9D9] border-b border-[#D8D6C4] text-[10px] font-bold uppercase tracking-wider text-[#586B56]">
                        <th class="py-3 px-5">JUDUL BUKU</th>
                        <th class="py-3 px-5">KATEGORI</th>
                        <th class="py-3 px-5">HARGA</th>
                        <th class="py-3 px-5 text-center">STOK</th>
                        <th class="py-3 px-5 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EDE9D9] text-xs">
                    @foreach($bookList as $book)
                        @php
                            $categoryName = is_object($book->category) ? $book->category->name : ($book->category ?? '-');
                            $stockCount = $book->stock ?? 0;
                            $isLowStock = $stockCount <= 5;
                        @endphp
                        <tr class="hover:bg-[#FAF7F0] transition">
                            <td class="py-3.5 px-5 font-bold text-[#263B2C]">
                                {{ $book->title }}
                            </td>
                            <td class="py-3.5 px-5 text-[#586B56]">
                                {{ $categoryName }}
                            </td>
                            <td class="py-3.5 px-5 font-medium text-[#263B2C]">
                                Rp{{ number_format($book->price, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-5 text-center">
                                <span class="inline-flex items-center justify-center min-w-[26px] h-6 px-2 rounded-full text-[11px] font-bold
                                             {{ $isLowStock
                                                 ? 'bg-[#F5E6C4] text-[#8C5E14]'
                                                 : 'bg-[#E6E8D6] text-[#24533D]' }}">
                                    {{ $stockCount }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ url('/books/' . $book->id) }}"
                                       class="px-2.5 py-1 rounded border border-[#D8D6C4] bg-white hover:bg-[#EDE9D9] text-[11px] font-semibold text-[#263B2C] transition">
                                        Detail
                                    </a>

                                    <a href="{{ url('/books/' . $book->id . '/edit') }}"
                                       class="px-2.5 py-1 rounded bg-[#EDE9D9] hover:bg-[#DFD8BF] text-[11px] font-semibold text-[#263B2C] transition">
                                        Edit
                                    </a>

                                    <form action="{{ url('/books/' . $book->id) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus buku {{ $book->title }}?');"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-2.5 py-1 rounded bg-[#F5D6D6] hover:bg-[#ebbebe] text-[11px] font-semibold text-[#9E2A2B] transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</x-admin-layout>