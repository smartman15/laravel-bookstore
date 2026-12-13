<x-admin-layout title="Kelola Penulis — RuangBaca" breadcrumb="Penulis">

    @php
        $isEn = app()->getLocale() === 'en';
        $items = ($authors ?? collect())->when(request('search'), function ($col) {
            $q = strtolower(request('search'));
            return $col->filter(fn($a) => str_contains(strtolower($a->name), $q) || str_contains(strtolower($a->city ?? $a->location ?? ''), $q));
        });
    @endphp

    <!-- Header Judul & Tombol Tambah Penulis -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
        <div>
            <span class="block text-[10px] font-bold uppercase tracking-[0.14em] text-[#586B56] mb-1.5">
                {{ $isEn ? 'CATALOG MANAGEMENT' : 'KELOLA KATALOG' }}
            </span>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#263B2C] tracking-tight">
                {{ $isEn ? 'Authors' : 'Penulis' }}
            </h1>
            <p class="text-xs sm:text-sm text-[#586B56] mt-1">
                {{ $isEn ? 'Manage author profiles linked to book details.' : 'Kelola profil penulis yang terhubung ke detail buku.' }}
            </p>
        </div>

        <a href="{{ \Illuminate\Support\Facades\Route::has('authors.create') ? route('authors.create') : '#' }}"
           class="inline-flex items-center justify-center gap-2 bg-[#24533D] hover:bg-[#142318] text-white text-xs font-semibold px-4 py-2.5 rounded-lg transition shadow-xs">
            <span>+ {{ $isEn ? 'Add author' : 'Tambah penulis' }}</span>
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-[#D5E1CE] border border-[#B7C9AC] text-[#24533D] px-4 py-3 rounded-xl text-xs font-semibold flex items-center gap-2.5">
            <span>&#10003;</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Bar Pencarian & Total Penulis -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <form method="GET" action="{{ url()->current() }}" class="w-full sm:w-72 relative">
            <span class="absolute inset-y-0 left-3 flex items-center text-[#586B56] pointer-events-none">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                </svg>
            </span>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="{{ $isEn ? 'Search authors...' : 'Cari penulis...' }}"
                   class="w-full pl-9 pr-3.5 py-2 text-xs bg-white border border-[#D8D6C4] rounded-lg text-[#263B2C] placeholder:text-[#59685A]/60 focus:outline-none focus:border-[#24533D] transition">
        </form>

        <span class="text-xs font-semibold text-[#263B2C]">
            {{ $items->count() }} {{ $isEn ? 'authors' : 'penulis' }}
        </span>
    </div>

    <!-- Tabel Daftar Penulis -->
    <div class="bg-[#FDFBF7] border border-[#D8D6C4] rounded-2xl overflow-hidden shadow-[0_2px_10px_rgba(38,59,44,0.03)]">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#ECE6D3] border-b border-[#D8D6C4] text-[10px] font-bold uppercase tracking-[0.1em] text-[#586B56]">
                        <th class="py-3.5 px-6 w-[44%]">{{ $isEn ? 'AUTHOR NAME' : 'NAMA PENULIS' }}</th>
                        <th class="py-3.5 px-4">{{ $isEn ? 'LOCATION' : 'LOKASI' }}</th>
                        <th class="py-3.5 px-4">{{ $isEn ? 'BOOK COUNT' : 'JUMLAH BUKU' }}</th>
                        <th class="py-3.5 px-6 text-right">{{ $isEn ? 'ACTIONS' : 'AKSI' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EDE9D9] text-xs">
                    @forelse($items as $author)
                        @php
                            $bookCount = $author->books_count ?? (method_exists($author, 'books') ? $author->books()->count() : 1);
                            $location = $author->location ?? $author->city ?? 'Indonesia';
                        @endphp
                        <tr class="hover:bg-[#F5F1E6]/60 transition">
                            <td class="py-4 px-6 font-semibold text-[#263B2C]">
                                {{ $author->name }}
                            </td>
                            <td class="py-4 px-4 text-[#586B56]">
                                {{ $location }}
                            </td>
                            <td class="py-4 px-4 text-[#586B56]">
                                {{ $bookCount }} {{ $isEn ? 'books' : 'buku' }}
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('books.index', ['search' => $author->name]) }}"
                                       class="px-3 py-1.5 rounded-md border border-[#D8D6C4] bg-white hover:bg-[#F5F1E6] text-[#263B2C] text-[11px] font-semibold transition">
                                        Detail
                                    </a>
                                    @if(\Illuminate\Support\Facades\Route::has('authors.edit'))
                                        <a href="{{ route('authors.edit', $author) }}"
                                           class="px-3 py-1.5 rounded-md bg-[#E6E8DC] hover:bg-[#D8DEC9] text-[#263B2C] text-[11px] font-semibold transition">
                                            Edit
                                        </a>
                                    @endif
                                    @if(\Illuminate\Support\Facades\Route::has('authors.destroy'))
                                        <form method="POST" action="{{ route('authors.destroy', $author) }}"
                                              onsubmit="return confirm('{{ $isEn ? 'Delete this author?' : 'Hapus penulis ini?' }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-md bg-[#F3D8D6] hover:bg-[#EBC4C1] text-[#8E352E] text-[11px] font-semibold transition">
                                                {{ $isEn ? 'Delete' : 'Hapus' }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 px-6 text-center text-xs text-[#586B56]">
                                {{ $isEn ? 'No authors found.' : 'Belum ada data penulis.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</x-admin-layout>