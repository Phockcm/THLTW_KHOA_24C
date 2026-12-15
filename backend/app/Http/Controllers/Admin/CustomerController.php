<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $showTrashed = $request->boolean('trashed');
        $query = $showTrashed
            ? Customer::onlyTrashed()->withCount('orders')->latest('deleted_at')
            : Customer::query()->withCount('orders')->latest('id');

        if ($request->filled('search')) {
            $search = (string) $request->input('search');
            $query->where(function ($builder) use ($search): void {
                $builder->where('full_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return view('admin.customers.index', [
            'customers' => $query->paginate(15)->withQueryString(),
            'showTrashed' => $showTrashed,
            'trashedCount' => Customer::onlyTrashed()->count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
        ]);

        Customer::create($validated);

        return back()->with('success', 'Đã thêm khách hàng mới.');
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
        ]);

        $customer->update($validated);

        return back()->with('success', 'Đã cập nhật thông tin khách hàng.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->delete();

        return back()->with('success', 'Đã chuyển khách hàng vào thùng rác.');
    }

    public function restore(int $id): RedirectResponse
    {
        Customer::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('success', 'Đã khôi phục khách hàng.');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        $customer = Customer::onlyTrashed()->findOrFail($id);
        if ($customer->orders()->exists()) {
            return back()->with('error', 'Không thể xóa vĩnh viễn khách hàng đã có đơn hàng.');
        }

        $customer->forceDelete();

        return back()->with('success', 'Đã xóa vĩnh viễn khách hàng.');
    }
}
