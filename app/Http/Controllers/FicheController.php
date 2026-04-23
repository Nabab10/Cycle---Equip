<?php

namespace App\Http\Controllers;

use App\Models\Appareil;
use App\Services\ActivityLogService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class FicheController extends Controller
{
    public function __construct(private ActivityLogService $activityLogService) {}

    public function index()
    {
        return view('pages.fiches.index');
    }
    public function show($id)
    {
        $appareil = Appareil::findOrFail($id);
        $actions = $appareil->actions()->orderBy('date_action', 'desc')->paginate(10);
        $totalActions = $appareil->actions()->count();
        return view('pages.fiches.index', compact('appareil', 'actions', 'totalActions'));
    }


    public function download($id)
    {
        try {
            $appareil = Appareil::with(['actions', 'societe'])->findOrFail($id);
            $this->activityLogService->log("Telecharge fiche de vie appareil: {$appareil->nom}", $appareil->societe?->nom ?? '-');

            $pdf = Pdf::loadView('pages.fiches.pdf', compact('appareil'));

            $safeAppareilName = Str::of($appareil->nom ?: 'appareil')
                ->ascii()
                ->replaceMatches('/[^A-Za-z0-9]+/', '_')
                ->trim('_')
                ->lower()
                ->value();

            if ($safeAppareilName === '') {
                $safeAppareilName = 'appareil';
            }

            return response()->streamDownload(
                static function () use ($pdf): void {
                    echo $pdf->output();
                },
                "fiche_appareil_{$safeAppareilName}.pdf",
                [
                    'Content-Type' => 'application/pdf',
                ]
            );
        } catch (Throwable $e) {
            Log::error('Erreur lors du telechargement de la fiche de vie', [
                'appareil_id' => $id,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response('Erreur lors de la generation de la fiche de vie.', 500);
        }
    }

    public function searchAction(Request $request, $id)
{
    $appareil = Appareil::findOrFail($id);

    $query = $appareil->actions();

    // 🔎 SEARCH
    if ($request->filled('search')) {
    $search = $request->search;

    $query->where(function ($q) use ($search) {
        $q->where('description', 'ILIKE', "%{$search}%")
          ->orWhere('categorie', 'ILIKE', "%{$search}%")
          ->orWhere('date_action', 'ILIKE', "%{$search}%");
    });
}

    // FILTRE DATE (temps)
    if ($request->filled('period') && $request->period !== 'All') {

        switch ($request->period) {

            case 'thisyear':
                $query->whereYear('created_at', now()->year);
                break;

            case 'thismonth':
                $query->whereMonth('created_at', now()->month);
                break;

            case 'lastmonth':
                $query->whereBetween('created_at', [
                    now()->subMonth()->startOfMonth(),
                    now()->subMonth()->endOfMonth()
                ]);
                break;

            case 'last90days':
                $query->where('created_at', '>=', now()->subDays(90));
                break;
        }
    }

    // PAGINATION
    $actions = $query->orderBy('created_at', 'desc')
                     ->paginate(10)
                     ->withQueryString();

    return response()->json([
        'data' => $actions->items(),
        'links' => $actions->toArray()['links'],
        'current_page' => $actions->currentPage(),
        'last_page' => $actions->lastPage(),
    ]);
}
}
