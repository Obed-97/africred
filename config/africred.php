<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Durée de déblocage des crédits classiques
    |--------------------------------------------------------------------------
    | 3 mois et 15 jours = 105 jours. La date de fin (échéance) est calculée à
    | partir de la date de déblocage + cette durée, et les montants journaliers
    | (capital, intérêt, total) sont répartis sur ce nombre de jours.
    | Ne concerne pas les nano-crédits, dont la durée est saisie à la demande.
    */
    'duree_deblocage_jours' => (int) env('AFRICRED_DUREE_DEBLOCAGE', 105),

    /*
    | Type de crédit « nano » (table types) : durée libre, non concernée par la règle ci-dessus.
    */
    'type_nano_credit' => 2,

];
