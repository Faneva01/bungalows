<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Annulation;
use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\Disponibilite;
use Bungalows\Paiement;
use Bungalows\Reservation;
use Bungalows\Tarif;
use Bungalows\Validation;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

function etudierDemande(array $demande, string $jour): array
{
    $disponibilite = new Disponibilite(Base::ouvrir());

    // 1. Le bungalow doit exister
    $bungalow = $disponibilite->trouverBungalow($demande['id_bungalow']);
    if ($bungalow === null) {
        return ['erreurs' => ["Ce bungalow n'existe pas."]];
    }

    // 2. Validation de la demande (R1, R3, R4)
    $erreurs = Validation::verifier($demande, (int) $bungalow['capacite'], $jour);

    // 3. Séjour minimal (R7) et disponibilité (R2) : seulement si la demande est valide
    if (count($erreurs) === 0) {
        $erreurs = array_merge($erreurs, Tarif::verificationSejourMinimal($demande['arrivee'], $demande['depart']));

        $libre = $disponibilite->estDisponible($demande['id_bungalow'], $demande['arrivee'], $demande['depart']);
        if ($libre === false) {
            $erreurs[] = "Le bungalow " . $bungalow['nom'] . " n'est pas disponible du "
                . $demande['arrivee'] . " au " . $demande['depart'] . " (déjà réservé ou fermé).";
        }
    }

    if (count($erreurs) > 0) {
        return ['erreurs' => $erreurs];
    }

    // 4. Prix des nuits (R5, R6), puis remises, taxe, acompte (R8 à R12)
    $detail = Tarif::detailNuits((int) $bungalow['prix_base'], $demande['arrivee'], $demande['depart']);

    $prixNuits = [];
    $hauteSaison = false;
    foreach ($detail as $ligne) {
        $nuit = $ligne[0];
        $prixNuits[] = $ligne[1];
        if (Tarif::saison($nuit) === Tarif::HAUTE) {
            $hauteSaison = true;
        }
    }

    $devis = Paiement::devis(Base::ouvrir(), $demande, $prixNuits, $hauteSaison, $jour);

    $texteRemise = 'aucune';
    if ($devis['remise_pourcentage'] > 0) {
        $texteRemise = $devis['remise_type'] . ' ' . $devis['remise_pourcentage'] . ' % : '
            . number_format($devis['remise'], 0, ',', ' ') . ' Ar';
    }

    $lignes = [
        ['Nombre de nuits', (string) $devis['nuits']],
        ['Sous-total', $devis['sous_total']],
        ['Remise', $texteRemise],
        ['Net', $devis['net']],
        ['Taxe de séjour (payée sur place)', $devis['taxe']],
        ['Total', $devis['total']],
        ['Acompte à verser en ligne', $devis['acompte']],
    ];

    return ['erreurs' => [], 'devis' => $devis, 'detail' => $detail, 'lignes' => $lignes];
}

Flight::route('GET /', fn () => page());

// Calcule et affichage du devis, ou les refus
Flight::route('POST /devis', function () {
    $demande = demande();
    $etude = etudierDemande($demande, jourDuFormulaire());

    if (count($etude['erreurs']) > 0) {
        $resultat = ['erreurs' => $etude['erreurs'], 'reservable' => false];
    } else {
        // reservable = true : la page affiche le bouton « Réserver et verser l'acompte »
        $resultat = ['lignes' => $etude['lignes'], 'detail' => $etude['detail'], 'reservable' => true];
    }
    page(['saisie' => $demande, 'resultat' => $resultat]);
});

// POST /reserver 
Flight::route('POST /reserver', function () {
    $demande = demande();
    $jour = jourDuFormulaire();
    $etude = etudierDemande($demande, $jour);

    if ($demande['nom_client'] === '' || $demande['email'] === '') {
        $etude['erreurs'][] = "Le nom et l'email du client sont obligatoires pour réserver.";
    }
    if (count($etude['erreurs']) > 0) {
        $resultat = ['erreurs' => $etude['erreurs'], 'reservable' => false];
        page(['saisie' => $demande, 'resultat' => $resultat]);
        return;
    }

    $reservation = new Reservation(Base::ouvrir());
    $id = $reservation->reserver($demande, $etude['devis'], $jour);

    if ($id === null) {
        $message = ['type' => 'erreur', 'texte' => "Réservation refusée : le bungalow vient d'être réservé par un autre client."];
    } else {
        $message = ['type' => 'ok', 'texte' => "Réservation n° $id enregistrée. Acompte versé : "
            . number_format($etude['devis']['acompte'], 0, ',', ' ') . ' Ar.'];
    }
    page(['message' => $message]);
});

// POST /annuler/@id : annulation à la date du jour du formulaire (R13, R14)
Flight::route('POST /annuler/@id', function (string $id) {
    $annulation = Annulation::annuler(Base::ouvrir(), (int) $id, jourDuFormulaire());

    $type = 'erreur';
    if ($annulation['ok']) {
        $type = 'ok';
    }
    page(['message' => ['type' => $type, 'texte' => $annulation['texte']]]);
});

// POST /prochaine-date
Flight::route('POST /prochaine-date', function () {
    $d = Flight::request()->data;
    $idBungalow = (int) $d->id_bungalow;
    $nbNuits = (int) $d->nb_nuits;
    $debut = (string) $d->debut;

    $disponibilite = new Disponibilite(Base::ouvrir());
    $bungalow = $disponibilite->trouverBungalow($idBungalow);

    if ($bungalow === null) {
        $message = ['type' => 'erreur', 'texte' => "Ce bungalow n'existe pas."];
    } elseif (Dates::lire($debut) === null) {
        $message = ['type' => 'erreur', 'texte' => "La date de début n'est pas une vraie date."];
    } elseif ($nbNuits < 1 || $nbNuits > 30) {
        $message = ['type' => 'erreur', 'texte' => 'Le nombre de nuits doit être entre 1 et 30.'];
    } else {
        $date = $disponibilite->prochaineArriveeLibre($idBungalow, $nbNuits, $debut);
        if ($date === null) {
            $date = 'aucune dans un horizon d\'un an';
        }
        $message = ['type' => 'ok', 'texte' => 'Prochaine arrivée libre pour ' . $bungalow['nom']
            . " ($nbNuits nuit(s)) à partir du $debut : $date"];
    }
    page(['message' => $message]);
});

Flight::start();