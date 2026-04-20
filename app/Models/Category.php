<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'societe_id',
        'nom',
    ];

    public function societe()
    {
        return $this->belongsTo(Societe::class);
    }

    public function appareils()
    {
        return $this->hasMany(Appareil::class);
    }
}

