<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Services\Tool;

use Carbon\Carbon;

class Credit extends Model
{
    use HasFactory;

    protected $fillable = [
        'type_id',
        'client_id',
        'user_id',
        'marche_id',
        'filiere_id',
        'secteur_id',
        'nature',
        'sexe',
        'montant',
        'date_deblocage',
        'date_fin',
        'nbre_jrs',
        'interet',
        'frais_deblocage',
        'frais_carte',
        'montant_interet',
        'montant_par_jour',
        'capital_par_jour',
        'interet_par_jour',
        'epargne_par_jour',
        'statut',
        'motif',
        'n_montant',
        'date_r',
        'n_delai',
        'date_fin_r',
        'motif_r',
        'reecheloner',
        'adresse',
        'telephone',
        'situation_familiale',
        'nbre_enfant',
        'nbre_femme',
        'projet_immobilier',
        'nom_entreprise',
        'type_activite',
        'date_entreprise',
        'structure',
        'adresse_entreprise',
        'rccm',
        'annee_experience',
        'description_produit',
        'revenu_brute',
        'revenu_net',
        'autre_source',
        'dettes_existantes',
        'valeur_actif',
        'duree_souhaitee',
        'utilisation_fonds',
        'plan_remboursement',
        'note',
        'sponsor',
        'perte',
        
    ];
    
    
    /**
     * Durée de déblocage (en jours) des crédits classiques : 3 mois et 15 jours = 105 jours.
     */
    public static function dureeDeblocage(): int
    {
        return max(1, (int) config('africred.duree_deblocage_jours', 105));
    }

    public function estNanoCredit(): bool
    {
        return (int) $this->type_id === (int) config('africred.type_nano_credit', 2);
    }

    /**
     * Applique la durée de déblocage réglementaire et recalcule les montants journaliers.
     */
    public function appliquerDureeDeblocage(): void
    {
        $nbre_jrs = self::dureeDeblocage();

        $this->nbre_jrs = $nbre_jrs;
        $this->montant_par_jour = intval($this->montant_interet) / $nbre_jrs;
        $this->capital_par_jour = intval($this->montant) / $nbre_jrs;
        $this->interet_par_jour = intval($this->interet) / $nbre_jrs;

        if ($this->date_deblocage) {
            $this->date_fin = Carbon::parse($this->date_deblocage)->addDays($nbre_jrs)->toDateString();
        }
    }

    public function Type()
    {
        return $this->belongsTo(Type::class);
    }


    public function User()
    {
        return $this->belongsTo(User::class);
    }

    public function Client()
    {
        return $this->belongsTo(Client::class);
    }

    public function Recouvrement()
    {
        return $this->hasMany(Recouvrement::class);
    }
    
    public function Reecheloner()
    {
        return $this->hasMany(Reecheloner::class);
    }

    public function totalRecouv()
    {
        return $this->hasMany(Recouvrement::class)->sum('recouvrement_jrs');
    }
    
    public function totalIntreret()
    {
        return $this->hasMany(Recouvrement::class)->sum('interet_jrs');
    }
    
    public function totalEpargne()
    {
        return $this->hasMany(Recouvrement::class)->sum('epargne_jrs');
    }
    
    public function totalAssurance()
    {
        return $this->hasMany(Recouvrement::class)->sum('assurance');
    }
    
    public function totalRetrait()
    {
        return $this->hasMany(Recouvrement::class)->sum('retrait');
    }

    public function Recouv()
    {
        return $this->hasMany(Recouvrement::class)->whereDate('date', Carbon::now())->sum('recouvrement_jrs');
    }
    
    public function Intreret()
    {
        return $this->hasMany(Recouvrement::class)->whereDate('date', Carbon::now())->sum('interet_jrs');
    }
    
    public function Epargne()
    {
        return $this->hasMany(Recouvrement::class)->whereDate('date', Carbon::now())->sum('epargne_jrs');
    }

    public function Recouv_hier()
    {
        return $this->hasMany(Recouvrement::class)->whereDate('date', Carbon::now()->subDays(1))->sum('recouvrement_jrs');
    }
    
    public function Intreret_hier()
    {
        return $this->hasMany(Recouvrement::class)->whereDate('date', Carbon::now()->subDays(1))->sum('interet_jrs');
    }
    
    public function Epargne_hier()
    {
        return $this->hasMany(Recouvrement::class)->whereDate('date', Carbon::now()->subDays(1))->sum('epargne_jrs');
    }

    public function Recouv_av_hier()
    {
        return $this->hasMany(Recouvrement::class)->whereDate('date', Carbon::now()->subDays(2))->sum('recouvrement_jrs');
    }
    
    public function Intreret_av_hier()
    {
        return $this->hasMany(Recouvrement::class)->whereDate('date', Carbon::now()->subDays(2))->sum('interet_jrs');
    }
    
    public function Epargne_av_hier()
    {
        return $this->hasMany(Recouvrement::class)->whereDate('date', Carbon::now()->subDays(2))->sum('epargne_jrs');
    }
    
    public function encours($montant_interet)
    {
       $e = ($montant_interet - ($this->hasMany(Recouvrement::class)->sum('recouvrement_jrs') + $this->hasMany(Recouvrement::class)->sum('interet_jrs')));

       return intval($e);
    }

    public function solde($montant_credit)
    {
       $s = ($montant_credit - $this->hasMany(Recouvrement::class)->sum('recouvrement_jrs'));

       return intval($s);
    }

    public function prevision($montant_par_jour)
    {
       $p = ($montant_par_jour - ($this->hasMany(Recouvrement::class)->whereDate('date', Carbon::now())->sum('recouvrement_jrs') + $this->hasMany(Recouvrement::class)->whereDate('date', Carbon::now())->sum('interet_jrs')));

       return intval($p);
    }

    public function impaye($date1, $date2)
    {
       $i = ($this->hasMany(Recouvrement::class)->whereBetween('date', [$date1, $date2]))->count();

       return intval($i);
    }

    public function renouvellement($client_id)
    {
        $credits = Credit::where('client_id', $client_id)->count();
        
        return $credits;
    }
    
    public function rotation($client_id)
    {
        $credits = Credit::where('client_id', $client_id)->whereYear('date_deblocage', date('Y'))->count();
        
        return $credits;
    }

    public function Marche()
    {
        return $this->belongsTo(Marche::class);
    }
    
    public function montantParJour()
    {
        $tool = new Tool();

        $total = 1;

        $credits = Credit::where('user_id', $this->montant_par_jour)->get();

        foreach ($credits as $key => $credit) {
            if ($tool->encours_actualiser($credit->id) > 0){
                
                $total = intval($credit->montant_par_jour) + $total;
            }
        }

        return $total;
        
    } 
    
    public function getEpargne($item)
    {
        $epargnes = Recouvrement::where('credit_id', $item)->get();

        $frais_epargne = 0;

        foreach($epargnes as $epargne){

            $frais_epargne = $epargne->epargne_jrs + $frais_epargne ;

        }
        
         $retrait = 0;
        
        foreach($epargnes as $epargne){

            $retrait = $epargne->retrait + $retrait ;

        }
        
        

        return ($frais_epargne - $retrait);
    }

}
