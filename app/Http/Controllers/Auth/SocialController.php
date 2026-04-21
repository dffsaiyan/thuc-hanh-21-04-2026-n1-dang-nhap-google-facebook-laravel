<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\SocialService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class SocialController extends Controller
{
    protected $socialService;

    public function __construct(SocialService $socialService)
    {
        $this->socialService = $socialService;
    }

    public function redirectToProvider($provider)
    {
        try {
            return Socialite::driver($provider)->redirect();
        } catch (Exception $e) {
            Log::error("Error redirecting to $provider: " . $e->getMessage());
            return redirect('/login')->with('error', "Không thể kết nối với $provider.");
        }
    }

    public function handleProviderCallback($provider)
    {
        try {
            $socialUser = Socialite::driver($provider)->user();
            
            $this->socialService->createOrUpdateUser($socialUser, $provider);

            return redirect()->intended('/dashboard');
        } catch (Exception $e) {
            Log::error("Error handling $provider callback: " . $e->getMessage());
            return redirect('/login')->with('error', "Đăng nhập bằng $provider thất bại.");
        }
    }

    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
