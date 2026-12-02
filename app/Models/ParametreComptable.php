<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Schéma d'écriture d'une opération : compte débité, compte crédité, journal.
 */
class ParametreComptable extends Model
{
    protected $table = 'parametres_comptables';

    protected $fillable = ['operation', 'libelle', 'journal_code', 'compte_debit', 'compte_credit', 'actif'];

    protected $casts = ['actif' => 'boolean'];
}
