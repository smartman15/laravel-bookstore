<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = CartItem::with('book.author')
            ->where('user_id', Auth::id())
            ->get();

        $subtotal = $cartItems->sum(fn ($item) => $item->book->price * $item->quantity);
        $shipping = $cartItems->isNotEmpty() ? 15000 : 0;
        $total = $subtotal + $shipping;

        return view('cart.index', compact('cartItems', 'subtotal', 'shipping', 'total'));
    }

    public function store(Request $request, Book $book)
    {
        $request->validate([
            'quantity' => 'nullable|integer|min:1',
        ]);

        $qty = (int) ($request->input('quantity', 1));

        $cartItem = CartItem::where('user_id', Auth::id())
            ->where('book_id', $book->id)
            ->first();

        $newQty = ($cartItem ? $cartItem->quantity : 0) + $qty;

        if ($newQty > $book->stock) {
            return back()->with('error', __('messages.cart_stock_exceeded'));
        }

        if ($cartItem) {
            $cartItem->update(['quantity' => $newQty]);
        } else {
            CartItem::create([
                'user_id' => Auth::id(),
                'book_id' => $book->id,
                'quantity' => $qty,
            ]);
        }

        return redirect()->route('cart.index')->with('success', __('messages.cart_added'));
    }

    public function update(Request $request, CartItem $cartItem)
    {
        if ($cartItem->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $qty = (int) $request->input('quantity');

        if ($qty > $cartItem->book->stock) {
            return back()->with('error', __('messages.cart_stock_exceeded'));
        }

        $cartItem->update(['quantity' => $qty]);

        return back()->with('success', __('messages.cart_updated'));
    }

    public function destroy(CartItem $cartItem)
    {
        if ($cartItem->user_id !== Auth::id()) {
            abort(403);
        }

        $cartItem->delete();

        return back()->with('success', __('messages.cart_removed'));
    }
}