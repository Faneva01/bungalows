<?php
require __DIR__ . '/vendor/autoload.php';

use Bungalows\Tarif;

$attendu = [
    // haute : 15 juillet → 15 septembre
    '2027-07-14' => 'MOYENNE',
    '2027-07-15' => 'HAUTE',
    '2027-09-15' => 'HAUTE',
    '2027-09-16' => 'MOYENNE',
    // haute : 15 décembre → 5 janvier (passe d'une année à l'autre)
    '2027-12-14' => 'BASSE',
    '2027-12-15' => 'HAUTE',
    '2027-12-31' => 'HAUTE',
    '2027-01-01' => 'HAUTE',
    '2027-01-05' => 'HAUTE',
    '2027-01-06' => 'BASSE',
    // moyenne : 1er mai → 14 juillet, 16 septembre → 30 novembre
    '2027-04-30' => 'BASSE',
    '2027-05-01' => 'MOYENNE',
    '2027-11-30' => 'MOYENNE',
    '2027-12-01' => 'BASSE',
    // un jour au milieu de chaque période
    '2027-08-01' => 'HAUTE',
    '2027-06-01' => 'MOYENNE',
    '2027-03-01' => 'BASSE',
];

$erreurs = 0;
foreach ($attendu as $nuit => $saison) {
    $obtenu = Tarif::saison($nuit);
    if ($obtenu !== $saison) {
        $erreurs++;
        echo "ERREUR $nuit : $obtenu au lieu de $saison\n";
    }
}
echo count($attendu) . " cas testés, $erreurs erreur(s)\n";