<?php

namespace App\Services;

use App\Models\Recouvrement;
use App\Models\Credit;
use App\Models\User;

class Tool {


    public function sum_montant_par_jour($id)
    {
        return intval(optional(Credit::find($id))->montant_par_jour);
    }

    public function sum_frais_deblocage($id)
    {
        return intval(optional(Credit::find($id))->frais_deblocage);
    }


    public function sum_encours_actualise($id)
    {
        $item = Recouvrement::where('credit_id', $id)->get();

        return $item->sum('encours_actualise') ?? 0;
    }

    public function sum_recouvrement_jrs($id)
    {
        $item = Recouvrement::where('credit_id', $id)->get();

        return $item->sum('recouvrement_jrs') ?? 0;
    }

    public function sum_epargne_jrs($id)
    {
        $item = Recouvrement::where('credit_id', $id)->get();

        return $item->sum('epargne_jrs') ?? 0;
    }

    public function sum_assurance($id)
    {
        $item = Recouvrement::where('credit_id', $id)->get();

        return $item->sum('assurance') ?? 0;
    }

    public function sum_interet_jrs($id)
    {
        $item = Recouvrement::where('credit_id', $id)->get();

        return $item->sum('interet_jrs') ?? 0;
    }

    /**
     * Encours restant (capital + intérêts) d'un crédit.
     * Peut être négatif si le crédit a été sur-remboursé : il n'est alors plus considéré comme en cours.
     */
    public function encours_actualiser($id)
    {
        $credit = Credit::find($id);

        if (!$credit) {
            return 0;
        }

        return intval($credit->montant_interet) - (intval($this->sum_interet_jrs($id)) + intval($this->sum_recouvrement_jrs($id)));
    }

    public function solde($id)
    {
        $credit = Credit::find($id);

        if (!$credit) {
            return 0;
        }

        return intval($credit->montant) - intval($this->sum_recouvrement_jrs($id));
    }


    /**
     * Variation (%) entre la valeur de la période précédente (T-1) et la période courante (T).
     * Formule : (T - (T-1)) / (T-1) x 100. Renvoie null si T-1 = 0 (variation non calculable).
     */
    public static function variation($precedent, $courant): ?float
    {
        $precedent = (float) $precedent;
        $courant = (float) $courant;

        if ($precedent == 0.0) {
            return $courant == 0.0 ? 0.0 : null;
        }

        return (($courant - $precedent) / abs($precedent)) * 100;
    }

    /**
     * Variation formatée pour l'affichage dans les rapports (ex. « +12,50 % », « — » si non calculable).
     */
    public static function variationFormat($precedent, $courant, int $decimales = 2): string
    {
        $v = self::variation($precedent, $courant);

        if ($v === null) {
            return '—';
        }

        return ($v > 0 ? '+' : '') . number_format($v, $decimales, ',', ' ') . ' %';
    }


    public function montantParJour($id)
    {
        $total = 0;
        $credits = Credit::where('user_id', $id)->get();
        foreach ($credits as $key => $credit) {
            if ($this->encours_actualiser($credit->id) > 0){
                $total = intval($credit->montant_par_jour) + $total + $credit->epargne_par_jour;
            }
        }

        return $total;
    }
    
    public function montant($id)
    {
        $total = 0;
        $credits = Credit::where('user_id', $id)->get();
        foreach ($credits as $key => $credit) {
            if ($this->encours_actualiser($credit->id) > 0){
                $total = intval($credit->montant) + $total;
            }
        }

        return $total;
    }
    public function interet($id)
    {
        $total = 0;
        $credits = Credit::where('user_id', $id)->get();
        foreach ($credits as $key => $credit) {
            if ($this->encours_actualiser($credit->id) > 0){
                $total = intval($credit->interet) + $total;
            }
        }

        return $total;
    }
    
    public function montant_interet($id)
    {
        $total = 0;
        $credits = Credit::where('user_id', $id)->get();
        foreach ($credits as $key => $credit) {
            if ($this->encours_actualiser($credit->id) > 0){
                $total = intval($credit->montant_interet) + $total;
            }
        }

        return $total;
    }
    
    public function frais_deblocage($id)
    {
        $total = 0;
        $credits = Credit::where('user_id', $id)->get();
        foreach ($credits as $key => $credit) {
            if ($this->encours_actualiser($credit->id) > 0){
                $total = intval($credit->frais_deblocage) + $total;
            }
        }

        return $total;
    }
    
    public function frais_carte($id)
    {
        $total = 0;
        $credits = Credit::where('user_id', $id)->get();
        foreach ($credits as $key => $credit) {
            if ($this->encours_actualiser($credit->id) > 0){
                $total = intval($credit->frais_carte) + $total;
            }
        }

        return $total;
    }

    public function getUser($user_id)
    {
        $user = User::find($user_id);

        return $user;
    }
}