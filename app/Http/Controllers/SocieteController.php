<?php

namespace App\Http\Controllers;

use App\Models\Appareil;
use App\Models\Societe;
use App\Services\ActivityLogService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class SocieteController extends Controller
{
    public function __construct(private ActivityLogService $activityLogService) {}

    public function store(Request $request)
    {
        try {
            $request->validate([
                'nom' => 'required|string|max:255|unique:societes,nom',
                'adresse' => 'required|string|max:255',
                'telephone' => 'required|string|max:20',
                'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
            ], [
                'nom.required' => 'Le nom de la structure est obligatoire.',
                'nom.unique' => 'Cette structure exite déjà',
                'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',
                'adresse.required' => 'L’adresse est obligatoire.',
                'adresse.max' => 'L’adresse ne doit pas dépasser 255 caractères.',
                'telephone.required' => 'Le numéro de téléphone est obligatoire.',
                'telephone.max' => 'Le téléphone ne doit pas dépasser 20 caractères.',
                'logo.image' => "Le fichier doit être une image.",
                'logo.mimes' => "Le logo doit être au format jpeg, png, jpg ou svg.",
                'logo.max' => "La taille du logo ne doit pas dépasser 2 Mo.",

            ]);

            $logoPath = null;

            if ($request->hasFile('logo')) {
                $logoPath = $request->file('logo')->store('logos', 'public');
            }
            $societe = Societe::create([
                'nom' => $request->nom,
                'adresse' => $request->adresse,
                'telephone' => $request->telephone,
                'logo' => $logoPath,
            ]);
            $this->activityLogService->log("Ajoute structure: {$societe->nom}", $societe->nom);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => true,
                    'message' => 'Structure ajoutée avec succès',
                    'societe' => $societe,
                ], 201);
            }
        } catch (ValidationException $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => false,
                    'errors' => $e->errors(),
                ], 422);
            }
        } catch (Exception $e) {
            Log::error('Erreur création structure : ' . $e->getMessage());
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Une erreur est survenue, veuillez réessayer.',
                ], 500);
            }
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $societe = Societe::findOrFail($id);

            if ((int) $societe->status !== 1) {
                return response()->json([
                    'status' => false,
                    'message' => 'Impossible de modifier une structure archivee. Veuillez la desarchiver.',
                ], 403);
            }

            $validated = $request->validate([
                'nom' => 'required|string|max:255|unique:societes,nom,' . $id,
                'adresse' => 'required|string|max:255',
                'telephone' => 'required|string|max:20',
                'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
            ], [
                'nom.required' => 'Le nom est obligatoire.',
                'nom.unique' => 'Cette structure existe déjà.',
                'adresse.required' => 'L’adresse est obligatoire.',
                'telephone.required' => 'Le téléphone est obligatoire.',
                'logo.max' => "La taille du logo n'est pas correcte.",
            ]);

            if ($request->hasFile('logo')) {

                if ($societe->logo) {
                    Storage::disk('public')->delete($societe->logo);
                }

                $validated['logo'] = $request->file('logo')->store('logos', 'public');
            }

            $societe->update($validated);
            $this->activityLogService->log("Modifie structure: {$societe->nom}", $societe->nom);

            return response()->json([
                'status' => true,
                'message' => 'Structure modifiée avec succès',
                'societe' => $societe
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (Exception $e) {
            Log::error($e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Erreur lors de la modification'
            ], 500);
        }
    }

    public function show($id)
    {
        $societe = Societe::findOrFail($id);
        $users = $societe->users()->paginate(10);
        $entrepots = $societe->entrepots()->orderBy('nom')->get();
        $appareilsCountByEntrepot = Appareil::where('societe_id', $societe->id)
            ->selectRaw('entrepot, COUNT(*) as total')
            ->groupBy('entrepot')
            ->pluck('total', 'entrepot');

        $entrepots->transform(function ($entrepot) use ($appareilsCountByEntrepot) {
            $entrepot->appareils_count = (int) ($appareilsCountByEntrepot[$entrepot->nom] ?? 0);

            return $entrepot;
        });

        return view('pages.admin.societes.details.show', compact('societe', 'users', 'entrepots'));
    }

    public function search(Request $request)
    {
        $query = Societe::query();

        if ($request->search) {
            $query->when($request->search, function ($q) use ($request) {
                $search = strtolower($request->search);

                $q->where(function ($sub) use ($search) {
                    $sub->whereRaw('LOWER(nom) LIKE ?', ["%{$search}%"])
                        ->orWhereRaw('LOWER(adresse) LIKE ?', ["%{$search}%"])
                        ->orWhereRaw('LOWER(telephone) LIKE ?', ["%{$search}%"]);
                });
            });
        }

        $societes = $query
            ->orderByDesc('status')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'html' => view('pages.admin.societes.table', compact('societes'))->render(),
            ]);
        }

        return response()->json($societes);
    }

    public function destroy($id)
    {
        try {
            $societe = Societe::findOrFail($id);

            if ((int) $societe->status === 0) {
                return response()->json([
                    'status' => true,
                    'message' => 'Cette structure est deja archivee.',
                ]);
            }

            $societe->update(['status' => 0]);
            $this->activityLogService->log("Archive structure: {$societe->nom}", $societe->nom);

            return response()->json([
                'status' => true,
                'message' => 'Structure archivee avec succes.',
            ]);
        } catch (Exception $e) {
            Log::error('Erreur archivage structure : ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Une erreur est survenue lors de l\'archivage de la structure.',
            ], 500);
        }
    }

    public function restore($id)
    {
        try {
            $societe = Societe::findOrFail($id);

            if ((int) $societe->status === 1) {
                return response()->json([
                    'status' => true,
                    'message' => 'Cette structure est deja active.',
                ]);
            }

            $societe->update(['status' => 1]);
            $this->activityLogService->log("Desarchive structure: {$societe->nom}", $societe->nom);

            return response()->json([
                'status' => true,
                'message' => 'Structure desarchivee avec succes.',
            ]);
        } catch (Exception $e) {
            Log::error('Erreur desarchivage structure : ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Une erreur est survenue lors du desarchivage de la structure.',
            ], 500);
        }
    }

    public function searchDetails(Request $request, $id)
    {
        $societe = Societe::findOrFail($id);
        $query = $societe->users()->with('societe');

        //  SEARCH
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('prenom', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('poste', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && $request->status !== 'All') {
            if ($request->status == 'thisyear') {
                $query->where('status', 1);
            }
            if ($request->status == 'thismonth') {
                $query->where('status', 0);
            }
        }
        //  PAGINATION
        $users = $query->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();


        return response()->json([
            'data' => $users->items(),
            'links' => $users->toArray()['links'],
            'current_page' => $users->currentPage(),
            'last_page' => $users->lastPage(),
            'total' => $users->total(),
        ]);
    }
}
