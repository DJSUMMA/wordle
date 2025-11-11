<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Validatie
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:5|confirmed',
        ]);

        try {
            $user = \App\Models\User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            ]);
        } catch (\Exception $e) {
            // Als er iets misgaat, redirect terug met foutmelding
            return back()->withErrors(['general' => 'Er is iets misgegaan, probeer het opnieuw.']);
        }

        // Login direct na registratie
        \Illuminate\Support\Facades\Auth::login($user);

        return redirect()->route('home')->with('success', 'Registratie geslaagd!');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);
    
        if (\Illuminate\Support\Facades\Auth::attempt($credentials)) {
            $request->session()->regenerate(); // voorkomt session fixation
            return redirect()->route('home')->with('success', 'Welkom terug!');
        }
    
        // Ongeldige credentials
        return back()->withErrors([
            'email' => 'De opgegeven gegevens zijn ongeldig.',
        ])->withInput($request->only('email'));
    }


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}
