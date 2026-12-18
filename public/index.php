<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\Disponibilite;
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

Flight::route('GET /', fn () => page());

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /devis          calcule et affiche le devis, ou les refus
Flight::route('POST /devis', function () {
    $demande = demande();
    $jour = jourDuFormulaire();
    $disponibilite = new Disponibilite(Base::ouvrir());

    // 1. Le bungalow doit exister
    $bungalow = $disponibilite->trouverBungalow($demande['id_bungalow']);
    if ($bungalow === null) {
        $resultat = ['erreurs' => ["Ce bungalow n'existe pas."], 'reservable' => false];
        page(['saisie' => $demande, 'resultat' => $resultat]);
        return;
    }

    // 2. Validation de la demande (R1, R3, R4, R7)
    $erreurs = Validation::verifier($demande, (int) $bungalow['capacite'], $jour);

    // 3. Disponibilité (R2) : seulement si la demande est valide
    if (count($erreurs) === 0) {
        $libre = $disponibilite->estDisponible($demande['id_bungalow'], $demande['arrivee'], $demande['depart']);
        if ($libre === false) {
            $erreurs[] = "Le bungalow " . $bungalow['nom'] . " n'est pas disponible du "
                . $demande['arrivee'] . " au " . $demande['depart'] . " (déjà réservé ou fermé).";
        }
    }

    // 4. Affichage : les refus, ou le détail des nuits (R5, R6)
    if (count($erreurs) > 0) {
        $resultat = ['erreurs' => $erreurs, 'reservable' => false];
        page(['saisie' => $demande, 'resultat' => $resultat]);
    } else {
        $detail = Tarif::detailNuits((int) $bungalow['prix_base'], $demande['arrivee'], $demande['depart']);
        $total = array_sum(array_column($detail, 1));
        $lignes = [
            ['Nombre de nuits', count($detail) . ' nuit(s)'],
            ['Total des nuits', $total],
        ];
        $resultat = ['lignes' => $lignes, 'detail' => $detail, 'reservable' => false];
        $message = ['type' => 'ok', 'texte' => 'Demande acceptable : le bungalow ' . $bungalow['nom'] . ' est libre.'];
        page(['saisie' => $demande, 'resultat' => $resultat, 'message' => $message]);
    }
});

//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation

Flight::start();