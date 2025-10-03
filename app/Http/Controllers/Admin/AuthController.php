<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * AuthController
 * 
 * Handles admin authentication with database
 */
class AuthController extends Controller
{
    /**
     * Show unified login form
     */
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }
        
        return view('auth.login');
    }

    /**
     * Handle admin login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && $user->is_admin && Hash::check($request->password, $user->password)) {
            Auth::login($user);
            
            return redirect()->route('admin.dashboard')
                           ->with('success', 'Login berhasil! Selamat datang ' . $user->name);
        }

        return back()->withErrors([
            'email' => 'Email atau password admin salah!'
        ])->withInput();
    }

    /**
     * Handle logout
     */
    public function logout()
    {
        Auth::logout();
        
        return redirect()->route('login')
                       ->with('success', 'Logout berhasil!');
    }
}