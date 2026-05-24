<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'status' => 'active',
        ])) {

            return back()->with('error', 'Wrong email or password!');
        }

        $request->session()->regenerate();

        $user = Auth::user();

        if ($user->role == 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role == 'pic') {
            return redirect()->route('pic.dashboard');
        }

        if ($user->role == 'staff') {
            return redirect()->route('staff.dashboard');
        }

        if ($user->role == 'guest') {
            return redirect()->route('guest.dashboard');
        }

        Auth::logout();

        return redirect()
            ->with('error', 'Wrong email or password!');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}