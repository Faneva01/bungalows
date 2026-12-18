# Journal de bord individuel

**Nom et prénom :** RATSARAHASIMBOLA Fanevasoa Fidèle
**Numéro étudiant :** ETU004283
**Binôme avec :** RAZAFIARIMANANA Jeannie Philberthe (ETU4279)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 10h58 | 0 | Projet de départ | `15188c3` | — | |
| 2 | 18/12 11h11 | 0 | Répartition dans `NOTES.md` | `38a96c1` | — | |
| 3 | 18/12 11h55 | 1 | Création de la classe `Disponibilite` | `b27729e` | — | |
| 4 | 18/12 12h24 | 1 | Disponibilité R2 + route `POST /devis` | `9afc02d` | Ylang 14→16 : refus ; Ylang 16→18 : accepté ; Vanille 2→4 mars : refus | Bornes strictes `<` et `>` |
| 5 | 18/12 12h45 | 1 | Fusion de ma branche R2 (PR #2) | `4984dfe` | — | |
| 6 | 18/12 12h49 | 1 | Fusion de la branche de A (PR #1) | `9ce79a5` | Page en erreur | Routes en double |
| 7 | 18/12 13h04 | 1 | Correction de la fusion (V1) | `40011ce` | 15 jeux d'essai : OK | |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `e39f6b1` | Date invalide : afficher seulement ce refus (règle 2.4) | À faire |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |
