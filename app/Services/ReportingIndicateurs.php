<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Credit;
use App\Models\Depot;
use App\Models\Recouvrement;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Indicateurs du rapport trimestriel aux autorités de tutelle.
 *
 * Chaque indicateur est calculé comme une situation (stock) arrêtée à une date :
 * fin du trimestre précédent (T-1) et fin du trimestre demandé (T).
 * La variation est ensuite (T - (T-1)) / (T-1) x 100.
 */
class ReportingIndicateurs
{
    /**
     * Libellés des indicateurs (clé => libellé), pour référence.
     */
    public const LIBELLES = [
        'clients'        => 'Nombre total de membres, bénéficiaires ou clients',
        'physiques'      => 'Personnes physiques non membres d\'un groupement',
        'hommes'         => 'Hommes',
        'femmes'         => 'Femmes',
        'morales'        => 'Personnes morales',
        'ca'             => 'Membres du CA',
        'surveillants'   => 'Membres du conseil de surveillance',
        'employes'       => 'Effectif total des employés',
        'agents'         => 'Agents permanents',
        'deposants'      => 'Nombre total de déposants',
        'deposants_p'    => 'Déposants personnes physiques',
        'deposants_h'    => 'Déposants hommes',
        'deposants_f'    => 'Déposantes femmes',
        'deposants_m'    => 'Déposants personnes morales',
        'credits'        => 'Nombre de crédits en cours',
        'credits_p'      => 'Crédits en cours — personnes physiques',
        'credits_h'      => 'Crédits en cours — hommes',
        'credits_f'      => 'Crédits en cours — femmes',
        'credits_m'      => 'Crédits en cours — personnes morales',
        'montant_tresorerie' => 'Crédits de trésorerie (montant)',
        'souffrance'     => 'Nombre de crédits en souffrance',
        'souffrance_p'   => 'Crédits en souffrance — personnes physiques',
        'souffrance_h'   => 'Crédits en souffrance — hommes',
        'souffrance_f'   => 'Crédits en souffrance — femmes',
        'souffrance_m'   => 'Crédits en souffrance — personnes morales',
    ];

    /**
     * Bornes d'un trimestre.
     *
     * @return array{debut: Carbon, fin: Carbon, fin_precedent: Carbon}
     */
    public static function bornesTrimestre(int $annee, int $trimestre): array
    {
        $trimestre = min(4, max(1, $trimestre));
        $debut = Carbon::create($annee, ($trimestre - 1) * 3 + 1, 1)->startOfDay();
        $fin = $debut->copy()->addMonths(3)->subDay()->endOfDay();

        return [
            'debut'         => $debut,
            'fin'           => $fin,
            'fin_precedent' => $debut->copy()->subDay()->endOfDay(),
        ];
    }

    /**
     * Indicateurs T-1 et T, avec la variation (null si non calculable).
     *
     * @return array<string, array{t1: int|float, t: int|float, variation: ?float}>
     */
    public function comparer(Carbon $finPrecedent, Carbon $fin): array
    {
        $avant = $this->situationAu($finPrecedent);
        $apres = $this->situationAu($fin);

        $resultat = [];
        foreach ($apres as $cle => $valeur) {
            $resultat[$cle] = [
                't1'        => $avant[$cle] ?? 0,
                't'         => $valeur,
                'variation' => Tool::variation($avant[$cle] ?? 0, $valeur),
            ];
        }

        return $resultat;
    }

    /**
     * Situation (stock) de chaque indicateur à une date donnée.
     *
     * @return array<string, int|float>
     */
    public function situationAu(Carbon $date): array
    {
        $date = $date->copy()->endOfDay();

        $clients = fn () => Client::where('created_at', '<=', $date);
        $users = fn () => User::where('created_at', '<=', $date);

        $data = [
            'clients'      => $clients()->count(),
            'physiques'    => $clients()->where('type_compte_id', 1)->count(),
            'hommes'       => $clients()->where('sexe', 'masculin')->count(),
            'femmes'       => $clients()->where('sexe', 'feminin')->count(),
            'morales'      => $clients()->where('type_compte_id', 2)->count(),

            'ca'           => $users()->where('role_id', 1)->count(),
            'surveillants' => $users()->where('role_id', 6)->count(),
            'employes'     => $users()->count(),
            'agents'       => $users()->where('role_id', 2)->count(),
        ];

        // Déposants : clients distincts ayant effectué au moins un dépôt à la date
        $depots = fn () => Depot::where(function ($q) use ($date) {
            $q->whereDate('date', '<=', $date->toDateString())
              ->orWhere(fn ($q2) => $q2->whereNull('date')->where('created_at', '<=', $date));
        });

        $data['deposants']   = $depots()->distinct()->count('client_id');
        $data['deposants_p'] = $depots()->where('nature', 1)->distinct()->count('client_id');
        $data['deposants_h'] = $depots()->where('sexe', 'Masculin')->distinct()->count('client_id');
        $data['deposants_f'] = $depots()->where('sexe', 'Féminin')->distinct()->count('client_id');
        $data['deposants_m'] = $depots()->where('nature', 2)->distinct()->count('client_id');

        // Crédits en cours et en souffrance à la date
        $enCours = $this->creditsEnCoursAu($date);
        $enSouffrance = $enCours->filter(fn ($c) => $this->echeance($c) && $this->echeance($c)->lt($date->copy()->startOfDay()));

        foreach (['' => $enCours, 'souffrance' => $enSouffrance] as $prefixe => $liste) {
            $cle = $prefixe === '' ? 'credits' : 'souffrance';
            $data[$cle]        = $liste->count();
            $data[$cle . '_p'] = $liste->filter(fn ($c) => (int) $c->nature === 1)->count();
            $data[$cle . '_h'] = $liste->filter(fn ($c) => $c->sexe === 'Masculin')->count();
            $data[$cle . '_f'] = $liste->filter(fn ($c) => $c->sexe === 'Féminin')->count();
            $data[$cle . '_m'] = $liste->filter(fn ($c) => (int) $c->nature === 2)->count();
        }

        $data['montant_tresorerie'] = (int) $enCours->sum('montant');

        return $data;
    }

    /**
     * Crédits accordés, débloqués au plus tard à la date et non soldés à cette date.
     */
    public function creditsEnCoursAu(Carbon $date)
    {
        $rembourse = Recouvrement::query()
            ->whereDate('date', '<=', $date->toDateString())
            ->groupBy('credit_id')
            ->select('credit_id', DB::raw('SUM(COALESCE(recouvrement_jrs,0) + COALESCE(interet_jrs,0)) as total'))
            ->pluck('total', 'credit_id');

        return Credit::where('statut', 'Accordé')
            ->whereNotNull('date_deblocage')
            ->whereDate('date_deblocage', '<=', $date->toDateString())
            ->get()
            ->filter(fn ($c) => (int) $c->montant_interet - (int) ($rembourse[$c->id] ?? 0) > 0)
            ->values();
    }

    /**
     * Échéance contractuelle initiale (date de fin). Un crédit rééchelonné dont
     * l'échéance initiale est dépassée reste compté en souffrance.
     */
    private function echeance(Credit $credit): ?Carbon
    {
        return $credit->date_fin ? Carbon::parse($credit->date_fin) : null;
    }
}
