<x-admin-layout title="Tambah Buku — RuangBaca" breadcrumb="Buku">

    @php
        $isEn = app()->getLocale() === 'en';
        $publisherOptions = $publishers ?? collect(session('publishers_data', [
            ['id' => 1, 'name' => 'Ruang Aksara'],
            ['id' => 2, 'name' => 'Pustaka Sore'],
            ['id' => 3, 'name' => 'Rumpun Kata'],
            ['id' => 4, 'name' => 'Saku Cerita'],
        ]))->map(fn ($item) => (object) $item);
    @endphp

    <!-- Header Judul -->
    <div class="mb-6">
        <span class="block text-[10px] font-bold uppercase tracking-[0.14em] text-[#586B56] mb-1.5">
            {{ $isEn ? 'BOOKS / ADD DATA' : 'BUKU / TAMBAH DATA' }}
        </span>
        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#263B2C] tracking-tight">
            {{ $isEn ? 'Add book' : 'Tambah buku' }}
        </h1>
        <p class="text-xs sm:text-sm text-[#586B56] mt-1">
            {{ $isEn ? 'Fill in the new book details. Fields marked with * are required.' : 'Lengkapi data buku baru. Kolom bertanda * wajib diisi.' }}
        </p>
    </div>

    <!-- Banner Error Validasi -->
    @if($errors->any())
        <div class="mb-6 bg-[#F3D8D6] border border-[#E5B8B4] text-[#8E352E] px-5 py-3.5 rounded-xl text-xs">
            <p class="font-bold">{{ $isEn ? 'Book has not been saved.' : 'Data buku belum disimpan.' }}</p>
            <p class="mt-0.5">{{ $errors->first() }}</p>
        </div>
    @endif

    <!-- Card Form -->
    <div class="bg-[#FDFBF7] border border-[#D8D6C4] rounded-2xl p-6 sm:p-8 shadow-[0_2px_10px_rgba(38,59,44,0.03)]">
        <form method="POST" action="{{ route('books.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- Baris 1: Judul Buku & Kategori -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="title" class="block text-xs font-semibold text-[#263B2C] mb-1.5">
                        {{ $isEn ? 'Book title' : 'Judul buku' }} <span class="text-[#8E352E]">*</span>
                    </label>
                    <input id="title" type="text" name="title" value="{{ old('title') }}" required
                           placeholder="{{ $isEn ? 'e.g. Between Pauses' : 'Contoh: Di Antara Jeda' }}"
                           class="w-full px-3.5 py-2.5 text-xs bg-white rounded-lg text-[#263B2C] border transition focus:outline-none
                           {{ $errors->has('title') ? 'border-[#8E352E] text-[#8E352E] focus:border-[#8E352E]' : 'border-[#D8D6C4] focus:border-[#24533D]' }}">
                    @error('title')
                        <p class="text-[11px] font-medium text-[#8E352E] mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category" class="block text-xs font-semibold text-[#263B2C] mb-1.5">
                        {{ $isEn ? 'Category' : 'Kategori' }} <span class="text-[#8E352E]">*</span>
                    </label>
                    <select id="category" name="category" required
                            class="w-full px-3.5 py-2.5 text-xs bg-white rounded-lg text-[#263B2C] border transition focus:outline-none
                            {{ $errors->has('category') ? 'border-[#8E352E] focus:border-[#8E352E]' : 'border-[#D8D6C4] focus:border-[#24533D]' }}">
                        <option value="">{{ $isEn ? 'Select category...' : 'Pilih kategori...' }}</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) old('category') === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category')
                        <p class="text-[11px] font-medium text-[#8E352E] mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Baris 2: Penulis & Penerbit -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="author_id" class="block text-xs font-semibold text-[#263B2C] mb-1.5">
                        {{ $isEn ? 'Author' : 'Penulis' }} <span class="text-[#8E352E]">*</span>
                    </label>
                    @if(isset($authors) && $authors->count() > 0)
                        <select id="author_id" name="author_id" required
                                class="w-full px-3.5 py-2.5 text-xs bg-white rounded-lg text-[#263B2C] border transition focus:outline-none
                                {{ $errors->has('author_id') || $errors->has('author') ? 'border-[#8E352E] focus:border-[#8E352E]' : 'border-[#D8D6C4] focus:border-[#24533D]' }}">
                            <option value="">{{ $isEn ? 'Select author...' : 'Pilih penulis...' }}</option>
                            @foreach($authors as $author)
                                <option value="{{ $author->id }}" {{ (string) old('author_id') === (string) $author->id ? 'selected' : '' }}>
                                    {{ $author->name }}
                                </option>
                            @endforeach
                        </select>
                    @else
                        <input id="author" type="text" name="author" value="{{ old('author') }}" required
                               placeholder="{{ $isEn ? 'Author name...' : 'Nama penulis...' }}"
                               class="w-full px-3.5 py-2.5 text-xs bg-white rounded-lg text-[#263B2C] border border-[#D8D6C4] focus:outline-none focus:border-[#24533D] transition">
                    @endif
                    @error('author_id')
                        <p class="text-[11px] font-medium text-[#8E352E] mt-1.5">{{ $message }}</p>
                    @enderror
                    @error('author')
                        <p class="text-[11px] font-medium text-[#8E352E] mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="publisher_id" class="block text-xs font-semibold text-[#263B2C] mb-1.5">
                        {{ $isEn ? 'Publisher' : 'Penerbit' }} <span class="text-[#8E352E]">*</span>
                    </label>
                    <select id="publisher_id" name="publisher_id" required
                            class="w-full px-3.5 py-2.5 text-xs bg-white rounded-lg text-[#263B2C] border transition focus:outline-none
                            {{ $errors->has('publisher_id') ? 'border-[#8E352E] focus:border-[#8E352E]' : 'border-[#D8D6C4] focus:border-[#24533D]' }}">
                        <option value="">{{ $isEn ? 'Select publisher...' : 'Pilih penerbit...' }}</option>
                        @foreach($publisherOptions as $publisher)
                            <option value="{{ $publisher->id }}" {{ (string) old('publisher_id') === (string) $publisher->id ? 'selected' : '' }}>
                                {{ $publisher->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('publisher_id')
                        <p class="text-[11px] font-medium text-[#8E352E] mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Baris 3: Harga & Stok -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="price" class="block text-xs font-semibold text-[#263B2C] mb-1.5">
                        {{ $isEn ? 'Price (Rp)' : 'Harga (Rp)' }} <span class="text-[#8E352E]">*</span>
                    </label>
                    <input id="price" type="number" name="price" value="{{ old('price') }}" required
                           placeholder="129000"
                           class="w-full px-3.5 py-2.5 text-xs bg-white rounded-lg border transition focus:outline-none
                           {{ $errors->has('price') ? 'border-[#8E352E] text-[#8E352E] focus:border-[#8E352E]' : 'border-[#D8D6C4] text-[#263B2C] focus:border-[#24533D]' }}">
                    @error('price')
                        <p class="text-[11px] font-medium text-[#8E352E] mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="stock" class="block text-xs font-semibold text-[#263B2C] mb-1.5">
                        {{ $isEn ? 'Stock' : 'Stok' }} <span class="text-[#8E352E]">*</span>
                    </label>
                    <input id="stock" type="number" name="stock" value="{{ old('stock', 10) }}" required
                           class="w-full px-3.5 py-2.5 text-xs bg-white rounded-lg border transition focus:outline-none
                           {{ $errors->has('stock') ? 'border-[#8E352E] text-[#8E352E] focus:border-[#8E352E]' : 'border-[#D8D6C4] text-[#263B2C] focus:border-[#24533D]' }}">
                    @error('stock')
                        <p class="text-[11px] font-medium text-[#8E352E] mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Baris 4: Sinopsis -->
            <div>
                <label for="description" class="block text-xs font-semibold text-[#263B2C] mb-1.5">
                    {{ $isEn ? 'Synopsis' : 'Sinopsis' }} <span class="text-[#8E352E]">*</span>
                </label>
                <textarea id="description" name="description" rows="2" required
                          placeholder="{{ $isEn ? 'Write a brief summary of the book...' : 'Tulis ringkasan singkat isi buku...' }}"
                          class="w-full px-3.5 py-2.5 text-xs bg-white rounded-lg text-[#263B2C] border transition focus:outline-none
                          {{ $errors->has('description') ? 'border-[#8E352E] focus:border-[#8E352E]' : 'border-[#D8D6C4] focus:border-[#24533D]' }}">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-[11px] font-medium text-[#8E352E] mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <!-- Baris 5: ISBN & Sampul Buku -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="isbn" class="block text-xs font-semibold text-[#263B2C] mb-1.5">
                        ISBN <span class="text-[#8E352E]">*</span>
                    </label>
                    <input id="isbn" type="text" name="isbn" value="{{ old('isbn', '978-623-90000-1-2') }}"
                           placeholder="978-623-90000-1-2"
                           class="w-full px-3.5 py-2.5 text-xs bg-white rounded-lg text-[#263B2C] border border-[#D8D6C4] focus:outline-none focus:border-[#24533D] transition">
                </div>

                <div>
                    <label for="cover" class="block text-xs font-semibold text-[#263B2C] mb-1.5">
                        {{ $isEn ? 'Book cover' : 'Sampul buku' }}
                    </label>
                    <label for="cover"
                           class="flex items-center justify-between w-full px-3.5 py-2.5 text-xs bg-white border border-[#D8D6C4] hover:border-[#24533D] rounded-lg text-[#586B56] cursor-pointer transition">
                        <span id="cover-label">{{ $isEn ? 'Choose file · JPG / PNG, max 2 MB' : 'Pilih berkas · JPG / PNG, maks. 2 MB' }}</span>
                        <input id="cover" type="file" name="cover" accept="image/png,image/jpeg" class="hidden"
                               onchange="document.getElementById('cover-label').textContent = this.files[0]?.name || '{{ $isEn ? 'Choose file · JPG / PNG, max 2 MB' : 'Pilih berkas · JPG / PNG, maks. 2 MB' }}'">
                    </label>
                </div>
            </div>

            <!-- Tombol Bawah -->
            <div class="pt-3 flex items-center justify-between gap-3">
                <a href="{{ route('admin.books.index') }}"
                   class="px-4 py-2 rounded-lg border border-[#D8D6C4] bg-white hover:bg-[#F5F1E6] text-[#263B2C] text-xs font-semibold transition">
                    {{ $isEn ? 'Cancel' : 'Batal' }}
                </a>

                <button type="submit"
                        class="bg-[#24533D] hover:bg-[#142318] text-white text-xs font-semibold px-5 py-2.5 rounded-lg transition shadow-xs">
                    {{ $isEn ? 'Save book' : 'Simpan buku' }}
                </button>
            </div>
        </form>
    </div>

</x-admin-layout>