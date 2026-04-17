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
    public function __construct(private ActivityLogService $activityLogService) {}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'appareil_id' => 'required|exists:appareils,id',
            'categorie' => 'required|string',
            'autre' => 'required_if:categorie,autre|nullable|string',
            'date_action' => 'required|date',
            'intervenant' => 'nullable|string|max:255',
            'resultat' => 'nullable|string|max:255',
            'decision' => 'nullable|string|max:255',
            'piece' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
        ], [
            'appareil_id.required' => "L'appareil est obligatoire.",
            'appareil_id.exists' => "L'appareil sélectionné est invalide.",
            'categorie.required' => 'Veuillez sélectionner une action.',
            'categorie.string' => 'La catégorie doit être une chaîne de caractères.',
            'autre.required_if' => 'Veuillez préciser l’action.',
            'autre.string' => 'Le champ autre doit être une chaîne de caractères.',

            'date_action.required' => 'Veuillez préciser la date de l’action.',
            'date_action.date' => 'La date de l’action est invalide.',

            'intervenant.string' => "Le nom de l'intervenant doit être un texte.",
            'intervenant.max' => 'Le contenu ne doit pas dépasser 255 caractères.',
            'resultat.max' => 'Le contenu ne doit pas dépasser 255 caractères.',

            'decision.string' => 'La décision doit être un texte.',
            'decision.max' => 'Le contenu de la décision ne doit pas dépasser 255 caractères.',

            'piece.string' => 'La pièce doit être un texte.',
            'piece.max' => 'Le contenu  ne doit pas dépasser 255 caractères.',

            'description.string' => 'La description doit être un texte.',
            'description.max' => 'La description doit pas dépasser 1000 mots.',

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
