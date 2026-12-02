<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ecriture extends Model
{
    protected $table = 'ecritures';

    protected $fillable = [
        'journal_id', 'numero', 'date', 'libelle', 'reference',
        'origine', 'source_type', 'source_id', 'groupe', 'user_id',
    ];

    protected $casts = ['date' => 'date'];

    public const ORIGINE_AUTO = 'auto';
    public const ORIGINE_MANUELLE = 'manuel';

    public function journal()
    {
        return $this->belongsTo(Journal::class);
    }

    public function lignes()
    {
        return $this->hasMany(EcritureLigne::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function estManuelle(): bool
    {
        return $this->origine === self::ORIGINE_MANUELLE;
    }

    public function totalDebit(): int
    {
        return (int) $this->lignes->sum('debit');
    }

    public function totalCredit(): int
    {
        return (int) $this->lignes->sum('credit');
    }

    public function estEquilibree(): bool
    {
        return $this->totalDebit() === $this->totalCredit();
    }

    /**
     * Libellé lisible de l'opération source (écritures automatiques).
     */
    public function getSourceLibelleAttribute(): ?string
    {
        if (!$this->source_type) {
            return null;
        }

        $noms = [
            'credit' => 'Crédit', 'recouvrement' => 'Recouvrement', 'depot' => 'Épargne plus',
            'banque' => 'Banque', 'encaissement' => 'Encaissement', 'decaissement' => 'Décaissement',
        ];

        return ($noms[$this->source_type] ?? ucfirst($this->source_type)) . ' n°' . $this->source_id;
    }
}
