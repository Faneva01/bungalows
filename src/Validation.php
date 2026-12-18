<?php
declare(strict_types=1);

namespace Bungalows;

/** Contrôles d'une demande de séjour qui ne concernent pas les dates. */
final class Validation
{
    /** Places occupées : adultes + enfants/2, arrondi à l'entier supérieur (2 enfants = 1 place). */
    public static function placesOccupees(int $adultes, int $enfants): int
    {
        return $adultes + intdiv($enfants + 1, 2);
    }

    /** R3 : la capacité du bungalow n'est pas dépassée. Retourne la liste des erreurs (vide = OK). */
    public static function capacite(int $adultes, int $enfants, int $capacite): array
    {
        $places = self::placesOccupees($adultes, $enfants);
        if ($places > $capacite) {
            return ["Capacité dépassée : $places place(s) nécessaire(s) pour $adultes adulte(s) et $enfants enfant(s), le bungalow en offre $capacite."];
        }
        return [];
    }

    /** R4 : au moins un adulte. Retourne la liste des erreurs (vide = OK). */
    public static function adultes(int $adultes): array
    {
        return $adultes >= 1 ? [] : ['Il faut au moins un adulte.'];
    }

    /**
     * Validation de la demande : R1 + R4 (durée, adulte) + R3 (capacité) + R7 (séjour minimal).
     * Retourne la liste de tous les refus (vide = demande valide).
     */
    public static function verifier(array $demande, int $capacite, string $jour): array
    {
        $erreursDates = Dates::verificationDates($demande['arrivee'], $demande['depart'], $jour); // R1 + 30 nuits

        // R7 suppose des dates valides et un séjour d'au moins une nuit
        $erreursMinimum = [];
        if (count($erreursDates) === 0) {
            $erreursMinimum = Tarif::verificationSejourMinimal($demande['arrivee'], $demande['depart']);
        }

        return array_merge(
            $erreursDates,
            $erreursMinimum,                                                         // R7
            self::adultes($demande['adultes']),                                      // R4
            self::capacite($demande['adultes'], $demande['enfants'], $capacite)      // R3
        );
    }
}