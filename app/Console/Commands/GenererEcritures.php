<?php

namespace App\Console\Commands;

use App\Services\Comptabilite\ComptabiliteService;
use Illuminate\Console\Command;
use Throwable;

/**
 * Génère (ou régénère) les écritures automatiques des opérations existantes.
 * À lancer une fois après la mise en place du module pour reprendre l'historique,
 * puis après toute modification du paramétrage comptable.
 *
 *   php artisan comptabilite:generer
 *   php artisan comptabilite:generer --depuis=2026-01-01
 *   php artisan comptabilite:generer --source=recouvrement
 */
class GenererEcritures extends Command
{
    protected $signature = 'comptabilite:generer
                            {--depuis= : Date de début (AAAA-MM-JJ), par défaut config comptabilite.date_debut_rattrapage}
                            {--source= : credit, recouvrement, depot, banque, encaissement ou decaissement}';

    protected $description = 'Génère les écritures comptables automatiques des opérations existantes';

    public function handle(ComptabiliteService $service)
    {
        ComptabiliteService::reinitialiserCache();
        if (!ComptabiliteService::actif()) {
            $this->error('Module comptable inactif ou tables absentes : lancez « php artisan migrate » et vérifiez COMPTABILITE_AUTO.');
            return self::FAILURE;
        }

        $depuis = $this->option('depuis') ?: config('comptabilite.date_debut_rattrapage');
        $sources = ComptabiliteService::SOURCES;

        if ($source = $this->option('source')) {
            if (!isset($sources[$source])) {
                $this->error('Source inconnue : ' . $source);
                return self::FAILURE;
            }
            $sources = [$source => $sources[$source]];
        }

        $colonnesDate = ['credit' => 'date_deblocage'];
        $erreurs = 0;

        foreach ($sources as $type => $classe) {
            $query = $classe::query()->orderBy('id');
            if ($depuis) {
                $colonne = $colonnesDate[$type] ?? 'date';
                $query->where(fn ($q) => $q->whereDate($colonne, '>=', $depuis)->orWhere(fn ($q2) => $q2->whereNull($colonne)->whereDate('created_at', '>=', $depuis)));
            }

            $total = $query->count();
            $this->info("$type : $total opération(s)");
            $barre = $this->output->createProgressBar($total);

            $query->chunkById(200, function ($modeles) use ($service, $barre, &$erreurs, $type) {
                foreach ($modeles as $modele) {
                    try {
                        $service->genererPour($modele, true);
                    } catch (Throwable $e) {
                        $erreurs++;
                        $this->newLine();
                        $this->warn("$type #{$modele->id} : " . $e->getMessage());
                    }
                    $barre->advance();
                }
            });

            $barre->finish();
            $this->newLine();
        }

        $orphelines = $service->nettoyerOrphelines();
        if ($orphelines) {
            $this->info("$orphelines écriture(s) orpheline(s) supprimée(s).");
        }

        $erreurs ? $this->warn("Terminé avec $erreurs erreur(s).") : $this->info('Terminé.');

        return $erreurs ? self::FAILURE : self::SUCCESS;
    }
}
