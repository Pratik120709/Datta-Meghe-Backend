<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaskedLoginController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return back()->withErrors(['email' => 'User not found']);
        }

        // 👇 MASK PASSWORD
        // $maskedInput = pwd_mask_php($request->password);

        // if ($maskedInput !== $user->password) {
        //     return back()->withErrors(['password' => 'Invalid password']);
        // }

        Auth::login($user);

         $user = auth()->user();

                    if ($user->role === 'super_admin') {
                        return redirect('/super-admin/dashboard');
                    }

                    return redirect('/admin/dashboard');

        // return redirect('/dashboard');
    }
}