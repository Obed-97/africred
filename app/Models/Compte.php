<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compte extends Model
{
    protected $table = 'comptes';

    protected $fillable = ['numero', 'libelle', 'classe', 'type', 'actif'];

    protected $casts = ['actif' => 'boolean', 'classe' => 'integer'];

    public const CLASSES = [
        1 => 'Trésorerie et institutions financières',
        2 => 'Opérations avec les membres et clients',
        3 => 'Opérations diverses',
        4 => 'Valeurs immobilisées',
        5 => 'Provisions, fonds propres et assimilés',
        6 => 'Charges',
        7 => 'Produits',
    ];

    public const TYPES = ['actif' => 'Actif', 'passif' => 'Passif', 'charge' => 'Charge', 'produit' => 'Produit', 'mixte' => 'Mixte'];

    public function lignes()
    {
        return $this->hasMany(EcritureLigne::class);
    }

    public function getIntituleAttribute(): string
    {
        return $this->numero . ' — ' . $this->libelle;
    }
}
