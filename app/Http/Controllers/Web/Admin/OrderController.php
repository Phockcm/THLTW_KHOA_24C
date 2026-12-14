<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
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
                $order->loadMissing('details');
                foreach ($order->details as $detail) {
                    Product::withTrashed()
                        ->where('id', $detail->product_id)
                        ->increment('stock', $detail->quantity);
                }

                if ($order->coupon_id !== null) {
                    Coupon::query()
                        ->where('id', $order->coupon_id)
                        ->where('used_count', '>', 0)
                        ->decrement('used_count');
                }
            }

            $order->update($validated);
        });

        return back()->with('success', "Đã cập nhật đơn hàng {$order->code}.");
    }
}
