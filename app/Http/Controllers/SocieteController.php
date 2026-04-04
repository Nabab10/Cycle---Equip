<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Societe;
use App\Models\Appareil;

class SocieteController extends Controller
{
    public function store(Request $request)
{
    // Validation conditionnelle
    $request->validateWithBag('societeErrors', [
        'nom_select' => 'required|string',
        'nom' => 'required_if:nom_select,AUTRE|string|max:255',
        'adresse' => 'required|string|max:255',
        'telephone' => 'required|string|max:20',
    ], [
        'nom_select.required' => 'Vous devez choisir une société.',
        'nom.required_if' => 'Le nom de la société est obligatoire.',
        'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',
        'adresse.required' => 'L’adresse est obligatoire.',
        'adresse.max' => 'L’adresse ne doit pas dépasser 255 caractères.',
        'telephone.required' => 'Le numéro de téléphone est obligatoire.',
        'telephone.max' => 'Le téléphone ne doit pas dépasser 20 caractères.',
    ]);

    // Déterminer le nom final
    $nom = $request->nom_select === 'AUTRE' ? $request->nom : $request->nom_select;

    // Créer la société
    Societe::create([
        'nom' => $nom,
        'adresse' => $request->adresse,
        'telephone' => $request->telephone,
    ]);

    return redirect()->back()->with('success', 'Société ajoutée avec succès');
}

public function update(Request $request, $id)
{
    $request->validate([
        'nom' => 'required|string|max:255',
        'adresse' => 'required|string|max:255',
        'telephone' => 'required|string|max:20',
    ]);

    $societe = Societe::findOrFail($id);

    $societe->update([
        'nom' => $request->nom,
        'adresse' => $request->adresse,
        'telephone' => $request->telephone,
    ]);

    return redirect()->back()->with('success', 'Société modifiée avec succès');
}

public function show($id)
{
    $societe = Societe::with('users')->findOrFail($id); // Charge aussi les utilisateurs liés
    return view('pages.admin.detailsociete', compact('societe'));
}
}
