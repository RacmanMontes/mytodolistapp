<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('authentication.login');
    }

    public function showRegister()
    {
        return view('authentication.register');
    }

    public function register(Request $request)
    {
        $validation = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validation['name'],
            'email' => $validation['email'],
            'password' => bcrypt($validation['password']),
        ]);

        Auth::login($user);
        return redirect()->route('todolist.index');
    }

    public function login(Request $request)
    {
        $validation = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        // ✅ check if "remember me" checkbox was ticked
        $remember = $request->has('remember');

        if (Auth::attempt($validation, $remember)) {
            $request->session()->regenerate();
            return redirect()->route('todolist.index');
        }

        return back()->withErrors([
            'credentials' => 'Invalid credentials.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('show.login')->with('success', 'Logged out successfully.');
    }
}
