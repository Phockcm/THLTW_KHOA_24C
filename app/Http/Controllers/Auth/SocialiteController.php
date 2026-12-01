<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\RedirectResponse as SymfonyRedirectResponse;
use Throwable;

class SocialiteController extends Controller
{
    /**
     * Chuyển hướng người dùng sang trang đăng nhập của nhà cung cấp OAuth.
     */
    public function redirect(string $provider): SymfonyRedirectResponse
    {
        return Socialite::driver($provider)->redirect();
    }

    /**
     * Nhận callback từ nhà cung cấp, tạo / liên kết tài khoản rồi đăng nhập.
     */
    public function callback(string $provider): RedirectResponse
    {
        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (Throwable) {
            return redirect('/')->with('error', 'Đăng nhập bằng '.ucfirst($provider).' thất bại hoặc đã bị huỷ.');
        }

        $user = User::query()
            ->where('provider', $provider)
            ->where('provider_id', $socialUser->getId())
            ->first();

        if ($user === null && $socialUser->getEmail() !== null) {
            $user = User::query()->where('email', $socialUser->getEmail())->first();
        }

        if ($user === null) {
            $user = new User([
                'name' => $socialUser->getName() ?? $socialUser->getNickname() ?? 'Người dùng',
                'email' => $socialUser->getEmail(),
            ]);
            $user->email_verified_at = now();
        }

        $user->fill([
            'provider' => $provider,
            'provider_id' => $socialUser->getId(),
            'avatar' => $socialUser->getAvatar(),
        ])->save();

        if (! $user->is_active) {
            return redirect('/')->with('error', 'Tài khoản của bạn đã bị khoá.');
        }

        Auth::login($user, remember: true);

        return redirect()->intended('/');
    }
}
