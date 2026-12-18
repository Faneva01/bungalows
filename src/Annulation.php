<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Règles d'annulation (niveau 3, R13 et R14). */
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

    /**
     * R14 : la saison qui compte est celle de la NUIT D'ARRIVÉE, pas celle du reste du séjour.
     * Retourne true si cette nuit est de haute saison (coefficient 150).
     */
    public static function arriveeHauteSaison(string $arrivee): bool
    {
        return Tarif::saison($arrivee) === Tarif::HAUTE;
    }

    /**
     * R14 : seuils de jours applicables à une réservation.
     * Hors haute saison : [14, 7, 2]. Si la nuit d'arrivée est de haute saison, ils sont doublés : [28, 14, 4].
     */
    public static function seuils(string $arrivee): array
    {
        $facteur = self::arriveeHauteSaison($arrivee) ? 2 : 1;
        return array_map(fn (int $seuil): int => $seuil * $facteur, self::SEUILS);
    }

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
     * R13 + R14 : calcul complet d'une annulation (sans accès à la base).
     * Retourne : jours, pourcentage, penalite, remboursement, reste_du.
     */
    public static function calculer(string $arrivee, int $net, int $verse, string $dateAnnulation): array
    {
        $jours = self::joursAvant($dateAnnulation, $arrivee);
        $pourcentage = self::pourcentage($jours, self::seuils($arrivee)); // R14 : seuils selon la saison d'arrivée
        $penalite = self::penalite($net, $pourcentage);

        return [
            'jours' => $jours,
            'pourcentage' => $pourcentage,
            'penalite' => $penalite,
            'remboursement' => self::remboursement($verse, $penalite),
            'reste_du' => self::resteDu($verse, $penalite),
        ];
    }

    /**
     * Annule une réservation (suppression logique) à la date du jour du formulaire.
     * Refus : date invalide, réservation inconnue, déjà annulée, séjour terminé (date >= départ).
     * Retourne ['ok' => bool, 'texte' => message affiché dans la page].
     */
    public static function annuler(PDO $db, int $id, string $dateAnnulation): array
    {
        if (Dates::lire($dateAnnulation) === null) {
            return ['ok' => false, 'texte' => "La date d'annulation n'est pas une vraie date."];
        }

        $requete = $db->prepare('SELECT * FROM reservation WHERE id = ?');
        $requete->execute([$id]);
        $reservation = $requete->fetch();

        if ($reservation === false) {
            return ['ok' => false, 'texte' => "Réservation inconnue."];
        }
        if ($reservation['statut'] === 'ANNULEE') {
            return ['ok' => false, 'texte' => "La réservation n° $id est déjà annulée."];
        }
        if ($dateAnnulation >= $reservation['depart']) {
            return ['ok' => false, 'texte' => "La réservation n° $id ne peut plus être annulée : le séjour est terminé."];
        }

        $calcul = self::calculer($reservation['arrivee'], (int) $reservation['net'], (int) $reservation['verse'], $dateAnnulation);

        $maj = $db->prepare(
            "UPDATE reservation
             SET statut = 'ANNULEE', penalite = ?, remboursement = ?, annulee_le = ?
             WHERE id = ? AND statut = 'CONFIRMEE'"
        );
        $maj->execute([$calcul['penalite'], $calcul['remboursement'], $dateAnnulation, $id]);

        $ar = fn (int $montant): string => number_format($montant, 0, ',', ' ') . ' Ar';
        $texte = "Réservation n° $id annulée ({$calcul['jours']} jour(s) avant l'arrivée) : pénalité "
            . $calcul['pourcentage'] . ' % = ' . $ar($calcul['penalite'])
            . ', remboursement ' . $ar($calcul['remboursement'])
            . ', reste dû ' . $ar($calcul['reste_du']) . '.';

        return ['ok' => true, 'texte' => $texte];
    }
}