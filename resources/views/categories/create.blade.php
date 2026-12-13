<x-admin-layout title="Tambah Kategori — RuangBaca" breadcrumb="Kategori">

    @php
        $isEn = app()->getLocale() === 'en';
    @endphp

    <!-- Header Judul -->
    <div class="mb-6">
        <span class="block text-[10px] font-bold uppercase tracking-[0.14em] text-[#586B56] mb-1.5">
            {{ $isEn ? 'CATEGORIES / ADD DATA' : 'KATEGORI / TAMBAH DATA' }}
        </span>
        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#263B2C] tracking-tight">
            {{ $isEn ? 'Add category' : 'Tambah kategori' }}
        </h1>
        <p class="text-xs sm:text-sm text-[#586B56] mt-1">
            {{ $isEn ? 'Create a new category to group books in the catalog.' : 'Buat kategori baru untuk mengelompokkan buku di katalog.' }}
        </p>
    </div>

    <!-- Banner Error Validasi -->
    @if($errors->any())
        <div class="mb-6 bg-[#F3D8D6] border border-[#E5B8B4] text-[#8E352E] px-5 py-3.5 rounded-xl text-xs">
            <p class="font-bold">{{ $isEn ? 'Category has not been saved.' : 'Kategori belum disimpan.' }}</p>
            <p class="mt-0.5">{{ $errors->first() }}</p>
        </div>
    @endif

    <!-- Card Form -->
    <div class="bg-[#FDFBF7] border border-[#D8D6C4] rounded-2xl p-6 sm:p-8 shadow-[0_2px_10px_rgba(38,59,44,0.03)]">
        <form method="POST" action="{{ route('categories.store') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Nama Kategori -->
                <div>
                    <label for="name" class="block text-xs font-semibold text-[#263B2C] mb-1.5">
                        {{ $isEn ? 'Category name' : 'Nama kategori' }} <span class="text-[#8E352E]">*</span>
                    </label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                           placeholder="{{ $isEn ? 'e.g. Science & Technology' : 'Contoh: Sains & Teknologi' }}"
                           oninput="document.getElementById('slug-preview').value = this.value.toLowerCase().trim().replace(/[^a-z0-9\s-]/g, '').replace(/\s+/g, '-')"
                           class="w-full px-3.5 py-2.5 text-xs bg-white rounded-lg text-[#263B2C] border transition focus:outline-none
                           {{ $errors->has('name') ? 'border-[#8E352E] text-[#8E352E] focus:border-[#8E352E]' : 'border-[#D8D6C4] focus:border-[#24533D]' }}">
                    @error('name')
                        <p class="text-[11px] font-medium text-[#8E352E] mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Pratinjau Slug -->
                <div>
                    <label for="slug-preview" class="block text-xs font-semibold text-[#263B2C] mb-1.5">
                        Slug
                    </label>
                    <input id="slug-preview" type="text" readonly
                           value="{{ old('name') ? \Illuminate\Support\Str::slug(old('name')) : '' }}"
                           placeholder="{{ $isEn ? 'Generated automatically' : 'Terbuat otomatis' }}"
                           class="w-full px-3.5 py-2.5 text-xs bg-[#F5F1E6] border border-[#D8D6C4] rounded-lg text-[#586B56] cursor-not-allowed">
                </div>
            </div>

            <!-- Tombol Bawah -->
            <div class="pt-3 flex items-center justify-between gap-3">
                <a href="{{ route('categories.index') }}"
                   class="px-4 py-2 rounded-lg border border-[#D8D6C4] bg-white hover:bg-[#F5F1E6] text-[#263B2C] text-xs font-semibold transition">
                    {{ $isEn ? 'Cancel' : 'Batal' }}
                </a>

                <button type="submit"
                        class="bg-[#24533D] hover:bg-[#142318] text-white text-xs font-semibold px-5 py-2.5 rounded-lg transition shadow-xs">
                    {{ $isEn ? 'Save category' : 'Simpan kategori' }}
                </button>
            </div>
        </form>
    </div>

</x-admin-layout>