<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $showTrashed = $request->boolean('trashed');
        $query = $showTrashed
            ? User::onlyTrashed()->latest('deleted_at')
            : User::query()->latest('id');

        if ($request->filled('search')) {
            $search = (string) $request->input('search');
            $query->where(function ($builder) use ($search): void {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return view('admin.users.index', [
            'users' => $query->paginate(15)->withQueryString(),
            'showTrashed' => $showTrashed,
            'trashedCount' => User::onlyTrashed()->count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', Password::defaults()],
            'role' => ['required', Rule::in(['admin', 'staff', 'customer'])],
        ]);

        User::create([...$validated, 'is_active' => true]);

        return back()->with('success', 'Đã tạo tài khoản người dùng mới.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', Rule::in(['admin', 'staff', 'customer'])],
            'is_active' => ['required', 'boolean'],
        ]);

        if ($request->user()->id === $user->id && ! $validated['is_active']) {
            return back()->with('error', 'Không thể tự khóa tài khoản đang đăng nhập.');
        }

        $user->update($validated);

        return back()->with('success', 'Đã cập nhật người dùng.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->id === $user->id) {
            return back()->with('error', 'Không thể tự xóa tài khoản đang đăng nhập.');
        }

        $user->delete();

        return back()->with('success', 'Đã chuyển người dùng vào thùng rác.');
    }

    public function restore(int $id): RedirectResponse
    {
        User::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('success', 'Đã khôi phục tài khoản người dùng.');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        User::onlyTrashed()->findOrFail($id)->forceDelete();

        return back()->with('success', 'Đã xóa vĩnh viễn người dùng.');
    }
}
