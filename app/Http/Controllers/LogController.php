<?php

namespace App\Http\Controllers;
use App\Models\Log;
use Illuminate\Http\Request;


class LogController extends Controller
{
    public function log()
    {
        $logs = Log::orderBy('created_at', 'desc')->paginate(10);
        return view('pages.admin.logs.index', compact('logs'));
    }
    public function recherche(Request $request)
{
    $query = $request->get('search', '');
    $action = $request->get('log', '');

    $logs = Log::query()
        ->when($query, function ($q) use ($query) {
            $q->where(function ($sub) use ($query) {
                $sub->whereRaw('LOWER(nom) LIKE ?', ['%' . strtolower($query) . '%'])
                    ->orWhereRaw('LOWER(prenom) LIKE ?', ['%' . strtolower($query) . '%']);
            });
        })
        ->when($action, function ($q) use ($action) {
            $q->where('action', 'like', "%{$action}%");
        })
        ->orderBy('created_at', 'desc')
        ->paginate(10);

    // TRANSFORMATION POUR UNIFORMISER FRONT + BLADE
    $logs->getCollection()->transform(function ($log) {

        $action = strtolower($log->action ?? '');

        // badge dynamique (comme ton Blade)
        $log->badge_class = match (true) {
            str_contains($action, 'connexion') => 'badge badge-light-success',
            str_contains($action, 'deconnexion') => 'badge badge-light-dark',
            str_contains($action, 'ajoute') => 'badge badge-light-primary',
            str_contains($action, 'modifie') => 'badge badge-light-warning',
            str_contains($action, 'modifié') => 'badge badge-light-warning',
            str_contains($action, 'active') => 'badge badge-light-info',
            str_contains($action, 'desactive') => 'badge badge-light-danger',
            str_contains($action, 'archive') => 'badge badge-light-danger',
            str_contains($action, 'supprimé') => 'badge badge-light-danger',
            str_contains($action, 'reinitialise') => 'badge badge-light-info',
            str_contains($action, 'telecharge') => 'badge badge-light-secondary',
            str_contains($action, 'ajouté') => 'badge badge-light-primary',
            default => 'badge badge-light',
        };

        // format date identique Blade
        $log->formatted_date = $log->created_at
            ? $log->created_at->format('d/m/Y à H:i:s')
            : '-';

        return $log;
    });

    return response()->json($logs);
}

    
}