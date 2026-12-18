<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/**
 * Niveau 2, partie B : remises (R8, R9, R10), taxe de séjour (R11), acompte (R12).
 * Tous les montants sont des entiers en ariary.
 */
final class Paiement
{
    /**remise de longue durée, en %. */
    public static function remiseDuree(int $nbNuits): int
    {
        if ($nbNuits >= 14) {
            return 15;
        }
        if ($nbNuits >= 7) {
            return 10;
        }
        return 0;
    }

    /** nombre de séjours terminés du client (CONFIRMEE, départ <= date du jour). */
    public static function sejoursTermines(PDO $db, string $email, string $jour): int
    {
        $sql = "SELECT COUNT(*) FROM reservation
                WHERE LOWER(TRIM(email)) = ?
                  AND statut = 'CONFIRMEE'
                  AND depart <= ?";
        $requete = $db->prepare($sql);
        $requete->execute([strtolower(trim($email)), $jour]);
        return (int) $requete->fetchColumn();
    }

    /** remise de fidélité, en %. Pas de remise si une nuit est en haute saison. */
    public static function remiseFidelite(int $nbSejours, bool $hauteSaison): int
    {
        if ($hauteSaison) {
            return 0;
        }
        if ($nbSejours >= 5) {
            return 8;
        }
        if ($nbSejours >= 2) {
            return 5;
        }
        return 0;
    }

    /**
     * on garde la remise la plus forte 
     * En cas d'égalité, la remise de longue durée est gardée.
     * Retourne ['type' => ..., 'pourcentage' => ...].
     */
    public static function choisirRemise(int $pourcentageDuree, int $pourcentageFidelite): array
    {
        if ($pourcentageDuree === 0 && $pourcentageFidelite === 0) {
            return ['type' => 'aucune', 'pourcentage' => 0];
        }
        if ($pourcentageDuree >= $pourcentageFidelite) {
            return ['type' => 'longue durée', 'pourcentage' => $pourcentageDuree];
        }
        return ['type' => 'fidélité', 'pourcentage' => $pourcentageFidelite];
    }


    /** Montant de la remise, arrondi à l'ariary */
    public static function montantRemise(int $sousTotal, int $pourcentage): int
    {
        return intdiv($sousTotal * $pourcentage + 50, 100);
    }

    /**2 000 Ar par adulte et par nuit, sur les 7 premières nuits*/
    public static function taxe(int $adultes, int $nbNuits): int
    {
        $nuitsTaxees = min($nbNuits, 7);
        return 2000 * $adultes * $nuitsTaxees;
    }

    public static function acompte(int $net, string $arrivee, string $jour): int
    {
        if (Dates::ecartJours($jour, $arrivee) < 7) {
            return $net;
        }
        // 30 % du net en « centièmes d'ariary », puis arrondi au millier supérieur
        $milliers = intdiv($net * 30 + 99999, 100000);
        $acompte = $milliers * 1000;
        return min($acompte, $net);
    }

    public static function devis(PDO $db, array $demande, array $prixNuits, bool $hauteSaison, string $jour): array
    {
        $nbNuits = count($prixNuits);
        $sousTotal = array_sum($prixNuits);

        $nbSejours = self::sejoursTermines($db, $demande['email'], $jour);
        $remise = self::choisirRemise(
            self::remiseDuree($nbNuits),
            self::remiseFidelite($nbSejours, $hauteSaison)
        );
        $montantRemise = self::montantRemise($sousTotal, $remise['pourcentage']);

        $net = $sousTotal - $montantRemise;
        $taxe = self::taxe($demande['adultes'], $nbNuits);
        $total = $net + $taxe;
        $acompte = self::acompte($net, $demande['arrivee'], $jour);

        return [
            'nuits' => $nbNuits,
            'sous_total' => $sousTotal,
            'remise_type' => $remise['type'],
            'remise_pourcentage' => $remise['pourcentage'],
            'remise' => $montantRemise,
            'net' => $net,
            'taxe' => $taxe,
            'total' => $total,
            'acompte' => $acompte,
        ];
    }

}