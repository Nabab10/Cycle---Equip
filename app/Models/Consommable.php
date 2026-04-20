<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Consommable extends Model
{
    use HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'societe_id',
        'nom',
        'unite',
        'stock_initial',
        'stock_actuel',
        'seuil_alerte',
        'date_enregistrement',
    ];

    protected $casts = [
        'date_enregistrement' => 'date',
        'stock_initial' => 'decimal:2',
        'stock_actuel' => 'decimal:2',
        'seuil_alerte' => 'decimal:2',
    ];

    public function societe()
    {
        return $this->belongsTo(Societe::class);
    }

    public function mouvements()
    {
        return $this->hasMany(ConsommableMouvement::class)->latest('date_mouvement');
    }

    public function scopeVisibleByUser($query, User $user)
    {
        if ($user->can('consommables.view_all')) {
            return $query;
        }

        if (!$user->can('consommables.view_own_societe')) {
            return $query->whereRaw('0 = 1');
        }

        $societe = $user->getSociete();
        if (!$societe) {
            return $query->whereRaw('0 = 1');
        }

        return $query->where('societe_id', $societe->id);
    }
}

