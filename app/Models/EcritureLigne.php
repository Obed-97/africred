<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EcritureLigne extends Model
{
    protected $table = 'ecriture_lignes';

    protected $fillable = ['ecriture_id', 'compte_id', 'libelle', 'debit', 'credit'];

    protected $casts = ['debit' => 'integer', 'credit' => 'integer'];

    public function ecriture()
    {
        return $this->belongsTo(Ecriture::class);
    }

    public function compte()
    {
        return $this->belongsTo(Compte::class);
    }
}
