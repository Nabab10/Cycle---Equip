<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appareil;
use App\Models\Entrepot;
use Illuminate\Support\Facades\Auth;
use App\Models\Societe;

class HomeController extends Controller
{
   

public function index(Request $request)
{
    $user = Auth::user();

    if (!$user->can('appareils.manage') && $user->can('consommables.manage')) {
        return redirect()->route('consommables.index');
    }

    $appareils = Appareil::with('societe')
        ->visibleByUser($user)
        ->latest()
        ->paginate(10);

    $societes = Societe::orderBy('nom')->get();
    $userSociete = $user->getSociete();
    $entrepots = $user->can('appareils.view_all')
        ? Entrepot::with('societe')->orderBy('nom')->get()
        : ($userSociete ? Entrepot::where('societe_id', $userSociete->id)->orderBy('nom')->get() : collect());

    return view('pages.appareils.dashboard', compact('appareils', 'societes', 'entrepots'));
}
}




