<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(public OrderService $orderService) {}

    public function index(Request $request): View
    {
        $query = Order::query()
            ->with(['customer', 'details'])
            ->latest('id');

        if ($request->filled('status')) {
            $query->where('status', (string) $request->input('status'));
        }

        return view('admin.orders.index', [
            'orders' => $query->paginate(15)->withQueryString(),
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'confirmed', 'shipping', 'completed', 'cancelled'])],
            'payment_status' => ['required', Rule::in(['unpaid', 'paid', 'refunded'])],
        ]);

        DB::transaction(function () use ($order, $validated): void {
            $wasCancelled = $order->status === 'cancelled';
            $willCancel = $validated['status'] === 'cancelled';

            if (! $wasCancelled && $willCancel) {
                $this->orderService->restoreInventoryAndCoupon($order);
            }

            $order->update($validated);
        });

        return back()->with('success', "Đã cập nhật đơn hàng {$order->code}.");
    }
}
