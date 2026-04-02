<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appareil;
use Illuminate\Support\Facades\Auth;
 use App\Models\Societe;

class HomeController extends Controller
{
   

public function index(Request $request)
{
    $user = Auth::user();

    if ($user->hasRole('tout')) {
        $appareils = Appareil::with('societe')->latest()->get();
    } else {
        $societe = $user->getSociete();

        if (!$societe) {
            $appareils = collect();
        } else {
            $appareils = Appareil::with('societe')
                ->where('societe_id', $societe->id)
                ->latest()
                ->get();
        }
    }

    // 🔹 Récupérer toutes les sociétés pour le filtre
    $societes = Societe::orderBy('nom')->get();

    return view('pages.home', compact('appareils', 'societes'));
}
}




