-- Bonus B : la base refuse elle-même une réservation CONFIRMEE qui chevauche une autre.
-- Installer :  sqlite3 data/bungalows.sqlite < bonus-declencheur.sql

CREATE TRIGGER IF NOT EXISTS refuser_chevauchement
BEFORE INSERT ON reservation
WHEN NEW.statut = 'CONFIRMEE'
BEGIN
    SELECT RAISE(ABORT, 'CHEVAUCHEMENT')
    WHERE EXISTS (
        SELECT 1 FROM reservation
        WHERE id_bungalow = NEW.id_bungalow
          AND statut = 'CONFIRMEE'
          AND arrivee < NEW.depart
          AND depart > NEW.arrivee
    );
END;

INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                         statut, net, taxe, verse, cree_le)
VALUES (1, 'Client Un', 'un@exemple.mg', '2027-04-10', '2027-04-12', 2, 0,
        'CONFIRMEE', 240000, 8000, 72000, '2026-12-18');
