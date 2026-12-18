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
     * Validation de la demande : R1 + R4 (durée, adulte) + R3 (capacité).
     * Retourne la liste de tous les refus (vide = demande valide).
     * Le séjour minimal (R7) est contrôlé dans la route, avec la disponibilité (règle 2.4).
     */
    public static function verifier(array $demande, int $capacite, string $jour): array
    {
        $erreursDates = Dates::verificationDates($demande['arrivee'], $demande['depart'], $jour); // R1 + 30 nuits

        // Règle 2.4 : si une date est invalide, seul ce refus s'affiche
        if (Dates::lire($demande['arrivee']) === null || Dates::lire($demande['depart']) === null) {
            return $erreursDates;
        }

        return array_merge(
            $erreursDates,
            self::adultes($demande['adultes']),                                      // R4
            self::capacite($demande['adultes'], $demande['enfants'], $capacite)      // R3
        );
    }
}