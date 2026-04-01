<?php

namespace App\Http\Controllers;
use App\Models\Appareil;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class FicheController extends Controller
{

public function index()
    {
        return view('pages.fiches.index');
    }
public function show($id)
{
    $appareil = Appareil::with('actions')->findOrFail($id);
    return view('pages.fiches.index', compact('appareil'));
}


public function download($id)
{
    $appareil = Appareil::with('actions')->findOrFail($id);

    $pdf = Pdf::loadView('pages.fiches.pdf', compact('appareil'));

    return $pdf->download('fiche_appareil_'.$appareil->nom.'.pdf');
}
}
