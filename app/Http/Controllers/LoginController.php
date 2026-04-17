<?php

namespace App\Http\Controllers;

use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Throwable;

class LoginController extends Controller
{
    public function __construct(private ActivityLogService $activityLogService)
    {
    }

    public function login()
    {
        return view('pages.auth.login');
    }

    public function authenticate(Request $request)
    {
        $wantsJson = $request->ajax() || $request->wantsJson();
        $messages = [
            'email.required' => 'Veuillez saisir votre adresse email.',
            'email.email' => 'Le format de l’adresse email est invalide.',
            'password.required' => 'Veuillez saisir votre mot de passe.',
        ];

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], $messages);

        try {
            if (Auth::attempt($credentials)) {
                $request->session()->regenerate();

                $user = Auth::user();
                if ($user && (int) $user->status !== 1) {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    $message = 'Votre compte a été désactivé. Veuillez contacter votre administrateur.';
                    if ($wantsJson) {
                        return response()->json([
                            'message' => $message,
                            'errors' => [
                                'email' => [$message],
                            ],
                        ], 403);
                    }
                    return back()
                        ->withErrors(['email' => $message])
                        ->withInput($request->except('password'))
                        ->with('error', $message);
                }
                $this->activityLogService->log('Connexion utilisateur', $user?->societe->nom ?? '-');
                if ($wantsJson) {
                    return response()->json([
                        'message' => 'Bienvenue ! Vous êtes connecté avec succès.',
                        'redirect' => route('home'),
                    ]);
                }
                return redirect()
                    ->route('home')
                    ->with('success', 'Bienvenue ! Vous êtes connecté avec succès.');
            }

            if ($wantsJson) {
                return response()->json([
                    'message' => 'Échec de connexion',
                    'errors' => [
                        'email' => ['Email ou mot de passe incorrect. Veuillez réessayer.'],
                    ],
                ], 422);
            }
            return back()
                ->withErrors([
                    'email' => 'Email ou mot de passe incorrect. Veuillez réessayer.',
                ])
                ->withInput()
                ->with('error', 'Échec de connexion');
        } catch (Throwable $e) {
            Log::error('Erreur lors de la connexion', [
                'message' => $e->getMessage(),
                'email' => $request->input('email'),
            ]);

            if ($wantsJson) {
                return response()->json([
                    'message' => 'Une erreur technique est survenue. Veuillez réessayer.',
                ], 500);
            }

            return back()
                ->withInput($request->except('password'))
                ->with('error', 'Une erreur technique est survenue. Veuillez réessayer.');
        }
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        $this->activityLogService->log('Deconnexion utilisateur', $user?->societe->nom ?? '-');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Déconnexion réussie');
    }
}