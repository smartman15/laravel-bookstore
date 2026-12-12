@php
    $isEn = app()->getLocale() === 'en';
@endphp

<div class="lg:col-span-6 bg-[#DFD8BF] border border-[#D8D6C4] rounded-2xl p-8 sm:p-10 flex flex-col justify-between lg:min-h-[540px]">
    <div>
        <span class="block text-[10px] font-bold uppercase tracking-[0.16em] text-[#586B56] mb-3">
            {{ $isEn ? 'WELCOME TO RUANGBACA' : 'SELAMAT DATANG DI RUANGBACA' }}
        </span>

        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#263B2C] leading-[1.15] tracking-tight">
            {{ $isEn ? 'Your next story' : 'Cerita berikutnya' }}<br>
            {{ $isEn ? 'awaits you.' : 'menantimu.' }}
        </h1>

        <p class="text-xs sm:text-sm text-[#586B56] mt-3 leading-relaxed">
            {{ $isEn
                ? 'Sign in to shop and track your order status.'
                : 'Masuk untuk belanja dan melihat status pesananmu.' }}
        </p>
    </div>

    <!-- 3 Mini Sampul Buku Sejajar -->
    <div class="grid grid-cols-3 gap-3 sm:gap-4 mt-8 pt-2">
        <!-- Buku 01: Di Antara Jeda -->
        <div class="aspect-[2/3] bg-[#4A2525] text-white rounded-[4px] shadow-md p-2.5 sm:p-3 flex flex-col justify-between overflow-hidden">
            <div>
                <span class="block text-[5px] sm:text-[6px] uppercase tracking-widest text-[#E8D0C8]/80">RUANGBACA / 01</span>
                <p class="font-serif text-[10px] sm:text-xs font-bold leading-tight mt-1">Di Antara<br>Jeda</p>
            </div>
            <div class="h-10 flex items-end justify-center overflow-hidden">
                <div class="w-16 h-16 rounded-full border border-[#E5C267]/50 translate-y-7 flex items-center justify-center">
                    <div class="w-11 h-11 rounded-full bg-[#C98A63]/35 border border-[#E8D0C8]/40"></div>
                </div>
            </div>
            <span class="block text-[5px] sm:text-[6px] uppercase tracking-wider text-[#E8D0C8] border-t border-white/15 pt-1 truncate">NARA WICAKSANA</span>
        </div>

        <!-- Buku 02: Kota Setelah Hujan -->
        <div class="aspect-[2/3] bg-[#244434] text-white rounded-[4px] shadow-md p-2.5 sm:p-3 flex flex-col justify-between overflow-hidden">
            <div>
                <span class="block text-[5px] sm:text-[6px] uppercase tracking-widest text-[#B7C9AC]">RUANGBACA / 02</span>
                <p class="font-serif text-[10px] sm:text-xs font-bold leading-tight mt-1">Kota Setelah<br>Hujan</p>
            </div>
            <div class="flex items-end justify-center gap-1 opacity-85 my-auto">
                <span class="w-[1px] h-6 bg-[#B7C9AC] rotate-12"></span>
                <span class="w-[1px] h-8 bg-[#E5C267] rotate-12"></span>
                <span class="w-[1px] h-5 bg-[#B7C9AC] rotate-12"></span>
                <span class="w-[1px] h-7 bg-[#B7C9AC] rotate-12"></span>
            </div>
            <span class="block text-[5px] sm:text-[6px] uppercase tracking-wider text-[#D8D6C4] border-t border-white/15 pt-1 truncate">RANI PRAMESWARI</span>
        </div>

        <!-- Buku 03: Seni Memulai Lagi -->
        <div class="aspect-[2/3] bg-[#E5C267] text-[#263B2C] rounded-[4px] shadow-md p-2.5 sm:p-3 flex flex-col justify-between overflow-hidden">
            <div>
                <span class="block text-[5px] sm:text-[6px] uppercase tracking-widest text-[#586B56]">RUANGBACA / 03</span>
                <p class="font-serif text-[10px] sm:text-xs font-bold leading-tight mt-1">Seni Memulai<br>Lagi</p>
            </div>
            <div class="flex items-center justify-center my-auto">
                <div class="w-9 h-9 rounded-full border border-[#263B2C]/30 flex items-center justify-center">
                    <div class="w-5 h-5 rounded-full border border-[#263B2C]/40"></div>
                </div>
            </div>
            <span class="block text-[5px] sm:text-[6px] uppercase tracking-wider text-[#263B2C]/80 border-t border-[#263B2C]/15 pt-1 truncate">ADITYA SASMITA</span>
        </div>
    </div>
</div>