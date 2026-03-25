<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function getSociete()
{
    if ($this->hasRole('delcom')) {
        return \App\Models\Societe::where('nom', 'DELCOM GROUP')->first();
    }

    if ($this->hasRole('phoran')) {
        return \App\Models\Societe::where('nom', 'URPHORAN')->first();
    }

    if ($this->hasRole('autres')) {
        return \App\Models\Societe::where('nom', 'AUTRE')->first();
    }

    // rôle "tout" → accès global (optionnel)
    return null;
}
}