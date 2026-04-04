<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Log; // 🔹 Import du modèle Log

class LoginController extends Controller
{
    public function login()
    {
        return view('pages.auth.login');
    }

    public function authenticate(Request $request)
    {
        $messages = [
            'email.required' => 'Veuillez saisir votre adresse email.',
            'email.email' => 'Le format de l’adresse email est invalide.',
            'password.required' => 'Veuillez saisir votre mot de passe.',
        ];

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ], $messages);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // 🔹 Log de connexion
            $user = Auth::user();
            if ($user && $user->societe) {
                Log::create([
                    'nom' => $user->nom,
                    'prenom' => $user->prenom,
                    'action' => 'Connecté',
                    'societe' => $user->societe->nom,
                ]);
            }

            return redirect()
                ->route('home')
                ->with('success', 'Bienvenue ! Vous êtes connecté avec succès.');
        }

        return back()
            ->withErrors([
                'email' => 'Email ou mot de passe incorrect. Veuillez réessayer.'
            ])
            ->withInput()
            ->with('error', 'Échec de connexion');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();

        // 🔹 Log de déconnexion
        if ($user && $user->societe) {
            Log::create([
                'nom' => $user->nom,
                'prenom' => $user->prenom,
                'action' => 'Déconnecté',
                'societe' => $user->societe->nom,
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Déconnexion réussie');
    }
}