<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Appareil extends Model
{
use HasUuids;

public $incrementing = false;
protected $keyType = 'string';

    protected $fillable = [
    'nom',
    'category_id',
    'marque',
    'type',
    'entrepot',
    'provenance',
    'numero_serie',
    'code_equipement',
    'designation',
    'domaine_mesure',
    'fournisseur',
    'plage_mesure',
    'bon_commande',
    'laboratoire',
    'certificat_numero',
    'date_certificat',
    'periodicite',
    'date_reception',
    'date_mise_service',
    'photos',
    'societe_id',
    'status',
    'statut_info'
];

protected $casts = [
    'photos' => 'array',
    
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
    if ($user->can('appareils.view_all')) {
        return $query;
    }

    if (!$user->can('appareils.view_own_societe')) {
        return $query->whereRaw('0 = 1');
    }

    $societeIds = $user->getAccessibleSocieteIds();

    if (empty($societeIds)) {
        return $query->whereRaw('0 = 1');
    }

    return $query->whereIn('societe_id', $societeIds);
}
public function scopeActif($query)
{
    return $query->where('status', 1);
}

public function category()
{
    return $this->belongsTo(Category::class);
}

public function guides()
{
    return $this->hasMany(AppareilGuide::class);
}
}
