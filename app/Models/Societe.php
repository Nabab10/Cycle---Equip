<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Societe extends Model
{
    protected $fillable = ['nom', 'adresse', 'telephone', 'logo'];

    public function users()
{
    return $this->hasMany(User::class);
}
}
