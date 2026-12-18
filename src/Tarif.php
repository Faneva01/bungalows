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

    /** R6 : pourcentage week-end d'une nuit : 120 pour le vendredi et le samedi, sinon 100. */
    public static function pourcentageWeekend(string $nuit): int
    {
        $jour = (int) Dates::lire($nuit)->format('N'); // 1 = lundi ... 5 = vendredi, 6 = samedi, 7 = dimanche
        return ($jour === 5 || $jour === 6) ? 120 : 100;
    }

    /**
     * R5 + R6 : prix d'une nuit = base × saison% × week-end% / 10 000,
     * arrondi à l'ariary le plus proche (0,5 vers le haut), en entiers pour éviter les erreurs de virgule.
     */
    public static function prixNuit(int $prixBase, string $nuit): int
    {
        $produit = $prixBase * self::pourcentageSaison($nuit) * self::pourcentageWeekend($nuit);
        return intdiv($produit + 5000, 10000);
    }

    /** Détail nuit par nuit d'un séjour : [[nuit, prix], ...] (format attendu par la vue). */
    public static function detailNuits(int $prixBase, string $arrivee, string $depart): array
    {
        $detail = [];
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $detail[] = [$nuit, self::prixNuit($prixBase, $nuit)];
        }
        return $detail;
    }

    /** Prix de chaque nuit d'un séjour, sous la forme [nuit => prix] (ex. ['2027-01-10' => 120000, ...]). */
    public static function prixNuits(int $prixBase, string $arrivee, string $depart): array
    {
        $prix = [];
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $prix[$nuit] = self::prixNuit($prixBase, $nuit);
        }
        return $prix;
    }

    /** R9 : true si au moins une nuit du séjour est de haute saison (pas de remise de fidélité alors). */
    public static function hauteSaison(string $arrivee, string $depart): bool
    {
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            if (self::saison($nuit) === self::HAUTE) {
                return true;
            }
        }
        return false;
    }

    /**
     * R7 : nombre minimal de nuits d'un séjour. L'exigence la plus forte s'applique.
     *  5 nuits si une nuit tombe du 24 décembre au 1er janvier (inclus) ;
     *  sinon 3 nuits si une nuit est de haute saison ;
     *  sinon 1 nuit.
     */
    public static function sejourMinimal(string $arrivee, string $depart): int
    {
        $minimum = 1;
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $md = substr($nuit, 5); // « mois-jour »
            if ($md >= '12-24' || $md <= '01-01') {
                return 5; // c'est le maximum possible : inutile de continuer
            }
            if (self::saison($nuit) === self::HAUTE) {
                $minimum = 3;
            }
        }
        return $minimum;
    }

    /** R7 : refuse un séjour plus court que le minimum. Retourne la liste des erreurs (vide = OK). */
    public static function verificationSejourMinimal(string $arrivee, string $depart): array
    {
        $minimum = self::sejourMinimal($arrivee, $depart);
        $nuits = Dates::ecartJours($arrivee, $depart);
        if ($nuits < $minimum) {
            return ["Séjour minimal de $minimum nuit(s) pour ces dates : $nuits nuit(s) demandée(s)."];
        }
        return [];
    }
}