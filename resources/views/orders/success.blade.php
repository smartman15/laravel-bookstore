<x-layout title="Pesanan Berhasil Dibuat — RuangBaca">

    @php
        $isEn = app()->getLocale() === 'en';
        $orderCode = $order->order_code ?? ('#RB-' . str_pad((string) ($order->id ?? 1048), 4, '0', STR_PAD_LEFT));
        $customerName = $order->user->name ?? auth()->user()->name ?? 'Pembaca';
        $rawPayment = strtolower((string) ($order->payment_method ?? 'bank_transfer'));
        $isBankTransfer = in_array($rawPayment, ['bank_transfer', 'transfer bank', 'transfer'], true);
        $paymentLabel = $isBankTransfer
            ? ($isEn ? 'Bank transfer' : 'Transfer bank')
            : ($isEn ? 'Cash on delivery' : 'Bayar di tempat');
        $totalAmount = (float) ($order->total_price ?? 0);
    @endphp

    <section class="max-w-2xl mx-auto px-4 sm:px-6 pt-12 pb-16">
        <div class="bg-[#FDFBF7] border border-[#D8D6C4] rounded-2xl p-6 sm:p-10 shadow-[0_2px_12px_rgba(38,59,44,0.03)]">
            <!-- Ikon Centang -->
            <div class="w-10 h-10 rounded-xl bg-[#D5E1CE] text-[#24533D] flex items-center justify-center mb-5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <!-- Nomor Pesanan -->
            <span class="block text-[10px] font-bold uppercase tracking-[0.16em] text-[#24533D] mb-2">
                {{ $isEn ? 'ORDER' : 'PESANAN' }} {{ $orderCode }}
            </span>

            <!-- Judul Utama -->
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#263B2C] tracking-tight">
                {{ $isEn ? 'Order placed successfully' : 'Pesanan berhasil dibuat' }}
            </h1>

            <p class="text-xs sm:text-sm text-[#586B56] mt-2">
                {{ $isEn
                    ? "Thank you, {$customerName}! Your order will be processed once payment is confirmed."
                    : "Terima kasih, {$customerName}! Pesanan akan diproses setelah pembayaran dikonfirmasi." }}
            </p>

            <!-- Kotak Alert Status & Nomor Rekening Bank -->
            <div class="mt-6 bg-[#F3E2B8] border border-[#E6CE94] rounded-xl p-4 sm:p-5 text-[#6E5214]">
                <p class="text-xs font-bold">
                    {{ $isBankTransfer ? ($isEn ? 'Awaiting payment' : 'Menunggu pembayaran') : ($isEn ? 'Order confirmed (COD)' : 'Pesanan diproses (Bayar di tempat)') }}
                </p>
                <p class="text-xs mt-1 leading-relaxed">
                    @if($isBankTransfer)
                        {{ $isEn
                            ? 'Complete your payment via bank transfer to the account below and include your order code in the transfer note.'
                            : 'Selesaikan pembayaran melalui transfer bank ke rekening berikut dan cantumkan kode pesanan pada berita transfer.' }}
                    @else
                        {{ $isEn
                            ? 'Please prepare the exact total amount when our courier delivers your package.'
                            : 'Silakan siapkan uang pas sesuai total pembayaran saat kurir mengantarkan paket kamu.' }}
                    @endif
                </p>

                @if($isBankTransfer)
                    <div class="mt-3.5 pt-3.5 border-t border-[#DFC586] flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-[#FAF3DE] rounded-lg px-3.5 py-3">
                        <div>
                            <span class="block text-[10px] font-bold uppercase tracking-[0.12em] text-[#7D5E18]">
                                BANK BCA &middot; A.N. PT RUANGBACA AKSARA
                            </span>
                            <span class="block font-mono text-base sm:text-lg font-bold text-[#263B2C] tracking-wider mt-0.5">
                                8465 2910 48
                            </span>
                        </div>

                        <button type="button"
                                onclick="
                                    navigator.clipboard.writeText('8465291048');
                                    this.textContent = '{{ $isEn ? 'Copied!' : 'Tersalin!' }}';
                                    setTimeout(() => this.textContent = '{{ $isEn ? 'Copy account' : 'Salin no. rek' }}', 2000);
                                "
                                class="self-start sm:self-center px-3.5 py-1.5 rounded-md bg-[#24533D] hover:bg-[#142318] text-white text-[11px] font-semibold transition shrink-0">
                            {{ $isEn ? 'Copy account' : 'Salin no. rek' }}
                        </button>
                    </div>
                @endif
            </div>

            <!-- Rincian Metode & Total Pembayaran -->
            <div class="mt-6 pt-2 divide-y divide-[#EDE9D9] text-xs border-b border-[#EDE9D9]">
                <div class="py-3 flex items-center justify-between">
                    <span class="text-[#586B56]">{{ $isEn ? 'Payment method' : 'Metode pembayaran' }}</span>
                    <span class="font-bold text-[#263B2C]">{{ $paymentLabel }}</span>
                </div>
                <div class="py-3 flex items-center justify-between">
                    <span class="text-[#586B56]">{{ $isEn ? 'Total payment' : 'Total pembayaran' }}</span>
                    <span class="font-bold text-[#263B2C]">Rp{{ number_format($totalAmount, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Tombol Aksi Bawah -->
            <div class="mt-6 flex flex-wrap items-center gap-3">
                <a href="{{ route('orders.show', $order) }}"
                   class="inline-flex items-center gap-2 bg-[#24533D] hover:bg-[#142318] text-white text-xs font-semibold px-5 py-2.5 rounded-lg transition">
                    <span>{{ $isEn ? 'View order invoice' : 'Lihat detail pesanan' }}</span>
                    <span>&rarr;</span>
                </a>

                <a href="{{ route('books.index') }}"
                   class="inline-flex items-center justify-center bg-[#EFECE0] hover:bg-[#E2DEC9] text-[#263B2C] text-xs font-semibold px-5 py-2.5 rounded-lg transition">
                    {{ $isEn ? 'Back to catalog' : 'Kembali ke katalog' }}
                </a>
            </div>
        </div>
    </section>

</x-layout>