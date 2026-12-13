<x-layout :title="'Invoice ' . ($order->order_code ?? '') . ' — RuangBaca'">

    @php
        $isEn = app()->getLocale() === 'en';
        $orderCode = $order->order_code ?? ('#RB-' . str_pad((string) ($order->id ?? 1048), 4, '0', STR_PAD_LEFT));
        $status = $order->status ?? 'pending';

        $stepIndex = match ($status) {
            'pending'   => 1,
            'paid'      => 2,
            'shipped'   => 3,
            'completed' => 4,
            default     => 0, // cancelled
        };

        $statusBadges = [
            'pending'   => ['label' => $isEn ? 'Awaiting payment' : 'Menunggu pembayaran', 'cls' => 'bg-[#F3E2B8] text-[#7D5E18]'],
            'paid'      => ['label' => $isEn ? 'Paid' : 'Dibayar', 'cls' => 'bg-[#D5E1CE] text-[#24533D]'],
            'shipped'   => ['label' => $isEn ? 'Shipped' : 'Dikirim', 'cls' => 'bg-[#E5E8CE] text-[#586B56]'],
            'completed' => ['label' => $isEn ? 'Completed' : 'Selesai', 'cls' => 'bg-[#D5E1CE] text-[#24533D]'],
            'cancelled' => ['label' => $isEn ? 'Cancelled' : 'Dibatalkan', 'cls' => 'bg-[#F3D8D6] text-[#8E352E]'],
        ];
        $currentBadge = $statusBadges[$status] ?? $statusBadges['pending'];

        $steps = [
            1 => $isEn ? 'Awaiting payment' : 'Menunggu pembayaran',
            2 => $isEn ? 'Paid' : 'Dibayar',
            3 => $isEn ? 'Shipped' : 'Dikirim',
            4 => $isEn ? 'Completed' : 'Selesai',
        ];

        $items = $order->items ?? collect();
        $totalQty = $items->sum('quantity');
        $itemsSubtotal = (float) $items->sum('subtotal');
        $totalPayment = (float) ($order->total_price ?? $itemsSubtotal);
        $shippingCost = max(0, $totalPayment - $itemsSubtotal);

        $rawPayment = strtolower((string) ($order->payment_method ?? 'bank_transfer'));
        $isBankTransfer = in_array($rawPayment, ['bank_transfer', 'transfer bank', 'transfer'], true);
        $paymentLabel = $isBankTransfer
            ? ($isEn ? 'Bank transfer' : 'Transfer bank')
            : ($isEn ? 'Cash on delivery' : 'Bayar di tempat');

        $coverBackdrops = ['#D8D6C4', '#C9DBC6', '#E5DCBE', '#E8D0C8'];
    @endphp

    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-16">
        <!-- Link Kembali -->
        <div class="mb-5">
            <a href="{{ route('orders.index') }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#263B2C] hover:text-[#24533D] transition">
                <span>&larr;</span>
                <span>{{ $isEn ? 'Back to order list' : 'Kembali ke daftar pesanan' }}</span>
            </a>
        </div>

        <!-- Header Invoice & Status Badge -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">
            <div>
                <span class="block text-[10px] font-bold uppercase tracking-[0.14em] text-[#586B56] mb-1">
                    INVOICE
                </span>
                <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#263B2C] tracking-tight">
                    {{ $isEn ? 'Order' : 'Pesanan' }} {{ $orderCode }}
                </h1>
            </div>

            <span class="self-start sm:self-auto px-3.5 py-1.5 rounded-full text-xs font-semibold {{ $currentBadge['cls'] }}">
                {{ $currentBadge['label'] }}
            </span>
        </div>

        <!-- Kartu Status Pesanan (Stepper 4 Tahap) -->
        <div class="bg-[#FDFBF7] border border-[#D8D6C4] rounded-2xl p-5 sm:p-6 mb-6">
            <div class="flex items-center justify-between gap-4 mb-5">
                <h2 class="text-sm font-bold text-[#263B2C]">
                    {{ $isEn ? 'Order status' : 'Status pesanan' }}
                </h2>
                <span class="text-xs text-[#586B56]">
                    @if($stepIndex > 0)
                        {{ $stepIndex }} {{ $isEn ? 'of 4 stages' : 'dari 4 tahap' }}
                    @else
                        {{ $isEn ? 'Order cancelled' : 'Pesanan dibatalkan' }}
                    @endif
                </span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach($steps as $num => $label)
                    @php
                        $isDoneOrActive = $stepIndex >= $num;
                    @endphp
                    <div class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-full text-[10px] font-bold flex items-center justify-center shrink-0
                            {{ $isDoneOrActive ? 'bg-[#24533D] text-white' : 'bg-[#EDE9D9] text-[#586B56]' }}">
                            {{ str_pad((string) $num, 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <span class="text-xs {{ $isDoneOrActive ? 'font-bold text-[#263B2C]' : 'font-medium text-[#586B56]' }}">
                            {{ $label }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Grid Konten Bawah: Kiri (Barang Dipesan & Alamat) | Kanan (Invoice) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Kolom Kiri -->
            <div class="lg:col-span-8 space-y-6">
                <!-- Kartu Barang Dipesan -->
                <div class="bg-[#FDFBF7] border border-[#D8D6C4] rounded-2xl p-6">
                    <h2 class="text-base font-bold text-[#263B2C] mb-4">
                        {{ $isEn ? 'Ordered items' : 'Barang dipesan' }}
                    </h2>

                    <div class="divide-y divide-[#EDE9D9]">
                        @foreach($items as $item)
                            @php
                                $book = $item->book;
                                $effectiveIndex = max(0, ($book->id ?? 1) - 1);
                                $backdrop = $coverBackdrops[$effectiveIndex % 4];
                                $theme = $book->theme ?? ['plum', 'forest', 'amber', 'terracotta'][$effectiveIndex % 4];
                                $codeNumber = $book->code ?? str_pad($effectiveIndex + 1, 2, '0', STR_PAD_LEFT);
                                $authorName = is_object($book?->author) ? $book->author->name : ($book->author ?? '—');
                            @endphp

                            <div class="py-3.5 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <!-- Miniatur Sampul -->
                                    <div style="background-color: {{ $backdrop }};"
                                         class="w-12 h-16 rounded-lg p-1.5 flex items-center justify-center shrink-0">
                                        @if(!empty($book->cover))
                                            <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}"
                                                 class="w-8 h-12 object-cover rounded">
                                        @else
                                            <div class="w-8 h-12 rounded p-1 flex flex-col justify-between text-white
                                                {{ $theme === 'forest' ? 'bg-[#244434]' : ($theme === 'amber' ? 'bg-[#E5C267] text-[#263B2C]' : ($theme === 'terracotta' ? 'bg-[#D99B78] text-[#263B2C]' : 'bg-[#4A2525]')) }}">
                                                <span class="text-[3.5px] opacity-80">{{ $codeNumber }}</span>
                                                <span class="font-serif text-[5.5px] font-bold leading-tight line-clamp-2">{{ $book->title ?? 'Buku' }}</span>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="min-w-0">
                                        <p class="text-xs sm:text-sm font-bold text-[#263B2C] truncate">
                                            {{ $book->title ?? 'Buku' }}
                                        </p>
                                        <p class="text-[11px] text-[#586B56] mt-0.5">
                                            {{ $authorName }} &middot; {{ $item->quantity }} {{ $isEn ? 'book(s)' : 'buku' }}
                                        </p>
                                    </div>
                                </div>

                                <span class="text-xs sm:text-sm font-bold text-[#263B2C] shrink-0">
                                    Rp{{ number_format((float) $item->subtotal, 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Kartu Alamat Pengiriman -->
                <div class="bg-[#FDFBF7] border border-[#D8D6C4] rounded-2xl p-6">
                    <h2 class="text-base font-bold text-[#263B2C] mb-3">
                        {{ $isEn ? 'Shipping address' : 'Alamat pengiriman' }}
                    </h2>

                    <p class="text-xs font-bold text-[#263B2C]">
                        {{ $order->user->name ?? auth()->user()->name ?? 'Pembaca' }}
                    </p>
                    <p class="text-xs text-[#586B56] mt-1 leading-relaxed">
                        {{ $order->shipping_address ?? '—' }}
                    </p>
                </div>
            </div>

            <!-- Kolom Kanan: Kartu Invoice -->
            <div class="lg:col-span-4 bg-[#FDFBF7] border border-[#D8D6C4] rounded-2xl p-6">
                <h2 class="text-base font-bold text-[#263B2C]">
                    Invoice
                </h2>
                <p class="text-xs text-[#586B56] mt-1 pb-4 border-b border-[#EDE9D9]">
                    {{ $isEn ? 'Order' : 'Pesanan' }} {{ $orderCode }}
                </p>

                <!-- Rincian Subtotal & Ongkir -->
                <div class="space-y-2.5 text-xs py-4 border-b border-[#EDE9D9]">
                    <div class="flex items-center justify-between">
                        <span class="text-[#586B56]">Subtotal ({{ $totalQty }} {{ $isEn ? 'books' : 'buku' }})</span>
                        <span class="font-semibold text-[#263B2C]">Rp{{ number_format($itemsSubtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[#586B56]">{{ $isEn ? 'Regular shipping' : 'Ongkir reguler' }}</span>
                        <span class="font-semibold text-[#263B2C]">
                            {{ $shippingCost > 0 ? 'Rp' . number_format($shippingCost, 0, ',', '.') : ($isEn ? 'Free' : 'Gratis') }}
                        </span>
                    </div>
                </div>

                <!-- Total Pembayaran -->
                <div class="flex items-baseline justify-between py-4">
                    <span class="text-xs font-bold text-[#263B2C]">{{ $isEn ? 'Total payment' : 'Total pembayaran' }}</span>
                    <span class="font-serif text-xl font-bold text-[#263B2C]">Rp{{ number_format($totalPayment, 0, ',', '.') }}</span>
                </div>

                <!-- Box Metode Pembayaran -->
                <div class="bg-[#F5F1E6] rounded-xl p-3.5 mb-4">
                    <span class="block text-[11px] text-[#586B56]">
                        {{ $isEn ? 'Payment method' : 'Metode pembayaran' }}
                    </span>
                    <span class="block text-xs font-bold text-[#263B2C] mt-0.5">
                        {{ $paymentLabel }}
                    </span>
                    <span class="block text-[11px] text-[#586B56] mt-1 leading-relaxed">
                        @if($isBankTransfer)
                            {{ $isEn ? 'Complete your payment to continue processing the order.' : 'Selesaikan pembayaran untuk melanjutkan pesanan.' }}
                        @else
                            {{ $isEn ? 'Pay in cash when your package arrives.' : 'Bayar tunai saat paket diterima.' }}
                        @endif
                    </span>
                </div>

                <!-- Tombol Lihat Instruksi Pembayaran -->
                <a href="{{ route('orders.success', $order) }}"
                   class="w-full inline-flex items-center justify-center gap-2 bg-[#24533D] hover:bg-[#142318] text-white text-xs font-semibold px-4 py-3 rounded-lg transition">
                    <span>{{ $isEn ? 'View payment instructions' : 'Lihat instruksi pembayaran' }}</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>
    </section>

</x-layout>