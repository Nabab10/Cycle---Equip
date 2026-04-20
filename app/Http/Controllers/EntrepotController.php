<?php

namespace App\Http\Controllers;

use App\Models\Entrepot;
use App\Models\Societe;
use App\Services\ActivityLogService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EntrepotController extends Controller
{
    public function __construct(private ActivityLogService $activityLogService) {}

    public function index()
    {
        $entrepots = Entrepot::with('societe')
            ->orderByDesc('status')
            ->orderByDesc('created_at')
            ->paginate(10);
        $societes = Societe::orderBy('nom')->get();
        return view('pages.admin.entrepots.index', compact('entrepots', 'societes'));
    }

    public function search(Request $request)
    {
        $query = Entrepot::with('societe');

        if ($request->filled('search')) {
            $search = strtolower(trim($request->search));
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(nom) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(code) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(adresse) LIKE ?', ["%{$search}%"])
                    ->orWhereHas('societe', fn($societeQuery) => $societeQuery->whereRaw('LOWER(nom) LIKE ?', ["%{$search}%"]));
            });
        }

        if ($request->filled('societe_id')) {
            $query->where('societe_id', $request->societe_id);
        }

        $entrepots = $query
            ->orderByDesc('status')
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();
        $societes = Societe::orderBy('nom')->get();

        return response()->json([
            'html' => view('pages.admin.entrepots.datapart', compact('entrepots', 'societes'))->render(),
        ]);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'societe_id' => ['required', 'exists:societes,id'],
                'nom' => ['required', 'string', 'max:255', Rule::unique('entrepots', 'nom')->where(fn($q) => $q->where('societe_id', $request->societe_id))],
            ], [
                'societe_id.required' => 'La structure est obligatoire.',
                'societe_id.exists' => 'La structure sélectionnée est invalide.',
                'nom.required' => 'Le nom de l\'entrepôt est obligatoire.',
                'nom.unique' => 'Ce entrepôt existe déjà pour cette structure.',
                'nom.max' => 'Le nom de l\'entrepôt ne doit pas dépasser 255 caractères.',
            ]);

            $entrepot = Entrepot::create([
                ...$validated,
                'status' => 1,
            ]);
            $this->activityLogService->log("Ajoute entrepot: {$entrepot->nom}", $entrepot->societe?->nom ?? '-');

            return response()->json([
                'status' => true,
                'message' => 'Entrepot ajoute avec succes.',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => false,
                'errors' => $e->errors(),
            ], 422);
        } catch (Exception $e) {
            Log::error('Erreur ajout entrepôt : ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Une erreur est survenue lors de l\'ajout de l\'entrepôt.',
            ], 500);
        }
    }

    public function update(Request $request, Entrepot $entrepot)
    {
        try {
            if ((int) $entrepot->status !== 1) {
                return response()->json([
                    'status' => false,
                    'message' => 'Impossible de modifier un entrepot archive. Veuillez le desarchiver.',
                ], 403);
            }

            $validated = $request->validate([
                'societe_id' => ['required', 'exists:societes,id'],
                'nom' => ['required', 'string', 'max:255', Rule::unique('entrepots', 'nom')->where(fn($q) => $q->where('societe_id', $request->societe_id))->ignore($entrepot->id)],
            ], [
                'societe_id.required' => 'La structure est obligatoire.',
                'societe_id.exists' => 'La structure sélectionnée est invalide.',
                'nom.required' => 'Le nom de l\'entrepôt est obligatoire.',
                'nom.unique' => 'Ce entrepôt existe déjà pour cette structure.',
                'nom.max' => 'Le nom de l\'entrepôt ne doit pas dépasser 255 caractères.',
            ]);
            $entrepot->update($validated);
            $this->activityLogService->log("Modifie entrepot: {$entrepot->nom}", $entrepot->societe?->nom ?? '-');
            return response()->json([
                'status' => true,
                'message' => 'Entrepot modifie avec succes.',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => false,
                'errors' => $e->errors(),
            ], 422);
        } catch (Exception $e) {
            Log::error('Erreur modification entrepôt : ' . $e->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Une erreur est survenue lors de la modification de l\'entrepôt.',
            ], 500);
        }
    }

    public function destroy(Entrepot $entrepot)
    {
        try {
            if ((int) $entrepot->status === 0) {
                return response()->json([
                    'status' => true,
                    'message' => 'Cet entrepot est deja archive.',
                ]);
            }

            $entrepot->update(['status' => 0]);
            $this->activityLogService->log("Archive entrepot: {$entrepot->nom}", $entrepot->societe?->nom ?? '-');

            return response()->json([
                'status' => true,
                'message' => 'Entrepot archive avec succes.',
            ]);
        } catch (Exception $e) {
            Log::error('Erreur archivage entrepot : ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Une erreur est survenue lors de l\'archivage de l\'entrepot.',
            ], 500);
        }
    }

    public function restore(Entrepot $entrepot)
    {
        try {
            if ((int) $entrepot->status === 1) {
                return response()->json([
                    'status' => true,
                    'message' => 'Cet entrepot est deja actif.',
                ]);
            }

            $entrepot->update(['status' => 1]);
            $this->activityLogService->log("Desarchive entrepot: {$entrepot->nom}", $entrepot->societe?->nom ?? '-');

            return response()->json([
                'status' => true,
                'message' => 'Entrepot desarchive avec succes.',
            ]);
        } catch (Exception $e) {
            Log::error('Erreur desarchivage entrepot : ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Une erreur est survenue lors du desarchivage de l\'entrepot.',
            ], 500);
        }
    }
}
