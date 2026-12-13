<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Services\OrderTransactionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Throwable;

class AdminOrderController extends Controller
{
    public function __construct(
        private readonly OrderTransactionService $transactionService
    ) {}

    public function index(Request $request)
    {
        $orders = Order::query()
            ->with('user')
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->string('status'));
            })
            ->latest()
            ->paginate(15);

        $statuses = OrderTransactionService::ALLOWED_STATUSES;

        return view('admin.orders.index', compact('orders', 'statuses'));
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        try {
            $this->transactionService->updateStatus($order, $request->validated('status'));

            return back()->with('success', __('Status pesanan berhasil diperbarui.'));
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}