<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use Throwable;

final class Reservation
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Enregistre la réservation avec l'acompte comme somme versée.
     * Retourne le numéro de la réservation, ou null si le bungalow est pris
     */
    public function reserver(array $demande, array $devis, string $jour): ?int
    {
        // Verrou d'écriture dès le début : un autre client attend que l'on ait fini.
        $this->db->exec('BEGIN IMMEDIATE');

        try {
            $disponibilite = new Disponibilite($this->db);
            $libre = $disponibilite->estDisponible($demande['id_bungalow'], $demande['arrivee'], $demande['depart']);

            if ($libre === false) {
                $this->db->exec('ROLLBACK');
                return null;
            }

            $sql = "INSERT INTO reservation
                      (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                       statut, net, taxe, verse, cree_le)
                    VALUES (?, ?, ?, ?, ?, ?, ?, 'CONFIRMEE', ?, ?, ?, ?)";
            $requete = $this->db->prepare($sql);
            $requete->execute([
                $demande['id_bungalow'],
                $demande['nom_client'],
                $demande['email'],
                $demande['arrivee'],
                $demande['depart'],
                $demande['adultes'],
                $demande['enfants'],
                $devis['net'],
                $devis['taxe'],
                $devis['acompte'],   // l'acompte est considéré comme versé
                $jour,
            ]);
            $id = (int) $this->db->lastInsertId();

            $this->db->exec('COMMIT');
            return $id;
        } catch (Throwable $e) {
            // Toute erreur : on annule la transaction, puis on laisse passer l'erreur
            $this->db->exec('ROLLBACK');
            throw $e;
        }
    }
}