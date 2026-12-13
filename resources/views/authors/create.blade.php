<x-admin-layout title="Tambah Penulis — RuangBaca" breadcrumb="Penulis">

    @php
        $isEn = app()->getLocale() === 'en';
    @endphp

    <!-- Header Judul -->
    <div class="mb-6">
        <span class="block text-[10px] font-bold uppercase tracking-[0.14em] text-[#586B56] mb-1.5">
            {{ $isEn ? 'AUTHORS / ADD DATA' : 'PENULIS / TAMBAH DATA' }}
        </span>
        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#263B2C] tracking-tight">
            {{ $isEn ? 'Add author' : 'Tambah penulis' }}
        </h1>
        <p class="text-xs sm:text-sm text-[#586B56] mt-1">
            {{ $isEn ? 'Fill in the new author details. Fields marked with * are required.' : 'Lengkapi data penulis baru. Kolom bertanda * wajib diisi.' }}
        </p>
    </div>

    <!-- Banner Error Validasi -->
    @if($errors->any())
        <div class="mb-6 bg-[#F3D8D6] border border-[#E5B8B4] text-[#8E352E] px-5 py-3.5 rounded-xl text-xs">
            <p class="font-bold">{{ $isEn ? 'Author has not been saved.' : 'Data penulis belum disimpan.' }}</p>
            <p class="mt-0.5">{{ $errors->first() }}</p>
        </div>
    @endif

    <!-- Card Form -->
    <div class="bg-[#FDFBF7] border border-[#D8D6C4] rounded-2xl p-6 sm:p-8 shadow-[0_2px_10px_rgba(38,59,44,0.03)]">
        <form method="POST" action="{{ route('authors.store') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Nama Penulis -->
                <div>
                    <label for="name" class="block text-xs font-semibold text-[#263B2C] mb-1.5">
                        {{ $isEn ? 'Author name' : 'Nama penulis' }} <span class="text-[#8E352E]">*</span>
                    </label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                           placeholder="{{ $isEn ? 'e.g. Nara Wicaksana' : 'Contoh: Nara Wicaksana' }}"
                           class="w-full px-3.5 py-2.5 text-xs bg-white rounded-lg text-[#263B2C] border transition focus:outline-none
                           {{ $errors->has('name') ? 'border-[#8E352E] text-[#8E352E] focus:border-[#8E352E]' : 'border-[#D8D6C4] focus:border-[#24533D]' }}">
                    @error('name')
                        <p class="text-[11px] font-medium text-[#8E352E] mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Lokasi / Kota -->
                <div>
                    <label for="location" class="block text-xs font-semibold text-[#263B2C] mb-1.5">
                        {{ $isEn ? 'Location / City' : 'Lokasi / Kota' }}
                    </label>
                    <input id="location" type="text" name="location" value="{{ old('location') }}"
                           placeholder="{{ $isEn ? 'e.g. Semarang' : 'Contoh: Semarang' }}"
                           class="w-full px-3.5 py-2.5 text-xs bg-white rounded-lg text-[#263B2C] border border-[#D8D6C4] focus:outline-none focus:border-[#24533D] transition">
                    @error('location')
                        <p class="text-[11px] font-medium text-[#8E352E] mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Bio Singkat -->
            <div>
                <label for="bio" class="block text-xs font-semibold text-[#263B2C] mb-1.5">
                    {{ $isEn ? 'Short biography' : 'Biografi singkat' }}
                </label>
                <textarea id="bio" name="bio" rows="3"
                          placeholder="{{ $isEn ? 'Write a short profile about the author...' : 'Tulis profil singkat mengenai penulis...' }}"
                          class="w-full px-3.5 py-2.5 text-xs bg-white rounded-lg text-[#263B2C] border border-[#D8D6C4] focus:outline-none focus:border-[#24533D] transition">{{ old('bio') }}</textarea>
                @error('bio')
                    <p class="text-[11px] font-medium text-[#8E352E] mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tombol Bawah -->
            <div class="pt-3 flex items-center justify-between gap-3">
                <a href="{{ route('authors.index') }}"
                   class="px-4 py-2 rounded-lg border border-[#D8D6C4] bg-white hover:bg-[#F5F1E6] text-[#263B2C] text-xs font-semibold transition">
                    {{ $isEn ? 'Cancel' : 'Batal' }}
                </a>

                <button type="submit"
                        class="bg-[#24533D] hover:bg-[#142318] text-white text-xs font-semibold px-5 py-2.5 rounded-lg transition shadow-xs">
                    {{ $isEn ? 'Save author' : 'Simpan penulis' }}
                </button>
            </div>
        </form>
    </div>

</x-admin-layout>