<?php

namespace App\Services;

use App\Models\Log as ActivityLog;
use Illuminate\Support\Facades\Auth;

class ActivityLogService
{
    public function log(string $action, ?string $societe = null): void
    {
        $actor = Auth::user();
        if (!$actor) {
            return;
        }

        ActivityLog::create([
            'nom' => $actor->nom,
            'prenom' => $actor->prenom,
            'action' => $action,
            'societe' => $societe ?? ($actor->societe->nom ?? '-'),
        ]);
    }
}
