<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Societe extends Model
{
    use HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['nom', 'adresse', 'telephone', 'logo', 'status'];

    public function users()
{
    return $this->hasMany(User::class);
}

public function entrepots()
{
    return $this->hasMany(Entrepot::class);
}

public function categories()
{
    return $this->hasMany(Category::class);
}
}
