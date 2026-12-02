<?php

namespace App\Observers;

use App\Services\Comptabilite\ComptabiliteService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Comptabilisation automatique : à chaque création / modification / suppression
 * d'une opération (crédit, recouvrement, épargne, banque, encaissement,
 * décaissement), l'écriture correspondante est générée, régénérée ou supprimée.
 *
 * Une anomalie de paramétrage comptable ne bloque jamais l'opération métier :
 * elle est journalisée (storage/logs) et l'écriture pourra être régénérée avec
 * « php artisan comptabilite:generer ».
 */
class ComptabiliteObserver
{
    public function saved(Model $modele): void
    {
        if (!ComptabiliteService::actif()) {
            return;
        }

        try {
            app(ComptabiliteService::class)->genererPour($modele);
        } catch (Throwable $e) {
            Log::error('Comptabilisation automatique impossible pour ' . get_class($modele) . ' #' . $modele->getKey() . ' : ' . $e->getMessage());
        }
    }

    public function deleting(Model $modele): void
    {
        if (!ComptabiliteService::actif()) {
            return;
        }

        try {
            app(ComptabiliteService::class)->supprimerDependances($modele);
        } catch (Throwable $e) {
            Log::error('Nettoyage comptable impossible pour ' . get_class($modele) . ' #' . $modele->getKey() . ' : ' . $e->getMessage());
        }
    }

    public function deleted(Model $modele): void
    {
        if (!ComptabiliteService::actif()) {
            return;
        }

        try {
            app(ComptabiliteService::class)->supprimerPour($modele);
        } catch (Throwable $e) {
            Log::error('Suppression d\'écriture impossible pour ' . get_class($modele) . ' #' . $modele->getKey() . ' : ' . $e->getMessage());
        }
    }
}
