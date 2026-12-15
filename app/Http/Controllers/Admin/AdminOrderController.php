<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::query()
            ->with('user')
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->string('status'));
            })
            ->latest()
            ->paginate(15);

        $statuses = ['pending', 'paid', 'shipped', 'completed', 'cancelled'];

        return view('admin.orders.index', compact('orders', 'statuses'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:pending,paid,shipped,completed,cancelled'],
        ]);

        $newStatus = $validated['status'];

        DB::transaction(function () use ($order, $newStatus) {
            // Jika status diubah ke cancelled dari status selain cancelled, kembalikan stok buku
            if ($newStatus === 'cancelled' && $order->status !== 'cancelled') {
                $order->loadMissing('items.book');
                foreach ($order->items as $item) {
                    if ($item->book) {
                        $item->book->increment('stock', $item->quantity);
                    }
                }
            }

            // Simpan langsung ke kolom status (kebal terhadap masalah $fillable)
            DB::table('orders')
                ->where('id', $order->id)
                ->update([
                    'status' => $newStatus,
                    'updated_at' => now(),
                ]);
        });

        return back()->with('success', app()->getLocale() === 'en'
            ? 'Order status updated successfully.'
            : 'Status pesanan berhasil diperbarui.');
    }
}