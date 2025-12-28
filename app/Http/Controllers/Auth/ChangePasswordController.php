<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ChangePasswordController extends Controller
{
    public function __invoke(ChangePasswordRequest $request)
    {
        $user = User::find(Auth::id());
        if (! Hash::check($request->current_password, $user->password)) {
            return redirect()->back()
                ->withInput()
                ->withErrors([
                    'current_password' => 'Incorrect current password!'
                ]);
        }
        $user->update([
            'password' => $request->new_password,
        ]);

        return redirect()->back()->with('success', 'Password updated successfully!');
    }
}
