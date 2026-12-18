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
}