<?php
declare(strict_types=1);

// Preuve de concurrence
require __DIR__ . '/vendor/autoload.php';

use Bungalows\Disponibilite;
use Bungalows\Reservation;

// Base de test
function baseNeuve(string $fichier): void
{
    if (file_exists($fichier)) {
        unlink($fichier);
    }
    $db = new PDO('sqlite:' . $fichier);
    $db->exec(file_get_contents(__DIR__ . '/schema.sql'));
    $db->exec(file_get_contents(__DIR__ . '/seed.sql'));
}

//connesion à la base
function connexion(string $fichier, int $attente): PDO
{
    $db = new PDO('sqlite:' . $fichier);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->setAttribute(PDO::ATTR_TIMEOUT, $attente);
    return $db;
}

//insertion simple
function inserer(PDO $db, string $client): void
{
    $sql = "INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                                     statut, net, taxe, verse, cree_le)
            VALUES (1, ?, 'test@exemple.mg', '2027-04-10', '2027-04-12', 2, 0, 'CONFIRMEE', 240000, 8000, 72000, '2026-12-18')";
    $db->prepare($sql)->execute([$client]);
}

//Fonction pour compter Ylang

function compterYlang(PDO $db): int
{
    $sql = "SELECT COUNT(*) FROM reservation
            WHERE id_bungalow = 1 AND statut = 'CONFIRMEE'
              AND arrivee < '2027-04-12' AND depart > '2027-04-10'";
    return (int) $db->query($sql)->fetchColumn();
}

//Fichier de la base
$fichier = __DIR__ . '/data/concurrence.sqlite';

echo "Sans verou: insertion + verification";
baseNeuve($fichier);
$client1 = connexion($fichier, 1);
$client2 = connexion($fichier, 1);

$libre1 = (new Disponibilite($client1))->estDisponible(1, '2027-04-10', '2027-04-12');
$libre2 = (new Disponibilite($client2))->estDisponible(1, '2027-04-10', '2027-04-12');
echo "   client 1 voit le bungalow libre : " . ($libre1 ? 'oui' : 'non') . "\n";
echo "   client 2 voit le bungalow libre : " . ($libre2 ? 'oui' : 'non') . "\n";

inserer($client1, 'Client Un');
inserer($client2, 'Client Deux');
echo " == réservations sur Ylang du 10 - 12 avril : " . compterYlang($client1) . " (DOUBLE RÉSERVATION)\n\n";

echo "Avec la methode Protégé: ";
baseNeuve($fichier);
$client1 = connexion($fichier, 1);
$client2 = connexion($fichier, 1);
