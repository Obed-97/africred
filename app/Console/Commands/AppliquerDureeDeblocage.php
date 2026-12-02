<?php

namespace App\Console\Commands;

use App\Models\Credit;
use App\Services\EncoursService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Met en conformité les crédits classiques existants avec la durée de déblocage
 * de 105 jours (3 mois et 15 jours).
 *
 *   php artisan africred:duree-deblocage            -> simulation (aucune modification)
 *   php artisan africred:duree-deblocage --appliquer -> enregistre les modifications
 *   ... --tous : inclut aussi les crédits soldés et en attente
 */
class AppliquerDureeDeblocage extends Command
{
    protected $signature = 'africred:duree-deblocage {--appliquer : Enregistrer les modifications} {--tous : Inclure les crédits soldés}';

    protected $description = 'Recalcule la date de fin et les montants journaliers des crédits classiques sur 105 jours';

    public function handle(EncoursService $service)
    {
        $duree = Credit::dureeDeblocage();
        $appliquer = (bool) $this->option('appliquer');

        $credits = Credit::where('type_id', '!=', config('africred.type_nano_credit', 2))
            ->where('nbre_jrs', '!=', $duree)
            ->when(!$this->option('tous'), fn ($q) => $q->where('statut', 'Accordé'))
            ->get();

        $lignes = [];

        foreach ($credits as $credit) {
            if (!$this->option('tous') && $service->encoursCredit($credit)['encours'] <= 0) {
                continue; // crédit soldé : on ne touche pas à l'historique
            }

            $avant = [$credit->nbre_jrs, $credit->date_fin];
            $credit->appliquerDureeDeblocage();
            $lignes[] = [$credit->id, optional($credit->Client)->nom_prenom, $avant[0] . ' j', $avant[1], $credit->nbre_jrs . ' j', $credit->date_fin];

            if ($appliquer) {
                DB::transaction(fn () => $credit->save());
            }
        }

        $this->table(['Crédit', 'Client', 'Durée avant', 'Fin avant', 'Durée après', 'Fin après'], $lignes);
        $this->info(count($lignes) . ' crédit(s) ' . ($appliquer ? 'mis à jour.' : "à mettre à jour (simulation : ajoutez --appliquer pour enregistrer)."));

        return self::SUCCESS;
    }
}
