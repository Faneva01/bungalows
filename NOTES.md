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
- `Validation` (A) : contrôles de la demande qui ne concernent pas les dates : `capacite()` (R3), `adultes()` (R4), et `verifier()` qui regroupe R1, R3 et R4 en une liste d'erreurs.
- `Disponibilite` (B) : lit le bungalow et teste le chevauchement avec les réservations `CONFIRMEE` et les fermetures (R2).
- `public/index.php` : la route `POST /devis` enchaîne les étapes (bungalow existant, validation, disponibilité) et transmet les erreurs à la vue.
 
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
 

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. 
2. 

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
