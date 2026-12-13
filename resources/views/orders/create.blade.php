<x-layout title="Checkout — RuangBaca">

    @php
        $isEn = app()->getLocale() === 'en';
        $items = $cartItems ?? ($cart->items ?? collect());
        $totalQty = $items->sum('quantity');
        $subtotal = $items->sum(fn($item) => ($item->book->price ?? 0) * $item->quantity);
        $shipping = 15000;
        $grandTotal = $subtotal + $shipping;

        $coverBackdrops = ['#D8D6C4', '#C9DBC6', '#E5DCBE', '#E8D0C8'];
    @endphp

    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-16">
        <!-- Breadcrumb -->
        <nav class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#586B56] mb-3 flex items-center gap-1.5">
            <a href="{{ route('cart.index') }}" class="hover:text-[#24533D] transition">{{ $isEn ? 'CART' : 'KERANJANG' }}</a>
            <span>/</span>
            <span class="text-[#263B2C]">CHECKOUT</span>
        </nav>

        <!-- Header -->
        <div class="mb-7">
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#263B2C] tracking-tight">
                Checkout
            </h1>
            <p class="text-xs sm:text-sm text-[#586B56] mt-1">
                {{ $isEn ? 'Fill in the shipping address and review your order before continuing.' : 'Isi alamat pengiriman dan periksa pesanan sebelum melanjutkan.' }}
            </p>
        </div>

        @if($errors->any())
            <div class="mb-6 bg-[#F3D8D6] border border-[#E5B8B4] text-[#8E352E] px-5 py-3.5 rounded-xl text-xs">
                <p class="font-bold">{{ $isEn ? 'Please check your checkout details.' : 'Periksa kembali data pengiriman kamu.' }}</p>
                <p class="mt-0.5">{{ $errors->first() }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-[#F3D8D6] border border-[#E5B8B4] text-[#8E352E] px-5 py-3.5 rounded-xl text-xs font-semibold">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST"
              action="{{ route('checkout.store') }}"
              onsubmit="document.getElementById('full_shipping_address').value = document.getElementById('street_address').value.trim() + ', ' + document.getElementById('city').value + ' ' + document.getElementById('postal_code').value.trim();"
              class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
            @csrf

            <!-- Kolom Kiri: 01 Alamat Pengiriman & 02 Pembayaran -->
            <div class="lg:col-span-8 space-y-6">
                <!-- 01 Alamat Pengiriman -->
                <div class="bg-[#FDFBF7] border border-[#D8D6C4] rounded-2xl p-6 sm:p-7">
                    <h2 class="font-serif text-lg sm:text-xl font-bold text-[#263B2C] mb-5">
                        01 &nbsp;{{ $isEn ? 'Shipping address' : 'Alamat pengiriman' }}
                    </h2>

                    <div class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="recipient_name" class="block text-xs font-semibold text-[#263B2C] mb-1.5">
                                    {{ $isEn ? 'Recipient name' : 'Nama penerima' }} <span class="text-[#8E352E]">*</span>
                                </label>
                                <input id="recipient_name" type="text" name="recipient_name"
                                       value="{{ old('recipient_name', auth()->user()->name ?? '') }}" required
                                       placeholder="Alya Putri"
                                       class="w-full px-3.5 py-2.5 text-xs bg-white border border-[#D8D6C4] rounded-lg text-[#263B2C] focus:outline-none focus:border-[#24533D]">
                            </div>

                            <div>
                                <label for="phone" class="block text-xs font-semibold text-[#263B2C] mb-1.5">
                                    {{ $isEn ? 'Phone number' : 'Nomor ponsel' }} <span class="text-[#8E352E]">*</span>
                                </label>
                                <input id="phone" type="text" name="phone"
                                       value="{{ old('phone') }}" required
                                       placeholder="0812 0000 1048"
                                       class="w-full px-3.5 py-2.5 text-xs bg-white border border-[#D8D6C4] rounded-lg text-[#263B2C] focus:outline-none focus:border-[#24533D]">
                            </div>
                        </div>

                        <div>
                            <label for="street_address" class="block text-xs font-semibold text-[#263B2C] mb-1.5">
                                {{ $isEn ? 'Full address' : 'Alamat lengkap' }} <span class="text-[#8E352E]">*</span>
                            </label>
                            <input id="street_address" type="text" name="street_address"
                                   value="{{ old('street_address') }}" required
                                   placeholder="Jl. Melati No. 12, Kecamatan Banyumanik"
                                   class="w-full px-3.5 py-2.5 text-xs bg-white border border-[#D8D6C4] rounded-lg text-[#263B2C] focus:outline-none focus:border-[#24533D]">
                            <!-- Gabungan alamat lengkap + kota + kode pos yang dikirim ke database -->
                            <input type="hidden" name="shipping_address" id="full_shipping_address" value="{{ old('shipping_address') }}">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="city" class="block text-xs font-semibold text-[#263B2C] mb-1.5">
                                    {{ $isEn ? 'City / Regency' : 'Kota / Kabupaten' }} <span class="text-[#8E352E]">*</span>
                                </label>
                                <select id="city" name="city" required
                                        class="w-full px-3.5 py-2.5 text-xs bg-white border border-[#D8D6C4] rounded-lg text-[#263B2C] focus:outline-none focus:border-[#24533D]">
                                    @foreach(['Semarang', 'Jakarta', 'Bandung', 'Yogyakarta', 'Surabaya', 'Malang', 'Solo', 'Makassar'] as $cityOption)
                                        <option value="{{ $cityOption }}" {{ old('city', 'Semarang') === $cityOption ? 'selected' : '' }}>
                                            {{ $cityOption }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="postal_code" class="block text-xs font-semibold text-[#263B2C] mb-1.5">
                                    {{ $isEn ? 'Postal code' : 'Kode pos' }} <span class="text-[#8E352E]">*</span>
                                </label>
                                <input id="postal_code" type="text" name="postal_code"
                                       value="{{ old('postal_code') }}" required
                                       placeholder="50264"
                                       class="w-full px-3.5 py-2.5 text-xs bg-white border border-[#D8D6C4] rounded-lg text-[#263B2C] focus:outline-none focus:border-[#24533D]">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 02 Pembayaran -->
                <div class="bg-[#FDFBF7] border border-[#D8D6C4] rounded-2xl p-6 sm:p-7"
                     x-data="{ method: '{{ old('payment_method', 'bank_transfer') }}' }">
                    <h2 class="font-serif text-lg sm:text-xl font-bold text-[#263B2C] mb-4">
                        02 &nbsp;{{ $isEn ? 'Payment' : 'Pembayaran' }}
                    </h2>

                    <div class="space-y-3">
                        <!-- Opsi 1: Transfer Bank -->
                        <label @click="method = 'bank_transfer'"
                               :class="method === 'bank_transfer' ? 'border-[#24533D] bg-[#F7F4EA]' : 'border-[#D8D6C4] bg-white'"
                               class="flex items-start gap-3 p-4 rounded-xl border cursor-pointer transition">
                            <input type="radio" name="payment_method" value="bank_transfer"
                                   x-model="method"
                                   class="mt-0.5 text-[#24533D] focus:ring-[#24533D]">
                            <div>
                                <span class="block text-xs font-bold text-[#263B2C]">
                                    {{ $isEn ? 'Bank transfer' : 'Transfer bank' }}
                                </span>
                                <span class="block text-[11px] text-[#586B56] mt-0.5">
                                    {{ $isEn ? 'Pay after your order number is issued.' : 'Bayar setelah nomor pesanan diterbitkan.' }}
                                </span>
                            </div>
                        </label>

                        <!-- Opsi 2: Bayar di Tempat -->
                        <label @click="method = 'cod'"
                               :class="method === 'cod' ? 'border-[#24533D] bg-[#F7F4EA]' : 'border-[#D8D6C4] bg-white'"
                               class="flex items-start gap-3 p-4 rounded-xl border cursor-pointer transition">
                            <input type="radio" name="payment_method" value="cod"
                                   x-model="method"
                                   class="mt-0.5 text-[#24533D] focus:ring-[#24533D]">
                            <div>
                                <span class="block text-xs font-bold text-[#263B2C]">
                                    {{ $isEn ? 'Cash on delivery' : 'Bayar di tempat' }}
                                </span>
                                <span class="block text-[11px] text-[#586B56] mt-0.5">
                                    {{ $isEn ? 'Pay when the package arrives.' : 'Bayar saat paket diterima.' }}
                                </span>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Ringkasan Pesanan -->
            <div class="lg:col-span-4 bg-[#FDFBF7] border border-[#D8D6C4] rounded-2xl p-6">
                <h2 class="font-serif text-xl font-bold text-[#263B2C] mb-4">
                    {{ $isEn ? 'Order summary' : 'Ringkasan pesanan' }}
                </h2>

                <!-- Daftar Item Mini -->
                <div class="space-y-3 pb-4 border-b border-[#EDE9D9]">
                    @foreach($items as $item)
                        @php
                            $book = $item->book;
                            $effectiveIndex = max(0, ($book->id ?? 1) - 1);
                            $backdrop = $coverBackdrops[$effectiveIndex % 4];
                            $theme = $book->theme ?? ['plum', 'forest', 'amber', 'terracotta'][$effectiveIndex % 4];
                            $codeNumber = $book->code ?? str_pad($effectiveIndex + 1, 2, '0', STR_PAD_LEFT);
                        @endphp
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div style="background-color: {{ $backdrop }};"
                                     class="w-11 h-14 rounded-lg p-1.5 flex items-center justify-center shrink-0">
                                    @if(!empty($book->cover))
                                        <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}"
                                             class="w-7 h-10 object-cover rounded">
                                    @else
                                        <div class="w-7 h-10 rounded p-1 flex flex-col justify-between text-white
                                            {{ $theme === 'forest' ? 'bg-[#244434]' : ($theme === 'amber' ? 'bg-[#E5C267] text-[#263B2C]' : ($theme === 'terracotta' ? 'bg-[#D99B78] text-[#263B2C]' : 'bg-[#4A2525]')) }}">
                                            <span class="text-[3.5px] opacity-80">{{ $codeNumber }}</span>
                                            <span class="font-serif text-[5px] font-bold leading-tight line-clamp-2">{{ $book->title }}</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-[#263B2C] truncate">{{ $book->title }}</p>
                                    <p class="text-[11px] text-[#586B56]">{{ $item->quantity }} {{ $isEn ? 'book(s)' : 'buku' }}</p>
                                </div>
                            </div>

                            <span class="text-xs font-bold text-[#263B2C] shrink-0">
                                Rp{{ number_format((float) (($book->price ?? 0) * $item->quantity), 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                </div>

                <!-- Rincian Biaya -->
                <div class="space-y-2.5 text-xs py-4 border-b border-[#EDE9D9]">
                    <div class="flex items-center justify-between">
                        <span class="text-[#586B56]">Subtotal ({{ $totalQty }} {{ $isEn ? 'books' : 'buku' }})</span>
                        <span class="font-semibold text-[#263B2C]">Rp{{ number_format((float) $subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[#586B56]">{{ $isEn ? 'Regular shipping' : 'Ongkir reguler' }}</span>
                        <span class="font-semibold text-[#263B2C]">Rp{{ number_format((float) $shipping, 0, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Total Pembayaran -->
                <div class="flex items-baseline justify-between py-4">
                    <span class="text-xs font-bold text-[#263B2C]">{{ $isEn ? 'Total payment' : 'Total pembayaran' }}</span>
                    <span class="font-serif text-xl font-bold text-[#263B2C]">Rp{{ number_format((float) $grandTotal, 0, ',', '.') }}</span>
                </div>

                <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 bg-[#24533D] hover:bg-[#142318] text-white text-xs font-semibold px-5 py-3 rounded-lg transition shadow-xs">
                    <span>{{ $isEn ? 'Place order' : 'Buat pesanan' }}</span>
                    <span>&rarr;</span>
                </button>
            </div>
        </form>
    </section>

</x-layout>