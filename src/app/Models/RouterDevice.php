<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class RouterDevice extends Model
{
    public const TYPES = [
        'ABR',
        'BNG',
        'Edge business',
        'Edge Voip',
        'FSI',
        'Core',
    ];

    public const STATUSES = [
        'Actif',
        'Reserve',
        'Maintenance',
        'Hors service',
    ];

    protected $fillable = [
        'nom_routeur',
        'type_routeur',
        'numero',
        'site',
        'gouvernorat',
        'adresse_pop',
        'ip_management',
        'loopback',
        'vendor',
        'modele',
        'statut',
        'commentaire',
        'description',
    ];

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['q'] ?? null, function (Builder $query, string $q) {
                $query->where(function (Builder $query) use ($q) {
                    $query->where('nom_routeur', 'like', "%{$q}%")
                        ->orWhere('site', 'like', "%{$q}%")
                        ->orWhere('ip_management', 'like', "%{$q}%")
                        ->orWhere('vendor', 'like', "%{$q}%")
                        ->orWhere('modele', 'like', "%{$q}%");
                });
            })
            ->when($filters['type'] ?? null, fn (Builder $query, string $type) => $query->where('type_routeur', $type))
            ->when($filters['gouvernorat'] ?? null, fn (Builder $query, string $gouv) => $query->where('gouvernorat', $gouv))
            ->when($filters['statut'] ?? null, fn (Builder $query, string $statut) => $query->where('statut', $statut));
    }
public function backboneLinksAsRouterA()
{
    return $this->hasMany(BackboneLink::class, 'router_a_id');
}

public function backboneLinksAsRouterB()
{
    return $this->hasMany(BackboneLink::class, 'router_b_id');
}
}
