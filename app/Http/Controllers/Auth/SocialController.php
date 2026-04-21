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
            // Bỏ qua kiểm tra SSL trên localhost (Sửa lỗi cURL error 60)
            $socialUser = Socialite::driver($provider)
                ->setHttpClient(new \GuzzleHttp\Client(['verify' => false]))
                ->user();
            
            $this->socialService->createOrUpdateUser($socialUser, $provider);
            
            // Lưu nhà cung cấp vừa dùng vào session để hiển thị đúng
            session()->put('social_provider', $provider);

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
        return redirect('/login');
    }
}
