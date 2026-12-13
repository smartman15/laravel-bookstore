<x-admin-layout title="Kelola Buku — RuangBaca" breadcrumb="Buku">

    @php
        $isEn = app()->getLocale() === 'en';
    @endphp

    <!-- Header Judul & Tombol Tambah Buku -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
        <div>
            <span class="block text-[10px] font-bold uppercase tracking-[0.14em] text-[#586B56] mb-1.5">
                {{ $isEn ? 'CATALOG MANAGEMENT' : 'KELOLA KATALOG' }}
            </span>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#263B2C] tracking-tight">
                {{ $isEn ? 'Books' : 'Buku' }}
            </h1>
            <p class="text-xs sm:text-sm text-[#586B56] mt-1">
                {{ $isEn ? 'Manage titles, prices, and stock displayed in the store.' : 'Kelola judul, harga, dan stok yang tampil di toko.' }}
            </p>
        </div>

        <a href="{{ route('books.create') }}"
           class="inline-flex items-center justify-center gap-2 bg-[#24533D] hover:bg-[#142318] text-white text-xs font-semibold px-4 py-2.5 rounded-lg transition shadow-xs">
            <span>+ {{ $isEn ? 'Add book' : 'Tambah buku' }}</span>
        </a>
    </div>

    <!-- Alert Sukses / Error -->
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

    <!-- Bar Pencarian & Total Buku -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <form method="GET" action="{{ route('admin.books.index') }}" class="w-full sm:w-72 relative">
            <span class="absolute inset-y-0 left-3 flex items-center text-[#586B56] pointer-events-none">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                </svg>
            </span>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="{{ $isEn ? 'Search books...' : 'Cari buku...' }}"
                   class="w-full pl-9 pr-3.5 py-2 text-xs bg-white border border-[#D8D6C4] rounded-lg text-[#263B2C] placeholder:text-[#59685A]/60 focus:outline-none focus:border-[#24533D] transition">
        </form>

        <span class="text-xs font-semibold text-[#263B2C]">
            {{ method_exists($books, 'total') ? $books->total() : $books->count() }} {{ $isEn ? 'books' : 'buku' }}
        </span>
    </div>

    <!-- Tabel Daftar Buku -->
    <div class="bg-[#FDFBF7] border border-[#D8D6C4] rounded-2xl overflow-hidden shadow-[0_2px_10px_rgba(38,59,44,0.03)]">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#ECE6D3] border-b border-[#D8D6C4] text-[10px] font-bold uppercase tracking-[0.1em] text-[#586B56]">
                        <th class="py-3.5 px-6 w-[38%]">{{ $isEn ? 'BOOK TITLE' : 'JUDUL BUKU' }}</th>
                        <th class="py-3.5 px-4">{{ $isEn ? 'CATEGORY' : 'KATEGORI' }}</th>
                        <th class="py-3.5 px-4">{{ $isEn ? 'PRICE' : 'HARGA' }}</th>
                        <th class="py-3.5 px-4">{{ $isEn ? 'STOCK' : 'STOK' }}</th>
                        <th class="py-3.5 px-6 text-right">{{ $isEn ? 'ACTIONS' : 'AKSI' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EDE9D9] text-xs">
                    @forelse($books as $book)
                        @php
                            $stock = (int) ($book->stock ?? 0);
                            $isLowStock = $stock <= 5;
                            $authorName = is_object($book->author) ? $book->author->name : ($book->author ?? null);
                            $categoryName = is_object($book->category) ? $book->category->name : ($book->category ?? '—');
                        @endphp
                        <tr class="hover:bg-[#F5F1E6]/60 transition">
                            <td class="py-4 px-6">
                                <p class="font-semibold text-[#263B2C]">{{ $book->title }}</p>
                                @if($authorName)
                                    <p class="text-[11px] text-[#586B56] mt-0.5">{{ $authorName }}</p>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-[#586B56]">
                                {{ $categoryName }}
                            </td>
                            <td class="py-4 px-4 font-medium text-[#263B2C]">
                                Rp{{ number_format((float) $book->price, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-4">
                                <span class="inline-flex items-center justify-center min-w-[26px] h-[24px] px-2 rounded-full text-[11px] font-bold
                                    {{ $isLowStock ? 'bg-[#F3E2B8] text-[#7D5E18]' : 'bg-[#D5E1CE] text-[#24533D]' }}">
                                    {{ $stock }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('books.show', $book) }}"
                                       class="px-3 py-1.5 rounded-md border border-[#D8D6C4] bg-white hover:bg-[#F5F1E6] text-[#263B2C] text-[11px] font-semibold transition">
                                        {{ $isEn ? 'Detail' : 'Detail' }}
                                    </a>
                                    <a href="{{ route('books.edit', $book) }}"
                                       class="px-3 py-1.5 rounded-md bg-[#E6E8DC] hover:bg-[#D8DEC9] text-[#263B2C] text-[11px] font-semibold transition">
                                        {{ $isEn ? 'Edit' : 'Edit' }}
                                    </a>
                                    <form method="POST" action="{{ route('books.destroy', $book) }}"
                                          onsubmit="return confirm('{{ $isEn ? 'Delete this book?' : 'Hapus buku ini?' }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-md bg-[#F3D8D6] hover:bg-[#EBC4C1] text-[#8E352E] text-[11px] font-semibold transition">
                                            {{ $isEn ? 'Delete' : 'Hapus' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 px-6 text-center text-xs text-[#586B56]">
                                {{ $isEn ? 'No books found.' : 'Belum ada data buku.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination jika memakai paginate() -->
    @if(method_exists($books, 'links'))
        <div class="mt-5">
            {{ $books->links() }}
        </div>
    @endif

</x-admin-layout>