<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Entrepot extends Model
{
    use HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'societe_id',
        'nom',
        'code',
        'adresse',
        'status',
    ];

    public function societe()
    {
        return $this->belongsTo(Societe::class);
    }
}
