<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class ConsommableMouvement extends Model
{
    use HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'consommable_id',
        'user_id',
        'type',
        'quantite',
        'date_mouvement',
        'motif',
    ];

    protected $casts = [
        'date_mouvement' => 'date',
        'quantite' => 'decimal:2',
    ];

    public function consommable()
    {
        return $this->belongsTo(Consommable::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

