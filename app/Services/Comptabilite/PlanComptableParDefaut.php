<?php

namespace App\Services\Comptabilite;

/**
 * Plan de comptes et schémas d'écritures installés par défaut.
 *
 * Basé sur le Référentiel comptable spécifique des Systèmes Financiers
 * Décentralisés de l'UMOA (BCEAO) — liste complète des comptes.
 *
 * Les numéros et libellés sont modifiables depuis l'application
 * (Comptabilité > Plan comptable / Paramétrage) : faites-les valider par
 * votre expert-comptable avant la mise en production.
 */
class PlanComptableParDefaut
{
    public const COMPTES = [
        // ================= CLASSE 1 — Opérations de trésorerie et avec les institutions financières =================
        ['101',   'Billets et monnaies', 1, 'actif'],
        ['1011',  'Billets et monnaies émis par la BCEAO', 1, 'actif'],

        ['113',   'Centre des Chèques postaux', 1, 'actif'],
        ['1131',  'Centre des Chèques postaux', 1, 'actif'],
        ['1136',  'Dettes rattachées (CCP)', 1, 'passif'],
        ['1137',  'Créances rattachées (CCP)', 1, 'actif'],

        ['114',   'Banques et correspondants', 1, 'actif'],
        ['1141',  'Banques et correspondants', 1, 'actif'],
        ['1146',  'Dettes rattachées (banques)', 1, 'passif'],
        ['1147',  'Créances rattachées (banques)', 1, 'actif'],

        ['116',   'Systèmes Financiers Décentralisés', 1, 'actif'],
        ['1161',  'Systèmes Financiers Décentralisés', 1, 'actif'],
        ['1166',  'Dettes rattachées (SFD)', 1, 'passif'],
        ['1167',  'Créances rattachées (SFD)', 1, 'actif'],

        ['117',   'Autres institutions financières', 1, 'actif'],
        ['1171',  'Autres institutions financières', 1, 'actif'],
        ['1176',  'Dettes rattachées (autres IF)', 1, 'passif'],
        ['1177',  'Créances rattachées (autres IF)', 1, 'actif'],

        ['126',   'Dépôts à terme constitués', 1, 'actif'],
        ['1261',  'Dépôts à terme constitués', 1, 'actif'],
        ['1267',  'Créances rattachées (dépôts à terme)', 1, 'actif'],

        ['127',   'Dépôts de garantie constitués', 1, 'actif'],
        ['1271',  'Dépôts de garantie constitués', 1, 'actif'],
        ['1277',  'Créances rattachées (dépôts de garantie)', 1, 'actif'],

        ['128',   'Autres dépôts constitués', 1, 'actif'],
        ['1281',  'Autres dépôts constitués', 1, 'actif'],
        ['1287',  'Créances rattachées (autres dépôts)', 1, 'actif'],

        ['131',   'Prêts à moins d\'1 an', 1, 'actif'],
        ['1311',  'Prêts à moins d\'1 an', 1, 'actif'],
        ['1317',  'Créances rattachées (prêts < 1 an)', 1, 'actif'],

        ['133',   'Prêts à terme', 1, 'actif'],
        ['1331',  'Prêts à terme', 1, 'actif'],
        ['1337',  'Créances rattachées (prêts à terme)', 1, 'actif'],

        ['154',   'Banques et correspondants (comptes ordinaires)', 1, 'passif'],
        ['1541',  'Banques et correspondants', 1, 'passif'],
        ['1546',  'Dettes rattachées (banques — comptes ordinaires)', 1, 'passif'],
        ['1547',  'Créances rattachées (banques — comptes ordinaires)', 1, 'actif'],

        ['156',   'Systèmes Financiers Décentralisés (comptes ordinaires)', 1, 'passif'],
        ['1561',  'Systèmes Financiers Décentralisés', 1, 'passif'],
        ['1566',  'Dettes rattachées (SFD — comptes ordinaires)', 1, 'passif'],
        ['1567',  'Créances rattachées (SFD — comptes ordinaires)', 1, 'actif'],

        ['157',   'Autres institutions financières (comptes ordinaires)', 1, 'passif'],
        ['1571',  'Autres institutions financières', 1, 'passif'],
        ['1576',  'Dettes rattachées (autres IF — comptes ordinaires)', 1, 'passif'],
        ['1577',  'Créances rattachées (autres IF — comptes ordinaires)', 1, 'actif'],

        ['161',   'Dépôts à terme reçus', 1, 'passif'],
        ['1611',  'Dépôts à terme reçus', 1, 'passif'],
        ['1616',  'Dettes rattachées (dépôts à terme reçus)', 1, 'passif'],

        ['162',   'Dépôts de garantie reçus', 1, 'passif'],
        ['1621',  'Dépôts de garantie reçus', 1, 'passif'],
        ['1626',  'Dettes rattachées (dépôts de garantie reçus)', 1, 'passif'],

        ['165',   'Autres dépôts reçus', 1, 'passif'],
        ['1651',  'Autres dépôts reçus', 1, 'passif'],
        ['1656',  'Dettes rattachées (autres dépôts reçus)', 1, 'passif'],

        ['175',   'Emprunts à moins d\'un an', 1, 'passif'],
        ['1751',  'Emprunts à moins d\'un an', 1, 'passif'],
        ['1756',  'Dettes rattachées (emprunts < 1 an)', 1, 'passif'],

        ['178',   'Emprunts à terme', 1, 'passif'],
        ['1781',  'Emprunts à terme', 1, 'passif'],
        ['1786',  'Dettes rattachées (emprunts à terme)', 1, 'passif'],

        ['179',   'Autres sommes dues aux institutions financières', 1, 'passif'],

        ['181',   'Ressources affectées à court terme', 1, 'passif'],
        ['182',   'Ressources affectées à moyen terme', 1, 'passif'],
        ['183',   'Ressources affectées à long terme', 1, 'passif'],
        ['184',   'Intérêts capitalisés', 1, 'passif'],

        ['191',   'Prêts immobilisés', 1, 'actif'],
        ['192',   'Prêts en souffrance de 6 mois au plus', 1, 'actif'],
        ['1921',  'Prêts en souffrance de 0 à 3 mois au plus', 1, 'actif'],
        ['1922',  'Prêts en souffrance de plus de 3 mois à 6 mois au plus', 1, 'actif'],
        ['193',   'Prêts en souffrance de plus de 6 mois à 12 mois au plus', 1, 'actif'],
        ['194',   'Prêts en souffrance de plus de 12 mois à 24 mois au plus', 1, 'actif'],
        ['199',   'Provisions sur prêts en souffrance', 1, 'passif'],
        ['1991',  'Provisions sur prêts en souffrance de 6 mois au plus', 1, 'passif'],
        ['1992',  'Provisions sur prêts en souffrance de 6 à 12 mois', 1, 'passif'],
        ['1993',  'Provisions sur prêts en souffrance de plus de 12 mois', 1, 'passif'],

        // ================= CLASSE 2 — Opérations avec les membres, bénéficiaires ou clients =================
        ['202',   'Crédits à court terme', 2, 'actif'],
        ['2022',  'Crédits ordinaires', 2, 'actif'],
        ['2023',  'Découverts', 2, 'actif'],
        ['20227', 'Créances rattachées (crédits à court terme)', 2, 'actif'],
        ['20228', 'Crédits ordinaires — nano-crédits', 2, 'actif'],

        ['203',   'Crédits à moyen terme', 2, 'actif'],
        ['2031',  'Crédits à moyen terme', 2, 'actif'],
        ['2037',  'Créances rattachées (crédits à moyen terme)', 2, 'actif'],

        ['251',   'Comptes ordinaires', 2, 'passif'],
        ['2511',  'Comptes ordinaires', 2, 'passif'],
        ['25116', 'Dettes rattachées (comptes ordinaires)', 2, 'passif'],
        ['25117', 'Créances rattachées (comptes ordinaires)', 2, 'actif'],
        ['2512',  'Comptes ordinaires sur livret', 2, 'passif'],
        ['25126', 'Dettes rattachées (comptes sur livret)', 2, 'passif'],

        ['252',   'Dépôts à terme reçus', 2, 'passif'],
        ['2521',  'Dépôts à terme reçus', 2, 'passif'],
        ['2526',  'Dettes rattachées (dépôts à terme reçus)', 2, 'passif'],

        ['253',   'Comptes d\'épargne à régime spécial', 2, 'passif'],
        ['2531',  'Compte d\'épargne sur livret', 2, 'passif'],
        ['25316', 'Dettes rattachées (épargne sur livret)', 2, 'passif'],

        ['254',   'Dépôts de garantie reçus', 2, 'passif'],
        ['2545',  'Dépôts de garantie reçus', 2, 'passif'],
        ['2546',  'Dettes rattachées (dépôts de garantie reçus)', 2, 'passif'],

        ['255',   'Autres dépôts reçus', 2, 'passif'],
        ['2551',  'Autres dépôts reçus', 2, 'passif'],
        ['2556',  'Dettes rattachées (autres dépôts reçus)', 2, 'passif'],

        ['271',   'Emprunts aux membres, bénéficiaires ou clients', 2, 'passif'],
        ['2711',  'Emprunts', 2, 'passif'],
        ['2716',  'Dettes rattachées (emprunts membres)', 2, 'passif'],

        ['272',   'Autres sommes dues aux membres, bénéficiaires ou clients', 2, 'passif'],
        ['2721',  'Dispositions à payer', 2, 'passif'],
        ['2722',  'Provisions pour chèques certifiés', 2, 'passif'],
        ['2725',  'Divers (autres sommes dues)', 2, 'passif'],
        ['2726',  'Dettes rattachées (autres sommes dues)', 2, 'passif'],

        ['291',   'Crédits immobilisés', 2, 'actif'],
        ['292',   'Crédits en souffrance de 6 mois au plus', 2, 'actif'],
        ['293',   'Crédits en souffrance de plus de 6 mois à 12 mois au plus', 2, 'actif'],
        ['294',   'Crédits en souffrance de plus de 12 mois à 24 mois au plus', 2, 'actif'],
        ['299',   'Provisions sur crédits en souffrance', 2, 'passif'],
        ['2991',  'Provisions sur créances en souffrance de 6 mois au plus', 2, 'passif'],
        ['2992',  'Provisions sur créances en souffrance de 6 à 12 mois', 2, 'passif'],
        ['2993',  'Provisions sur créances en souffrance de plus de 12 mois', 2, 'passif'],

        // ================= CLASSE 3 — Opérations sur titres et opérations diverses =================
        ['305',   'Titres de placement — versements restant à effectuer', 3, 'actif'],
        ['307',   'Créances rattachées (titres de placement)', 3, 'actif'],
        ['309',   'Provisions pour dépréciation (titres de placement)', 3, 'passif'],

        ['321',   'Stocks de biens meubles', 3, 'actif'],
        ['3211',  'Stocks de biens meubles', 3, 'actif'],
        ['3219',  'Provisions pour dépréciation (biens meubles)', 3, 'passif'],

        ['322',   'Stocks de marchandises', 3, 'actif'],
        ['3221',  'Stocks de marchandises', 3, 'actif'],
        ['3229',  'Provisions pour dépréciation (marchandises)', 3, 'passif'],

        ['323',   'Stocks de fournitures', 3, 'actif'],
        ['3231',  'Stocks de fournitures', 3, 'actif'],
        ['3239',  'Provisions pour dépréciation (fournitures)', 3, 'passif'],

        ['331',   'Débiteurs divers', 3, 'actif'],
        ['3319',  'Autres créances en souffrance et provisions pour dépréciation', 3, 'passif'],
        ['332',   'Créditeurs divers', 3, 'passif'],

        ['378',   'Autres comptes transitoires', 3, 'mixte'],
        ['379',   'Comptes d\'attente', 3, 'mixte'],
        ['3791',  'Comptes d\'attente — actif', 3, 'actif'],
        ['3792',  'Comptes d\'attente — passif', 3, 'passif'],

        ['381',   'Comptes de régularisation — actif', 3, 'actif'],
        ['3811',  'Charges à répartir sur plusieurs exercices', 3, 'actif'],
        ['3812',  'Charges constatées d\'avance', 3, 'actif'],
        ['3814',  'Comptes d\'abonnement de produits', 3, 'actif'],
        ['3815',  'Produits à recevoir', 3, 'actif'],

        ['382',   'Comptes de régularisation — passif', 3, 'passif'],
        ['3822',  'Produits constatés d\'avance', 3, 'passif'],
        ['3824',  'Comptes d\'abonnement de charges', 3, 'passif'],
        ['3825',  'Charges à payer', 3, 'passif'],

        // ================= CLASSE 4 — Valeurs immobilisées =================
        ['412',   'Titres de participation', 4, 'actif'],
        ['4126',  'Versements restant à effectuer (titres de participation)', 4, 'passif'],
        ['4127',  'Créances rattachées (titres de participation)', 4, 'actif'],
        ['4129',  'Provisions pour dépréciation (titres de participation)', 4, 'passif'],

        ['421',   'Dépôts et cautionnements', 4, 'actif'],
        ['427',   'Créances rattachées (dépôts et cautionnements)', 4, 'actif'],
        ['429',   'Provisions pour dépréciation (dépôts et cautionnements)', 4, 'passif'],

        ['431',   'Immobilisations incorporelles en cours', 4, 'actif'],
        ['4311',  'Immobilisations incorporelles en cours', 4, 'actif'],
        ['4319',  'Provisions pour dépréciation (incorporelles en cours)', 4, 'passif'],

        ['432',   'Immobilisations corporelles en cours', 4, 'actif'],
        ['4321',  'Immobilisations corporelles en cours', 4, 'actif'],
        ['4329',  'Provisions pour dépréciation (corporelles en cours)', 4, 'passif'],

        ['441',   'Immobilisations incorporelles', 4, 'actif'],
        ['4418',  'Amortissements des immobilisations incorporelles', 4, 'passif'],
        ['4419',  'Provisions pour dépréciation (incorporelles)', 4, 'passif'],

        ['442',   'Immobilisations corporelles', 4, 'actif'],
        ['4428',  'Amortissements des immobilisations corporelles', 4, 'passif'],
        ['4429',  'Provisions pour dépréciation (corporelles)', 4, 'passif'],

        // ================= CLASSE 5 — Provisions, fonds propres et assimilés =================
        ['501',   'Subventions d\'investissement', 5, 'passif'],
        ['5011',  'Subventions d\'investissement', 5, 'passif'],
        ['5012',  'Subventions d\'investissement virées au compte de résultat', 5, 'passif'],

        ['502',   'Fonds affectés (garantie, assurance, bonification, sécurité)', 5, 'passif'],
        ['503',   'Fonds de crédit', 5, 'passif'],

        ['511',   'Provisions pour charges de retraite', 5, 'passif'],
        ['519',   'Autres provisions pour risques et charges', 5, 'passif'],

        ['521',   'Provisions pour risques afférents aux crédits MLT', 5, 'passif'],

        ['532',   'Emprunts et titres émis subordonnés', 5, 'passif'],
        ['536',   'Dettes rattachées (emprunts subordonnés)', 5, 'passif'],

        ['54',    'Fonds pour risques financiers généraux', 5, 'passif'],

        ['551',   'Primes liées au capital', 5, 'passif'],
        ['552',   'Réserves', 5, 'passif'],
        ['5521',  'Réserve générale', 5, 'passif'],
        ['5522',  'Réserves facultatives', 5, 'passif'],
        ['5523',  'Autres réserves', 5, 'passif'],

        ['56',    'Fonds de dotation', 5, 'passif'],

        ['571',   'Capital social', 5, 'passif'],
        ['5711',  'Capital souscrit appelé', 5, 'passif'],
        ['57111', 'Capital souscrit appelé versé', 5, 'passif'],
        ['57112', 'Capital souscrit appelé non versé', 5, 'passif'],
        ['5712',  'Capital non appelé', 5, 'passif'],

        ['573',   'Actionnaires, associés ou membres', 5, 'passif'],
        ['5731',  'Actionnaires/membres — capital souscrit non appelé', 5, 'passif'],
        ['5732',  'Actionnaires/membres — capital appelé non versé', 5, 'passif'],

        ['58',    'Report à nouveau', 5, 'passif'],

        ['591',   'Excédent ou déficit en instance d\'approbation', 5, 'passif'],
        ['592',   'Excédent ou déficit de l\'exercice', 5, 'passif'],
        ['593',   'Marge', 5, 'passif'],
        ['594',   'Produit financier net ou charge financière nette', 5, 'passif'],
        ['595',   'Excédent ou déficit d\'exploitation', 5, 'passif'],
        ['596',   'Excédent ou déficit exceptionnel', 5, 'passif'],

        // ================= CLASSE 6 — Comptes de charges =================
        ['601',   'Charges sur opérations avec les institutions financières', 6, 'charge'],
        ['6011',  'Intérêts sur comptes ordinaires chez les IF', 6, 'charge'],
        ['6015',  'Intérêts sur comptes ordinaires des IF', 6, 'charge'],
        ['6016',  'Intérêts sur autres comptes de dépôts des IF', 6, 'charge'],
        ['6017',  'Intérêts sur comptes d\'emprunts', 6, 'charge'],
        ['6018',  'Autres intérêts (IF)', 6, 'charge'],
        ['6019',  'Commissions (IF)', 6, 'charge'],

        ['602',   'Charges sur opérations avec les membres, bénéficiaires ou clients', 6, 'charge'],
        ['6025',  'Intérêts sur comptes des membres, bénéficiaires ou clients', 6, 'charge'],
        ['60251', 'Intérêts sur comptes ordinaires créditeurs', 6, 'charge'],
        ['602511','Intérêts sur comptes ordinaires créditeurs', 6, 'charge'],
        ['602512','Intérêts sur comptes ordinaires sur livrets créditeurs', 6, 'charge'],
        ['60252', 'Intérêts sur dépôts à terme reçus', 6, 'charge'],
        ['60253', 'Intérêts sur comptes d\'épargne à régime spécial', 6, 'charge'],
        ['60254', 'Intérêts sur dépôts de garantie reçus', 6, 'charge'],
        ['60255', 'Intérêts sur autres dépôts reçus', 6, 'charge'],
        ['6027',  'Intérêts sur emprunts et autres sommes dues aux membres', 6, 'charge'],
        ['6028',  'Autres intérêts (membres)', 6, 'charge'],
        ['6029',  'Commissions (membres)', 6, 'charge'],

        ['603',   'Charges sur opérations sur titres et opérations diverses', 6, 'charge'],
        ['6031',  'Charges et pertes sur titres de placement', 6, 'charge'],
        ['6038',  'Charges sur opérations diverses', 6, 'charge'],
        ['6039',  'Commissions (opérations diverses)', 6, 'charge'],

        ['604',   'Charges sur valeurs immobilisées', 6, 'charge'],
        ['6041',  'Charges sur immobilisations financières', 6, 'charge'],

        ['605',   'Charges sur fonds propres et assimilés', 6, 'charge'],
        ['6053',  'Charges sur emprunts et titres émis subordonnés', 6, 'charge'],

        ['608',   'Charges sur prestations de services financiers', 6, 'charge'],
        ['609',   'Autres charges d\'exploitation financière', 6, 'charge'],
        ['6091',  'Moins-values sur cession d\'éléments d\'actif', 6, 'charge'],
        ['6098',  'Transferts de produits d\'exploitation financière', 6, 'charge'],
        ['6099',  'Diverses charges d\'exploitation financière', 6, 'charge'],

        ['611',   'Achats', 6, 'charge'],
        ['6112',  'Stocks vendus', 6, 'charge'],
        ['6116',  'Achats non stockés de matières et fournitures', 6, 'charge'],
        ['6117',  'Achats de marchandises', 6, 'charge'],
        ['6118',  'Frais accessoires d\'achat', 6, 'charge'],
        ['6119',  'Rabais, remises et ristournes obtenus sur achats', 6, 'charge'],
        ['612',   'Variations de stocks', 6, 'charge'],

        ['621',   'Services extérieurs', 6, 'charge'],
        ['6211',  'Redevances de crédit-bail', 6, 'charge'],
        ['6212',  'Loyers', 6, 'charge'],
        ['6213',  'Charges locatives et de co-propriété', 6, 'charge'],
        ['6214',  'Entretien et réparations', 6, 'charge'],
        ['6215',  'Primes d\'assurance', 6, 'charge'],
        ['6216',  'Études et recherches', 6, 'charge'],
        ['6217',  'Frais de formation', 6, 'charge'],
        ['6218',  'Divers (services extérieurs)', 6, 'charge'],
        ['6219',  'Rabais, remises et ristournes obtenus sur services extérieurs', 6, 'charge'],

        ['622',   'Autres services extérieurs', 6, 'charge'],
        ['6221',  'Personnel extérieur à l\'institution', 6, 'charge'],
        ['6222',  'Rémunérations d\'intermédiaires et honoraires', 6, 'charge'],
        ['6223',  'Publicité, publications et relations publiques', 6, 'charge'],
        ['6224',  'Transports de biens', 6, 'charge'],
        ['6225',  'Transports collectifs du personnel', 6, 'charge'],
        ['6226',  'Déplacements, missions et réceptions', 6, 'charge'],
        ['6227',  'Frais postaux et frais de communication', 6, 'charge'],
        ['6228',  'Divers (autres services extérieurs)', 6, 'charge'],
        ['6229',  'Rabais, remises et ristournes obtenus sur autres services extérieurs', 6, 'charge'],

        ['623',   'Charges diverses d\'exploitation', 6, 'charge'],
        ['6231',  'Redevances pour concessions, brevets, licences, droits et valeurs similaires', 6, 'charge'],
        ['6232',  'Indemnités de fonction versées', 6, 'charge'],
        ['6233',  'Frais de tenue des réunions des organes et des assemblées', 6, 'charge'],
        ['6235',  'Moins-values de cession sur immobilisations', 6, 'charge'],
        ['6238',  'Transferts de produits d\'exploitation non financière', 6, 'charge'],
        ['6239',  'Autres charges diverses d\'exploitation non financière', 6, 'charge'],

        ['631',   'Impôts, taxes et versements assimilés sur rémunérations', 6, 'charge'],
        ['632',   'Autres impôts et taxes versés à l\'Administration des impôts', 6, 'charge'],
        ['633',   'Autres impôts et taxes versés aux autres organismes', 6, 'charge'],

        ['641',   'Salaires et traitements', 6, 'charge'],
        ['642',   'Charges sociales', 6, 'charge'],
        ['643',   'Rémunérations versées aux stagiaires', 6, 'charge'],

        ['65',    'Dotation au fonds pour risques financiers généraux', 6, 'charge'],

        ['661',   'Dotations aux amortissements des immobilisations', 6, 'charge'],
        ['662',   'Dotations aux amortissements des charges à répartir', 6, 'charge'],
        ['663',   'Dotations aux provisions pour dépréciation des immobilisations', 6, 'charge'],

        ['664',   'Dotations aux provisions sur créances en souffrance', 6, 'charge'],
        ['6641',  'Dotations aux provisions sur créances en souffrance de 6 mois au plus', 6, 'charge'],
        ['66411', 'Dotations — créances en souffrance de 0 à 3 mois', 6, 'charge'],
        ['66412', 'Dotations — créances en souffrance de 3 à 6 mois', 6, 'charge'],
        ['6642',  'Dotations — créances en souffrance de 6 à 12 mois', 6, 'charge'],
        ['6643',  'Dotations — créances en souffrance de 12 à 24 mois', 6, 'charge'],

        ['666',   'Dotations aux provisions pour dépréciation des autres éléments d\'actif', 6, 'charge'],
        ['667',   'Dotations aux provisions pour risques et charges', 6, 'charge'],
        ['668',   'Dotations aux provisions réglementées', 6, 'charge'],
        ['669',   'Pertes sur créances irrécouvrables', 6, 'charge'],

        ['671',   'Charges exceptionnelles', 6, 'charge'],
        ['672',   'Pertes sur exercices antérieurs', 6, 'charge'],

        ['691',   'Impôts sur les excédents liés à l\'activité d\'épargne et de crédit', 6, 'charge'],
        ['692',   'Impôts sur les excédents liés aux activités autres que l\'épargne et le crédit', 6, 'charge'],

        // ================= CLASSE 7 — Comptes de produits =================
        ['701',   'Produits sur opérations avec les institutions financières', 7, 'produit'],
        ['7011',  'Intérêts sur comptes ordinaires chez les IF', 7, 'produit'],
        ['7015',  'Intérêts sur comptes ordinaires des IF', 7, 'produit'],
        ['7016',  'Intérêts sur autres comptes de dépôts des IF', 7, 'produit'],
        ['7017',  'Intérêts sur prêts aux IF', 7, 'produit'],
        ['7018',  'Autres intérêts (IF)', 7, 'produit'],
        ['7019',  'Commissions (IF)', 7, 'produit'],

        ['702',   'Produits sur opérations avec les membres, bénéficiaires ou clients', 7, 'produit'],
        ['7021',  'Intérêts sur crédits à court terme', 7, 'produit'],
        ['7022',  'Intérêts sur crédits à moyen terme', 7, 'produit'],
        ['7023',  'Intérêts sur découverts', 7, 'produit'],
        ['7028',  'Autres intérêts sur crédits', 7, 'produit'],
        ['7029',  'Commissions et frais sur crédits', 7, 'produit'],

        ['703',   'Produits sur opérations sur titres et opérations diverses', 7, 'produit'],
        ['7031',  'Revenus sur titres de placement', 7, 'produit'],
        ['7038',  'Revenus sur opérations diverses', 7, 'produit'],
        ['7039',  'Commissions (opérations diverses)', 7, 'produit'],

        ['704',   'Produits sur valeurs immobilisées', 7, 'produit'],
        ['7041',  'Revenus sur immobilisations financières', 7, 'produit'],

        ['705',   'Produits sur fonds propres et assimilés', 7, 'produit'],
        ['708',   'Produits sur prestations de services financiers', 7, 'produit'],
        ['709',   'Autres produits d\'exploitation financière', 7, 'produit'],
        ['7091',  'Plus-values sur cession d\'éléments d\'actif', 7, 'produit'],
        ['7098',  'Transferts de charges d\'exploitation financière', 7, 'produit'],
        ['7099',  'Divers produits d\'exploitation financière', 7, 'produit'],

        ['711',   'Ventes', 7, 'produit'],
        ['7112',  'Ventes de marchandises', 7, 'produit'],
        ['7119',  'Rabais, remises et ristournes accordés', 7, 'produit'],
        ['712',   'Variations de stocks (produits)', 7, 'produit'],

        ['721',   'Subventions d\'exploitation', 7, 'produit'],
        ['722',   'Produits divers', 7, 'produit'],
        ['723',   'Transferts de charges d\'exploitation non financière', 7, 'produit'],
        ['728',   'Autres produits divers', 7, 'produit'],

        ['771',   'Produits exceptionnels', 7, 'produit'],
        ['772',   'Produits sur exercices antérieurs', 7, 'produit'],
        ['781',   'Reprises de provisions', 7, 'produit'],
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
        // ---------- Déblocages de crédit ----------
        ['deblocage.capital',          'Déblocage de crédit à court terme',       'CR', '2022', '101',  true],
        ['deblocage.capital_moyen',    'Déblocage de crédit à moyen terme',       'CR', '2031', '101',  true],
        ['deblocage.decouvert',        'Mise en place d\'un découvert',           'CR', '2023', '101',  true],
        ['deblocage.frais_deblocage',  'Frais de déblocage perçus',               'CR', '101',  '7029', true],
        ['deblocage.frais_carte',      'Frais de carte / droit d\'adhésion',      'CR', '101',  '7029', true],
        ['deblocage.capital_nano',    'Déblocage de nano-crédit',   'CR', '20228', '101', true],
        // ---------- Recouvrements ----------
        ['recouvrement.capital',       'Remboursement du capital (court terme)',  'CA', '101',  '2022', true],
        ['recouvrement.capital_moyen', 'Remboursement du capital (moyen terme)',  'CA', '101',  '2031', true],
        ['recouvrement.interet',       'Intérêts sur crédits encaissés',          'CA', '101',  '7021', true],
        ['recouvrement.interet_moyen', 'Intérêts sur crédits MT encaissés',       'CA', '101',  '7022', true],
        ['recouvrement.epargne',       'Épargne ordinaire collectée',             'CA', '101',  '2511', true],
        ['recouvrement.assurance',     'Assurance collectée à reverser',          'CA', '101',  '2725', true],
        ['recouvrement.penalite',      'Pénalités de retard encaissées',          'CA', '101',  '7028', true],
        ['recouvrement.retrait',       'Retrait d\'épargne ordinaire',            'CA', '2511', '101',  true],
        ['recouvrement.capital_nano', 'Remboursement nano-crédit',  'CA', '101',   '20228', true],
        // ---------- Dépôts / Épargne ----------
        ['depot.depot',                'Dépôt sur compte ordinaire',              'EP', '101',  '2511', true],
        ['depot.retrait',              'Retrait du compte ordinaire',             'EP', '2511', '101',  true],
        ['depot.depot_terme',          'Constitution d\'un dépôt à terme',        'EP', '101',  '2521', true],
        ['depot.retrait_terme',        'Retrait d\'un dépôt à terme',             'EP', '2521', '101',  true],
        ['depot.depot_epargne',        'Dépôt épargne sur livret',                'EP', '101',  '2531', true],
        ['depot.retrait_epargne',      'Retrait épargne sur livret',              'EP', '2531', '101',  true],

        // ---------- Pertes / provisions sur créances ----------
        ['credit.perte',               'Passage en perte (capital restant dû)',   'OD', '669',  '2022', true],
        ['credit.provision',           'Dotation aux provisions sur créances',    'OD', '664',  '299',  true],

        // ---------- Banque ----------
        ['banque.depot',               'Versement de la caisse en banque',        'BQ', '114',  '101',  true],
        ['banque.retrait',             'Retrait bancaire vers la caisse',         'BQ', '101',  '114',  true],

        // ---------- Encaissements divers ----------
        ['encaissement.injection_capital', 'Injection de capital',                'CA', '101',  '57111', true],
        ['encaissement.subvention',        'Subvention d\'investissement reçue',  'CA', '101',  '5011',  true],
        ['encaissement.autres',            'Autres encaissements',                'CA', '101',  '7099',  true],

        // Désactivés par défaut : déjà comptabilisés via les recouvrements / déblocages / retraits
        ['encaissement.recouvrement_journalier', 'Recouvrement journalier (récapitulatif de caisse)', 'CA', '101', '3792', false],
        ['decaissement.frais_financier',   'Frais financiers',                      'CA', '6018', '101',  true],
        ['decaissement.frais_bancaires',   'Commissions bancaires',                 'CA', '6019', '101',  true],
        ['decaissement.frais_deplacement', 'Frais de déplacement et missions',      'CA', '6226', '101',  true],
        ['decaissement.frais_personnel',   'Salaires et charges de personnel',      'CA', '641',  '101',  true],
        ['decaissement.loyer',             'Loyer',                                 'CA', '6212', '101',  true],
        ['decaissement.entretien',         'Entretien et réparations',              'CA', '6214', '101',  true],
        ['decaissement.fournitures',       'Achats non stockés de fournitures',     'CA', '6116', '101',  true],
        ['decaissement.autres_charges',    'Autres charges externes',               'CA', '6228', '101',  true],
        ['decaissement.deblocage',         'Déblocage (récapitulatif de caisse)',   'CA', '3791', '101',  false],
        ['decaissement.retraits_clients',  'Retraits clients (récapitulatif caisse)','CA', '3791', '101',  false],
    ];
}
