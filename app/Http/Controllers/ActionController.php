<?php

namespace App\Http\Controllers;

use App\Models\Action;
use Illuminate\Http\Request;

class ActionController extends Controller
{
    public function store(Request $request)
{
    // ✅ Validation
    $request->validate([
        'appareil_id' => 'required|exists:appareils,id',
        'categorie' => 'required|string',
        'autre' => 'required_if:categorie,autre|string|nullable',
        'intervenant' => 'nullable|string',
        'resultat' => 'nullable|string',
        'decision' => 'nullable|string',
        'piece' => 'nullable|string',
        'date_action' => 'required|date',
        'description' => 'nullable|string',
    ], [
        'appareil_id.required' => 'Veuillez sélectionner un appareil.',
        'appareil_id.exists' => 'L’appareil sélectionné est invalide.',
        'categorie.required' => 'Veuillez sélectionner une action.',
        'autre.required_if' => 'Veuillez préciser l’action.',
        'date_action.required' => 'Veuillez sélectionner une date.',
        'date_action.date' => 'La date de l’action est invalide.',
    ], [], 'actionErrors'); // 🔥 IMPORTANT

    // ✅ Catégorie finale
    $categorie = $request->categorie;
    if ($categorie === 'autre') {
        $categorie = $request->autre;
    }

    // ✅ Récupération des autres champs
    $intervenant = $request->intervenant;
    $resultat = $request->resultat;
    $decision = $request->decision;
    $piece = $request->piece;

    // ✅ Création de l’action
    Action::create([
        'appareil_id' => $request->appareil_id,
        'categorie' => $categorie,
        'intervenant' => $intervenant,
        'resultat' => $resultat,
        'decision' => $decision,
        'piece' => $piece,
        'date_action' => $request->date_action,
        'description' => $request->description,
    ]);

    return back()->with('success', 'Action enregistrée');
}
}