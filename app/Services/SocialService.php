<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialService
{
    public function createOrUpdateUser($socialUser, $provider)
    {
        $user = User::where('email', $socialUser->getEmail())->first();

        if ($user) {
            // Luôn cập nhật tên và ảnh từ nhà cung cấp vừa đăng nhập
            $updateData = [
                'name' => $socialUser->getName(),
                'avatar' => $socialUser->getAvatar(),
            ];

            if ($provider == 'google' && !$user->google_id) {
                $updateData['google_id'] = $socialUser->getId();
            } elseif ($provider == 'facebook' && !$user->facebook_id) {
                $updateData['facebook_id'] = $socialUser->getId();
            }

            $user->update($updateData);
        } else {
            // Create new user
            $user = User::create([
                'name' => $socialUser->getName(),
                'email' => $socialUser->getEmail(),
                'avatar' => $socialUser->getAvatar(),
                'student_id' => '23810310091',
                $provider . '_id' => $socialUser->getId(),
                'password' => null, // Social users don't have a local password by default
            ]);
        }

        Auth::login($user);

        return $user;
    }
}
