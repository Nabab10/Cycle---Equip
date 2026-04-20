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
        if ($this->relationLoaded('societe') && $this->societe) {
            return $this->societe;
        }

        if ($this->societe_id) {
            return $this->societe;
        }

        if ($this->hasRole('delcom')) {
            return \App\Models\Societe::where('nom', 'DELCOM GROUP')->first();
        }

        if ($this->hasRole('phoran')) {
            return \App\Models\Societe::where('nom', 'URPHORAN')->first();
        }

        return null;
    }

    public function societe()
    {
        return $this->belongsTo(\App\Models\Societe::class, 'societe_id');
    }
}
