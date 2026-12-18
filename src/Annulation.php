<?php
declare(strict_types=1);

namespace Bungalows;

/** Règles d'annulation (niveau 3, R13). */
final class Annulation
{
    /**
     * Seuils de jours avant l'arrivée, du plus grand au plus petit :
     *  - à partir de SEUILS[0] jours : palier 0 % ;
     *  - à partir de SEUILS[1] : palier 30 % ;
     *  - à partir de SEUILS[2] : palier 70 % ;
     *  - en dessous : 100 %.
     */
    public const SEUILS = [14, 7, 2];

    /** R13 : nombre de jours entre la date d'annulation et l'arrivée (négatif si l'arrivée est dépassée). */
    public static function joursAvant(string $dateAnnulation, string $arrivee): int
    {
        return Dates::ecartJours($dateAnnulation, $arrivee);
    }

    /**
     * R13 : pourcentage de pénalité selon les jours avant l'arrivée.
     *  jours >= seuils[0] : 0 % ; >= seuils[1] : 30 % ; >= seuils[2] : 70 % ; sinon 100 %
     *  (y compris arrivée dépassée, jours négatifs).
     */
    public static function pourcentage(int $joursAvant, array $seuils = self::SEUILS): int
    {
        if ($joursAvant >= $seuils[0]) {
            return 0;
        }
        if ($joursAvant >= $seuils[1]) {
            return 30;
        }
        if ($joursAvant >= $seuils[2]) {
            return 70;
        }
        return 100;
    }

    /** R13 : pénalité en pourcentage du NET, arrondie à l'ariary le plus proche (0,5 vers le haut), en entiers. */
    public static function penalite(int $net, int $pourcentage): int
    {
        return intdiv($net * $pourcentage + 50, 100);
    }

    /** R13 : remboursement = max(0, versé − pénalité). */
    public static function remboursement(int $verse, int $penalite): int
    {
        return max(0, $verse - $penalite);
    }

    /** R13 : reste dû = max(0, pénalité − versé). */
    public static function resteDu(int $verse, int $penalite): int
    {
        return max(0, $penalite - $verse);
    }

    /**
     * R13 : calcul complet d'une annulation (sans accès à la base).
     * Retourne : jours, pourcentage, penalite, remboursement, reste_du.
     */
    public static function calculer(string $arrivee, int $net, int $verse, string $dateAnnulation): array
    {
        $jours = self::joursAvant($dateAnnulation, $arrivee);
        $pourcentage = self::pourcentage($jours);
        $penalite = self::penalite($net, $pourcentage);

        return [
            'jours' => $jours,
            'pourcentage' => $pourcentage,
            'penalite' => $penalite,
            'remboursement' => self::remboursement($verse, $penalite),
            'reste_du' => self::resteDu($verse, $penalite),
        ];
    }
}