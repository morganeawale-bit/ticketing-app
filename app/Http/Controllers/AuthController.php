<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // ── Afficher le formulaire de login ──
    public function login()
    {
        return view('auth.login');
    }

    // ── Traiter le login ──
    public function doLogin(Request $request)
{
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);
 
    if (Auth::attempt($request->only('email', 'password'))) {
        $request->session()->regenerate();
        $user = Auth::user();
 
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'collaborateur') {
            return redirect()->route('collab.dashboard');
        } else {
            // Client : vérifier si son compte est validé
            if (!$user->compte_valide) {
                return redirect()->route('client.attente');
            }
            return redirect()->route('client.dashboard');
        }
    }
 
    return back()->withErrors(['email' => 'Email ou mot de passe incorrect.'])->withInput($request->only('email'));
}

    // ── Afficher le formulaire d'inscription ──
    public function register()
    {
        return view('auth.register');
    }

    // ── Traiter l'inscription ──
    public function doRegister(Request $request)
    {
        $request->validate([
            'nom'      => 'required|string|max:100',
            'prenom'   => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        $user = User::create([
            'nom'      => $request->nom,
            'prenom'   => $request->prenom,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'client', // par défaut
        ]);

        Auth::login($user);

        return redirect()->route('client.dashboard');
    }

    // ── Déconnexion ──
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}