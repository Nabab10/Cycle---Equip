<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    /**
     * Générer un mot de passe fort.
     * Minimum 1 majuscule, 1 minuscule, 1 chiffre, 1 caractère spécial
     */

    public function index()
{
    // Récupère uniquement les utilisateurs qui ont une société associée
    $users = User::whereHas('societe')->with('societe')->get();

    return view('pages.admin.users.index', compact('users'));
}
public function search(Request $request)
{
    $query = User::with('societe')
                 ->whereHas('societe');

    // 🔍 Recherche insensible à la casse
    if ($request->search) {
        $search = strtolower($request->search);

        $query->where(function ($q) use ($search) {
            $q->whereRaw('LOWER(nom) LIKE ?', ["%{$search}%"])
              ->orWhereRaw('LOWER(prenom) LIKE ?', ["%{$search}%"])
              ->orWhereRaw('LOWER(email) LIKE ?', ["%{$search}%"]);
        });
    }

    // 🎯 Filtre société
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

        // 1 caractère minimum de chaque catégorie
        $password = [
            $upper[random_int(0, strlen($upper) - 1)],
            $lower[random_int(0, strlen($lower) - 1)],
            $digits[random_int(0, strlen($digits) - 1)],
            $special[random_int(0, strlen($special) - 1)],
        ];

        $all = $lower . $upper . $digits . $special;

        // Compléter avec des caractères aléatoires
        for ($i = 4; $i < $length; $i++) {
            $password[] = $all[random_int(0, strlen($all) - 1)];
        }

        shuffle($password);

        return implode('', $password);
    }

    public function store(Request $request)
    {
        $request->merge(['email' => trim($request->email)]);

        // Validation avec bag 'userErrors' et messages personnalisés
        $request->validateWithBag('userErrors', [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => ['required','email','unique:users,email'],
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

        // Générer un mot de passe fort
        $password = $this->generateStrongPassword(12);

        // Créer l'utilisateur
        $user = User::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'poste' => $request->poste,
            'societe_id' => $request->societe_id,
            'password' => Hash::make($password),
        ]);

        // Envoyer le mot de passe par e-mail
        Mail::to($user->email)->send(new \App\Mail\SendPasswordMail($user, $password));

        // Retour avec toast succès et modal fermé
        return redirect()->back()->with('success', 'Utilisateur ajouté avec succès. Le mot de passe a été envoyé par e-mail.');
    }

    public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    $request->validate([
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $id,
        'poste' => 'required|string|max:255',
    ]);

    $user->update([
        'nom' => $request->nom,
        'prenom' => $request->prenom,
        'email' => $request->email,
        'poste' => $request->poste,
    ]);

    return redirect()->back()->with('success', 'Utilisateur modifié avec succès.');
}

public function destroy($id)
{
    $user = User::findOrFail($id);
    $user->delete();

    return redirect()->back()->with('success', 'Utilisateur supprimé avec succès.');
}

public function resetPassword($id)
{
    $user = User::findOrFail($id);

    // Générer un nouveau mot de passe fort
    $password = $this->generateStrongPassword(12);

    // Mettre à jour le mot de passe
    $user->password = Hash::make($password);
    $user->save();

    // Envoyer le nouveau mot de passe par e-mail
    Mail::to($user->email)->send(new \App\Mail\ResetPasswordMail($user, $password));

    return redirect()->back()->with('success', 'Mot de passe réinitialisé avec succès. Le nouvel identifiant a été envoyé par e-mail.');
}
}