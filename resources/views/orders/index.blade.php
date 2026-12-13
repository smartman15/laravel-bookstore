<x-layout title="Pesanan Saya — RuangBaca">

    @php
        $isEn = app()->getLocale() === 'en';
        $statusBadges = [
            'pending'   => ['label' => $isEn ? 'Awaiting payment' : 'Menunggu pembayaran', 'cls' => 'bg-[#F3E2B8] text-[#7D5E18]'],
            'paid'      => ['label' => $isEn ? 'Paid' : 'Dibayar', 'cls' => 'bg-[#D5E1CE] text-[#24533D]'],
            'shipped'   => ['label' => $isEn ? 'Shipped' : 'Dikirim', 'cls' => 'bg-[#E5E8CE] text-[#586B56]'],
            'completed' => ['label' => $isEn ? 'Completed' : 'Selesai', 'cls' => 'bg-[#D5E1CE] text-[#24533D]'],
            'cancelled' => ['label' => $isEn ? 'Cancelled' : 'Dibatalkan', 'cls' => 'bg-[#F3D8D6] text-[#8E352E]'],
        ];
    @endphp

    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-16">
        <div class="mb-7">
            <span class="block text-[10px] font-bold uppercase tracking-[0.14em] text-[#586B56] mb-1.5">
                {{ $isEn ? 'ACCOUNT / ORDERS' : 'AKUN / PESANAN' }}
            </span>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#263B2C] tracking-tight">
                {{ $isEn ? 'My orders' : 'Pesanan saya' }}
            </h1>
            <p class="text-xs sm:text-sm text-[#586B56] mt-1">
                {{ $isEn ? 'Track your book purchases and payment instructions.' : 'Pantau riwayat pembelian buku dan instruksi pembayaran.' }}
            </p>
        </div>

        <div class="space-y-4">
            @forelse($orders as $order)
                @php
                    $badge = $statusBadges[$order->status] ?? $statusBadges['pending'];
                @endphp
                <div class="bg-[#FDFBF7] border border-[#D8D6C4] rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="font-mono text-xs font-bold text-[#263B2C]">{{ $order->order_code }}</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $badge['cls'] }}">
                                {{ $badge['label'] }}
                            </span>
                        </div>
                        <p class="text-[11px] text-[#586B56] mt-1.5">
                            {{ $order->created_at?->format('d M Y, H:i') }} &middot;
                            {{ $order->payment_method === 'cod' ? ($isEn ? 'Cash on delivery' : 'Bayar di tempat') : ($isEn ? 'Bank transfer' : 'Transfer bank') }}
                        </p>
                    </div>

                    <div class="flex items-center justify-between sm:justify-end gap-4 pt-3 sm:pt-0 border-t sm:border-0 border-[#EDE9D9]">
                        <div class="text-left sm:text-right">
                            <span class="block text-[10px] text-[#586B56]">{{ $isEn ? 'Total' : 'Total pembayaran' }}</span>
                            <span class="font-serif text-base font-bold text-[#263B2C]">
                                Rp{{ number_format((float) $order->total_price, 0, ',', '.') }}
                            </span>
                        </div>

                        <a href="{{ route('orders.show', $order) }}"
                           class="px-3.5 py-2 rounded-lg border border-[#D8D6C4] bg-white hover:bg-[#F5F1E6] text-[#263B2C] text-xs font-semibold transition">
                            {{ $isEn ? 'Details' : 'Detail' }} &rarr;
                        </a>
                    </div>
                </div>
            @empty
                <div class="bg-[#FDFBF7] border border-[#D8D6C4] rounded-2xl p-10 text-center">
                    <p class="font-serif text-lg font-bold text-[#263B2C]">
                        {{ $isEn ? 'No orders yet' : 'Belum ada pesanan' }}
                    </p>
                    <p class="text-xs text-[#586B56] mt-1">
                        {{ $isEn ? 'Your completed checkouts will appear here.' : 'Pesanan yang kamu buat akan muncul di sini.' }}
                    </p>
                    <a href="{{ route('books.index') }}"
                       class="inline-flex items-center gap-2 bg-[#24533D] hover:bg-[#142318] text-white text-xs font-semibold px-5 py-2.5 rounded-lg mt-5 transition">
                        <span>{{ $isEn ? 'Browse catalog' : 'Jelajahi katalog' }}</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            @endforelse
        </div>

        @if(method_exists($orders, 'links'))
            <div class="mt-6">
                {{ $orders->links() }}
            </div>
        @endif
    </section>

</x-layout>