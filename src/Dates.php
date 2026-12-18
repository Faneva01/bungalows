<?php
declare(strict_types=1);

namespace Bungalows;

use DateTimeImmutable;

/**
 * Outils de dates fournis aux étudiants. Toutes les dates sont des chaînes « AAAA-MM-JJ ».
 */
final class Dates
{
    /** R4 : durée maximale d'un séjour, en nuits. */
    public const NUITS_MAX = 30;

    /** Retourne la date, ou null si le texte n'est pas une vraie date (ex. 2027-02-30). */
    public static function lire(string $texte): ?DateTimeImmutable
    {
        $d = DateTimeImmutable::createFromFormat('!Y-m-d', $texte);
        if ($d === false || $d->format('Y-m-d') !== $texte) {
            return null;
        }
        return $d;
    }

    /** Nombre de jours de $de à $a (négatif si $a est avant $de). */
    public static function ecartJours(string $de, string $a): int
    {
        return (int) self::lire($de)->diff(self::lire($a))->format('%r%a');
    }

    /** Ajoute (ou retire) des jours à une date. */
    public static function ajouter(string $date, int $jours): string
    {
        return self::lire($date)->modify(($jours >= 0 ? '+' : '') . $jours . ' day')->format('Y-m-d');
    }

    /**
     * Liste des nuits d'un séjour : de l'arrivée (incluse) au départ (exclu).
     * nuits('2027-01-10', '2027-01-12') donne ['2027-01-10', '2027-01-11'].
     */
    public static function nuits(string $arrivee, string $depart): array
    {
        $liste = [];
        for ($n = $arrivee; $n < $depart; $n = self::ajouter($n, 1)) {
            $liste[] = $n;
        }
        return $liste;
    }

    /**
     * R1 : contrôle des dates d'une demande. Retourne la liste des erreurs (vide = dates valides).
     * $jour est la date du jour du formulaire (simulation), pas forcément la vraie date.
     */
    public static function verificationDates(string $arrivee, string $depart, string $jour): array
    {
        $erreurs = [];
        $arriveeOk = self::lire($arrivee) !== null;
        $departOk = self::lire($depart) !== null;

        if (!$arriveeOk) {
            $erreurs[] = "La date d'arrivée n'est pas une vraie date (format AAAA-MM-JJ attendu).";
        }
        if (!$departOk) {
            $erreurs[] = "La date de départ n'est pas une vraie date (format AAAA-MM-JJ attendu).";
        }
        if (!$arriveeOk || !$departOk) {
            return $erreurs; // inutile de comparer des dates invalides
        }

        // Arriver le jour même est permis : écart 0 accepté, négatif refusé.
        if (self::lire($jour) !== null && self::ecartJours($jour, $arrivee) < 0) {
            $erreurs[] = "La date d'arrivée est dans le passé.";
        }
        // Départ strictement après l'arrivée : au moins une nuit.
        if (self::ecartJours($arrivee, $depart) < 1) {
            $erreurs[] = "Le départ doit être strictement après l'arrivée.";
        }
        // R4 : 30 nuits au plus.
        if (self::ecartJours($arrivee, $depart) > self::NUITS_MAX) {
            $erreurs[] = 'Un séjour dure ' . self::NUITS_MAX . ' nuits au plus.';
        }
        return $erreurs;
    }
}