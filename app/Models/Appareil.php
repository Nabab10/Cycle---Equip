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
        'societe_id'
    ];

    public function societe()
    {
        return $this->belongsTo(Societe::class);
    }
    public function actions()
{
    return $this->hasMany(Action::class);
}
}
