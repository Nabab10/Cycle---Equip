<?php

namespace App\Http\Controllers;

use App\Mail\SendPasswordMail;
use App\Mail\UserDisabledMail;
use App\Models\Societe;
use App\Models\User;
use App\Services\ActivityLogService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function __construct(private ActivityLogService $activityLogService) {}

    public function index()
    {
        $users = User::with(['societe', 'roles'])
            ->with(['societe', 'roles'])
            ->paginate(10);
        $societes = Societe::orderBy('nom')->get();
        $roles = Role::whereIn('name', ['admin', 'phoran', 'delcom', 'consommable'])->orderBy('name')->get();
        return view('pages.admin.users.index', compact('users', 'societes', 'roles'));
    }
    public function search(Request $request)
    {
        $query = User::with(['societe', 'roles'])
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

        if ($request->filled('role')) {
            $query->role($request->role);
        }

        //  PAGINATION
        $users = $query->paginate(10)->appends($request->all());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'html' => view('pages.admin.users.datapart', compact('users'))->render(),
            ]);
        }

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
            $roles = $request->input('roles', []);
            if (empty($roles) && $request->filled('role')) {
                $roles = [$request->input('role')];
            }
            $request->merge([
                'roles' => array_values(array_filter((array) $roles)),
            ]);
            $request->validate([
                'nom' => 'required|string|max:255',
                'prenom' => 'required|string|max:255',
                'email' => ['required', 'email', 'unique:users,email'],
                'poste' => 'nullable|string|max:255',
                'societe_id' => 'required|exists:societes,id',
                'roles' => 'required|array|min:1',
                'roles.*' => 'exists:roles,name',
            ], [
                'nom.required' => 'Le nom est obligatoire.',
                'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',
                'prenom.required' => 'Le prénom est obligatoire.',
                'prenom.max' => 'Le prénom ne doit pas dépasser 255 caractères.',
                'email.required' => 'L’adresse e-mail est obligatoire.',
                'email.email' => 'L’adresse e-mail doit être valide.',
                'email.unique' => 'Cet e-mail est déjà utilisé.',
                'societe_id.required' => 'La structure est obligatoire.',
                'societe_id.exists' => 'La structure sélectionnée est invalide.',
                'roles.required' => 'Au moins un role est obligatoire.',
                'roles.min' => 'Au moins un role est obligatoire.',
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
            $this->activityLogService->log("Ajoute utilisateur: {$user->nom} {$user->prenom}", $user->societe?->nom ?? '-');
            $user->syncRoles($request->roles);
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
            $originalStatus = (int) $user->status;
            if ((int) $user->status !== 1) {
                $message = 'Impossible de modifier un utilisateur inactif. Veuillez l’activer.';
                return $request->ajax()
                    ? response()->json(['message' => $message], 403)
                    : redirect()->back()->with('error', $message);
            }
            $roles = $request->input('roles', []);
            if (empty($roles) && $request->filled('role')) {
                $roles = [$request->input('role')];
            }
            $request->merge([
                'roles' => array_values(array_filter((array) $roles)),
            ]);
            try {
                $validated = $request->validate([
                    'nom' => 'required|string|max:255',
                    'prenom' => 'required|string|max:255',
                    'email' => 'required|email|unique:users,email,' . $id,
                    'poste' => 'nullable|string|max:255',
                    'societe_id' => 'required|exists:societes,id',
                    'roles' => 'required|array|min:1',
                    'roles.*' => 'exists:roles,name',
                ], [
                    'nom.required' => "Le nom est obligatoire",
                    'prenom.required' => "Le prenom est obligatoire",
                    'email.required' => "L'email est obligatoire",
                    'roles.required' => "Au moins un role est obligatoire",
                    'roles.min' => "Au moins un role est obligatoire",
                ]);
            } catch (ValidationException $e) {
                if ($request->ajax()) {
                    return response()->json([
                        'errors' => $e->errors()
                    ], 422);
                }
            }
            $roleNames = $validated['roles'];
            unset($validated['roles']);
            $user->update([
                ...$validated,
                'status' => $originalStatus
            ]);
            $user->syncRoles($roleNames);
            $this->activityLogService->log(
                "Modifie utilisateur: {$user->nom} {$user->prenom}",
                $user->societe?->nom ?? '-'
            );
            if ($request->ajax()) {
                return response()->json([
                    'message' => 'Utilisateur modifié avec succès.',
                    'user' => $user
                ]);
            }
        } catch (Exception $e) {
            Log::error('Erreur lors de la modification utilisateur', [
                'message' => $e->getMessage(),
            ]);
            return $request->ajax()
                ? response()->json(['message' => 'Erreur serveur'], 500)
                : redirect()->back()->with('error', 'Une erreur est survenue.');
        }
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $newStatus = (int) $user->status === 1 ? 0 : 1;
        $user->update(['status' => $newStatus]);

        $this->activityLogService->log(
            $newStatus === 1
                ? "Active utilisateur: {$user->nom} {$user->prenom}"
                : "Desactive utilisateur: {$user->nom} {$user->prenom}",
            $user->societe?->nom ?? '-'
        );

        $message = $newStatus === 1
            ? 'Utilisateur activé avec succès.'
            : 'Utilisateur désactivé avec succès.';

        if ($newStatus === 0) {
            try {
                Mail::to($user->email)->send(new UserDisabledMail($user));
            } catch (Exception $e) {
                Log::error('Erreur lors de l\'envoi du mail de désactivation utilisateur', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
            }
        }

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
            $this->activityLogService->log("Reinitialise mot de passe utilisateur: {$user->nom} {$user->prenom}", $user->societe?->nom ?? '-');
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
