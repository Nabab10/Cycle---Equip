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

    private const ROLE_SOCIETE_MAP = [
        'delcom' => 'DELCOM GROUP',
        'phoran' => 'URPHORAN',
        'gmgi' => 'GMGI',
    ];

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

    public function getAccessibleSocieteIds(): array
    {
        $roleBasedSocieteIds = $this->getRoleBasedSocieteIds();

        if (!empty($roleBasedSocieteIds)) {
            return $roleBasedSocieteIds;
        }

        return collect([$this->societe_id])
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    private function getRoleBasedSocieteIds(): array
    {
        $roleNames = $this->relationLoaded('roles')
            ? $this->roles->pluck('name')
            : $this->roles()->pluck('name');

        $societeNames = collect(self::ROLE_SOCIETE_MAP)
            ->filter(fn ($societeName, $roleName) => $roleNames->contains($roleName))
            ->map(fn ($societeName) => mb_strtolower($societeName))
            ->values();

        if ($societeNames->isEmpty()) {
            return [];
        }

        return \App\Models\Societe::query()
            ->get()
            ->filter(fn (\App\Models\Societe $societe) => $societeNames->contains(mb_strtolower($societe->nom)))
            ->pluck('id')
            ->unique()
            ->values()
            ->all();
    }

    public function getAccessibleSocietes()
    {
        $societeIds = $this->getAccessibleSocieteIds();

        if (empty($societeIds)) {
            return collect();
        }

        return \App\Models\Societe::query()
            ->whereIn('id', $societeIds)
            ->orderBy('nom')
            ->get();
    }

    public function getSociete()
    {
        return $this->getAccessibleSocietes()->first();
    }

    public function societe()
    {
        return $this->belongsTo(\App\Models\Societe::class, 'societe_id');
    }
}
