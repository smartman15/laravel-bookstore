<x-admin-layout :title="(app()->getLocale() === 'en' ? 'Admin Dashboard' : 'Dasbor Admin') . ' — RuangBaca'" :breadcrumb="app()->getLocale() === 'en' ? 'Dashboard' : 'Dasbor'">

    @php
        $isEn = app()->getLocale() === 'en';

        $totalBooksCount = $totalBooks ?? 8;
        $activeCategoriesCount = $activeCategories ?? 5;
        $lowStockCount = $lowStockBooksCount ?? 2;
        $todayOrdersCount = $todayOrders ?? 4;
        $needShippingCount = $needShipping ?? 1;
        $todayRevenueAmount = $todayRevenue ?? 580000;
        $paidOrdersCount = $paidOrders ?? 3;

        $weeklySales = $sales7Days ?? [
            ['day' => $isEn ? 'Mon' : 'Sen', 'label' => '210 rb', 'height' => 36, 'highlight' => false],
            ['day' => $isEn ? 'Tue' : 'Sel', 'label' => '320 rb', 'height' => 55, 'highlight' => false],
            ['day' => $isEn ? 'Wed' : 'Rab', 'label' => '280 rb', 'height' => 48, 'highlight' => false],
            ['day' => $isEn ? 'Thu' : 'Kam', 'label' => '455 rb', 'height' => 78, 'highlight' => false],
            ['day' => $isEn ? 'Fri' : 'Jum', 'label' => '390 rb', 'height' => 67, 'highlight' => false],
            ['day' => $isEn ? 'Sat' : 'Sab', 'label' => '520 rb', 'height' => 89, 'highlight' => false],
            ['day' => $isEn ? 'Sun' : 'Min', 'label' => '580 rb', 'height' => 100, 'highlight' => true],
        ];

        $attentionList = $attentionItems ?? [
            ['title' => 'Kota Setelah Hujan', 'badge' => $isEn ? '3 left' : '3 stok', 'type' => 'stock', 'url' => url('/admin/books')],
            ['title' => 'Bintang untuk Nala', 'badge' => $isEn ? '4 left' : '4 stok', 'type' => 'stock', 'url' => url('/admin/books')],
            ['title' => ($isEn ? 'Order' : 'Pesanan') . ' #RB-1046', 'badge' => $isEn ? 'Prepare' : 'Siapkan', 'type' => 'order', 'url' => url('/admin/orders')],
        ];

        $ordersList = $recentOrders ?? collect([
            (object)['id' => 1048, 'code' => '#RB-1048', 'customer' => 'Alya Putri', 'total' => 256000, 'status' => 'Menunggu pembayaran', 'badge_type' => 'warning'],
            (object)['id' => 1047, 'code' => '#RB-1047', 'customer' => 'Rizky Ananta', 'total' => 204000, 'status' => 'Dikirim', 'badge_type' => 'neutral'],
            (object)['id' => 1046, 'code' => '#RB-1046', 'customer' => 'Sinta Dewi', 'total' => 145000, 'status' => 'Dibayar', 'badge_type' => 'success'],
        ]);
    @endphp

    <!-- Heading Halaman -->
    <div class="mb-6">
        <span class="block text-[10px] font-bold uppercase tracking-[0.14em] text-[#586B56] mb-1">
            {{ $isEn ? 'STORE OVERVIEW' : 'RINGKASAN TOKO' }}
        </span>
        <h1 class="font-serif text-3xl font-bold text-[#263B2C] tracking-tight">
            {{ $isEn ? 'Admin dashboard' : 'Dasbor admin' }}
        </h1>
        <p class="text-xs text-[#586B56] mt-1">
            {{ $isEn
                ? 'Monitor book stock, sales, and orders that need attention.'
                : 'Pantau stok buku, penjualan, dan pesanan yang perlu ditangani.' }}
        </p>
    </div>

    <!-- 1. GRID 4 KARTU STATISTIK -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        <!-- Kartu 1: Judul buku -->
        <div class="bg-[#FDFBF7] border border-[#D8D6C4] rounded-xl p-4 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs text-[#586B56] font-medium">{{ $isEn ? 'Book titles' : 'Judul buku' }}</span>
                <span class="w-7 h-7 rounded-lg bg-[#E6E8D6] text-[#24533D] flex items-center justify-center">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <p class="font-serif text-2xl font-bold text-[#263B2C]">{{ $totalBooksCount }}</p>
                <p class="text-[11px] text-[#586B56] mt-0.5">{{ $activeCategoriesCount }} {{ $isEn ? 'active categories' : 'kategori aktif' }}</p>
            </div>
        </div>

        <!-- Kartu 2: Stok menipis -->
        <div class="bg-[#FDFBF7] border border-[#D8D6C4] rounded-xl p-4 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs text-[#586B56] font-medium">{{ $isEn ? 'Low stock' : 'Stok menipis' }}</span>
                <span class="w-7 h-7 rounded-lg bg-[#F5E6C4] text-[#9A6B16] flex items-center justify-center">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <p class="font-serif text-2xl font-bold text-[#263B2C]">{{ $lowStockCount }}</p>
                <p class="text-[11px] text-[#586B56] mt-0.5">{{ $isEn ? 'Remaining stock <= 5' : 'Stok tersisa <= 5' }}</p>
            </div>
        </div>

        <!-- Kartu 3: Pesanan hari ini -->
        <div class="bg-[#FDFBF7] border border-[#D8D6C4] rounded-xl p-4 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs text-[#586B56] font-medium">{{ $isEn ? "Today's orders" : 'Pesanan hari ini' }}</span>
                <span class="w-7 h-7 rounded-lg bg-[#E6E8D6] text-[#24533D] flex items-center justify-center">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <p class="font-serif text-2xl font-bold text-[#263B2C]">{{ $todayOrdersCount }}</p>
                <p class="text-[11px] text-[#586B56] mt-0.5">{{ $needShippingCount }} {{ $isEn ? 'need shipping' : 'perlu dikirim' }}</p>
            </div>
        </div>

        <!-- Kartu 4: Penjualan hari ini -->
        <div class="bg-[#FDFBF7] border border-[#D8D6C4] rounded-xl p-4 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs text-[#586B56] font-medium">{{ $isEn ? "Today's sales" : 'Penjualan hari ini' }}</span>
                <span class="w-7 h-7 rounded-lg bg-[#E6E8D6] text-[#24533D] flex items-center justify-center">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"/>
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <p class="font-serif text-2xl font-bold text-[#263B2C]">Rp{{ number_format($todayRevenueAmount, 0, ',', '.') }}</p>
                <p class="text-[11px] text-[#586B56] mt-0.5">{{ $paidOrdersCount }} {{ $isEn ? 'paid orders' : 'pesanan terbayar' }}</p>
            </div>
        </div>
    </div>

    <!-- 2. GRAFIK PENJUALAN 7 HARI (KIRI) & BUTUH PERHATIAN (KANAN) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-7">
        <!-- Penjualan 7 hari -->
        <div class="lg:col-span-8 bg-[#FDFBF7] border border-[#D8D6C4] rounded-xl p-5 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-6">
                <h2 class="font-serif text-base font-bold text-[#263B2C]">{{ $isEn ? '7-day sales' : 'Penjualan 7 hari' }}</h2>
                <span class="px-2.5 py-1 rounded-full bg-[#EDE9D9] text-[10px] font-medium text-[#586B56]">
                    {{ $isEn ? 'In rupiah' : 'Dalam rupiah' }}
                </span>
            </div>

            <!-- Bar Chart -->
            <div class="grid grid-cols-7 gap-2 sm:gap-4 items-end h-40 pt-4 px-2">
                @foreach($weeklySales as $bar)
                    <div class="flex flex-col items-center h-full justify-end">
                        <span class="text-[9px] sm:text-[10px] font-medium text-[#586B56] mb-1.5 whitespace-nowrap">
                            {{ $bar['label'] }}
                        </span>
                        <div style="height: {{ $bar['height'] }}%;"
                             class="w-7 sm:w-9 rounded-t-[4px] transition-all duration-300 {{ $bar['highlight'] ? 'bg-[#264631]' : 'bg-[#8FA684]' }}">
                        </div>
                        <span class="text-[10px] font-medium text-[#586B56] mt-2">
                            {{ $bar['day'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Butuh perhatian -->
        <div class="lg:col-span-4 bg-[#FDFBF7] border border-[#D8D6C4] rounded-xl p-5">
            <h2 class="font-serif text-base font-bold text-[#263B2C] mb-3">{{ $isEn ? 'Needs attention' : 'Butuh perhatian' }}</h2>

            <div class="divide-y divide-[#EDE9D9]">
                @foreach($attentionList as $item)
                    <a href="{{ $item['url'] }}" class="py-3 flex items-center justify-between gap-3 group">
                        <span class="text-xs font-medium text-[#263B2C] group-hover:text-[#24533D] transition">
                            {{ $item['title'] }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold shrink-0
                                     {{ $item['type'] === 'stock'
                                         ? 'bg-[#F5E6C4] text-[#8C5E14]'
                                         : 'bg-[#EDE9D9] text-[#586B56]' }}">
                            {{ $item['badge'] }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- 3. TABEL PESANAN TERKINI -->
    <div>
        <h2 class="font-serif text-lg font-bold text-[#263B2C] mb-3">{{ $isEn ? 'Recent orders' : 'Pesanan terkini' }}</h2>

        <div class="bg-[#FDFBF7] border border-[#D8D6C4] rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#EDE9D9] border-b border-[#D8D6C4] text-[10px] font-bold uppercase tracking-wider text-[#586B56]">
                            <th class="py-3 px-5">{{ $isEn ? 'ORDER NO.' : 'NO. PESANAN' }}</th>
                            <th class="py-3 px-5">{{ $isEn ? 'CUSTOMER' : 'PELANGGAN' }}</th>
                            <th class="py-3 px-5">{{ $isEn ? 'TOTAL' : 'TOTAL' }}</th>
                            <th class="py-3 px-5">{{ $isEn ? 'STATUS' : 'STATUS' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EDE9D9] text-xs">
                        @foreach($ordersList as $order)
                            @php
                                $code = $order->code ?? ('#RB-' . $order->id);
                                $customer = is_object($order->user ?? null) ? $order->user->name : ($order->customer ?? '-');
                                $rawStatus = $order->status ?? 'Dibayar';
                                $statusMapEn = [
                                    'menunggu pembayaran' => 'Awaiting payment',
                                    'dibayar' => 'Paid',
                                    'diproses' => 'Processing',
                                    'dikirim' => 'Shipped',
                                    'selesai' => 'Completed',
                                    'dibatalkan' => 'Cancelled',
                                ];
                                $statusText = $isEn
                                    ? ($statusMapEn[strtolower(trim($rawStatus))] ?? $rawStatus)
                                    : $rawStatus;
                                $badgeType = $order->badge_type ?? (str_contains(strtolower($rawStatus), 'menunggu') ? 'warning' : (str_contains(strtolower($rawStatus), 'dibayar') ? 'success' : 'neutral'));
                            @endphp
                            <tr class="hover:bg-[#FAF7F0] transition">
                                <td class="py-3.5 px-5 font-bold text-[#263B2C]">{{ $code }}</td>
                                <td class="py-3.5 px-5 text-[#586B56]">{{ $customer }}</td>
                                <td class="py-3.5 px-5 font-medium text-[#263B2C]">Rp{{ number_format($order->total, 0, ',', '.') }}</td>
                                <td class="py-3.5 px-5">
                                    @if($badgeType === 'warning')
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-[#F5E6C4] text-[#8C5E14]">
                                            {{ $statusText }}
                                        </span>
                                    @elseif($badgeType === 'success')
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-[#C9DBC6] text-[#24533D]">
                                            {{ $statusText }}
                                        </span>
                                    @else
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-[#EDE9D9] text-[#586B56]">
                                            {{ $statusText }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</x-admin-layout>