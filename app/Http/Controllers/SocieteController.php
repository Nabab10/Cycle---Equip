<?php

namespace App\Http\Controllers;

use App\Models\Societe;
use App\Services\ActivityLogService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class SocieteController extends Controller
{
    public function __construct(private ActivityLogService $activityLogService)
    {
    }

    public function store(Request $request)
    {
        try {
          $request->validate([
                'nom' => 'required|string|max:255|unique:societes,nom',
                'adresse' => 'required|string|max:255',
                'telephone' => 'required|string|max:20',
                'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048', 
            ], [
                'nom.required' => 'Le nom de la société est obligatoire.',
                'nom.unique' => 'Cette société exite déjà',
                'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',
                'adresse.required' => 'L’adresse est obligatoire.',
                'adresse.max' => 'L’adresse ne doit pas dépasser 255 caractères.',
                'telephone.required' => 'Le numéro de téléphone est obligatoire.',
                'telephone.max' => 'Le téléphone ne doit pas dépasser 20 caractères.',
                'log.max' => "La taille du logo n'est pas correcte",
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
            $this->activityLogService->log("Ajoute societe: {$societe->nom}", $societe->nom);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => true,
                    'message' => 'Société ajoutée avec succès',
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
            Log::error('Erreur création société : ' . $e->getMessage());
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
            $validated = $request->validate([
                'nom' => 'required|string|max:255|unique:societes,nom,' . $id,
                'adresse' => 'required|string|max:255',
                'telephone' => 'required|string|max:20',
                'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
            ], [
                'nom.required' => 'Le nom est obligatoire.',
                'nom.unique' => 'Cette société existe déjà.',
                'adresse.required' => 'L’adresse est obligatoire.',
                'telephone.required' => 'Le téléphone est obligatoire.',
                'logo.max' => "La taille du logo n'est pas correcte.",
            ]);
            $societe = Societe::findOrFail($id);
            if ($request->hasFile('logo')) {
                if ($societe->logo) {
                    Storage::disk('public')->delete($societe->logo);
                }
                $validated['logo'] = $request->file('logo')->store('logos', 'public');
            }
            $societe->update($validated);
            $this->activityLogService->log("Modifie societe: {$societe->nom}", $societe->nom);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => true,
                    'message' => 'Société modifiée avec succès',
                    'societe' => $societe
                ]);
            }

        } catch (ValidationException $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => false,
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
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
        return view('pages.admin.societes.details.show', compact('societe', 'users'));
    }
}
