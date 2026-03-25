<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Action extends Model
{
    protected $fillable = [
        'appareil_id',
        'categorie',
        'autre',
        'date_action',
        'description',
    ];

    public function appareil()
    {
        return $this->belongsTo(Appareil::class);
    }
}
