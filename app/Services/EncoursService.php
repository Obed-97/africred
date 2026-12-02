<?php

namespace App\Services;

use App\Models\Credit;
use App\Models\Depot;
use App\Models\Recouvrement;

/**
 * Calculs d'encours et de soldes disponibles, utilisés pour bloquer
 * toute opération dont le montant dépasse ce qui reste dû / disponible.
 */
class EncoursService
{
    /**
     * Encours restant d'un crédit (capital + intérêts).
     *
     * @param  int|null  $exclureRecouvrementId  recouvrement à ignorer (cas d'une modification)
     * @return array{montant_du:int, capital_restant:int, interet_restant:int, encours:int}
     */
    public function encoursCredit(Credit $credit, ?int $exclureRecouvrementId = null): array
    {
        $query = Recouvrement::where('credit_id', $credit->id);

        if ($exclureRecouvrementId) {
            $query->where('id', '!=', $exclureRecouvrementId);
        }

        $capitalRecouvre = (int) (clone $query)->sum('recouvrement_jrs');
        $interetRecouvre = (int) (clone $query)->sum('interet_jrs');

        $montantDu = (int) $credit->montant_interet;

        return [
            'montant_du'      => $montantDu,
            'capital_restant' => (int) $credit->montant - $capitalRecouvre,
            'interet_restant' => (int) $credit->interet - $interetRecouvre,
            'encours'         => $montantDu - ($capitalRecouvre + $interetRecouvre),
        ];
    }

    /**
     * Épargne disponible rattachée à un crédit (épargne collectée - retraits).
     */
    public function epargneDisponible(int $creditId, ?int $exclureRecouvrementId = null): int
    {
        $query = Recouvrement::where('credit_id', $creditId);

        if ($exclureRecouvrementId) {
            $query->where('id', '!=', $exclureRecouvrementId);
        }

        return (int) (clone $query)->sum('epargne_jrs') - (int) (clone $query)->sum('retrait');
    }

    /**
     * Solde disponible d'un client sur l'« Épargne plus » (dépôts - retraits).
     */
    public function soldeDepot(int $clientId, ?int $typeDepotId = null): int
    {
        $query = Depot::where('client_id', $clientId);

        if ($typeDepotId) {
            $query->where('type_depot_id', $typeDepotId);
        }

        return (int) (clone $query)->sum('depot') - (int) (clone $query)->sum('retrait');
    }

    public static function fcfa($montant): string
    {
        return number_format((int) $montant, 0, ',', ' ') . ' FCFA';
    }
}
