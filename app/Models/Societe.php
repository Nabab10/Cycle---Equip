<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Societe extends Model
{
    use HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['nom', 'adresse', 'telephone', 'logo'];

    public function users()
{
    return $this->hasMany(User::class);
}
}
