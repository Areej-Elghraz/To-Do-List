<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\SignupRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SignupController extends Controller
{
    public function __invoke(SignupRequest $request)
    {
        if (! $request->boolean('policies')) {
            return redirect()->back()
                ->withInput()
                ->withErrors([
                    'policies' => 'You must accept all policies!'
                ]);
        }
        DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            event(new Registered($user));
            Auth::login($user);
        });

        return redirect()
            ->intended(route('todos.index'))
            ->with('success', 'Logged in successfully!');
    }
}
