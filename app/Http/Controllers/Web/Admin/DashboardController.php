<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'products' => Product::query()->count(),
            'orders' => Order::query()->count(),
            'customers' => Customer::query()->count(),
            'revenue' => (float) Order::query()->where('status', 'completed')->sum('total'),
        ];

        $recentOrders = Order::query()
            ->with('customer')
            ->latest('id')
            ->take(8)
            ->get();

        $lowStockProducts = Product::query()
            ->with('brand')
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->take(6)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentOrders' => $recentOrders,
            'lowStockProducts' => $lowStockProducts,
        ]);
    }
}
