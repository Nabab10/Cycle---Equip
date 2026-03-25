<?php

namespace App\Http\Controllers;

use App\Models\Action;
use Illuminate\Http\Request;

class ActionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'appareil_id' => 'required|exists:appareils,id',
            'categorie' => 'required|string',
            'autre' => 'nullable|string',
            'date_action' => 'nullable|date',
            'description' => 'nullable|string',
        ]);

        Action::create([
            'appareil_id' => $request->appareil_id,
            'categorie' => $request->categorie,
            'autre' => $request->autre,
            'date_action' => $request->date_action,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Action enregistrée');
    }
}