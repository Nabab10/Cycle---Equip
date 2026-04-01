<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appareil extends Model
{
    protected $fillable = [
        'nom',
        'marque',
        'type',
        'numero_serie',
        'date',
        'societe_id',
        'statut'
    ];

    public function societe()
    {
        return $this->belongsTo(Societe::class);
    }
    public function actions()
{
    return $this->hasMany(Action::class);
}

public function scopeVisibleByUser($query, $user)
{
    if ($user->hasRole('tout')) {
        return $query;
    }

    $societe = $user->getSociete();

    if (!$societe) {
        // L'utilisateur n'a pas de société associée → on ne renvoie rien
        return $query->whereRaw('0 = 1');
    }

    return $query->where('societe_id', $societe->id);
}
public function scopeActif($query)
{
    return $query->where('statut', 1);
}
}
