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
        // Classe 1 — Trésorerie / Caisse
        ['10112100', 'CAISSE DE DEPENSE', 1, 'actif'],
        ['10110030', 'CAISSE NANO-CREDIT', 1, 'actif'],

        // Classe 2 — Opérations avec les membres / bénéficiaires
        ['20221200', 'CREDIT A.C.T de 6 à 12 MOIS ANCIENS BENEFICIAIRES', 2, 'actif'],
        ['20221100', 'NANO-CREDIT de 0 à 6 MOIS AU MOINS', 2, 'actif'],
        ['25111000', 'COMPTE DE DEPOT A TERME SORO SEWA', 2, 'passif'],
        ['25116000', 'COMPTE EPARGNE ANCIENS DEPOSANTS', 2, 'passif'],

        // Classe 3 — Opérations diverses / fournisseurs
        ['33212000', 'FOURNISSEURS D\'INVESTISSEMENT CREDITEURS', 3, 'passif'],

        // Classe 4 — Valeurs immobilisées / comptes de tiers
        ['44123000', 'PAIEMENT DES ANCIENS DEPOSANTS', 4, 'passif'],
        ['44124000', 'FRAIS DIVERS D\'ETABLISSEMENT', 4, 'charge'],
        ['44213400', 'MATERIEL ET MOBILIER DE BUREAU', 4, 'actif'],

        // Classe 5 — Capitaux propres
        ['57110000', 'CAPITAL', 5, 'passif'],

        // Classe 6 — Charges
        ['61161000', 'ACHAT DE FOURNITURE NON STOCKABLE', 6, 'charge'],
        ['61162100', 'EAU SOMAGEP', 6, 'charge'],
        ['61162200', 'ELECTRICITE', 6, 'charge'],
        ['62120000', 'LOYER', 6, 'charge'],
        ['62140000', 'ENTRETIEN ET REPARATION', 6, 'charge'],
        ['62220000', 'REMUNERATION HONORAIRES', 6, 'charge'],
        ['62240000', 'TRANSPORT DES BIENS/LIVRAISON', 6, 'charge'],
        ['62280000', 'DIVERS', 6, 'charge'],
        ['62320000', 'INDEMNITE DES FONCTIONS VERSEES', 6, 'charge'],
        ['62332000', 'TRANSPORT/PERSONNEL', 6, 'charge'],
        ['62334000', 'TELEPHONE', 6, 'charge'],
        ['62335000', 'CARBURANT', 6, 'charge'],

        // Classe 7 — Produits
        ['70212000', 'INTERET SUR CREDIT A COURT TERME', 7, 'produit'],
        ['70291000', 'FRAIS DE CARTE - DROIT D\'ADHESION', 7, 'produit'],
        ['70293000', 'COMMISSION-FRAIS DE DEBLOCAGE', 7, 'produit'],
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
        // --- Déblocages de crédit ---
        ['deblocage.capital',          'Déblocage de crédit',                    'CR', '20221200', '10112100', true],
        ['deblocage.capital_nano',     'Déblocage de nano-crédit',               'CR', '20221100', '10110030', true],
        ['deblocage.frais_deblocage',  'Frais de déblocage perçus',              'CR', '10112100', '70293000', true],
        ['deblocage.frais_carte',      'Frais de carte perçus',                  'CR', '10112100', '70291000', true],

        // --- Recouvrements ---
        ['recouvrement.capital',       'Remboursement du capital',               'CA', '10112100', '20221200', true],
        ['recouvrement.capital_nano',  'Remboursement du capital (nano-crédit)', 'CA', '10110030', '20221100', true],
        ['recouvrement.interet',       'Intérêts encaissés',                     'CA', '10112100', '70212000', true],
        ['recouvrement.epargne',       'Épargne collectée',                      'CA', '10112100', '25116000', true],
        ['recouvrement.assurance',     'Assurance collectée',                    'CA', '10112100', '33212000', true],
        ['recouvrement.penalite',      'Pénalités encaissées',                   'CA', '10112100', '70212000', true],
        ['recouvrement.retrait',       'Retrait d\'épargne',                     'CA', '25116000', '10112100', true],

        // --- Dépôts / Épargne ---
        ['depot.depot',                'Dépôt Épargne plus',                     'EP', '10112100', '25111000', true],
        ['depot.retrait',              'Retrait Épargne plus',                   'EP', '25111000', '10112100', true],

        // --- Pertes ---
        ['credit.perte',               'Passage en perte (capital restant dû)',  'OD', '62280000', '20221200', true],

        // --- Banque ---
        ['banque.depot',               'Versement de la caisse en banque',       'BQ', '10200000', '10112100', true],
        ['banque.retrait',             'Retrait bancaire vers la caisse',        'BQ', '10112100', '10200000', true],

        // --- Encaissements divers ---
        ['encaissement.injection_capital',       'Injection de capital',         'CA', '10112100', '57110000', true],
        ['encaissement.autres',                  'Autres encaissements',         'CA', '10112100', '70212000', true],

        // Désactivés par défaut : déjà comptabilisés via les recouvrements / déblocages / retraits
        ['encaissement.recouvrement_journalier', 'Recouvrement journalier (récapitulatif de caisse)', 'CA', '10112100', '44124000', false],
        ['decaissement.frais_financier',   'Frais financiers',                   'CA', '61161000', '10112100', true],
        ['decaissement.frais_deplacement', 'Frais de déplacement',               'CA', '62240000', '10112100', true],
        ['decaissement.frais_personnel',   'Frais de personnel',                 'CA', '62220000', '10112100', true],
        ['decaissement.autres_charges',    'Autres charges externes',            'CA', '62280000', '10112100', true],
        ['decaissement.deblocage',         'Déblocage (récapitulatif de caisse)', 'CA', '44124000', '10112100', false],
        ['decaissement.retraits_clients',  'Retraits clients (récapitulatif de caisse)', 'CA', '44124000', '10112100', false],
    ];
}
