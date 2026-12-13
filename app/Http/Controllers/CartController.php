<?php

namespace App\Http\Controllers;

use App\Http\Requests\CartItemRequest;
use App\Models\Book;
use App\Models\CartItem;
use App\Services\OrderTransactionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(
        private readonly OrderTransactionService $transactionService
    ) {}

    public function index(Request $request)
    {
        $cartItems = CartItem::query()
            ->with('book.author')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        $totalPrice = $this->transactionService->calculateCartTotal($cartItems);

        return view('cart.index', compact('cartItems', 'totalPrice'));
    }

    public function store(CartItemRequest $request, Book $book): RedirectResponse
    {
        $quantity = (int) $request->validated('quantity', 1);

        if ($book->stock < $quantity) {
            return back()->with('error', __('Stok buku tidak mencukupi.'));
        }

        $cartItem = CartItem::query()
            ->where('user_id', $request->user()->id)
            ->where('book_id', $book->id)
            ->first();

        if ($cartItem) {
            $newQty = min((int) $book->stock, $cartItem->quantity + $quantity);
            $cartItem->update(['quantity' => $newQty]);
        } else {
            CartItem::query()->create([
                'user_id' => $request->user()->id,
                'book_id' => $book->id,
                'quantity' => $quantity,
            ]);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', __('Buku berhasil ditambahkan ke keranjang.'));
    }

    public function update(CartItemRequest $request, CartItem $cartItem): RedirectResponse
    {
        if ($cartItem->user_id !== $request->user()->id) {
            abort(403);
        }

        $quantity = (int) $request->validated('quantity');
        $maxStock = (int) ($cartItem->book->stock ?? 1);

        if ($quantity > $maxStock) {
            return back()->with('error', __('Jumlah melebihi stok buku yang tersedia.'));
        }

        $cartItem->update(['quantity' => max(1, $quantity)]);

        return back()->with('success', __('Jumlah buku di keranjang diperbarui.'));
    }

    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        if ($cartItem->user_id !== $request->user()->id) {
            abort(403);
        }

        $cartItem->delete();

        return back()->with('success', __('Buku dihapus dari keranjang.'));
    }
}