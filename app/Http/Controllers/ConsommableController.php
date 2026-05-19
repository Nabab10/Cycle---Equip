<?php

namespace App\Http\Controllers;

use App\Exports\ConsommableMouvementsExport;
use App\Models\Consommable;
use App\Models\ConsommableMouvement;
use App\Models\Societe;
use App\Models\Entrepot;
use App\Services\ActivityLogService;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class ConsommableController extends Controller
{
    public function __construct(private ActivityLogService $activityLogService) {}

    public function index(Request $request)
    {
        try {
            $user = Auth::user();
            $accessibleSocieteIds = $user->getAccessibleSocieteIds();

            $query = Consommable::with('societe')->visibleByUser($user);

            if ($request->filled('search')) {
                $search = strtolower(trim($request->search));

                $query->where(function ($q) use ($search) {
                    $q->whereRaw('LOWER(nom) LIKE ?', ["%{$search}%"])
                        ->orWhereRaw('LOWER(unite) LIKE ?', ["%{$search}%"])
                        ->orWhereRaw('LOWER(entrepot) LIKE ?', ["%{$search}%"]);
                });
            }

            if ($request->filled('entrepot') && $request->entrepot !== 'all') {
                $query->where('entrepot', $request->entrepot);
            }

            if ($request->filled('date_from')) {
                $query->whereDate('date_enregistrement', '>=', $request->date_from);
            }

            if ($request->filled('date_to')) {
                $query->whereDate('date_enregistrement', '<=', $request->date_to);
            }

            $consommables = $query
                ->orderByDesc('created_at')
                ->paginate(10)
                ->withQueryString();

            $accessibleSocietes = $user->can('consommables.view_all')
                ? Societe::orderBy('nom')->get()
                : Societe::whereIn('id', $accessibleSocieteIds)
                    ->orderBy('nom')
                    ->get();

            $entrepots = $user->can('consommables.view_all')
                ? Entrepot::with('societe')->orderBy('nom')->get()
                : (!empty($accessibleSocieteIds)
                    ? Entrepot::whereIn('societe_id', $accessibleSocieteIds)
                        ->orderBy('nom')
                        ->get()
                    : collect());

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => true,
                    'html' => view('pages.consommables.datapart', compact('consommables'))->render(),
                ]);
            }

            return view('pages.consommables.index', compact(
                'consommables',
                'entrepots',
                'accessibleSocietes'
            ));
        } catch (Exception $e) {
            Log::error('Erreur index consommables', [
                'message' => $e->getMessage()
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Erreur lors du chargement'
                ], 500);
            }

            return back()->with('error', 'Erreur lors du chargement des consommables.');
        }
    }

    public function store(Request $request)
    {

        DB::beginTransaction();
        try {
            $user = Auth::user();

            $accessibleSocieteIds = $user->can('consommables.view_all')
                ? Societe::query()->pluck('id')->all()
                : $user->getAccessibleSocieteIds();

            $selectedSocieteId = $request->input('societe_id');

            if (count($accessibleSocieteIds) === 1 && !$selectedSocieteId) {
                $selectedSocieteId = $accessibleSocieteIds[0];
            }

            if (
                !$selectedSocieteId ||
                !in_array($selectedSocieteId, $accessibleSocieteIds, true)
            ) {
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

            $request->merge([
                'societe_id' => $selectedSocieteId
            ]);
            $validated = $request->validate([
                'societe_id' => ['required', Rule::in($accessibleSocieteIds)],

                'entrepot' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::exists('entrepots', 'nom')
                        ->where(fn($query) => $query->where('societe_id', $societe->id)),
                ],
                'nom' => [
                    'required',
                    'string',
                    'max:255',
                ],
                'unite' => ['nullable', 'string', 'max:50'],
                'stock_initial' => ['required', 'numeric', 'min:0'],
                'date_enregistrement' => ['required', 'date'],
            ], [
                'nom.required' => 'Le nom est obligatoire.',
                'nom.string' => 'Le nom doit être une chaîne de caractères.',
                'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',

                'entrepot.required' => "L'entrepôt est obligatoire.",
                'entrepot.max' => "L'entrepôt ne doit pas dépasser 255 caractères.",

                'unite.string' => "L'unité doit être une chaîne de caractères.",
                'unite.max' => "L'unité ne doit pas dépasser 50 caractères.",

                'stock_initial.required' => 'Le stock initial est obligatoire.',
                'stock_initial.numeric' => 'Le stock initial doit être un nombre.',
                'stock_initial.min' => 'Le stock initial ne peut pas être négatif.',

                'date_enregistrement.required' => "La date d'enregistrement est obligatoire.",
                'date_enregistrement.date' => "La date d'enregistrement n'est pas valide.",
            ]);

            $consommable = Consommable::create([
                ...$validated,
                'societe_id' => $societe->id,
                'stock_actuel' => $validated['stock_initial'],
            ]);

            if ((float) $validated['stock_initial'] > 0) {
                ConsommableMouvement::create([
                    'consommable_id' => $consommable->id,
                    'user_id' => $user->id,
                    'type' => 'entree',
                    'quantite' => $validated['stock_initial'],
                    'date_mouvement' => $validated['date_enregistrement'],
                    'motif' => 'Stock initial',
                ]);
            }
            $this->activityLogService->log("Ajoute consommable: {$consommable->nom}", $consommable->societe?->nom ?? '-');
            DB::commit();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => true, 'message' => 'Consommable enregistre avec succes.']);
            }
        } catch (ValidationException $e) {
            DB::rollBack();
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => false, 'errors' => $e->errors()], 422);
            }
            throw $e;
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur store consommable', ['message' => $e->getMessage()]);
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => false, 'message' => 'Erreur lors de l\'enregistrement'], 500);
            }
            return back()->with('error', 'Erreur lors de l\'enregistrement.');
        }
    }

    public function update(Request $request, Consommable $consommable)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validate([
            'entrepot' => [
                'required',
                'string',
                'max:255',
                Rule::exists('entrepots', 'nom')
                    ->where(fn($query) => $query->where('societe_id', $consommable->societe_id)),
            ],

            'nom' => [
                'required',
                'string',
                'max:255',
                Rule::unique('consommables', 'nom')
                    ->where(fn($q) => $q->where('societe_id', $consommable->societe_id))
                    ->ignore($consommable->id),
            ],

            'unite' => ['nullable', 'string', 'max:50'],

            'date_enregistrement' => ['required', 'date'],

        ], [

            'nom.required' => 'Le nom du consommable est obligatoire.',
            'nom.string' => 'Le nom du consommable doit être une chaîne de caractères.',
            'nom.max' => 'Le nom du consommable ne doit pas dépasser 255 caractères.',
            'nom.unique' => 'Ce consommable existe déjà dans votre structure.',

            'unite.string' => "L’unité doit être une chaîne de caractères.",
            'unite.max' => "L’unité ne doit pas dépasser 50 caractères.",

            'entrepot.required' => "L'entrepôt est obligatoire.",
            'entrepot.string' => "L'entrepôt doit être une chaîne de caractères.",
            'entrepot.max' => "L'entrepôt ne doit pas dépasser 255 caractères.",
            'entrepot.exists' => "L'entrepôt sélectionné est invalide pour votre structure.",

            'date_enregistrement.required' => "La date d'enregistrement est obligatoire.",
            'date_enregistrement.date' => "La date d'enregistrement n'est pas valide.",

        ]);

            $consommable->update($validated);
            $this->activityLogService->log("Modifie consommable: {$consommable->nom}", $consommable->societe?->nom ?? '-');
            DB::commit();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => true, 'message' => 'Consommable modifie avec succes.']);
            }
            return redirect()->route('consommables.index')->with('success', 'Consommable modifie avec succes.');
        } catch (ValidationException $e) {
            DB::rollBack();
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => false, 'errors' => $e->errors()], 422);
            }
            throw $e;
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur update consommable', ['message' => $e->getMessage()]);
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => false, 'message' => 'Erreur lors de la modification'], 500);
            }
            return back()->with('error', 'Erreur lors de la modification.');
        }
    }

    public function destroy(Consommable $consommable)
    {
        DB::beginTransaction();
        try {
            $name = $consommable->nom;
            $societe = $consommable->societe?->nom ?? '-';
            $consommable->delete();
            $this->activityLogService->log("Supprime consommable: {$name}", $societe);
            DB::commit();

            if (request()->ajax() || request()->wantsJson()) {
                return response()->json(['status' => true, 'message' => 'Consommable supprime avec succes.']);
            }
            return redirect()->route('consommables.index')->with('success', 'Consommable supprime avec succes.');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur delete consommable', ['message' => $e->getMessage()]);
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json(['status' => false, 'message' => 'Erreur lors de la suppression'], 500);
            }
            return back()->with('error', 'Erreur lors de la suppression.');
        }
    }

    public function show(Request $request, Consommable $consommable)
    {
        $consommable->load('societe');
        $mouvementsQuery = $consommable->mouvements()->with('user');

        if ($request->filled('type')) {
            $mouvementsQuery->where('type', $request->type);
        }
        if ($request->filled('date_from')) {
            $mouvementsQuery->whereDate('date_mouvement', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $mouvementsQuery->whereDate('date_mouvement', '<=', $request->date_to);
        }

        $mouvements = $mouvementsQuery->paginate(15)->withQueryString();

        return view('pages.consommables.show', compact('consommable', 'mouvements'));
    }

    public function movement(Request $request, Consommable $consommable)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validate([
                'type' => ['required', 'in:entree,sortie'],
                'quantite' => ['required', 'numeric', 'gt:0'],
                'date_mouvement' => ['required', 'date'],
                'motif' => ['nullable', 'string', 'max:255'],
            ], [
                'type.required' => 'Le type de mouvement est obligatoire.',
                'type.in' => 'Le type de mouvement doit être "entrée" ou "sortie".',

                'quantite.required' => 'La quantité est obligatoire.',
                'quantite.numeric' => 'La quantité doit être un nombre.',
                'quantite.gt' => 'La quantité doit être supérieure à 0.',

                'date_mouvement.required' => 'La date du mouvement est obligatoire.',
                'date_mouvement.date' => 'La date du mouvement n’est pas valide.',

                'motif.string' => 'Le motif doit être une chaîne de caractères.',
                'motif.max' => 'Le motif ne doit pas dépasser 255 caractères.',
            ]);

            $consommable->refresh();
            $quantite = (float) $validated['quantite'];
            $stockActuel = (float) $consommable->stock_actuel;

            if ($validated['type'] === 'sortie' && $quantite > $stockActuel) {
                throw ValidationException::withMessages([
                    'quantite' => 'Stock insuffisant pour cette sortie.',
                ]);
            }

            $nouveauStock = $validated['type'] === 'entree'
                ? $stockActuel + $quantite
                : $stockActuel - $quantite;

            $consommable->update(['stock_actuel' => $nouveauStock]);
            ConsommableMouvement::create([
                'consommable_id' => $consommable->id,
                'user_id' => Auth::id(),
                ...$validated,
            ]);

            $action = $validated['type'] === 'entree' ? 'Entree' : 'Sortie';
            $this->activityLogService->log(
                "{$action} consommable {$consommable->nom}: {$validated['quantite']}",
                $consommable->societe?->nom ?? '-'
            );

            DB::commit();

            $message = 'Mouvement enregistre avec succes.';

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => true,
                    'message' => $message,
                    'stock_actuel' => $consommable->stock_actuel,
                ]);
            }

            return redirect()->route('consommables.show', $consommable)->with('success', $message);
        } catch (ValidationException $e) {
            DB::rollBack();
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => false,
                    'errors' => $e->errors(),
                ], 422);
            }
            throw $e;
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur mouvement consommable', ['message' => $e->getMessage()]);
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Erreur lors de l\'enregistrement du mouvement.',
                ], 500);
            }
            return back()->with('error', 'Erreur lors de l\'enregistrement du mouvement.');
        }
    }

    public function exportExcel(Request $request, Consommable $consommable)
    {
        $filters = $request->only(['type', 'date_from', 'date_to']);
        $fileName = 'mouvements_' . $consommable->nom . '.xlsx';

        return Excel::download(new ConsommableMouvementsExport($consommable, $filters), $fileName);
    }

    public function exportPdf(Request $request, Consommable $consommable)
    {
        $query = $consommable->mouvements()->with('user');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('date_mouvement', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('date_mouvement', '<=', $request->date_to);
        }

        $mouvements = $query->get();
        $pdf = Pdf::loadView('pages.consommables.pdf.mouvements', compact('consommable', 'mouvements'));

        return $pdf->download('mouvements_' . $consommable->nom . '.pdf');
    }
}
