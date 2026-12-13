<x-admin-layout title="Kelola Penerbit — RuangBaca" breadcrumb="Penerbit">

    @php
        $isEn = app()->getLocale() === 'en';
        $defaultPublishers = collect(session('publishers_data', [
            ['id' => 1, 'name' => 'Ruang Aksara', 'city' => 'Semarang', 'books_count' => 3],
            ['id' => 2, 'name' => 'Pustaka Sore', 'city' => 'Bandung', 'books_count' => 2],
            ['id' => 3, 'name' => 'Rumpun Kata', 'city' => 'Yogyakarta', 'books_count' => 2],
            ['id' => 4, 'name' => 'Saku Cerita', 'city' => 'Jakarta', 'books_count' => 1],
        ]))->map(fn($p) => (object) $p);

        $items = ($publishers ?? $defaultPublishers)->when(request('search'), function ($col) {
            $q = strtolower(request('search'));
            return $col->filter(fn($p) => str_contains(strtolower($p->name), $q) || str_contains(strtolower($p->city ?? ''), $q));
        });
    @endphp

    <!-- Header Judul & Tombol Tambah Penerbit -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
        <div>
            <span class="block text-[10px] font-bold uppercase tracking-[0.14em] text-[#586B56] mb-1.5">
                {{ $isEn ? 'CATALOG MANAGEMENT' : 'KELOLA KATALOG' }}
            </span>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#263B2C] tracking-tight">
                {{ $isEn ? 'Publishers' : 'Penerbit' }}
            </h1>
            <p class="text-xs sm:text-sm text-[#586B56] mt-1">
                {{ $isEn ? 'Manage publisher names and cities in the store catalog.' : 'Kelola nama dan kota penerbit di katalog toko.' }}
            </p>
        </div>

        <a href="{{ route('publishers.create') }}"
           class="inline-flex items-center justify-center gap-2 bg-[#24533D] hover:bg-[#142318] text-white text-xs font-semibold px-4 py-2.5 rounded-lg transition shadow-xs">
            <span>+ {{ $isEn ? 'Add publisher' : 'Tambah penerbit' }}</span>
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

    <!-- Bar Pencarian & Total Penerbit -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <form method="GET" action="{{ url()->current() }}" class="w-full sm:w-72 relative">
            <span class="absolute inset-y-0 left-3 flex items-center text-[#586B56] pointer-events-none">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                </svg>
            </span>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="{{ $isEn ? 'Search publishers...' : 'Cari penerbit...' }}"
                   class="w-full pl-9 pr-3.5 py-2 text-xs bg-white border border-[#D8D6C4] rounded-lg text-[#263B2C] placeholder:text-[#59685A]/60 focus:outline-none focus:border-[#24533D] transition">
        </form>

        <span class="text-xs font-semibold text-[#263B2C]">
            {{ $items->count() }} {{ $isEn ? 'publishers' : 'penerbit' }}
        </span>
    </div>

    <!-- Tabel Daftar Penerbit -->
    <div class="bg-[#FDFBF7] border border-[#D8D6C4] rounded-2xl overflow-hidden shadow-[0_2px_10px_rgba(38,59,44,0.03)]">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#ECE6D3] border-b border-[#D8D6C4] text-[10px] font-bold uppercase tracking-[0.1em] text-[#586B56]">
                        <th class="py-3.5 px-6 w-[44%]">{{ $isEn ? 'PUBLISHER NAME' : 'NAMA PENERBIT' }}</th>
                        <th class="py-3.5 px-4">{{ $isEn ? 'CITY' : 'KOTA' }}</th>
                        <th class="py-3.5 px-4">{{ $isEn ? 'BOOK COUNT' : 'JUMLAH BUKU' }}</th>
                        <th class="py-3.5 px-6 text-right">{{ $isEn ? 'ACTIONS' : 'AKSI' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EDE9D9] text-xs">
                    @forelse($items as $publisher)
                        <tr class="hover:bg-[#F5F1E6]/60 transition">
                            <td class="py-4 px-6 font-semibold text-[#263B2C]">
                                {{ $publisher->name }}
                            </td>
                            <td class="py-4 px-4 text-[#586B56]">
                                {{ $publisher->city ?? 'Jakarta' }}
                            </td>
                            <td class="py-4 px-4 text-[#586B56]">
                                {{ $publisher->books_count ?? 1 }} {{ $isEn ? 'books' : 'buku' }}
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('books.index') }}"
                                       class="px-3 py-1.5 rounded-md border border-[#D8D6C4] bg-white hover:bg-[#F5F1E6] text-[#263B2C] text-[11px] font-semibold transition">
                                        Detail
                                    </a>
                                    <a href="{{ route('publishers.edit', $publisher->id) }}"
                                       class="px-3 py-1.5 rounded-md bg-[#E6E8DC] hover:bg-[#D8DEC9] text-[#263B2C] text-[11px] font-semibold transition">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('publishers.destroy', $publisher->id) }}"
                                          onsubmit="return confirm('{{ $isEn ? 'Delete this publisher?' : 'Hapus penerbit ini?' }}')">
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
                            <td colspan="4" class="py-10 px-6 text-center text-xs text-[#586B56]">
                                {{ $isEn ? 'No publishers found.' : 'Belum ada data penerbit.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</x-admin-layout>