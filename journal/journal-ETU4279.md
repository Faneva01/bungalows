# Journal de bord individuel

**Nom et prénom :** RAZAFIARIMANANA Jeannie Philberthe
**Numéro étudiant :** ETU4279
**Binôme avec :** RATSARAHASIMBOLA Fanevasoa Fidèle (ETU4283)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | *(exemple)* 18/12 10h50 | 1 | Contrôle de capacité (R3) | `a1b2c3d` | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
| 1 | 18/12 12h01 | 1 | Vérification du format de la date ainsi de sa cohérence | `e863fa4` | Date d'arrivée 09/12 inférieur à la date du jour: refus, date de depart 12/12 inferieur à la date d'arrivée: refus | oubli de la date du jour comme date d'arrivée |
| 2 | 18/12 12h29 | 1 | Contrôle de la capacité de place| `16bc425` | Tester 2 adultes et 2 enfants pour Ylang: refus| |
| 3 | 18/12 12h40 | 1 | Controle de sejour: un séjour de plus de 30 nuits ou sans adulte est maintenant refusé | `735861e` |Tester 0 adulte: refus; tester un sejour plus de 30j: refus | |
| 4 | 18/12 13h39 | 2 |Calcul de la saison de chaque nuit| `57421b1` | Séjour du 13/12 au 17/12/2026, jour au 01/12 : nuits du 13 et 14 en BASSE (100 %), nuits du 15 et 16 en HAUTE (150 %) | Haute saison de fin d'année à cheval sur deux années (15/12 au 05/01) : testée en deux morceaux |
| 5 | 18/12 14h01 | 2 | Majoration de 20 % des nuits du vendredi et du samedi, et prix d'une nuit (base × saison % × week-end % / 10 000) | `d36d62b` | Ylang du 17 au 21/12/2026, jour au 01/12 : 180 000, 216 000, 216 000 et 180 000 Ar, soit 792 000 Ar au total | |
| 6 | 18/12 14h25 | 2 | Séjour minimal : 5 nuits autour du 24/12 au 01/01, 3 nuits en haute saison, sinon 1 nuit | `a1b2c3d` | Ylang du 24 au 26/12/2026 refusé (2 nuits au lieu de 5), Vanille du 20 au 25/12/2026 accepté | |
| 7 | 18/12 15h00 | 3 | Pénalité d'annulation (R13) : 0 %, 30 %, 70 % ou 100 % du net selon les jours avant l'arrivée, arrondie à l'ariary, remboursement et reste dû | `801eecf` | Faneva (Ylang du 10 au 13/03/2027, net 384 000, versé 116 000) annulée le 24/02 : pénalité 0, remboursement 116 000. Le 03/03 : 115 200, remboursement 800. Le 05/03 : 268 800, reste dû 152 800 | Seuils normaux seulement, la haute saison (R14) sera ajoutée ensuite |
| 8 | 18/12 15h33 | 3 | Seuils d'annulation doublés (28, 14 et 4 jours) si la nuit d'arrivée est de haute saison (R14) | `a1b2c3d` | Vanille du 10 au 15/08/2027 (net 1 458 000, versé 438 000) annulée le 13/07 : pénalité 0, remboursement 438 000. Le 28/07 : 70 % = 1 020 600, reste dû 582 600. Le 06/08 : 70 %, reste dû 582 600. Le 07/08 : 100 % = 1 458 000, reste dû 1 020 000 | Seule la nuit d'arrivée compte, pas le reste du séjour |

## Relectures croisées 

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | 9afc02d | trouverBungalow peut remplacer ma requête SELECT capacite dans la route, ce qui évite de dupliquer le code | |
| 2 | 37bd375 | R8 à R12 corrects (acomptes et taxes des exemples A à H recalculés). Documenter que $hauteSaison vaut true si au moins une nuit est en haute saison, et ajouter un commentaire sur acompte() | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | 5806d13 |
| 2 | `niveau-2` | b36f24d |
| 3 | `niveau-3` | |
