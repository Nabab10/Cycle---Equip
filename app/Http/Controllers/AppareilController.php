<?php

namespace App\Http\Controllers;

use App\Exports\AppareilsExport;
use App\Models\Appareil;
use App\Models\Entrepot;
use App\Models\Societe;
use App\Services\ActivityLogService;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log as LaravelLog;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;


class AppareilController extends Controller
{
    public function __construct(private ActivityLogService $activityLogService) {}

    private function applyFilters($query, Request $request)
    {
        if (($status = $request->get('status')) !== null && $status !== '' && in_array((string) $status, ['0', '1'], true)) {
            $query->where('status', (int) $status);
        }

        $search = trim((string) $request->get('search', ''));
        if ($search !== '') {
            $search = strtolower($search);

            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(nom) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(marque) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(type) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(numero_serie) LIKE ?', ["%{$search}%"]);
            });
        }

        if ($societeId = $request->get('societe')) {
            $query->where('societe_id', $societeId);
        }

        if ($entrepot = $request->get('entrepot')) {
            $query->where('entrepot', $entrepot);
        }
        if (($statutInfo = $request->get('statut_info')) !== null && $statutInfo !== '') {
            $query->where('statut_info', (int) $statutInfo);
        }

        return $query;
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $accessibleSocieteIds = $user->getAccessibleSocieteIds();
        $query = $this->applyFilters(
            Appareil::with('societe')->visibleByUser($user),
            $request
        );

        $appareils = $query
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();
        $societes = Societe::orderBy('nom')->get();
        $accessibleSocietes = $user->can('appareils.view_all')
            ? Societe::orderBy('nom')->get()
            : Societe::whereIn('id', $accessibleSocieteIds)->orderBy('nom')->get();
        $entrepots = $user->can('appareils.view_all')
            ? Entrepot::with('societe')->orderBy('nom')->get()
            : (!empty($accessibleSocieteIds)
                ? Entrepot::whereIn('societe_id', $accessibleSocieteIds)->orderBy('nom')->get()
                : collect());
        $appareil->load('guides');
        return view('pages.appareils.dashboard', compact('appareils', 'societes', 'entrepots', 'accessibleSocietes', 'guides'));
    }
    public function store(Request $request)
    {
        $user = Auth::user();
        $accessibleSocieteIds = $user->can('appareils.view_all')
            ? Societe::query()->pluck('id')->all()
            : $user->getAccessibleSocieteIds();

        $selectedSocieteId = $request->input('societe_id');

        if (count($accessibleSocieteIds) === 1 && !$selectedSocieteId) {
            $selectedSocieteId = $accessibleSocieteIds[0];
        }

        if (!$selectedSocieteId || !in_array($selectedSocieteId, $accessibleSocieteIds, true)) {
            throw ValidationException::withMessages([
                'societe_id' => 'Veuillez selectionner une structure autorisee.',
            ]);
        }

        $societe = Societe::find($selectedSocieteId);

        if (!$societe) {
            throw ValidationException::withMessages([
                'societe_id' => 'Aucune structure associee.',
            ]);
        }

        $request->merge(['societe_id' => $selectedSocieteId]);

        if (!$societe) {
            return back()->withErrors(['Aucune société associée'], 'appareilErrors');
        }

        $validated = $request->validate([
            'societe_id' => ['required', Rule::in($accessibleSocieteIds)],
            'nom' => [
                'required',
                'string',
                'max:255',
                Rule::unique('appareils', 'nom')->where(fn($query) => $query->where('societe_id', $societe->id)),
            ],
            'marque' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:255',
            'fournisseur' => 'nullable|string|max:255',
            'provenance' => 'nullable|string|max:255',
            'entrepot' => [
                'required',
                'string',
                'max:255',
                Rule::exists('entrepots', 'nom')->where(fn($query) => $query->where('societe_id', $societe->id)),
            ],
            'numero_serie' => 'nullable|string|max:255',
            'code_equipement' => 'nullable|string|max:255',
            'designation' => 'nullable|string|max:255',
            'domaine_mesure' => 'nullable|string|max:255',
            'plage_mesure' => 'nullable|string|max:255',
            'bon_commande' => 'nullable|string|max:255',
            'laboratoire' => 'nullable|string|max:255',
            'certificat_numero' => 'nullable|string|max:255',
            'date_certificat' => 'nullable|date',
            'periodicite' => 'nullable|integer',
            'date_reception' => 'nullable|date',
            'date_mise_service' => 'nullable|date',
            'photos.*' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'guides' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'statut_info' => 'required|boolean',
        ], [
            'nom.required' => 'Le nom de l’appareil est obligatoire.',
            'nom.unique' => 'Ce nom d’appareil existe déjà dans votre structure.',
            'nom.max' => 'Le nom de l’appareil ne doit pas dépasser 255 caractères.',

            'statut_info.required' => 'Indiquez si les informations sont complète ou imcomplète',
            'statut_info.boolean' => 'Le statut des informations est invalide.',
        
            'marque.max' => 'La contenu ne doit pas dépasser 255 caractères.',
            'type.max' => 'La contenu ne doit pas dépasser 255 caractères.',
            'fournisseur.max' => 'La contenu ne doit pas dépasser 255 caractères.',
            'provenance.max' => 'La contenu ne doit pas dépasser 255 caractères.',
            'entrepot.max' => "L'entrepôt ne doit pas dépasser 255 caractères.",
            'numero_serie.max' => 'La contenu ne doit pas dépasser 255 caractères.',
            'code_equipement.max' => 'La contenu ne doit pas dépasser 255 caractères.',
            'designation.max' => 'La désignation ne doit pas dépasser 255 caractères.',
            'domaine_mesure.max' => 'La contenu ne doit pas dépasser 255 caractères.',
            'plage_mesure.max' => 'La plage de mesure ne doit pas dépasser 255 caractères.',
            'bon_commande.max' => 'La contenu ne doit pas dépasser 255 caractères.',
            'laboratoire.max' => 'La contenu ne doit pas dépasser 255 caractères.',
            'certificat_numero.max' => 'La contenu ne doit pas dépasser 255 caractères.',
        
            'entrepot.required' => "L'entrepôt est obligatoire.",
            'photos.*.image' => "Le fichier sélectionné doit être une image.",
            'photos.*.mimes' => "Formats autorisés : JPG, JPEG, PNG",
            'photos.*.max' => "La taille de chaque image est limitée à 5 Mo.",
        ], [], 'appareilErrors');

        DB::beginTransaction();
        try {
            $photosPaths = [];
            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $photo) {
                    if ($photo->isValid()) {
                        $photosPaths[] = $photo->store('appareils', 'public');
                    }
                }
            }
            $appareil = Appareil::create([
                ...$validated,
                'photos' => !empty($photosPaths) ? $photosPaths : null,
                'societe_id' => $societe->id,
                'status' => 1,
            ]);

            if ($request->hasFile('guides')) {

    $file = $request->file('guides');

    if ($file && $file->isValid()) {

        $path = $file->store('guides', 'public');

        $appareil->guides()->create([
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
        ]);
    }
}
            $this->activityLogService->log("Ajouté appareil: {$appareil->nom}", $societe->nom);
            DB::commit();
            return back()->with('success', 'Appareil ajouté avec succès');
        } catch (Exception $e) {
            DB::rollBack();
            LaravelLog::error('Erreur lors de la création appareil', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors([
                'error' => "Une erreur est survenue lors de l'enregistrement."
            ], 'appareilErrors');
        }
    }
    public function update(Request $request, Appareil $appareil)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'nom' => [
                'required',
                'string',
                'max:255',
                Rule::unique('appareils', 'nom')
                    ->where(fn($query) => $query->where('societe_id', $appareil->societe_id))
                    ->ignore($appareil->id),
            ],
            'marque' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:255',
            'provenance' => 'nullable|string|max:255',
            'entrepot' => [
                'required',
                'string',
                'max:255',
                Rule::exists('entrepots', 'nom')->where(fn($query) => $query->where('societe_id', $appareil->societe_id)),
            ],
            'fournisseur' => 'nullable|string|max:255',
            'numero_serie' => 'nullable|string|max:255',
            'code_equipement' => 'nullable|string|max:255',
            'designation' => 'nullable|string|max:255',
            'domaine_mesure' => 'nullable|string|max:255',
            'plage_mesure' => 'nullable|string|max:255',
            'bon_commande' => 'nullable|string|max:255',
            'laboratoire' => 'nullable|string|max:255',
            'certificat_numero' => 'nullable|string|max:255',
            'date_certificat' => 'nullable|date',
            'periodicite' => 'nullable|integer',
            'date_reception' => 'nullable|date',
            'date_mise_service' => 'nullable|date',
            'photos.*' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'guides' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'statut_info' => 'required|boolean',
        ], [
            'nom.required' => 'Le nom de l’appareil est obligatoire.',
            'nom.unique' => 'Ce nom d’appareil existe déjà dans votre structure.',
            'nom.max' => 'Le nom de l’appareil ne doit pas dépasser 255 caractères.',

            'statut_info.required' => 'Indiquez si les informations sont complete ou incomplete',
            'statut_info.boolean' => 'Le statut des informations est invalide.',
        
            'marque.max' => 'La contenu ne doit pas dépasser 255 caractères.',
            'type.max' => 'La contenu ne doit pas dépasser 255 caractères.',
            'fournisseur.max' => 'La contenu ne doit pas dépasser 255 caractères.',
            'provenance.max' => 'La contenu ne doit pas dépasser 255 caractères.',
            'entrepot.max' => "L'entrepôt ne doit pas dépasser 255 caractères.",
            'numero_serie.max' => 'La contenu ne doit pas dépasser 255 caractères.',
            'code_equipement.max' => 'La contenu ne doit pas dépasser 255 caractères.',
            'designation.max' => 'La désignation ne doit pas dépasser 255 caractères.',
            'domaine_mesure.max' => 'La contenu ne doit pas dépasser 255 caractères.',
            'plage_mesure.max' => 'La plage de mesure ne doit pas dépasser 255 caractères.',
            'bon_commande.max' => 'La contenu ne doit pas dépasser 255 caractères.',
            'laboratoire.max' => 'La contenu ne doit pas dépasser 255 caractères.',
            'certificat_numero.max' => 'La contenu ne doit pas dépasser 255 caractères.',
        
            'entrepot.required' => 'Le nom de l’entrepôt est obligatoire.',
            'photos.*.image' => "Le fichier sélectionné doit être une image.",
            'photos.*.mimes' => "Formats autorisés : JPG, JPEG, PNG",
            'photos.*.max' => "La taille de chaque image est limitée à 5 Mo.",
        ]);

        DB::beginTransaction();
        try {
            $photosPaths = $appareil->photos ?? [];
            if ($request->has('existing_photos')) {
                $photosPaths = $request->existing_photos;
            } else {
                $photosPaths = [];
            }
            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $photo) {
                    if ($photo->isValid()) {
                        $photosPaths[] = $photo->store('appareils', 'public');
                    }
                }
            }
            $appareil->update([
                ...$validated,
                'photos' => $photosPaths,
            ]);
            $appareil->loadMissing('societe');
            $this->activityLogService->log(
                "Modifié appareil: {$appareil->nom}",
                $appareil->societe?->nom ?? ($user?->societe?->nom ?? '-')
            );

        $guide = $appareil->guides()->first();

/*
| CAS 1 : SUPPRESSION MANUELLE
*/
if ($request->filled('remove_guide')) {

    if ($guide) {
        if ($guide->file_path && Storage::disk('public')->exists($guide->file_path)) {
            Storage::disk('public')->delete($guide->file_path);
        }
        $guide->delete();
    }

    $guide = null;
}

/*
| CAS 2 : REMPLACEMENT OU AJOUT
*/
if ($request->hasFile('guides')) {

    // supprimer ancien si existe
    if ($guide) {
        if ($guide->file_path && Storage::disk('public')->exists($guide->file_path)) {
            Storage::disk('public')->delete($guide->file_path);
        }
        $guide->delete();
    }

    $file = $request->file('guides');

    if ($file->isValid()) {

        $path = $file->store('guides', 'public');

        $appareil->guides()->create([
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
        ]);
    }
}

/*
| CAS 3 : RIEN FAIT → ON GARDE (aucun code nécessaire)
*/
            DB::commit();
            return back()->with('success', 'Appareil modifié avec succès');
        } catch (Exception $e) {
            DB::rollBack();
            LaravelLog::error($e->getMessage());
            return back()->withErrors([
                'error' => "Une erreur est survenue lors de la modification."
            ], 'appareilErrors');
        }
    }
    public function destroy(Appareil $appareil)
    {
        $appareil->update(['status' => 0]);
        $appareil->loadMissing('societe');
        $this->activityLogService->log("Archivé appareil: {$appareil->nom}", $appareil->societe?->nom ?? '-');
        return response()->json([
            'success' => true,
            'message' => 'Appareil archivé avec succès'
        ]);
    }

    public function restore(Appareil $appareil)
    {
        $appareil->update(['status' => 1]);
        $appareil->loadMissing('societe');
        $this->activityLogService->log("Désarchivé appareil: {$appareil->nom}", $appareil->societe?->nom ?? '-');

        return response()->json([
            'success' => true,
            'message' => 'Appareil désarchivé avec succès'
        ]);
    }
    public function search(Request $request)
    {
        try {
            $user = Auth::user();
            $query = $this->applyFilters(
                Appareil::with('societe')->visibleByUser($user),
                $request
            );

            $appareils = $query
                ->orderBy('created_at', 'desc')
                ->paginate(10)
                ->withQueryString();
            $html = view('pages.appareils.partials.table', compact('appareils'))->render();
            return response()->json([
                'html' => $html
            ]);
        } catch (Exception $e) {
            LaravelLog::error('Erreur recherche appareils', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'error' => 'Erreur lors de la recherche'
            ], 500);
        }
    }
    public function show(Appareil $appareil)
    {
        $appareil->load('guides'); 

        return response()->json($appareil);
    }
    public function export(Request $request)
    {
        $format = $request->get('format');
        $user = Auth::user();
        $query = $this->applyFilters(
            Appareil::with('societe')->visibleByUser($user),
            $request
        );

        $appareils = $query->orderBy('created_at', 'desc')->get();
        $exportDate = now()->format('Y-m-d_H-i');
        
        if ($format === 'excel') {
            return Excel::download(new AppareilsExport($appareils), "appareils_{$exportDate}.xlsx");
        }

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('exports.appareils_pdf', compact('appareils'));
            return $pdf->download("appareils_{$exportDate}.pdf");
        }
        return back()->with('error', 'Format invalide');
    }
}
