<?php

namespace App\Http\Controllers;
use App\Models\Log;
use Illuminate\Http\Request;
use App\Models\Appareil;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AppareilsExport;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Societe;
use Illuminate\Validation\Rule;

class AppareilController extends Controller
{

public function index(Request $request)
{
    $user = auth()->user(); // ✅

    $query = Appareil::with('societe')
        ->visibleByUser($user)
        ->actif();

    // 🔎 Recherche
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

    $$appareils = $query->orderBy('created_at', 'desc')->paginate(10);

    // 🔹 Récupérer toutes les sociétés pour le filtre
    $societes = Societe::orderBy('nom')->get();

    return view('pages.appareils.dashboard', compact('appareils', 'societes'));
}

   public function store(Request $request)
{

$user = Auth::user();
    $societe = $user->getSociete();

    if (!$societe) {
        return back()->withErrors(['Aucune société associée'], 'appareilErrors');
    }
    // ✅ VALIDATION
    $request->validate([
        'nom' => [
        'required',
        'string',
        'max:255',
        Rule::unique('appareils', 'nom')
            ->where(function ($query) use ($societe) {
                return $query->where('societe_id', $societe->id);
            }),
    ],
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
        'nom.unique' => 'Ce nom d’appareil existe déjà dans votre structure.',
        'marque.string' => 'La marque doit être une chaîne de caractères.',
        'type.string' => 'Le type doit être une chaîne de caractères.',
        'numero_serie.string' => 'Le numéro de série doit être une chaîne.',
        'photos.*.image' => 'Chaque fichier doit être une image (jpg, jpeg, png, etc.).',
        'photos.*.max' => 'Chaque image ne peut dépasser 5 Mo.',
    ], [], 'appareilErrors');

    // ✅ USER & SOCIETE
    $user = Auth::user();
    $societe = $user->getSociete();

    if (!$societe) {
        return back()->withErrors(['Aucune société associée'], 'appareilErrors');
    }

    // ✅ GESTION DES PHOTOS (MULTIPLE)
    $photosPaths = [];
    if ($request->hasFile('photos')) {
        foreach ($request->file('photos') as $photo) {
            if ($photo->isValid()) {
                $photosPaths[] = $photo->store('appareils', 'public');
            }
        }
    }

    // ✅ INSERTION APPAREIL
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
        'statut' => 1,
    ]);

    // 🔹 LOG
    Log::create([
        'nom' => $user->nom,
        'prenom' => $user->prenom,
        'action' => "Ajouté appareil: {$appareil->nom}",
        'societe' => $societe->nom,
    ]);

    return back()->with('success', 'Appareil ajouté avec succès');
}

public function update(Request $request, Appareil $appareil)
{
    $request->validate([
        'nom' => [
        'required',
        'string',
        'max:255',
        Rule::unique('appareils', 'nom')
            ->where(fn ($query) => $query->where('societe_id', $appareil->societe_id))
            ->ignore($appareil->id),
    ],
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
    ], [
        'nom.required' => 'Le nom de l’appareil est obligatoire.',
        'nom.unique' => 'Ce nom d’appareil existe déjà dans votre structure.',
    ]);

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
    ]);

    // 🔹 LOG
    $user = Auth::user();
    Log::create([
        'nom' => $user->nom,
        'prenom' => $user->prenom,
        'action' => "Modifié appareil: {$appareil->nom}",
        'societe' => $user->societe->nom,
    ]);

    return back()->with('success', 'Appareil modifié avec succès');
}
public function destroy(Appareil $appareil)
{
    $appareil->update(['status' => 0]);

    // 🔹 LOG
    $user = Auth::user();
    Log::create([
        'nom' => $user->nom,
        'prenom' => $user->prenom,
        'action' => "Supprimé appareil: {$appareil->nom}",
        'societe' => $user->societe->nom,
    ]);

   return response()->json([
        'success' => true,
        'message' => 'Appareil archivé avec succès'
    ]);
}
    public function search(Request $request)
{
    try {
        $search = trim($request->get('search', ''));
        $societeId = $request->get('societe');
        $user = auth()->user();

        $query = Appareil::with('societe')
            ->visibleByUser($user)
            ->actif();

        // SEARCH
        if ($search !== '') {
            $search = strtolower($search);

            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(nom) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(marque) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(type) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(numero_serie) LIKE ?', ["%{$search}%"]);
            });
        }

        // FILTER SOCIETE
        if ($societeId) {
            $query->where('societe_id', $societeId);
        }

        $appareils = $query
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json($appareils);

    } catch (\Throwable $e) {
        return response()->json([
            'error' => 'Erreur lors de la recherche'
        ], 500);
    }
}

    public function show(Appareil $appareil)
    {
        return response()->json($appareil);
    }

    public function export(Request $request)
    {
        $format = $request->format;
        $user = auth()->user();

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

