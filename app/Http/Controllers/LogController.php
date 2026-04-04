<?php

namespace App\Http\Controllers;
use App\Models\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogController extends Controller
{
    public function log()
    {
        // Récupérer tous les logs triés par date décroissante
        $logs = Log::orderBy('created_at', 'desc')->get();

        // Envoyer la variable à la vue
        return view('pages.admin.logs.index', compact('logs'));
    }

    public function recherche(Request $request)
{
    $query = $request->get('search', '');
    $action = $request->get('log', ''); // récupération du filtre action

    $logs = Log::query()
        ->when($query, function($q) use ($query) {
            $q->whereRaw('LOWER(nom) LIKE ?', ['%' . strtolower($query) . '%'])
              ->orWhereRaw('LOWER(prenom) LIKE ?', ['%' . strtolower($query) . '%']);
        })
        ->when($action, function($q) use ($action) {
            $q->where('action', 'like', "%{$action}%"); // filtre par action
        })
        ->orderBy('created_at', 'desc')
        ->get();

    return response()->json($logs);
}
}