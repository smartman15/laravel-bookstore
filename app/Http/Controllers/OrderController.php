<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\CartItem;
use App\Models\Order;
use App\Services\OrderTransactionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Throwable;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderTransactionService $transactionService
    ) {}

    public function index(Request $request)
    {
        $orders = Order::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function create(Request $request)
    {
        $isEn = app()->getLocale() === 'en';

        $cartItems = CartItem::query()
            ->with('book')
            ->where('user_id', $request->user()->id)
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', $isEn
                    ? 'Your shopping cart is empty.'
                    : 'Keranjang belanja masih kosong.');
        }

        $totalPrice = $this->transactionService->calculateCartTotal($cartItems);

        return view('orders.create', compact('cartItems', 'totalPrice'));
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $isEn = app()->getLocale() === 'en';
        $user = $request->user();
        $cartItems = CartItem::query()
            ->with('book')
            ->where('user_id', $user->id)
            ->get();

        try {
            $order = $this->transactionService->checkout($user, $cartItems, $request->validated());

            return redirect()
                ->route('orders.success', $order)
                ->with('success', $isEn
                    ? 'Order placed successfully.'
                    : 'Pesanan berhasil dibuat.');
        } catch (Throwable $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function success(Request $request, Order $order)
    {
        if ($order->user_id !== $request->user()->id) {
            abort(403);
        }

        $order->load(['user', 'items.book']);

        return view('orders.success', compact('order'));
    }

    public function show(Request $request, Order $order)
    {
        if ($order->user_id !== $request->user()->id) {
            abort(403);
        }

        $order->load(['user', 'items.book.author']);

        return view('orders.show', compact('order'));
    }
}