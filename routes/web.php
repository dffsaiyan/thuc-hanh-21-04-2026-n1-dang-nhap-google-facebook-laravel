<?php

use App\Http\Controllers\Auth\SocialController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    if (Auth::check()) {
        return redirect('/dashboard');
    }
    return view('auth.login');
})->name('login');

Route::prefix('auth')->group(function () {
    Route::get('/{provider}', [SocialController::class, 'redirectToProvider'])->name('social.login');
    Route::get('/{provider}/callback', [SocialController::class, 'handleProviderCallback'])->name('social.callback');
});

Route::post('/logout', [SocialController::class, 'logout'])->name('logout');

Route::get('/dashboard', function () {
    if (!Auth::check()) {
        return redirect('/login');
    }
    return view('dashboard', ['user' => Auth::user()]);
})->name('dashboard');
