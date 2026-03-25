<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appareil;
use Illuminate\Support\Facades\Auth;

class AppareilController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'nom' => 'required|string',
        'marque' => 'nullable|string',
        'type' => 'nullable|string',
        'numero_serie' => 'nullable|string',
        'date' => 'nullable|string',
    ]);

    $user = Auth::user();
    $societe = $user->getSociete();

    if (!$societe) {
        return back()->withErrors("Aucune société associée");
    }

    Appareil::create([
        'nom' => $request->nom,
        'marque' => $request->marque,
        'type' => $request->type,
        'numero_serie' => $request->numero_serie,
        'date' => $request->date,
        'societe_id' => $societe->id
    ]);

    return back()->with('success', 'Appareil ajouté avec succès');
}

public function update(Request $request, Appareil $appareil)
{
    $request->validate([
        'nom' => 'required|string',
        'marque' => 'nullable|string',
        'type' => 'nullable|string',
        'numero_serie' => 'nullable|string',
        'date' => 'nullable|string',
    ]);

    $appareil->update([
        'nom' => $request->nom,
        'marque' => $request->marque,
        'type' => $request->type,
        'numero_serie' => $request->numero_serie,
        'date' => $request->date,
    ]);

    return back()->with('success', 'Appareil modifié');
}

public function destroy(Appareil $appareil)
{
    $appareil->delete();

    return back()->with('success', 'Appareil supprimé');
}
}
