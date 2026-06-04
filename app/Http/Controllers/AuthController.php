<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('hr_authenticated')) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $validUsername = env('HR_USERNAME');
        $validPassword = env('HR_PASSWORD');

        if ($request->username === $validUsername && $request->password === $validPassword) {
            session(['hr_authenticated' => true]);
            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'credentials' => 'Incorrect username or password.',
        ])->withInput(['username' => $request->username]);
    }

    public function logout()
    {
        session()->forget('hr_authenticated');
        return redirect()->route('login');
    }
}
