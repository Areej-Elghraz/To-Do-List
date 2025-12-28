<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
// use Symfony\Component\HttpFoundation\Cookie;

class LogoutController extends Controller
{
    public function __invoke()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        Cookie::queue(Cookie::forget(Auth::getRecallerName()));

        return redirect()->route('login')->withHeaders([
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }
}
