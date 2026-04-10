<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'poste',
        'password',
        'societe_id',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'status' => 'integer',
        ];
    }

    public function getSociete()
{
    // Si l'utilisateur a un rôle particulier
    if ($this->hasRole('delcom')) {
        return \App\Models\Societe::where('nom', 'DELCOM GROUP')->first();
    }

    if ($this->hasRole('phoran')) {
        return \App\Models\Societe::where('nom', 'URPHORAN')->first();
    }

    if ($this->hasRole('autres')) {
        return \App\Models\Societe::where('nom', 'AUTRE')->first();
    }

    // Aucun rôle → retourne la société assignée à l'utilisateur via societe_id
    return $this->societe; // Assurez-vous que la relation est définie dans User.php
}

// Relation User → Societe
public function societe()
{
    return $this->belongsTo(\App\Models\Societe::class, 'societe_id');
}
}