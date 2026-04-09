<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Action extends Model
{
    use HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'appareil_id',
        'categorie',
        'intervenant',
        'resultat',
        'decision',
        'piece',
        'date_action',
        'description',
    ];

    public function appareil()
    {
        return $this->belongsTo(Appareil::class);
    }
}
