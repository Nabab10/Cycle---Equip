<?php

namespace App\Http\Controllers;

use App\Mail\SendPasswordMail;
use App\Models\Log as ActivityLog;
use App\Models\Societe;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    private function logUserAction(string $action, ?User $targetUser = null): void
    {
        $actor = Auth::user();
        if (!$actor) {
            return;
        }

        ActivityLog::create([
            'nom' => $actor->nom,
            'prenom' => $actor->prenom,
            'action' => $action,
            'societe' => optional($targetUser?->societe)->nom ?? '-',
        ]);
    }

    public function index()
    {
        $users = User::whereHas('societe')
            ->with('societe')
            ->get();
        $societes = Societe::orderBy('nom')->get();
        return view('pages.admin.users.index', compact('users', 'societes'));
    }
    public function search(Request $request)
    {
        $query = User::with('societe')
            ->whereHas('societe');
        if ($request->search) {
            $search = strtolower($request->search);

            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(nom) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(prenom) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(email) LIKE ?', ["%{$search}%"]);
            });
        }

        if ($request->societe) {
            $query->where('societe_id', $request->societe);
        }
        $users = $query->get();
        return response()->json($users);
    }
    private function generateStrongPassword($length = 12)
    {
        $lower = 'abcdefghijklmnopqrstuvwxyz';
        $upper = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $digits = '0123456789';
        $special = '!@#$%^&*()-_=+[]{}<>?';


        $password = [
            $upper[random_int(0, strlen($upper) - 1)],
            $lower[random_int(0, strlen($lower) - 1)],
            $digits[random_int(0, strlen($digits) - 1)],
            $special[random_int(0, strlen($special) - 1)],
        ];

        $all = $lower . $upper . $digits . $special;

        for ($i = 4; $i < $length; $i++) {
            $password[] = $all[random_int(0, strlen($all) - 1)];
        }
        shuffle($password);
        return implode('', $password);
    }
    public function store(Request $request)
    {
        try {
            $request->merge(['email' => trim($request->email)]);
            $request->validate([
                'nom' => 'required|string|max:255',
                'prenom' => 'required|string|max:255',
                'email' => ['required', 'email', 'unique:users,email'],
                'poste' => 'nullable|string|max:255',
                'societe_id' => 'required|exists:societes,id',
            ], [
                'nom.required' => 'Le nom est obligatoire.',
                'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',
                'prenom.required' => 'Le prénom est obligatoire.',
                'prenom.max' => 'Le prénom ne doit pas dépasser 255 caractères.',
                'email.required' => 'L’adresse e-mail est obligatoire.',
                'email.email' => 'L’adresse e-mail doit être valide.',
                'email.unique' => 'Cet e-mail est déjà utilisé.',
                'societe_id.required' => 'La société est obligatoire.',
                'societe_id.exists' => 'La société sélectionnée est invalide.',
            ]);

            $password = $this->generateStrongPassword(12);

            $user = User::create([
                'nom' => $request->nom,
                'prenom' => $request->prenom,
                'email' => $request->email,
                'poste' => $request->poste,
                'societe_id' => $request->societe_id,
                'status' => 1,
                'password' => Hash::make($password),
            ]);
            $this->logUserAction("Ajouté utilisateur: {$user->nom} {$user->prenom}", $user);

            try {
                Mail::to($user->email)->send(new SendPasswordMail($user, $password));
            } catch (Exception $e) {
                Log::error('Erreur lors de l\'envoi du mail de creation utilisateur', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'message' => 'Une erreur est survenue lors de l’envoi de l’e-mail. Veuillez réessayer.'
                    ], 500);
                }
            }

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'message' => 'Utilisateur ajouté avec succès. Le mot de passe a été envoyé par e-mail.',
                ]);
            }
        } catch (ValidationException $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'message' => 'Erreur de validation.',
                    'errors' => $e->errors(),
                ], 422);
            }
            throw $e;
        } catch (Exception $e) {
            Log::error('Erreur lors de la création utilisateur', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'message' => 'Une erreur est survenue. Veuillez réessayer.'
                ], 500);
            }
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $user = User::findOrFail($id);
            if ((int) $user->status !== 1) {
                $message = 'Impossible de modifier un utilisateur inactif. Veuillez l’activer.';
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['message' => $message], 403);
                }
                return redirect()->back()->with('error', $message);
            }
            $request->validate([
                'nom' => 'required|string|max:255',
                'prenom' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $id,
                'poste' => 'nullable|string|max:255',
                'societe_id' => 'required|exists:societes,id',
            ], [
                'nom.required' => 'Le nom est obligatoire.',
                'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',
                'prenom.required' => 'Le prénom est obligatoire.',
                'prenom.max' => 'Le prénom ne doit pas dépasser 255 caractères.',
                'email.required' => 'L’adresse e-mail est obligatoire.',
                'email.email' => 'L’adresse e-mail doit être valide.',
                'email.unique' => 'Cet e-mail est déjà utilisé.',
                'societe_id.required' => 'La société est obligatoire.',
                'societe_id.exists' => 'La société sélectionnée est invalide.',
            ]);

            $user->update([
                'nom' => $request->nom,
                'prenom' => $request->prenom,
                'email' => $request->email,
                'poste' => $request->poste,
                'societe_id' => $request->societe_id,
            ]);
            $this->logUserAction("Modifié utilisateur: {$user->nom} {$user->prenom}", $user);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'message' => 'Utilisateur modifié avec succès.',
                    'user' => $user
                ]);
            }
        } catch (Exception $e) {
            Log::error('Erreur lors de la modification utilisateur', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'message' => 'Une erreur est survenue. Veuillez réessayer.'
                ], 500);
            }
        }
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $newStatus = (int) $user->status === 1 ? 0 : 1;
        $user->update(['status' => $newStatus]);

        $this->logUserAction(
            $newStatus === 1
                ? "Activé utilisateur: {$user->nom} {$user->prenom}"
                : "Désactivé utilisateur: {$user->nom} {$user->prenom}",
            $user
        );

        $message = $newStatus === 1
            ? 'Utilisateur activé avec succès.'
            : 'Utilisateur désactivé avec succès.';

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'message' => $message,
                'status' => $newStatus,
            ]);
        }

        return redirect()->back()->with('success', $message);
    }
    public function resetPassword(Request $request, $id)
    {
        try {
            $user = User::findOrFail($id);
            if ((int) $user->status !== 1) {
                $message = 'Impossible de réinitialiser le mot de passe d’un utilisateur inactif. Veuillez l’activer.';

                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['message' => $message], 403);
                }

                return redirect()->back()->with('error', $message);
            }
            $password = $this->generateStrongPassword(12);
            $user->update([
                'password' => Hash::make($password)
            ]);
            Mail::to($user->email)->send(new \App\Mail\ResetPasswordMail($user, $password));
            $this->logUserAction("Réinitialisé mot de passe utilisateur: {$user->nom} {$user->prenom}", $user);
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'message' => 'Mot de passe réinitialisé avec succès. Les nouveaux accès ont été envoyés par e-mail.'
                ]);
            }
        } catch (Exception $e) {
            Log::error('Erreur lors de la réinitialisation du mot de passe utilisateur', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            if ($request->ajax()) {
                return response()->json([
                    'message' => 'Erreur lors de la réinitialisation du mot de passe.'
                ], 500);
            }
        }
    }
}
