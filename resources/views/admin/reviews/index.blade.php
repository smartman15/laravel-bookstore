<x-admin-layout title="Moderasi Ulasan — RuangBaca" breadcrumb="Ulasan">

    @php
        $isEn = app()->getLocale() === 'en';
        $dbReviews = $reviews ?? \App\Models\Review::with(['user', 'book'])->latest()->get();
        $isDummy = $dbReviews->isEmpty();

        $allReviews = $isDummy ? collect([
            (object) [
                'id' => null,
                'rating' => 5,
                'user' => (object) ['name' => 'Alya Putri'],
                'book' => (object) ['id' => 1, 'title' => 'Di Antara Jeda'],
                'comment' => 'Cerita yang hangat dan dekat dengan keseharian.',
            ],
            (object) [
                'id' => null,
                'rating' => 5,
                'user' => (object) ['name' => 'Rizky Ananta'],
                'book' => (object) ['id' => 1, 'title' => 'Di Antara Jeda'],
                'comment' => 'Bahasanya indah dan kisahnya terasa jujur.',
            ],
        ]) : $dbReviews;

        $filteredReviews = $allReviews->when(request('rating'), function ($col) {
            return $col->filter(fn($r) => (int) $r->rating === (int) request('rating'));
        });

        $totalBadge = $isDummy ? 42 : $allReviews->count();
    @endphp

    <!-- Header Judul -->
    <div class="mb-6">
        <span class="block text-[10px] font-bold uppercase tracking-[0.14em] text-[#586B56] mb-1.5">
            {{ $isEn ? 'CATALOG MODERATION' : 'MODERASI KATALOG' }}
        </span>
        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#263B2C] tracking-tight">
            {{ $isEn ? 'Reviews' : 'Ulasan' }}
        </h1>
        <p class="text-xs sm:text-sm text-[#586B56] mt-1">
            {{ $isEn ? 'Review ratings and remove inappropriate comments.' : 'Tinjau rating dan hapus ulasan yang tidak pantas.' }}
        </p>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-[#D5E1CE] border border-[#B7C9AC] text-[#24533D] px-4 py-3 rounded-xl text-xs font-semibold flex items-center gap-2.5">
            <span>&#10003;</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Card Ulasan Terbaru -->
    <div class="bg-[#FDFBF7] border border-[#D8D6C4] rounded-2xl p-6 sm:p-7 shadow-[0_2px_10px_rgba(38,59,44,0.03)]">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <h2 class="font-serif text-lg sm:text-xl font-bold text-[#263B2C]">
                {{ $isEn ? 'Latest reviews' : 'Ulasan terbaru' }}
            </h2>

            <form method="GET" action="{{ url()->current() }}" class="flex items-center gap-2 text-xs text-[#263B2C]">
                <span class="font-semibold">{{ $totalBadge }} {{ $isEn ? 'reviews' : 'ulasan' }}</span>
                <span>&middot;</span>
                <select name="rating" onchange="this.form.submit()"
                        class="bg-transparent font-semibold text-[#263B2C] border-0 focus:ring-0 cursor-pointer py-0 pr-5">
                    <option value="">{{ $isEn ? 'All ratings' : 'Semua rating' }}</option>
                    @for($r = 5; $r >= 1; $r--)
                        <option value="{{ $r }}" {{ (string) request('rating') === (string) $r ? 'selected' : '' }}>
                            {{ $r }} &#9733;
                        </option>
                    @endfor
                </select>
            </form>
        </div>

        <!-- Daftar Item Ulasan -->
        <div class="space-y-3.5">
            @forelse($filteredReviews as $review)
                <div class="bg-[#F5F1E6]/80 border border-[#E5E2D3] rounded-xl p-4 sm:p-5 flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold text-[#263B2C]">
                            {{ $review->user->name ?? 'Pembaca' }}
                            <span class="font-normal text-[#586B56] mx-1">&middot;</span>
                            <span class="font-normal text-[#586B56]">{{ $review->book->title ?? 'Buku' }}</span>
                        </p>

                        <p class="text-xs text-[#586B56] mt-1">
                            {{ $review->comment }}
                        </p>

                        <div class="flex items-center gap-2 mt-3.5">
                            @if(!empty($review->book->id))
                                <a href="{{ route('books.show', $review->book->id) }}"
                                   class="px-3 py-1.5 rounded-md border border-[#D8D6C4] bg-white hover:bg-[#F5F1E6] text-[#263B2C] text-[11px] font-semibold transition">
                                    {{ $isEn ? 'View book' : 'Lihat buku' }}
                                </a>
                            @endif

                            @if(!empty($review->id))
                                <form method="POST" action="{{ route('reviews.destroy', $review->id) }}"
                                      onsubmit="return confirm('{{ $isEn ? 'Delete this review?' : 'Hapus ulasan ini?' }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1.5 rounded-md border border-[#D8D6C4] bg-white hover:bg-[#F3D8D6] hover:text-[#8E352E] text-[#263B2C] text-[11px] font-semibold transition">
                                        {{ $isEn ? 'Delete review' : 'Hapus ulasan' }}
                                    </button>
                                </form>
                            @else
                                <button type="button"
                                        onclick="this.closest('.rounded-xl').remove()"
                                        class="px-3 py-1.5 rounded-md border border-[#D8D6C4] bg-white hover:bg-[#F3D8D6] hover:text-[#8E352E] text-[#263B2C] text-[11px] font-semibold transition">
                                    {{ $isEn ? 'Delete review' : 'Hapus ulasan' }}
                                </button>
                            @endif
                        </div>
                    </div>

                    <!-- Bintang Kanan Atas -->
                    <div class="text-xs text-[#263B2C] tracking-wider shrink-0">
                        @for($i = 1; $i <= 5; $i++)
                            <span>{{ $i <= ($review->rating ?? 5) ? '★' : '☆' }}</span>
                        @endfor
                    </div>
                </div>
            @empty
                <p class="text-xs text-[#586B56] text-center py-6">
                    {{ $isEn ? 'No reviews match the selected filter.' : 'Tidak ada ulasan yang sesuai filter.' }}
                </p>
            @endforelse
        </div>
    </div>

</x-admin-layout>