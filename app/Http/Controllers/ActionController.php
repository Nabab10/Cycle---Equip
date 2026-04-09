<?php

namespace App\Http\Controllers;

use App\Models\Action;
use App\Models\Appareil;
use App\Models\Log as ActivityLog;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ActionController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'appareil_id' => 'required|exists:appareils,id',
            'categorie' => 'required|string',
            'autre' => 'required_if:categorie,autre|string|nullable',
            'date_action' => 'required|date',
        ], [
            'categorie.required' => 'Veuillez sélectionner une action.',
            'autre.required_if' => 'Veuillez préciser l’action.',
            'date_action.required' => 'Veuillez préciser la date de l’action.',
        ]);
        try {
            $categorie = $validated['categorie'] === 'autre'
                ? $validated['autre']
                : $validated['categorie'];

            $appareil = Appareil::with('societe')->findOrFail($validated['appareil_id']);

            Action::create([
                'appareil_id' => $validated['appareil_id'],
                'categorie' => $categorie,
                'date_action' => $validated['date_action'],
            ]);

            $user = Auth::user();
            if ($user) {
                ActivityLog::create([
                    'nom' => $user->nom,
                    'prenom' => $user->prenom,
                    'action' => "Ajouté action ({$categorie}) sur appareil: {$appareil->nom}",
                    'societe' => $appareil->societe?->nom ?? '-',
                ]);
            }

            return response()->json([
                'message' => 'Action enregistrée avec succès'
            ]);
        } catch (Exception $e) {
            Log::error('Erreur ajout action', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'message' => 'Une erreur serveur est survenue'
            ], 500);
        }
    }
}
