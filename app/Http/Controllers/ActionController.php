<?php

namespace App\Http\Controllers;

use App\Models\Action;
use App\Models\Appareil;
use App\Services\ActivityLogService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ActionController extends Controller
{
    public function __construct(private ActivityLogService $activityLogService)
    {
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'appareil_id' => 'required|exists:appareils,id',
        'categorie' => 'required|string',
        'autre' => 'required_if:categorie,autre|nullable|string',
        'date_action' => 'required|date',
        'intervenant' => 'nullable|string',
        'resultat' => 'nullable|string',
        'decision' => 'nullable|string',
        'piece' => 'nullable|string',
        'description' => 'nullable|string',
    ], [
        'categorie.required' => 'Veuillez sélectionner une action.',
        'autre.required_if' => 'Veuillez préciser l’action.',
        'date_action.required' => 'Veuillez préciser la date de l’action.',
    ]);

    try {
        $categorie = $validated['categorie'] === 'autre'
            ? ($validated['autre'] ?? null)
            : $validated['categorie'];

        $appareil = Appareil::with('societe')->findOrFail($validated['appareil_id']);

        Action::create([
            'appareil_id' => $validated['appareil_id'],
            'categorie' => $categorie,
            'intervenant' => $validated['intervenant'] ?? null,
            'resultat' => $validated['resultat'] ?? null,
            'decision' => $validated['decision'] ?? null,
            'piece' => $validated['piece'] ?? null,
            'description' => $validated['description'] ?? null,
            'date_action' => $validated['date_action'],
        ]);

        $this->activityLogService->log(
            "Ajout action ({$categorie}) sur appareil: {$appareil->nom}",
            $appareil->societe?->nom ?? '-'
        );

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
