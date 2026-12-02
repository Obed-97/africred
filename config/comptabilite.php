<?php

return [

    /*
    | Génération automatique des écritures à chaque opération (recouvrement,
    | déblocage, épargne, banque, encaissement, décaissement).
    */
    'auto' => env('COMPTABILITE_AUTO', true),

    /*
    | Rôles (users.role_id) autorisés à consulter la comptabilité, et à saisir /
    | modifier des écritures manuelles et le plan comptable.
    */
    'roles_consultation' => [1, 6, 8],
    'roles_saisie'       => [1, 8],

    /*
    | Date à partir de laquelle la commande de rattrapage génère les écritures
    | des opérations antérieures au module (null = depuis le début).
    */
    'date_debut_rattrapage' => env('COMPTABILITE_DATE_DEBUT', null),

];
