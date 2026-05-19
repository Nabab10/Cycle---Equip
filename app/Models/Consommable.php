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
        'entrepot',
        'stock_initial',
        'stock_actuel',
        'date_enregistrement',
    ];

    protected $casts = [
        'date_enregistrement' => 'date',
        'stock_initial' => 'decimal:2',
        'stock_actuel' => 'decimal:2',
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

        $societeIds = $user->getAccessibleSocieteIds();
        if (empty($societeIds)) {
            return $query->whereRaw('0 = 1');
        }

        return $query->whereIn('societe_id', $societeIds);
    }
}
