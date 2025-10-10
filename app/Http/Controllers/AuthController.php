<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    /**
     * Handle login form submission
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        // Store intended URL if provided
        if ($request->has('intended')) {
            session(['url.intended' => $request->intended]);
        }

        if (Auth::attempt($request->only('email', 'password'))) {
            $user = Auth::user();
            
            if ($user->is_admin) {
                return redirect()->route('admin.dashboard')
                               ->with('success', 'Login berhasil! Selamat datang Admin ' . $user->name);
            } else {
                // Check if user came from order page
                $intendedUrl = session()->pull('url.intended', route('home'));
                return redirect($intendedUrl)
                               ->with('success', 'Login berhasil! Selamat datang ' . $user->name);
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password salah!'
        ])->withInput();
    }

    /**
     * Handle register form submission
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => false
        ]);

        $intendedUrl = $request->intended;
        $loginUrl = route('login');
        if ($intendedUrl) {
            $loginUrl .= '?intended=' . urlencode($intendedUrl);
        }

        return redirect($loginUrl)
                       ->with('success', 'Registrasi berhasil! Silakan login dengan akun Anda.');
    }

    /**
     * Redirect to Google OAuth
     */
    public function redirectToGoogle(Request $request)
    {
        if (!config('services.google.client_id') || config('services.google.client_id') === 'demo_client_id') {
            return redirect()->route('home')->with('error', 'Google OAuth belum dikonfigurasi.');
        }
        
        // Store intended URL if provided
        if ($request->has('intended')) {
            session(['url.intended' => $request->intended]);
        }
        
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle Google OAuth callback
     */
    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            $existingUser = User::where('email', $googleUser->getEmail())->first();
            
            if ($existingUser) {
                // User sudah ada, login langsung
                $existingUser->update([
                    'google_id' => $googleUser->getId(),
                ]);
                
                Auth::login($existingUser);
                $request->session()->regenerate();
                
                if ($existingUser->is_admin) {
                    return redirect()->route('admin.dashboard')
                                   ->with('success', 'Login berhasil! Selamat datang Admin ' . $existingUser->name);
                } else {
                    // Check if user came from order page
                    $intendedUrl = session()->pull('url.intended', route('home'));
                    return redirect($intendedUrl)
                                   ->with('success', 'Login berhasil! Selamat datang ' . $existingUser->name);
                }
            } else {
                // User baru, buat akun dan login otomatis
                $newUser = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'is_admin' => false
                ]);
                
                Auth::login($newUser);
                $request->session()->regenerate();
                
                $intendedUrl = session()->pull('url.intended', route('home'));
                return redirect($intendedUrl)
                               ->with('success', 'Akun Google berhasil dibuat dan login berhasil! Selamat datang ' . $newUser->name);
            }
            
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Login Google gagal. Silakan coba lagi.');
        }
    }

    /**
     * Logout user
     */
    public function logout()
    {
        Auth::logout();
        return redirect()->route('home')->with('success', 'Logout berhasil!');
    }
}