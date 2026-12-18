# Notes du binôme

**Binôme :**  Jeannie Philberthe RAZAFIARIMANANA (A) et  Fanevasoa Fidèle RATSARAHASIMBOLA(B)
**Groupe / classe :** P-18  B

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 |Validation de la demande (R1, R3, R4) | Disponibilité (R2)|
| 2 | Saisons, week-end, séjour minimal (R5 à R7)| Remises, taxe, acompte (R8 à R12)|
| 3 |Annulation (R13, R14) | Réservation sûre (R9, R15)|

## Architecture choisie
 
Classes créées dans `src/` et rôle de chacune (une ligne par classe).
 
- `Base` (fournie) : ouvre la connexion SQLite (base de l'application ou base en mémoire pour les tests).
- `Dates` (fournie, complétée par A) : lecture et calculs sur les dates `AAAA-MM-JJ`. Ajout de `verificationDates()` (R1 et durée de 30 nuits au plus de R4) et de la constante `NUITS_MAX`.
- `Validation` (A) : contrôles de la demande qui ne concernent pas les dates. Elle contient `capacite()` (R3) et `adultes()` (R4). Sa méthode `verifier()` regroupe R1, R3, R4 et R7 en une liste d'erreurs.
- `Tarif` (A) : calcule le prix d'une nuit. Elle donne la saison (R5), la majoration du week-end (R6), le prix de chaque nuit (`prixNuits()`), le séjour minimal (R7) et `hauteSaison()` (vrai si au moins une nuit est de haute saison, utile pour R9).
- `Annulation` (A) : règles d'annulation. `seuils()` donne les seuils de jours selon la saison de la nuit d'arrivée (R14), `pourcentage()`, `penalite()`, `remboursement()` et `resteDu()` appliquent R13, `calculer()` les enchaîne et `annuler()` enregistre l'annulation (suppression logique, statut `ANNULEE`).
- `Disponibilite` (B) : lit le bungalow et teste le chevauchement avec les réservations `CONFIRMEE` et les fermetures (R2).
- `Paiement` (B) : remises de durée et de fidélité (R8 à R10), taxe de séjour (R11), acompte (R12) et `devis()` qui assemble le tout.
- `Reservation` (B) : vérifie la disponibilité et enregistre la réservation dans une même transaction `BEGIN IMMEDIATE`, avec `ROLLBACK` en cas d'erreur (R15).
- `concurrence.php` (B) : deux connexions sur la même base ; montre la double réservation sans verrou, puis le refus avec `Reservation::reserver()`.
- Bonus (B) : `Disponibilite::prochaineArriveeLibre()` et la route `POST /prochaine-date` (bonus A) ; `bonus-declencheur.sql` (bonus B).
- `public/index.php` : la route `POST /devis` enchaîne les étapes (bungalow, validation, disponibilité, prix, remises) et affiche les refus ou le détail des prix. La route `POST /annuler/@id` appelle `Annulation::annuler()` à la date du jour du formulaire. La route `POST /reserver` (R9, R15) est celle de B.
 
## Cas limites repérés (au moins 5)
 
| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | Date inexistante (`2027-02-30`, `2027-02-29`) ou mal formatée (`2027-1-5`, vide) | Refusée : `Dates::lire()` renvoie `null` | Script PHP (appel de `verificationDates`) et requête `curl`, car le champ `date` du navigateur empêche la saisie |
| 2 | R1 | Arrivée le jour même | Acceptée (écart de 0 jour) ; refusée seulement si l'écart est négatif | Script PHP avec un jour simulé |
| 3 | R1 | Arrivée comparée à la date du jour **du formulaire** (simulation) et non à `date('Y-m-d')` | On passe `jourDuFormulaire()` à la vérification | Test navigateur en changeant « Date du jour (simulation) » |
| 4 | R1 | Départ le même jour que l'arrivée, ou avant | Refusé : il faut au moins une nuit (écart ≥ 1) | Script PHP et test navigateur |
| 5 | R1 | Une des deux dates est invalide | On s'arrête avant de comparer, sinon `ecartJours()` plante | Script PHP (date invalide, aucune exception) |
| 6 | R3 | 1 enfant ou 3 enfants (nombre impair) | `adultes + intdiv(enfants + 1, 2)` : 1 enfant = 1 place, 2 = 1, 3 = 2 (arrondi supérieur sans nombre à virgule) | Script PHP sur 10 combinaisons adultes / enfants / capacité |
| 7 | R4 | Séjour de exactement 30 nuits, puis 31 nuits | 30 acceptées, 31 refusées (`écart > NUITS_MAX`) | Script PHP (10 janv. → 9 févr. accepté, → 10 févr. refusé) |
| 8 | R4 | 0 adulte (ou nombre négatif) | Refusé : au moins 1 adulte | Script PHP |
| 9 | R2 | Départ le jour J et arrivée le jour J | Pas de chevauchement (bornes strictes `<` et `>`) | Relecture du code de `Disponibilite` sur les bornes |
| 10 | R5 | La haute saison de fin d'année passe d'une année à l'autre (15 déc. au 5 janv.) | On la teste en deux morceaux : `>= 12-15` ou `<= 01-05` | Script PHP sur 14 bornes et sur une année complète (85 nuits hautes, 151 moyennes, 129 basses) |
| 11 | R5 | Les bornes des saisons (14 et 15 juillet, 15 et 16 septembre, 30 nov. et 1er déc., 5 et 6 janvier) | Bornes incluses, comme l'énonce la règle | Script PHP, une date de chaque côté de chaque borne |
| 12 | R6 | La nuit du vendredi et celle du samedi | +20 %. Le jour se lit avec `format('N')` (5 et 6) sur la date de la nuit | Script PHP sur des semaines de décembre 2026 et de mars 2027 |
| 13 | R6 | La saison et le week-end se multiplient | Prix = base × saison % × week-end % / 10 000 | Script PHP : Ylang du 17 au 21/12/2026 donne 180 000, 216 000, 216 000, 180 000 Ar, soit 792 000 Ar |
| 14 | R6 | Prix avec un reste de 0,5 | Arrondi vers le haut, en nombres entiers : `intdiv($produit + 5000, 10000)` | Script PHP : 187,5 donne 188 et 3,6 donne 4 |
| 15 | R7 | Nuit du 24 décembre au 1er janvier | Minimum de 5 nuits. Le départ le 1er janvier ne compte pas la nuit du 1er | Script PHP sur 16 cas (nuits du 23, 24, 31 déc. et du 1er, 2, 5, 6 janv.) |
| 16 | R7 | Plusieurs exigences en même temps | La plus forte s'applique : 5 nuits avant 3 nuits avant 1 nuit | Script PHP : 22 → 25 déc. (3 nuits) refusé, 20 → 25 déc. (5 nuits) accepté |
| 17 | R7 | Dates invalides ou départ le même jour que l'arrivée | On ne calcule pas le minimum, car R1 refuse déjà la demande | Script PHP (aucune erreur PHP) |
| 18 | R13 | Annulation exactement sur un seuil (14 jours, puis 13 jours avant l'arrivée) | Le seuil est inclus : 14 jours donne 0 %, 13 jours donne 30 % (`>=`) | Séjour de Faneva (Ylang du 10 au 13/03/2027) annulé le 24/02 (14 j) : pénalité 0 ; le 25/02 (13 j) : 30 % |
| 19 | R13 | Pénalité avec un reste de 0,5 (net 5 à 30 % = 1,5) | Arrondi vers le haut, en nombres entiers : `intdiv($net * $pourcentage + 50, 100)` | Calcul : net 5 à 30 % donne 2, net 5 à 70 % donne 4, net 1 à 30 % donne 0 |
| 20 | R13 | Versé plus petit ou plus grand que la pénalité | `remboursement = max(0, versé − pénalité)` et `reste dû = max(0, pénalité − versé)` : jamais de montant négatif | Faneva (versé 116 000) : le 03/03 pénalité 115 200, remboursement 800 ; le 05/03 pénalité 268 800, reste dû 152 800 |
| 21 | R13 | Arrivée dépassée (séjour en cours) ou départ atteint | Arrivée dépassée : 100 %. Date d'annulation égale ou postérieure au départ : refus (séjour terminé) | Calcul : annulation 2 jours après l'arrivée = 100 % ; annulation le jour du départ = refus |
| 22 | R13 | Réservation inconnue ou déjà annulée | Refus avec un message clair, la ligne n'est pas modifiée une deuxième fois (`WHERE statut = 'CONFIRMEE'`) | Annuler deux fois la même réservation : le second essai est refusé |
| 23 | R14 | Seule la nuit d'arrivée compte pour la saison | Arrivée le 14 juillet (moyenne) : seuils 14, 7, 2. Arrivée le 15 juillet (haute) : seuils 28, 14, 4, même si le séjour sort ensuite de la haute saison | Annulation 13 jours avant : 30 % pour le 14/07/2027, 70 % pour le 15/07/2027 |
| 24 | R14 | Haute saison de fin d'année (15 déc. au 5 janv.) pour l'arrivée | Arrivée le 5 janvier : seuils doublés. Arrivée le 6 janvier : seuils normaux | Calcul sur les arrivées du 14 et 15 décembre, du 5 et 6 janvier |
| 25 | R10 | Remise de durée et de fidélité au même pourcentage | La remise de longue durée est gardée (`>=`) | Exemple C : 10 % de durée gardés, 8 % de fidélité écartés |
| 26 | R12 | Arrivée dans moins de 7 jours | Acompte = net entier | Exemple G : acompte 2 340 000 Ar |
| 27 | R9 | Courriel en majuscules ou avec des espaces | `LOWER(TRIM(email))` en SQL : même client | `  RAKOTO@exemple.mg ` : 2 séjours, remise 5 % |
| 28 | R15 | Réserver deux fois le même séjour | La 2e demande est refusée : vérification et insertion dans la même transaction | Test navigateur et `concurrence.php` |
 

## Table de décision de l'annulation

Les jours se comptent entre la date d'annulation et l'arrivée. Les seuils de la colonne « haute saison » sont ceux de R14 : ils s'appliquent si la **nuit d'arrivée** est de haute saison (coefficient 150).

| Palier | Jours avant l'arrivée, hors haute saison | Jours avant l'arrivée, haute saison | Pénalité (% du net) |
|---|---|---|---|
| 1 | 14 ou plus | 28 ou plus | 0 % |
| 2 | 7 à 13 | 14 à 27 | 30 % |
| 3 | 2 à 6 | 4 à 13 | 70 % |
| 4 | 0 ou 1, ou arrivée dépassée | 0 à 3, ou arrivée dépassée | 100 % |

Ensuite : pénalité = net × pourcentage, arrondie à l'ariary le plus proche (0,5 vers le haut) ; remboursement = max(0, versé − pénalité) ; reste dû = max(0, pénalité − versé). Refus si la réservation est inconnue, déjà annulée, ou si la date d'annulation est égale ou postérieure au départ.

Exemple de haute saison (Vanille du 10 au 15/08/2027, net 1 458 000, versé 438 000) : annulation le 13/07 (28 jours) = 0 % ; le 28/07 (13 jours) = 70 % = 1 020 600 ; le 06/08 (4 jours) = 70 % ; le 07/08 (3 jours) = 100 % = 1 458 000.

## Réponses aux questions

1. Deux séjours se chevauchent si l'arrivée du premier est strictement avant le départ du second **et** le départ du premier strictement après l'arrivée du second : `arrivee1 < depart2 ET depart1 > arrivee2`. Sur le tableau : 10→14 et 14→16 donne `10 < 16` et `14 > 14` faux, donc pas de chevauchement. Les trois autres cas donnent deux comparaisons vraies.
2. Le client qui part le jour J libère le bungalow le matin, et celui qui arrive le jour J occupe la nuit du soir : il n'y a aucune nuit en commun. Exemple réel : dans un hôtel, un client quitte la chambre à 10 h et un autre y entre à 14 h le même jour. Refuser cette arrivée laisserait des bungalows vides pour rien.
3. « Non applicable » (R9) : la remise de fidélité n'existe pas du tout quand une nuit est de haute saison, on ne la calcule même pas (exemple E). « Non cumulable » (R10) : la remise existe et est calculée, mais on ne garde que la plus forte (exemple C : 10 % de durée gardés, 8 % de fidélité écartés).
4. La taxe est comptée sur les 7 premières nuits seulement : 2 adultes × 7 nuits × 2 000 Ar = 28 000 Ar, même pour 14 nuits.
5. La saison qui compte est celle de la nuit d'arrivée (R14). Le 14 juillet est de saison moyenne : le seuil du palier à 30 % est 7 jours, et 13 jours donne 30 %. Le 15 juillet est de haute saison : les seuils sont doublés, 13 jours est sous le seuil de 14 jours, donc le palier est à 70 %.
6. Un `DELETE` effacerait la trace de l'annulation. Informations perdues : la pénalité retenue et le remboursement (la gérante ne saurait plus ce qu'elle a encaissé ou rendu), et la date d'annulation (impossible de justifier le calcul au client). On perdrait aussi l'historique du client (nom, courriel, séjour demandé).
7. Séquence : le client 1 vérifie que le bungalow est libre (oui) ; le client 2 vérifie aussi (oui, car le client 1 n'a pas encore écrit) ; le client 1 insère sa réservation ; le client 2 insère la sienne : double réservation. `BEGIN IMMEDIATE` prend le verrou d'écriture dès le début de la transaction : le client 2 doit attendre (ou échoue avec « base occupée ») tant que le client 1 n'a pas fait `COMMIT`. Quand il passe, sa vérification voit la réservation du client 1 et refuse.

**Question bonus.** Non, les deux se complètent. Le déclencheur protège la base contre tout `INSERT`, même écrit à la main. `BEGIN IMMEDIATE` garde la vérification et l'insertion ensemble : l'application refuse proprement (« bungalow occupé ») au lieu d'afficher une erreur SQL.

## Bogue le plus instructif

Symptôme : après avoir réuni mon code et celui de B, la page affichait une erreur 500 dès qu'une demande était valide (`POST /devis`), alors que les refus s'affichaient bien.
Cause : la route faisait `array_merge($erreurs, Tarif::sejourMinimal(...))`, or `sejourMinimal()` renvoie un entier, pas une liste d'erreurs. De plus, le `use Bungalows\Paiement;` manquait et les méthodes `Tarif::prixNuits()` et `Tarif::hauteSaison()` n'existaient pas encore.
Correction : suppression de l'appel (R7 est déjà contrôlé par `Validation::verifier()`), ajout du `use` et des deux méthodes dans `Tarif.php`.
Leçon : lire la ligne de l'erreur dans le journal du serveur, et vérifier le type retourné avant de l'utiliser.