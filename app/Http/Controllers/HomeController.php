<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appareil;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
{
    $user = Auth::user();

    if ($user->hasRole('tout')) {
        // voit tout
        $appareils = Appareil::with('societe')->latest()->get();
    } else {
        // voit seulement sa société
        $societe = $user->getSociete();

        $appareils = Appareil::with('societe')
            ->where('societe_id', $societe->id)
            ->latest()
            ->get();
    }

    return view('pages.home', compact('appareils'));
}
}




