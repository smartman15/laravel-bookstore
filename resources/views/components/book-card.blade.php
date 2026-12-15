@props(['book', 'index' => null])

@php
    $isEn = app()->getLocale() === 'en';
    $effectiveIndex = $index ?? max(0, ($book->id ?? 1) - 1);
    $coverBackdrops = ['#D8D6C4', '#C9DBC6', '#E5DCBE', '#E8D0C8'];
    $backdrop = $coverBackdrops[$effectiveIndex % count($coverBackdrops)];
    $authorName = is_object($book->author) ? $book->author->name : ($book->author ?? '-');
    $rawCategoryName = is_object($book->category) ? $book->category->name : ($book->category ?? 'FIKSI');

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

<article class="group bg-white rounded-xl border border-[#D8D6C4]/90 overflow-hidden flex flex-col shadow-[0_1px_3px_rgba(38,59,44,0.05)] hover:shadow-md transition duration-200">
    <a href="{{ url('/books/' . $book->id) }}"
       style="background-color: {{ $backdrop }};"
       class="relative h-60 flex items-center justify-center p-6 overflow-hidden">

        @if(!empty($book->cover))
            <img src="{{ asset('storage/' . $book->cover) }}"
                 alt="{{ $book->title }}"
                 class="h-44 w-32 object-cover rounded-[3px] shadow-[0_8px_18px_rgba(0,0,0,0.18)] group-hover:scale-105 transition duration-300">
        @else
            @if($theme === 'forest')
                <div class="h-44 w-32 bg-[#244434] text-white rounded-[3px] shadow-[0_8px_18px_rgba(0,0,0,0.2)] p-3.5 flex flex-col justify-between group-hover:scale-105 transition duration-300">
                    <div>
                        <span class="block text-[6px] uppercase tracking-widest text-[#B7C9AC]">RUANGBACA / {{ $codeNumber }}</span>
                        <h3 class="font-serif text-xs font-bold leading-snug mt-1.5 line-clamp-2">{{ $book->title }}</h3>
                    </div>
                    <div class="flex items-end justify-center gap-1 opacity-80">
                        <span class="w-[1px] h-7 bg-[#B7C9AC] rotate-12"></span>
                        <span class="w-[1px] h-9 bg-[#E5C267] rotate-12"></span>
                        <span class="w-[1px] h-6 bg-[#B7C9AC] rotate-12"></span>
                        <span class="w-[1px] h-8 bg-[#B7C9AC] rotate-12"></span>
                    </div>
                    <span class="text-[7px] uppercase tracking-wider text-[#D8D6C4] border-t border-white/15 pt-1 truncate">{{ $authorName }}</span>
                </div>
            @elseif($theme === 'amber')
                <div class="h-44 w-32 bg-[#E5C267] text-[#263B2C] rounded-[3px] shadow-[0_8px_18px_rgba(0,0,0,0.16)] p-3.5 flex flex-col justify-between group-hover:scale-105 transition duration-300">
                    <div>
                        <span class="block text-[6px] uppercase tracking-widest text-[#586B56]">RUANGBACA / {{ $codeNumber }}</span>
                        <h3 class="font-serif text-xs font-bold leading-snug mt-1.5 line-clamp-2">{{ $book->title }}</h3>
                    </div>
                    <div class="flex items-center justify-center">
                        <div class="w-11 h-11 rounded-full border border-[#263B2C]/30 flex items-center justify-center">
                            <div class="w-7 h-7 rounded-full border border-[#263B2C]/40"></div>
                        </div>
                    </div>
                    <span class="text-[7px] uppercase tracking-wider text-[#263B2C]/80 border-t border-[#263B2C]/15 pt-1 truncate">{{ $authorName }}</span>
                </div>
            @elseif($theme === 'terracotta')
                <div class="h-44 w-32 bg-[#D99B78] text-[#263B2C] rounded-[3px] shadow-[0_8px_18px_rgba(0,0,0,0.16)] p-3.5 flex flex-col justify-between group-hover:scale-105 transition duration-300">
                    <div>
                        <span class="block text-[6px] uppercase tracking-widest text-[#4A2525]/80">RUANGBACA / {{ $codeNumber }}</span>
                        <h3 class="font-serif text-xs font-bold leading-snug mt-1.5 line-clamp-2">{{ $book->title }}</h3>
                    </div>
                    <div class="flex items-center justify-center gap-1.5 opacity-80">
                        <span class="w-3 h-3 rounded-full bg-[#4A2525]"></span>
                        <span class="w-4 h-2.5 rounded-full bg-[#8B3E2F] rotate-45"></span>
                        <span class="w-2.5 h-2.5 rounded-full bg-[#24533D]"></span>
                    </div>
                    <span class="text-[7px] uppercase tracking-wider text-[#263B2C]/80 border-t border-[#263B2C]/15 pt-1 truncate">{{ $authorName }}</span>
                </div>
            @else
                <div class="h-44 w-32 bg-[#4A2525] text-white rounded-[3px] shadow-[0_8px_18px_rgba(0,0,0,0.2)] p-3.5 flex flex-col justify-between overflow-hidden group-hover:scale-105 transition duration-300">
                    <div>
                        <span class="block text-[6px] uppercase tracking-widest text-[#E8D0C8]/80">RUANGBACA / {{ $codeNumber }}</span>
                        <h3 class="font-serif text-xs font-bold leading-snug mt-1.5 line-clamp-2">{{ $book->title }}</h3>
                    </div>
                    <div class="h-12 flex items-end justify-center overflow-hidden">
                        <div class="w-20 h-20 rounded-full border border-[#E5C267]/50 translate-y-9 flex items-center justify-center">
                            <div class="w-14 h-14 rounded-full bg-[#C98A63]/35 border border-[#E8D0C8]/40"></div>
                        </div>
                    </div>
                    <span class="text-[7px] uppercase tracking-wider text-[#E8D0C8] border-t border-white/15 pt-1 truncate">{{ $authorName }}</span>
                </div>
            @endif
        @endif

        @if(isset($book->stock) && $book->stock <= 0)
            <span class="absolute top-3 right-3 bg-red-700 text-white text-[10px] font-bold px-2 py-0.5 rounded">
                {{ $isEn ? 'Out of Stock' : 'Habis' }}
            </span>
        @endif
    </a>

    <div class="p-4 flex flex-col flex-grow justify-between">
        <div>
            <span class="block text-[10px] font-bold uppercase tracking-wider text-[#586B56] mb-1">
                {{ $displayCategory }}
            </span>

            <h3 class="font-serif text-[15px] font-bold text-[#263B2C] leading-snug line-clamp-1 group-hover:text-[#24533D] transition">
                <a href="{{ url('/books/' . $book->id) }}">{{ $book->title }}</a>
            </h3>

            <p class="text-xs text-[#59685A] mt-0.5 line-clamp-1">
                {{ $authorName }}
            </p>
        </div>

        <div class="mt-4 pt-3 border-t border-[#EDE9D9] flex items-center justify-between gap-2">
            <span class="text-xs sm:text-[13px] font-bold text-[#263B2C]">
                Rp{{ number_format($book->price, 0, ',', '.') }}
            </span>

            <div class="flex items-center gap-1.5">
                <a href="{{ url('/books/' . $book->id) }}"
                   class="inline-flex items-center gap-1 text-[11px] font-semibold text-[#263B2C] bg-[#EDE9D9] hover:bg-[#C9DBC6] px-2.5 py-1 rounded transition">
                    <span>Detail</span>
                    <span>&rarr;</span>
                </a>

                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ url('/books/' . $book->id . '/edit') }}"
                           title="Edit"
                           class="px-2 py-1 text-[11px] rounded border border-[#D8D6C4] text-[#586B56] hover:text-[#263B2C] hover:bg-[#EDE9D9] transition">
                            Edit
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</article>