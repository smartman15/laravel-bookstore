<x-admin-layout title="Kelola Pesanan — RuangBaca" breadcrumb="Pesanan">

    @php
        $isEn = app()->getLocale() === 'en';
        $statusLabels = [
            'pending'   => ['label' => $isEn ? 'Awaiting payment' : 'Menunggu pembayaran', 'cls' => 'bg-[#F3E2B8] text-[#7D5E18]'],
            'paid'      => ['label' => $isEn ? 'Paid' : 'Dibayar', 'cls' => 'bg-[#D5E1CE] text-[#24533D]'],
            'shipped'   => ['label' => $isEn ? 'Shipped' : 'Dikirim', 'cls' => 'bg-[#E5E8CE] text-[#586B56]'],
            'completed' => ['label' => $isEn ? 'Completed' : 'Selesai', 'cls' => 'bg-[#D5E1CE] text-[#24533D]'],
            'cancelled' => ['label' => $isEn ? 'Cancelled' : 'Dibatalkan', 'cls' => 'bg-[#F3D8D6] text-[#8E352E]'],
        ];

        $collection = $orders instanceof \Illuminate\Pagination\AbstractPaginator ? $orders->getCollection() : collect($orders);
        if (request('search')) {
            $q = strtolower(request('search'));
            $collection = $collection->filter(fn($o) => str_contains(strtolower($o->order_code ?? ''), $q) || str_contains(strtolower($o->user->name ?? ''), $q));
        }

        $selectedId = (int) request('selected');
        $activeOrder = $selectedId ? $collection->firstWhere('id', $selectedId) : $collection->first();
        if ($activeOrder) {
            $activeOrder->loadMissing(['user', 'items.book']);
        }
    @endphp

    <!-- Header Judul -->
    <div class="mb-6">
        <span class="block text-[10px] font-bold uppercase tracking-[0.14em] text-[#586B56] mb-1.5">
            {{ $isEn ? 'STORE TRANSACTIONS' : 'TRANSAKSI TOKO' }}
        </span>
        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#263B2C] tracking-tight">
            {{ $isEn ? 'Orders' : 'Pesanan' }}
        </h1>
        <p class="text-xs sm:text-sm text-[#586B56] mt-1">
            {{ $isEn ? 'Review payments and shipping progress for customer orders.' : 'Lihat pembayaran dan proses pengiriman pesanan pelanggan.' }}
        </p>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-[#D5E1CE] border border-[#B7C9AC] text-[#24533D] px-4 py-3 rounded-xl text-xs font-semibold flex items-center gap-2.5">
            <span>&#10003;</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 bg-[#F3D8D6] border border-[#E5B8B4] text-[#8E352E] px-4 py-3 rounded-xl text-xs font-semibold">
            {{ session('error') }}
        </div>
    @endif

    <!-- Filter Pencarian, Dropdown Status & Total Pesanan -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-wrap items-center gap-2.5">
            <div class="relative w-64">
                <span class="absolute inset-y-0 left-3 flex items-center text-[#586B56] pointer-events-none">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                    </svg>
                </span>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="{{ $isEn ? 'Search order code or customer...' : 'Cari nomor pesanan atau pelanggan...' }}"
                       class="w-full pl-9 pr-3.5 py-2 text-xs bg-white border border-[#D8D6C4] rounded-lg text-[#263B2C] placeholder:text-[#59685A]/60 focus:outline-none focus:border-[#24533D]">
            </div>

            <select name="status" onchange="this.form.submit()"
                    class="px-3.5 py-2 text-xs font-medium bg-white border border-[#D8D6C4] rounded-lg text-[#263B2C] focus:outline-none focus:border-[#24533D]">
                <option value="">{{ $isEn ? 'All statuses' : 'Semua status' }}</option>
                @foreach(($statuses ?? array_keys($statusLabels)) as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>
                        {{ $statusLabels[$st]['label'] ?? ucfirst($st) }}
                    </option>
                @endforeach
            </select>
        </form>

        <span class="text-xs font-semibold text-[#263B2C]">
            {{ method_exists($orders, 'total') ? $orders->total() : $collection->count() }} {{ $isEn ? 'orders' : 'pesanan' }}
        </span>
    </div>

    <!-- Tabel Daftar Pesanan -->
    <div class="bg-[#FDFBF7] border border-[#D8D6C4] rounded-2xl overflow-hidden shadow-[0_2px_10px_rgba(38,59,44,0.03)] mb-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#ECE6D3] border-b border-[#D8D6C4] text-[10px] font-bold uppercase tracking-[0.1em] text-[#586B56]">
                        <th class="py-3.5 px-6 w-[34%]">{{ $isEn ? 'ORDER NO.' : 'NO. PESANAN' }}</th>
                        <th class="py-3.5 px-4">{{ $isEn ? 'CUSTOMER' : 'PELANGGAN' }}</th>
                        <th class="py-3.5 px-4">TOTAL</th>
                        <th class="py-3.5 px-4">STATUS</th>
                        <th class="py-3.5 px-6 text-right">{{ $isEn ? 'ACTIONS' : 'AKSI' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EDE9D9] text-xs">
                    @forelse($collection as $order)
                        @php
                            $badge = $statusLabels[$order->status] ?? $statusLabels['pending'];
                        @endphp
                        <tr class="hover:bg-[#F5F1E6]/60 transition {{ $activeOrder && $activeOrder->id === $order->id ? 'bg-[#F5F1E6]/80' : '' }}">
                            <td class="py-4 px-6 font-bold text-[#263B2C]">{{ $order->order_code }}</td>
                            <td class="py-4 px-4 text-[#586B56]">{{ $order->user->name ?? 'Pelanggan' }}</td>
                            <td class="py-4 px-4 font-medium text-[#263B2C]">Rp{{ number_format((float) $order->total_price, 0, ',', '.') }}</td>
                            <td class="py-4 px-4">
                                <span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $badge['cls'] }}">
                                    {{ $badge['label'] }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <a href="{{ route('admin.orders.index', array_merge(request()->query(), ['selected' => $order->id])) }}"
                                   class="inline-block px-3.5 py-1.5 rounded-md border border-[#D8D6C4] bg-white hover:bg-[#F5F1E6] text-[#263B2C] text-[11px] font-semibold transition">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 px-6 text-center text-xs text-[#586B56]">
                                {{ $isEn ? 'No orders yet.' : 'Belum ada pesanan masuk.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Kartu Detail Pesanan Terpilih -->
    @if($activeOrder)
        @php
            $activeBadge = $statusLabels[$activeOrder->status] ?? $statusLabels['pending'];
            $booksSummary = $activeOrder->items->map(fn($i) => ($i->book->title ?? 'Buku') . ' × ' . $i->quantity)->join(', ');
        @endphp
        <div class="bg-[#FDFBF7] border border-[#D8D6C4] rounded-2xl p-6 sm:p-8 shadow-[0_2px_10px_rgba(38,59,44,0.03)]">
            <div class="flex items-center justify-between gap-4 mb-5">
                <h2 class="font-serif text-xl sm:text-2xl font-bold text-[#263B2C]">
                    Detail {{ $activeOrder->order_code }}
                </h2>
                <span class="px-3 py-1 rounded-full text-[11px] font-semibold {{ $activeBadge['cls'] }}">
                    {{ $activeBadge['label'] }}
                </span>
            </div>

            <div class="space-y-2.5 text-xs">
                <div class="flex items-center justify-between gap-4">
                    <span class="text-[#586B56]">{{ $isEn ? 'Customer' : 'Pelanggan' }}</span>
                    <span class="font-semibold text-[#263B2C]">{{ $activeOrder->user->name ?? 'Pelanggan' }}</span>
                </div>
                <div class="flex items-center justify-between gap-4">
                    <span class="text-[#586B56]">{{ $isEn ? 'Books' : 'Buku' }}</span>
                    <span class="font-semibold text-[#263B2C] text-right">{{ $booksSummary ?: '—' }}</span>
                </div>
                <div class="flex items-center justify-between gap-4">
                    <span class="text-[#586B56]">{{ $isEn ? 'Shipping address' : 'Alamat pengiriman' }}</span>
                    <span class="font-medium text-[#263B2C] text-right">{{ $activeOrder->shipping_address ?? '—' }}</span>
                </div>
                <div class="flex items-center justify-between gap-4">
                    <span class="text-[#586B56]">{{ $isEn ? 'Total payment' : 'Total pembayaran' }}</span>
                    <span class="font-semibold text-[#263B2C]">Rp{{ number_format((float) $activeOrder->total_price, 0, ',', '.') }}</span>
                </div>

                <!-- Form Update Status ke Database -->
                <form method="POST" action="{{ route('admin.orders.updateStatus', $activeOrder) }}" class="pt-5 flex flex-wrap items-end gap-3">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="order-status" class="block text-[11px] font-semibold text-[#263B2C] mb-1.5">
                            {{ $isEn ? 'Order status' : 'Status pesanan' }}
                        </label>
                        <select id="order-status" name="status" class="px-3.5 py-2 text-xs bg-white border border-[#D8D6C4] rounded-lg text-[#263B2C]">
                            @foreach(($statuses ?? array_keys($statusLabels)) as $st)
                                <option value="{{ $st }}" {{ $activeOrder->status === $st ? 'selected' : '' }}>
                                    {{ $statusLabels[$st]['label'] ?? ucfirst($st) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit"
                            class="bg-[#24533D] hover:bg-[#142318] text-white text-xs font-semibold px-4 py-2 rounded-lg transition">
                        {{ $isEn ? 'Save status' : 'Simpan status' }}
                    </button>
                </form>
            </div>

            <div class="mt-6 pt-4 border-t border-[#EDE9D9] text-[11px] text-[#586B56] space-y-1">
                <p>{{ $isEn ? 'Stock is reduced when an order is created and restored if canceled.' : 'Stok berkurang saat pesanan dibuat dan dikembalikan jika dibatalkan.' }}</p>
                <p>{{ $isEn ? 'Order flow: awaiting payment → paid → shipped → completed; can be canceled.' : 'Status pesanan: menunggu pembayaran → dibayar → dikirim → selesai; dapat dibatalkan.' }}</p>
            </div>
        </div>
    @endif

</x-admin-layout>