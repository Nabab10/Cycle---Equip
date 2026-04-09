<?php

namespace App\Http\Controllers;
use App\Models\Appareil;
use Barryvdh\DomPDF\Facade\Pdf;

class FicheController extends Controller
{

public function index()
    {
        return view('pages.fiches.index');
    }
    public function show($id)
    {
        $appareil = Appareil::findOrFail($id);
        $actions = $appareil->actions()->orderBy('date_action', 'desc')->paginate(10);
        $totalActions = $appareil->actions()->count();
        return view('pages.fiches.index', compact('appareil', 'actions','totalActions'));
    }


public function download($id)
{
    $appareil = Appareil::with('actions')->findOrFail($id);
    $pdf = Pdf::loadView('pages.fiches.pdf', compact('appareil'));
    return $pdf->download('fiche_appareil_'.$appareil->nom.'.pdf');
}
}
