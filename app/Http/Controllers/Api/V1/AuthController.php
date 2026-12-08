<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\UpdatePasswordRequest;
use App\Http\Requests\Api\V1\UpdateProfileRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Đăng ký tài khoản và trả về Sanctum token.
     */
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'device_name' => ['nullable', 'string', 'max:255'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        return response()->json([
            'user' => $user,
            'token' => $user->createToken($validated['device_name'] ?? 'api')->plainTextToken,
        ], 201);
    }

    /**
     * Đăng nhập bằng email / mật khẩu và trả về Sanctum token.
     */
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:255'],
        ]);

        $user = User::query()->where('email', $validated['email'])->first();

        if ($user === null || $user->password === null || ! Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email hoặc mật khẩu không chính xác.'],
            ]);
        }

        if (! $user->is_active) {
            throw ValidationException::withMessages([
                'email' => ['Tài khoản đã bị khoá.'],
            ]);
        }

        return response()->json([
            'user' => $user,
            'token' => $user->createToken($validated['device_name'] ?? 'api')->plainTextToken,
        ]);
    }

    /**
     * Thông tin người dùng hiện tại.
     */
    public function me(Request $request): JsonResponse
    {
        return response()->json($request->user()->load('customer'));
    }

    /**
     * Cập nhật thông tin cá nhân của người dùng hiện tại.
     */
    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
        $user = $request->user();
        $user->update($request->validated());

        return response()->json($user->fresh()->load('customer'));
    }

    /**
     * Đổi mật khẩu của người dùng hiện tại.
     */
    public function updatePassword(UpdatePasswordRequest $request): JsonResponse
    {
        $request->user()->update([
            'password' => $request->validated('password'),
        ]);

        return response()->json(['message' => 'Đã cập nhật mật khẩu.']);
    }

    /**
     * Xóa tài khoản của người dùng hiện tại và thu hồi toàn bộ token.
     */
    public function destroyAccount(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user->password !== null) {
            $request->validate([
                'password' => ['required', 'string', 'current_password'],
            ]);
        }

        $user->tokens()->delete();
        $user->delete();

        return response()->json(['message' => 'Đã xóa tài khoản.']);
    }

    /**
     * Thu hồi token hiện tại.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Đã đăng xuất.']);
    }

    /**
     * Thu hồi toàn bộ token trên tất cả thiết bị.
     */
    public function logoutAll(Request $request): JsonResponse
    {
        $request->user()->tokens()->delete();

        return response()->json(['message' => 'Đã đăng xuất khỏi tất cả thiết bị.']);
    }
}
