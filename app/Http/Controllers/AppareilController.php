<?php

namespace App\Http\Controllers;
use App\Exports\AppareilsExport;
use App\Models\Appareil;
use App\Models\Societe;
use App\Services\ActivityLogService;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class AppareilController extends Controller
{
    public function __construct(private ActivityLogService $activityLogService)
    {
    }
    public function index(Request $request)
    {
        $user = Auth::user();
        abort_if($user === null, 401);

        $query = Appareil::with('societe')
            ->visibleByUser($user)
            ->actif();

        if ($search = $request->get('search')) {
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

        $appareils = $query->orderBy('created_at', 'desc')->paginate(10);
        $societes = Societe::orderBy('nom')->get();
        return view('pages.appareils.dashboard', compact('appareils', 'societes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'marque' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:255',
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
            'photos.*' => 'nullable|image|max:5120',
        ], [
            'nom.required' => 'Le nom de l’appareil est obligatoire.',
            'marque.string' => 'La marque doit être une chaîne de caractères.',
            'type.string' => 'Le type doit être une chaîne de caractères.',
            'numero_serie.string' => 'Le numéro de série doit être une chaîne.',
            'photos.*.image' => 'Chaque fichier doit être une image (jpg, jpeg, png, etc.).',
            'photos.*.max' => 'Chaque image ne peut dépasser 5 Mo.',
        ], [], 'appareilErrors');

        $user = Auth::user();
        abort_if($user === null, 401);

        $societe = $user->getSociete();

        if (! $societe) {
            return back()->withErrors(['societe' => 'Aucune société associée à votre compte.'], 'appareilErrors');
        }
      
        $photosPaths = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                if ($photo->isValid()) {
                    $photosPaths[] = $photo->store('appareils', 'public');
                }
            }
        }
        $appareil = Appareil::create([
            'nom' => $request->nom,
            'marque' => $request->marque,
            'type' => $request->type,
            'numero_serie' => $request->numero_serie,
            'code_equipement' => $request->code_equipement,
            'designation' => $request->designation,
            'fournisseur' => $request->fournisseur,
            'domaine_mesure' => $request->domaine_mesure,
            'plage_mesure' => $request->plage_mesure,
            'bon_commande' => $request->bon_commande,
            'laboratoire' => $request->laboratoire,
            'certificat_numero' => $request->certificat_numero,
            'date_certificat' => $request->date_certificat,
            'periodicite' => $request->periodicite,
            'date_reception' => $request->date_reception,
            'date_mise_service' => $request->date_mise_service,
            'photos' => !empty($photosPaths) ? $photosPaths : null,
            'societe_id' => $societe->id,
            'status' => 1,
        ]);

        $this->activityLogService->log("Ajoute appareil: {$appareil->nom}", $societe->nom);
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Appareil ajouté avec succès',
                'data' => [
                    'id' => $appareil->id,
                ],
            ], 201);
        }

        return back()->with('success', 'Appareil ajouté avec succès');
    }

    public function update(Request $request, Appareil $appareil)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'marque' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:255',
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
            'existing_photos' => 'nullable|array',
            'existing_photos.*' => 'string',
            'photos.*' => 'nullable|image|max:5120',
        ], [
            'nom.required' => 'Le nom de l’appareil est obligatoire.',
            'photos.*.image' => 'Chaque fichier doit être une image (jpg, jpeg, png, etc.).',
            'photos.*.max' => 'Chaque image ne peut dépasser 5 Mo.',
        ]);

        $keptPhotos = $request->input('existing_photos', []);
        if (!is_array($keptPhotos)) {
            $keptPhotos = [];
        }

        $newPhotosPaths = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                if ($photo && $photo->isValid()) {
                    $newPhotosPaths[] = $photo->store('appareils', 'public');
                }
            }
        }

        $finalPhotos = array_values(array_filter(array_merge($keptPhotos, $newPhotosPaths)));

        $appareil->update([
            'nom' => $request->nom,
            'marque' => $request->marque,
            'type' => $request->type,
            'numero_serie' => $request->numero_serie,
            'code_equipement' => $request->code_equipement,
            'designation' => $request->designation,
            'fournisseur' => $request->fournisseur,
            'domaine_mesure' => $request->domaine_mesure,
            'plage_mesure' => $request->plage_mesure,
            'bon_commande' => $request->bon_commande,
            'laboratoire' => $request->laboratoire,
            'certificat_numero' => $request->certificat_numero,
            'date_certificat' => $request->date_certificat,
            'periodicite' => $request->periodicite,
            'date_reception' => $request->date_reception,
            'date_mise_service' => $request->date_mise_service,
            'photos' => !empty($finalPhotos) ? $finalPhotos : null,
        ]);

        $user = Auth::user();
        abort_if($user === null, 401);

        $this->activityLogService->log("Modifie appareil: {$appareil->nom}", $user->societe?->nom ?? '-');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Appareil modifié avec succès',
                'data' => [
                    'id' => $appareil->id,
                ],
            ]);
        }

        return back()->with('success', 'Appareil modifié avec succès');
    }

    public function destroy(Appareil $appareil)
    {
        $appareil->update(['status' => 0]);

        $user = Auth::user();
        abort_if($user === null, 401);

        $this->activityLogService->log("Archive appareil: {$appareil->nom}", $user->societe?->nom ?? '-');

        return back()->with('success', 'Appareil archivé');
    }
    public function search(Request $request)
    {
        try {
            $search = trim($request->get('search', ''));
            $user = Auth::user();
            abort_if($user === null, 401);

            $appareils = Appareil::with('societe')
                ->visibleByUser($user)
                ->actif()
                ->when($search !== '', function ($q) use ($search) {

                    $search = strtolower($search);

                    $q->where(function ($sub) use ($search) {
                        $sub->whereRaw('LOWER(nom) LIKE ?', ["%{$search}%"])
                            ->orWhereRaw('LOWER(marque) LIKE ?', ["%{$search}%"])
                            ->orWhereRaw('LOWER(type) LIKE ?', ["%{$search}%"])
                            ->orWhereRaw('LOWER(numero_serie) LIKE ?', ["%{$search}%"]);
                    });

                })
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json($appareils);

        } catch (Exception $e) {
            Log::error('Erreur recherche appareils', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'error' => 'Une erreur est survenue lors de la recherche.'
            ], 500);
        }
    }

    public function show(Appareil $appareil)
    {
        return response()->json($appareil);
    }

    public function export(Request $request)
    {
        $format = $request->input('format');
        $user = Auth::user();
        abort_if($user === null, 401);

        $query = Appareil::with('societe')
            ->visibleByUser($user)
            ->actif();

        if ($search = $request->get('search')) {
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

        $appareils = $query->orderBy('created_at', 'desc')->get();

        if ($format === 'excel') {
            return Excel::download(new AppareilsExport($appareils), 'appareils.xlsx');
        }

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('exports.appareils_pdf', compact('appareils'));
            return $pdf->download('appareils.pdf');
        }

        return back()->with('error', 'Format invalide');
    }
}