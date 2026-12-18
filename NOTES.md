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
- `Tarif` (A) : calcule le prix d'une nuit. Elle donne la saison (R5), la majoration du week-end (R6), le prix de chaque nuit et le séjour minimal (R7).
- `Disponibilite` (B) : lit le bungalow et teste le chevauchement avec les réservations `CONFIRMEE` et les fermetures (R2).
- `public/index.php` : la route `POST /devis` enchaîne les étapes. Elle vérifie le bungalow, valide la demande, teste la disponibilité, puis affiche les refus ou le détail des prix.
 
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
 

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. 
2. 

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
