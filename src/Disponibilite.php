<?php 
declare(strict_types=1);

namespace Bungalows;
use PDO;

final class Disponibilite {
    public function __construct(private PDO $db){

    }
    /*retourne le bungalow */
    public function trouverBungalow(int $id): ?array
    {
        $requete = $this->db->prepare("SELECT * FROM bungalow WHERE id = ?");
        $requete->execute([$id]);
        $bungalow = $requete->fetch();

        if ($bungalow === false) {
            return null;
        }
        return $bungalow;
    }
    
    /* Nombre de reservations confirmés */
    public function compterReservations(int $idBungalow, string $arrivee, string $depart, int $idIgnore = 0): int
    {
        $sql = "SELECT COUNT(*) FROM reservation
                WHERE id_bungalow = ?
                  AND statut = 'CONFIRMEE'
                  AND arrivee < ?
                  AND depart > ?
                  AND id != ?";
        $requete = $this->db->prepare($sql);
        $requete->execute([$idBungalow, $depart, $arrivee, $idIgnore]);
        return (int) $requete->fetchColumn();
    }

    /*Nombre de fermetures de bungalow */
    public function compterFermetures(int $idBungalow, string $arrivee, string $depart): int
    {
        $sql = "SELECT COUNT(*) FROM fermeture
                WHERE id_bungalow = ?
                  AND debut < ?
                  AND fin > ?";
        $requete = $this->db->prepare($sql);
        $requete->execute([$idBungalow, $depart, $arrivee]);
        return (int) $requete->fetchColumn();
    }

    /*Verifier si Bungalow dispo */
    public function estDisponible(int $idBungalow, string $arrivee, string $depart, int $idIgnore = 0): bool
    {
        $nbReservations = $this->compterReservations($idBungalow, $arrivee, $depart, $idIgnore);
        $nbFermetures = $this->compterFermetures($idBungalow, $arrivee, $depart);

        if ($nbReservations + $nbFermetures > 0) {
            return false;
        }
        return true;
    }

    /* Bonus A: première date d'arrivée, à partir de $debut, pour $nbNuits nuits consécutives libres.
     * On essaie chaque date pendant un an. Retourne la date, ou null si aucune.
     */
    public function prochaineArriveeLibre(int $idBungalow, int $nbNuits, string $debut): ?string
    {
        for ($i = 0; $i <= 365; $i++) {
            $arrivee = Dates::ajouter($debut, $i);
            $depart = Dates::ajouter($arrivee, $nbNuits);

            if ($this->estDisponible($idBungalow, $arrivee, $depart)) {
                return $arrivee;
            }
        }
        return null;
    }

    
}

