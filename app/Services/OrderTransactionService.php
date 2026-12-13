<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class OrderTransactionService
{
    public const ALLOWED_STATUSES = [
        'pending',
        'paid',
        'shipped',
        'completed',
        'cancelled',
    ];

    public function calculateCartTotal(Collection $cartItems): int
    {
        return (int) $cartItems->sum(function ($item) {
            $price = (int) ($item->book->price ?? 0);
            $qty = (int) ($item->quantity ?? 0);

            return $price * $qty;
        });
    }

    public function generateOrderCode(): string
    {
        return 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
    }

    public function checkout(User $user, Collection $cartItems, array $data): Order
    {
        if ($cartItems->isEmpty()) {
            throw new RuntimeException(__('Keranjang belanja masih kosong.'));
        }

        return DB::transaction(function () use ($user, $cartItems, $data) {
            $totalPrice = 0;
            $itemsToInsert = [];

            foreach ($cartItems as $cartItem) {
                $book = Book::query()->lockForUpdate()->findOrFail($cartItem->book_id);
                $quantity = (int) $cartItem->quantity;

                if ($quantity < 1) {
                    throw new RuntimeException(__('Jumlah buku tidak valid.'));
                }

                if ($book->stock < $quantity) {
                    throw new RuntimeException(
                        __('Stok buku ":title" tidak mencukupi (tersedia: :stock).', [
                            'title' => $book->title,
                            'stock' => $book->stock,
                        ])
                    );
                }

                $unitPrice = (int) $book->price;
                $subtotal = $unitPrice * $quantity;
                $totalPrice += $subtotal;

                $itemsToInsert[] = [
                    'book_id' => $book->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ];

                $book->decrement('stock', $quantity);
            }

            $shippingCost = 15000;
            $grandTotal = $totalPrice + $shippingCost;

            $order = Order::query()->create([
                'user_id' => $user->id,
                'order_code' => $this->generateOrderCode(),
                'total_price' => $grandTotal,
                'status' => 'pending',
                'shipping_address' => $data['shipping_address'],
                'payment_method' => $data['payment_method'],
            ]);

            foreach ($itemsToInsert as $row) {
                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'book_id' => $row['book_id'],
                    'quantity' => $row['quantity'],
                    'unit_price' => $row['unit_price'],
                    'subtotal' => $row['subtotal'],
                ]);
            }

            // Sesuaikan jika di model User nama relasinya berbeda
            $user->cartItems()->delete();

            return $order;
        });
    }

    public function updateStatus(Order $order, string $newStatus): Order
    {
        return DB::transaction(function () use ($order, $newStatus) {
            $order->refresh();
            $currentStatus = $order->status;

            if ($currentStatus === $newStatus) {
                return $order;
            }

            // Jika dibatalkan dari status aktif (bukan sudah cancelled), kembalikan stok buku
            if ($newStatus === 'cancelled' && $currentStatus !== 'cancelled') {
                $order->loadMissing('items');

                foreach ($order->items as $item) {
                    $book = Book::query()->lockForUpdate()->find($item->book_id);
                    if ($book) {
                        $book->increment('stock', (int) $item->quantity);
                    }
                }
            }

            $order->update(['status' => $newStatus]);

            return $order;
        });
    }
}