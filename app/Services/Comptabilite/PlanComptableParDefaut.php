<?php

namespace App\Services\Comptabilite;

/**
 * Plan de comptes et schémas d'écritures installés par défaut.
 *
 * Structure en 7 classes inspirée du référentiel comptable des SFD de l'UMOA.
 * Les numéros et libellés sont modifiables depuis l'application
 * (Comptabilité > Plan comptable / Paramétrage) : faites-les valider par
 * votre expert-comptable avant la mise en production.
 */
class PlanComptableParDefaut
{
    public const COMPTES = [
        // Classe 1 — Trésorerie et opérations avec les institutions financières
        ['101', 'Caisse', 1, 'actif'],
        ['102', 'Banques et correspondants', 1, 'actif'],
        // Classe 2 — Opérations avec les membres, bénéficiaires ou clients
        ['201', 'Crédits ordinaires à court terme', 2, 'actif'],
        ['205', 'Nano-crédits', 2, 'actif'],
        ['209', 'Créances en souffrance', 2, 'actif'],
        ['251', 'Épargne des membres liée au crédit', 2, 'passif'],
        ['252', 'Épargne libre et tontine (Épargne plus)', 2, 'passif'],
        // Classe 3 — Opérations diverses
        ['371', 'Assurances collectées à reverser', 3, 'passif'],
        ['381', 'Comptes d\'attente', 3, 'mixte'],
        // Classe 4 — Valeurs immobilisées
        ['401', 'Immobilisations corporelles', 4, 'actif'],
        // Classe 5 — Provisions, fonds propres et assimilés
        ['501', 'Capital / dotations', 5, 'passif'],
        ['511', 'Report à nouveau', 5, 'passif'],
        // Classe 6 — Charges
        ['601', 'Charges d\'intérêts', 6, 'charge'],
        ['605', 'Frais financiers et bancaires', 6, 'charge'],
        ['621', 'Frais de personnel', 6, 'charge'],
        ['631', 'Frais de déplacement', 6, 'charge'],
        ['632', 'Autres charges externes', 6, 'charge'],
        ['671', 'Pertes sur créances irrécouvrables', 6, 'charge'],
        // Classe 7 — Produits
        ['702', 'Intérêts sur crédits', 7, 'produit'],
        ['705', 'Commissions et frais de déblocage', 7, 'produit'],
        ['706', 'Frais de carte et d\'adhésion', 7, 'produit'],
        ['707', 'Pénalités de retard', 7, 'produit'],
        ['708', 'Autres produits', 7, 'produit'],
    ];

    public const JOURNAUX = [
        ['CA', 'Journal de caisse'],
        ['BQ', 'Journal de banque'],
        ['CR', 'Journal des crédits'],
        ['EP', 'Journal de l\'épargne'],
        ['OD', 'Opérations diverses'],
    ];

    /**
     * [opération, libellé, journal, compte débit, compte crédit, actif]
     */
    public const SCHEMAS = [
        ['deblocage.capital',          'Déblocage de crédit',                    'CR', '201', '101', true],
        ['deblocage.capital_nano',     'Déblocage de nano-crédit',               'CR', '205', '101', true],
        ['deblocage.frais_deblocage',  'Frais de déblocage perçus',              'CR', '101', '705', true],
        ['deblocage.frais_carte',      'Frais de carte perçus',                  'CR', '101', '706', true],
        ['recouvrement.capital',       'Remboursement du capital',               'CA', '101', '201', true],
        ['recouvrement.capital_nano',  'Remboursement du capital (nano-crédit)', 'CA', '101', '205', true],
        ['recouvrement.interet',       'Intérêts encaissés',                     'CA', '101', '702', true],
        ['recouvrement.epargne',       'Épargne collectée',                      'CA', '101', '251', true],
        ['recouvrement.assurance',     'Assurance collectée',                    'CA', '101', '371', true],
        ['recouvrement.penalite',      'Pénalités encaissées',                   'CA', '101', '707', true],
        ['recouvrement.retrait',       'Retrait d\'épargne',                     'CA', '251', '101', true],
        ['depot.depot',                'Dépôt Épargne plus',                     'EP', '101', '252', true],
        ['depot.retrait',              'Retrait Épargne plus',                   'EP', '252', '101', true],
        ['credit.perte',               'Passage en perte (capital restant dû)',  'OD', '671', '201', true],
        ['banque.depot',               'Versement de la caisse en banque',       'BQ', '102', '101', true],
        ['banque.retrait',             'Retrait bancaire vers la caisse',        'BQ', '101', '102', true],
        ['encaissement.injection_capital',       'Injection de capital',         'CA', '101', '501', true],
        ['encaissement.autres',                  'Autres encaissements',         'CA', '101', '708', true],
        // Désactivés par défaut : déjà comptabilisés via les recouvrements / déblocages / retraits
        ['encaissement.recouvrement_journalier', 'Recouvrement journalier (récapitulatif de caisse)', 'CA', '101', '381', false],
        ['decaissement.frais_financier',   'Frais financiers',                   'CA', '605', '101', true],
        ['decaissement.frais_deplacement', 'Frais de déplacement',               'CA', '631', '101', true],
        ['decaissement.frais_personnel',   'Frais de personnel',                 'CA', '621', '101', true],
        ['decaissement.autres_charges',    'Autres charges externes',            'CA', '632', '101', true],
        ['decaissement.deblocage',         'Déblocage (récapitulatif de caisse)', 'CA', '381', '101', false],
        ['decaissement.retraits_clients',  'Retraits clients (récapitulatif de caisse)', 'CA', '381', '101', false],
    ];
}
