<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Utilisateur;

class AuthController extends Controller
{
    // Afficher le formulaire de connexion
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Traitement de la connexion
    public function login(Request $request)
    {
        // Validation des champs
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Récupérer l'utilisateur par email
        $user = Utilisateur::where('email', $request->email)->first();

        // Vérifier l'utilisateur et le mot de passe
        if ($user && Hash::check($request->password, $user->password)) {

            // Connecter l'utilisateur
            Auth::login($user); // <-- C'est la correction principale

            // Régénérer la session pour sécurité
            $request->session()->regenerate();

            // Redirection vers le dashboard selon rôle (optionnel)
            if ($user->role === 'Admin') {
                return redirect()->intended(route('dashboard')); // ou route admin spécifique
            }

            // Pour les autres utilisateurs
            return redirect()->intended(route('dashboard'));
        }

        // En cas d'échec de connexion
        return back()->withErrors([
            'email' => 'Identifiants invalides.',
        ])->onlyInput('email');
    }

    // Déconnexion
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
