<?php

namespace App\Http\Controllers;

use App\Models\Appareil;
use App\Services\ActivityLogService;
use Barryvdh\DomPDF\Facade\Pdf;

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
        $appareil = Appareil::with(['actions', 'societe'])->findOrFail($id);
        $this->activityLogService->log("Telecharge fiche de vie appareil: {$appareil->nom}", $appareil->societe?->nom ?? '-');
        $pdf = Pdf::loadView('pages.fiches.pdf', compact('appareil'));
        return $pdf->download('fiche_appareil_' . $appareil->nom . '.pdf');
    }
}
