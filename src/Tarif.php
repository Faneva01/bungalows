<?php
declare(strict_types=1);

namespace Bungalows;

/** Calcul du prix d'une nuit (niveau 2). */
final class Tarif
{
    public const HAUTE = 'HAUTE';
    public const MOYENNE = 'MOYENNE';
    public const BASSE = 'BASSE';

    /**
     * R5 : saison d'une nuit, selon sa date « AAAA-MM-JJ ». Bornes incluses.
     *  haute   : 15 juillet → 15 septembre, 15 décembre → 5 janvier
     *  moyenne : 1er mai → 14 juillet, 16 septembre → 30 novembre
     *  basse   : le reste (6 janvier → 30 avril, 1er → 14 décembre)
     */
    public static function saison(string $nuit): string
    {
        $md = Dates::lire($nuit)->format('m-d'); // « mois-jour », comparable comme du texte

        if (($md >= '07-15' && $md <= '09-15') || $md >= '12-15' || $md <= '01-05') {
            return self::HAUTE;
        }
        if (($md >= '05-01' && $md <= '07-14') || ($md >= '09-16' && $md <= '11-30')) {
            return self::MOYENNE;
        }
        return self::BASSE;
    }

    /** Pourcentage de la saison : 150, 120 ou 100. */
    public static function pourcentageSaison(string $nuit): int
    {
        return match (self::saison($nuit)) {
            self::HAUTE => 150,
            self::MOYENNE => 120,
            default => 100,
        };
    }
}