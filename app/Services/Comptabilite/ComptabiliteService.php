<?php

namespace App\Services\Comptabilite;

use App\Models\Banque;
use App\Models\Compte;
use App\Models\Credit;
use App\Models\Decaissement;
use App\Models\Depot;
use App\Models\Ecriture;
use App\Models\EcritureLigne;
use App\Models\Encaissement;
use App\Models\Journal;
use App\Models\ParametreComptable;
use App\Models\Recouvrement;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Génération des écritures comptables (automatiques et manuelles).
 *
 * Principe : chaque opération de l'application produit une écriture équilibrée
 * dans un journal, à partir des schémas définis dans « parametres_comptables »
 * (compte débité / compte crédité par type d'opération). Une modification de
 * l'opération régénère son écriture ; une suppression la supprime.
 */
class ComptabiliteService
{
    /** Types de sources et classes de modèles correspondantes */
    public const SOURCES = [
        'credit'       => Credit::class,
        'recouvrement' => Recouvrement::class,
        'depot'        => Depot::class,
        'banque'       => Banque::class,
        'encaissement' => Encaissement::class,
        'decaissement' => Decaissement::class,
    ];

    /** Champs dont la modification impose de régénérer l'écriture */
    private const CHAMPS_SUIVIS = [
        'credit'       => ['statut', 'date_deblocage', 'montant', 'frais_deblocage', 'frais_carte', 'type_id', 'client_id', 'perte'],
        'recouvrement' => ['credit_id', 'date', 'recouvrement_jrs', 'interet_jrs', 'epargne_jrs', 'assurance', 'penalite', 'retrait'],
        'depot'        => ['client_id', 'date', 'depot', 'retrait'],
        'banque'       => ['type', 'date', 'montant', 'nom_banque'],
        'encaissement' => ['nature', 'date', 'montant'],
        'decaissement' => ['motif', 'date', 'montant'],
    ];

    private static ?bool $tablesPresentes = null;

    private array $parametres = [];
    private array $comptes = [];
    private array $journaux = [];

    /**
     * Le module est-il opérationnel (activé et tables migrées) ?
     */
    public static function actif(): bool
    {
        if (!config('comptabilite.auto', true)) {
            return false;
        }

        if (self::$tablesPresentes === null) {
            self::$tablesPresentes = Schema::hasTable('ecritures') && Schema::hasTable('parametres_comptables');
        }

        return self::$tablesPresentes;
    }

    public static function reinitialiserCache(): void
    {
        self::$tablesPresentes = null;
    }

    public static function typeSource(Model $modele): ?string
    {
        $type = array_search(get_class($modele), self::SOURCES, true);

        return $type === false ? null : $type;
    }

    // ------------------------------------------------------------------
    // Écritures automatiques
    // ------------------------------------------------------------------

    /**
     * Génère (ou régénère) les écritures d'une opération.
     *
     * @param  bool  $forcer  régénérer même si aucun champ comptable n'a changé
     */
    public function genererPour(Model $modele, bool $forcer = false): void
    {
        $type = self::typeSource($modele);

        if (!$type) {
            return;
        }

        if (!$forcer && !$modele->wasRecentlyCreated && !$modele->wasChanged(self::CHAMPS_SUIVIS[$type])) {
            return;
        }

        switch ($type) {
            case 'credit':
                $this->pourCredit($modele, $forcer);
                break;
            case 'recouvrement':
                $this->pourRecouvrement($modele);
                break;
            case 'depot':
                $this->pourDepot($modele);
                break;
            case 'banque':
                $this->pourBanque($modele);
                break;
            case 'encaissement':
                $this->pourEncaissement($modele);
                break;
            case 'decaissement':
                $this->pourDecaissement($modele);
                break;
        }
    }

    public function supprimerPour(Model $modele): void
    {
        if ($type = self::typeSource($modele)) {
            $this->supprimerAuto($type, $modele->getKey());
        }
    }

    /**
     * Avant suppression : supprime aussi les écritures des opérations qui seront
     * effacées en cascade par la base de données (sans événement Eloquent).
     */
    public function supprimerDependances(Model $modele): void
    {
        if ($modele instanceof Credit) {
            foreach (Recouvrement::where('credit_id', $modele->id)->pluck('id') as $id) {
                $this->supprimerAuto('recouvrement', $id);
            }
        }

        if ($modele instanceof \App\Models\Client) {
            foreach (Credit::where('client_id', $modele->id)->get() as $credit) {
                $this->supprimerDependances($credit);
                $this->supprimerAuto('credit', $credit->id);
            }
            foreach (Depot::where('client_id', $modele->id)->pluck('id') as $id) {
                $this->supprimerAuto('depot', $id);
            }
        }
    }

    /**
     * Supprime les écritures automatiques dont l'opération source n'existe plus.
     */
    public function nettoyerOrphelines(): int
    {
        $total = 0;

        foreach (self::SOURCES as $type => $classe) {
            $table = (new $classe)->getTable();

            $orphelines = Ecriture::where('origine', Ecriture::ORIGINE_AUTO)
                ->where('source_type', $type)
                ->whereNotExists(fn($q) => $q->select(DB::raw(1))->from($table)->whereColumn($table . '.id', 'ecritures.source_id'))
                ->get();

            foreach ($orphelines as $ecriture) {
                $ecriture->lignes()->delete();
                $ecriture->delete();
                $total++;
            }
        }

        return $total;
    }

    public function pourRecouvrement(Recouvrement $r): ?Ecriture
    {
        $credit = $r->Credit;
        $nano = $credit && $credit->estNanoCredit();
        $client = optional(optional($credit)->Client)->nom_prenom;

        $mouvements = [
            [$nano ? 'recouvrement.capital_nano' : 'recouvrement.capital', $r->recouvrement_jrs],
            ['recouvrement.interet', $r->interet_jrs],
            ['recouvrement.epargne', $r->epargne_jrs],
            ['recouvrement.assurance', $r->assurance],
            ['recouvrement.penalite', $r->penalite],
            ['recouvrement.retrait', $r->retrait],
        ];

        $libelle = (intval($r->retrait) > 0 && intval($r->recouvrement_jrs) + intval($r->interet_jrs) + intval($r->epargne_jrs) === 0)
            ? 'Retrait d\'épargne'
            : 'Recouvrement';

        return $this->enregistrerAuto(
            'recouvrement',
            $r->id,
            'operation',
            $r->date ?: $r->created_at,
            $libelle . ($client ? ' — ' . $client : '') . ($credit ? ' (crédit n°' . $credit->id . ')' : ''),
            $mouvements,
            $r->user_id
        );
    }

    public function pourCredit(Credit $c, bool $forcer = false): void
    {
        $client = optional($c->Client)->nom_prenom;
        $suffixe = ($client ? ' — ' . $client : '') . ' (crédit n°' . $c->id . ')';

        // 1. Déblocage : uniquement pour un crédit accordé avec une date de déblocage
        if ($c->statut === 'Accordé' && $c->date_deblocage) {
            $this->enregistrerAuto('credit', $c->id, 'deblocage', $c->date_deblocage, 'Déblocage' . $suffixe, [
                [$c->estNanoCredit() ? 'deblocage.capital_nano' : 'deblocage.capital', $c->montant],
                ['deblocage.frais_deblocage', $c->frais_deblocage],
                ['deblocage.frais_carte', $c->frais_carte],
            ], $c->user_id);
        } else {
            $this->supprimerAuto('credit', $c->id, 'deblocage');
        }

        // 2. Passage en perte : capital restant dû à la date de passage
        if ($c->perte === 'oui') {
            $existe = Ecriture::where(['source_type' => 'credit', 'source_id' => $c->id, 'groupe' => 'perte'])->exists();

            if (!$existe || $forcer) {
                $capitalRestant = intval($c->montant) - intval(Recouvrement::where('credit_id', $c->id)->sum('recouvrement_jrs'));
                $date = $existe
                    ? Ecriture::where(['source_type' => 'credit', 'source_id' => $c->id, 'groupe' => 'perte'])->value('date')
                    : Carbon::today();

                $this->enregistrerAuto('credit', $c->id, 'perte', $date, 'Passage en perte' . $suffixe, [
                    ['credit.perte', max(0, $capitalRestant)],
                ], $c->user_id);
            }
        } else {
            $this->supprimerAuto('credit', $c->id, 'perte');
        }
    }

    public function pourDepot(Depot $d): ?Ecriture
    {
        $client = optional($d->Client)->nom_prenom;

        return $this->enregistrerAuto(
            'depot',
            $d->id,
            'operation',
            $d->date ?: $d->created_at,
            (intval($d->retrait) > 0 ? 'Retrait' : 'Dépôt') . ' Épargne plus' . ($client ? ' — ' . $client : ''),
            [['depot.depot', $d->depot], ['depot.retrait', $d->retrait]],
            $d->user_id
        );
    }

    public function pourBanque(Banque $b): ?Ecriture
    {
        $sens = self::cle($b->type) === 'retrait' ? 'retrait' : 'depot';

        return $this->enregistrerAuto(
            'banque',
            $b->id,
            'operation',
            $b->date ?: $b->created_at,
            ($sens === 'retrait' ? 'Retrait bancaire' : 'Versement en banque') . ($b->nom_banque ? ' — ' . $b->nom_banque : ''),
            [['banque.' . $sens, $b->montant]],
            $b->user_id
        );
    }

    public function pourEncaissement(Encaissement $e): ?Ecriture
    {
        $operation = 'encaissement.' . self::cle($e->nature);
        if (!$this->parametre($operation, false)) {
            $operation = 'encaissement.autres';
        }

        return $this->enregistrerAuto(
            'encaissement',
            $e->id,
            'operation',
            $e->date ?: $e->created_at,
            'Encaissement — ' . html_entity_decode((string) $e->nature) . ($e->observation ? ' (' . Str::limit($e->observation, 80) . ')' : ''),
            [[$operation, $e->montant]],
            $e->user_id
        );
    }

    public function pourDecaissement(Decaissement $d): ?Ecriture
    {
        $operation = 'decaissement.' . self::cle($d->motif);
        if (!$this->parametre($operation, false)) {
            $operation = 'decaissement.autres_charges';
        }

        return $this->enregistrerAuto(
            'decaissement',
            $d->id,
            'operation',
            $d->date ?: $d->created_at,
            'Décaissement — ' . html_entity_decode((string) $d->motif) . ($d->observation ? ' (' . Str::limit($d->observation, 80) . ')' : ''),
            [[$operation, $d->montant]],
            $d->user_id
        );
    }

    /**
     * Crée l'écriture d'une source à partir d'une liste de mouvements [opération, montant].
     * Les mouvements à 0 et les schémas désactivés sont ignorés ; les lignes portant
     * sur un même compte et un même sens sont regroupées.
     */
    public function enregistrerAuto(string $sourceType, int $sourceId, string $groupe, $date, string $libelle, array $mouvements, ?int $userId = null): ?Ecriture
    {
        return DB::transaction(function () use ($sourceType, $sourceId, $groupe, $date, $libelle, $mouvements, $userId) {
            $this->supprimerAuto($sourceType, $sourceId, $groupe);

            $lignes = [];
            $journal = null;

            foreach ($mouvements as [$operation, $montant]) {
                $montant = (int) round((float) $montant);
                if ($montant <= 0) {
                    continue;
                }

                $parametre = $this->parametre($operation);
                if (!$parametre->actif) {
                    continue;
                }

                $journal = $journal ?: $this->journal($parametre->journal_code);

                foreach ([['debit', $parametre->compte_debit], ['credit', $parametre->compte_credit]] as [$sens, $numero]) {
                    $compte = $this->compte($numero);
                    $cle = $compte->id . '-' . $sens;
                    $lignes[$cle] = $lignes[$cle] ?? ['compte_id' => $compte->id, 'libelle' => null, 'debit' => 0, 'credit' => 0];
                    $lignes[$cle][$sens] += $montant;
                    $lignes[$cle]['libelle'] = $lignes[$cle]['libelle'] ? $lignes[$cle]['libelle'] : $parametre->libelle;
                }
            }

            if (empty($lignes)) {
                return null;
            }

            return $this->creerEcriture([
                'journal_id'  => $journal->id,
                'date'        => Carbon::parse($date)->toDateString(),
                'libelle'     => Str::limit($libelle, 250),
                'origine'     => Ecriture::ORIGINE_AUTO,
                'source_type' => $sourceType,
                'source_id'   => $sourceId,
                'groupe'      => $groupe,
                'user_id'     => $userId,
            ], array_values($lignes));
        });
    }

    public function supprimerAuto(string $sourceType, int $sourceId, ?string $groupe = null): void
    {
        Ecriture::where('origine', Ecriture::ORIGINE_AUTO)
            ->where('source_type', $sourceType)
            ->where('source_id', $sourceId)
            ->when($groupe, fn($q) => $q->where('groupe', $groupe))
            ->get()
            ->each(function (Ecriture $e) {
                $e->lignes()->delete();
                $e->delete();
            });
    }

    // ------------------------------------------------------------------
    // Écritures manuelles
    // ------------------------------------------------------------------

    /**
     * Vérifie des lignes saisies manuellement. Renvoie la liste des erreurs (vide si OK)
     * et normalise les lignes (suppression des lignes vides).
     */
    public function verifierLignes(array &$lignes): array
    {
        $erreurs = [];
        $propres = [];

        foreach ($lignes as $i => $ligne) {
            $compteId = $ligne['compte_id'] ?? null;
            $debit = (int) ($ligne['debit'] ?? 0);
            $credit = (int) ($ligne['credit'] ?? 0);

            if (!$compteId && $debit === 0 && $credit === 0) {
                continue; // ligne vide
            }

            $n = $i + 1;
            if (!$compteId || !Compte::where('id', $compteId)->where('actif', true)->exists()) {
                $erreurs[] = "Ligne $n : compte invalide ou inactif.";
            }
            if ($debit < 0 || $credit < 0) {
                $erreurs[] = "Ligne $n : les montants doivent être positifs.";
            }
            if (($debit > 0) === ($credit > 0)) {
                $erreurs[] = "Ligne $n : renseignez soit un débit, soit un crédit.";
            }

            $propres[] = ['compte_id' => (int) $compteId, 'libelle' => $ligne['libelle'] ?? null, 'debit' => max(0, $debit), 'credit' => max(0, $credit)];
        }

        if (count($propres) < 2) {
            $erreurs[] = 'Une écriture doit comporter au moins deux lignes.';
        }

        $totalDebit = array_sum(array_column($propres, 'debit'));
        $totalCredit = array_sum(array_column($propres, 'credit'));

        if ($totalDebit !== $totalCredit) {
            $erreurs[] = 'L\'écriture n\'est pas équilibrée : total débit ' . number_format($totalDebit, 0, ',', ' ')
                . ' ≠ total crédit ' . number_format($totalCredit, 0, ',', ' ') . '.';
        }

        $lignes = $propres;

        return $erreurs;
    }

    public function enregistrerManuelle(array $entete, array $lignes, ?Ecriture $ecriture = null): Ecriture
    {
        return DB::transaction(function () use ($entete, $lignes, $ecriture) {
            $donnees = [
                'journal_id' => $entete['journal_id'],
                'date'       => Carbon::parse($entete['date'])->toDateString(),
                'libelle'    => $entete['libelle'],
                'reference'  => $entete['reference'] ?? null,
                'origine'    => Ecriture::ORIGINE_MANUELLE,
                'user_id'    => auth()->id(),
            ];

            if ($ecriture) {
                $journalChange = (int) $ecriture->journal_id !== (int) $donnees['journal_id'];
                $ecriture->update($donnees);
                $ecriture->lignes()->delete();
                foreach ($lignes as $ligne) {
                    $ecriture->lignes()->create($ligne);
                }
                if ($journalChange) {
                    $this->numeroter($ecriture);
                }

                return $ecriture->fresh('lignes');
            }

            return $this->creerEcriture($donnees, $lignes);
        });
    }

    // ------------------------------------------------------------------
    // États : grand livre et balance
    // ------------------------------------------------------------------

    /**
     * Balance générale sur une période : solde d'ouverture, mouvements, solde de clôture.
     */
    public function balance(Carbon $debut, Carbon $fin)
    {
        $avant = EcritureLigne::query()
            ->join('ecritures', 'ecritures.id', '=', 'ecriture_lignes.ecriture_id')
            ->where('ecritures.date', '<', $debut->toDateString())
            ->groupBy('compte_id')
            ->select('compte_id', DB::raw('SUM(debit) as d'), DB::raw('SUM(credit) as c'))
            ->get()->keyBy('compte_id');

        $periode = EcritureLigne::query()
            ->join('ecritures', 'ecritures.id', '=', 'ecriture_lignes.ecriture_id')
            ->whereBetween('ecritures.date', [$debut->toDateString(), $fin->toDateString()])
            ->groupBy('compte_id')
            ->select('compte_id', DB::raw('SUM(debit) as d'), DB::raw('SUM(credit) as c'))
            ->get()->keyBy('compte_id');

        return Compte::orderBy('numero')->get()->map(function (Compte $compte) use ($avant, $periode) {
            $ouverture = (int) optional($avant->get($compte->id))->d - (int) optional($avant->get($compte->id))->c;
            $debit = (int) optional($periode->get($compte->id))->d;
            $credit = (int) optional($periode->get($compte->id))->c;
            $cloture = $ouverture + $debit - $credit;

            return (object) [
                'compte'          => $compte,
                'ouverture_debit' => max(0, $ouverture),
                'ouverture_credit' => max(0, -$ouverture),
                'debit'           => $debit,
                'credit'          => $credit,
                'solde_debit'     => max(0, $cloture),
                'solde_credit'    => max(0, -$cloture),
            ];
        })->filter(fn($l) => $l->ouverture_debit || $l->ouverture_credit || $l->debit || $l->credit)->values();
    }

    /**
     * Grand livre d'un compte : solde d'ouverture et mouvements avec solde progressif.
     */
    public function grandLivre(Compte $compte, Carbon $debut, Carbon $fin): array
    {
        $ouverture = (int) EcritureLigne::query()
            ->join('ecritures', 'ecritures.id', '=', 'ecriture_lignes.ecriture_id')
            ->where('compte_id', $compte->id)
            ->where('ecritures.date', '<', $debut->toDateString())
            ->selectRaw('COALESCE(SUM(debit), 0) - COALESCE(SUM(credit), 0) as solde')
            ->value('solde');

        $lignes = EcritureLigne::query()
            ->join('ecritures', 'ecritures.id', '=', 'ecriture_lignes.ecriture_id')
            ->where('compte_id', $compte->id)
            ->whereBetween('ecritures.date', [$debut->toDateString(), $fin->toDateString()])
            ->orderBy('ecritures.date')->orderBy('ecritures.id')
            ->select('ecriture_lignes.*', 'ecritures.date as date_ecriture', 'ecritures.numero', 'ecritures.libelle as libelle_ecriture', 'ecritures.id as ecriture_ref')
            ->get();

        $solde = $ouverture;
        foreach ($lignes as $ligne) {
            $solde += (int) $ligne->debit - (int) $ligne->credit;
            $ligne->solde = $solde;
        }

        return ['ouverture' => $ouverture, 'lignes' => $lignes, 'cloture' => $solde];
    }

    // ------------------------------------------------------------------
    // Outils internes
    // ------------------------------------------------------------------

    private function creerEcriture(array $donnees, array $lignes): Ecriture
    {
        $ecriture = Ecriture::create($donnees);

        foreach ($lignes as $ligne) {
            $ecriture->lignes()->create($ligne);
        }

        $this->numeroter($ecriture);

        return $ecriture;
    }

    private function numeroter(Ecriture $ecriture): void
    {
        $journal = Journal::find($ecriture->journal_id);
        $ecriture->numero = sprintf('%s%s-%06d', $journal->code, Carbon::parse($ecriture->date)->format('Y'), $ecriture->id);
        $ecriture->saveQuietly();
    }

    public function parametre(string $operation, bool $obligatoire = true): ?ParametreComptable
    {
        if (!array_key_exists($operation, $this->parametres)) {
            $this->parametres[$operation] = ParametreComptable::where('operation', $operation)->first();
        }

        if (!$this->parametres[$operation] && $obligatoire) {
            throw new ComptabiliteException("Aucun schéma comptable n'est défini pour l'opération « $operation ».");
        }

        return $this->parametres[$operation];
    }

    private function compte(string $numero): Compte
    {
        if (!isset($this->comptes[$numero])) {
            $compte = Compte::where('numero', $numero)->first();
            if (!$compte) {
                throw new ComptabiliteException("Le compte $numero n'existe pas dans le plan comptable.");
            }
            $this->comptes[$numero] = $compte;
        }

        return $this->comptes[$numero];
    }

    private function journal(string $code): Journal
    {
        if (!isset($this->journaux[$code])) {
            $journal = Journal::where('code', $code)->first();
            if (!$journal) {
                throw new ComptabiliteException("Le journal $code n'existe pas.");
            }
            $this->journaux[$code] = $journal;
        }

        return $this->journaux[$code];
    }

    /**
     * Normalise un libellé saisi (« Dépôt », « D&eacute;p&ocirc;t », « Frais déplacement »...) en clé d'opération.
     */
    public static function cle(?string $valeur): string
    {
        return Str::slug(html_entity_decode((string) $valeur, ENT_QUOTES | ENT_HTML5, 'UTF-8'), '_');
    }
}
