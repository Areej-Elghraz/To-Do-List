<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function __invoke(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');

        if (!Auth::attempt($credentials, $remember)) {
            return back()
                ->withInput()
                ->with('error', 'Invalid Credentials!');
        }

        $request->session()->regenerate();
        return redirect()
            ->intended(route('todos.index'))
            ->with('success', 'Logged in successfully!');
    }
}
