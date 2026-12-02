<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Journal extends Model
{
    protected $table = 'journaux';

    protected $fillable = ['code', 'libelle'];

    public function ecritures()
    {
        return $this->hasMany(Ecriture::class);
    }
}
