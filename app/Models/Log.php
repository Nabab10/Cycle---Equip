<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Log extends Model
{
    protected $fillable = [
        'nom', 'prenom', 'action', 'societe'
    ];
    protected $table = 'logs';

    public $timestamps = true;

    
}