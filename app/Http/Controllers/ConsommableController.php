<?php

namespace App\Http\Controllers;

use App\Exports\ConsommableMouvementsExport;
use App\Models\Consommable;
use App\Models\ConsommableMouvement;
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
    public function __construct(private ActivityLogService $activityLogService)
    {
    }

    public function index(Request $request)
    {
        try {
            $user = Auth::user();
            $query = Consommable::with('societe')->visibleByUser($user);

            if ($request->filled('search')) {
                $search = strtolower(trim($request->search));
                $query->where(function ($q) use ($search) {
                    $q->whereRaw('LOWER(nom) LIKE ?', ["%{$search}%"])
                        ->orWhereRaw('LOWER(unite) LIKE ?', ["%{$search}%"]);
                });
            }

            if ($request->boolean('critical')) {
                $query->whereColumn('stock_actuel', '<=', 'seuil_alerte');
            }

            if ($request->filled('date_from')) {
                $query->whereDate('date_enregistrement', '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $query->whereDate('date_enregistrement', '<=', $request->date_to);
            }

            $consommables = $query->orderByDesc('created_at')->paginate(10)->withQueryString();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => true,
                    'html' => view('pages.consommables.datapart', compact('consommables'))->render(),
                ]);
            }

            return view('pages.consommables.index', compact('consommables'));
        } catch (Exception $e) {
            Log::error('Erreur index consommables', ['message' => $e->getMessage()]);
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => false, 'message' => 'Erreur lors du chargement'], 500);
            }
            return back()->with('error', 'Erreur lors du chargement des consommables.');
        }
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $user = Auth::user();
            $societe = $user->getSociete();
            $societeId = $societe?->id ?? $request->input('societe_id');

            if (!$societeId) {
                throw ValidationException::withMessages([
                    'societe_id' => 'Aucune societe associee a cet utilisateur.',
                ]);
            }

            $validated = $request->validate([
                'nom' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('consommables', 'nom')->where(fn($q) => $q->where('societe_id', $societeId)),
                ],
                'unite' => ['nullable', 'string', 'max:50'],
                'stock_initial' => ['required', 'numeric', 'min:0'],
                'seuil_alerte' => ['nullable', 'numeric', 'min:0'],
                'date_enregistrement' => ['required', 'date'],
            ]);

            $consommable = Consommable::create([
                ...$validated,
                'societe_id' => $societeId,
                'stock_actuel' => $validated['stock_initial'],
                'seuil_alerte' => $validated['seuil_alerte'] ?? 0,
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
            return redirect()->route('consommables.index')->with('success', 'Consommable enregistre avec succes.');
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
                'nom' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('consommables', 'nom')
                        ->where(fn($q) => $q->where('societe_id', $consommable->societe_id))
                        ->ignore($consommable->id),
                ],
                'unite' => ['nullable', 'string', 'max:50'],
                'seuil_alerte' => ['nullable', 'numeric', 'min:0'],
                'date_enregistrement' => ['required', 'date'],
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

            return redirect()->route('consommables.show', $consommable)->with('success', 'Mouvement enregistre avec succes.');
        } catch (ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur mouvement consommable', ['message' => $e->getMessage()]);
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

