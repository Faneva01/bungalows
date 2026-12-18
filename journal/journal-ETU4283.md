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
| 1 | 18/12 10h58 | 0 | Projet de départ | `15188c3` |  | |
| 2 | 18/12 11h11 | 0 | Répartition dans `NOTES.md` | `38a96c1` |  | |
| 3 | 18/12 11h55 | 1 | Création de la classe `Disponibilite` | `b27729e` |  | |
| 4 | 18/12 12h24 | 1 | Disponibilité R2 + route `POST /devis` | `9afc02d` | Ylang 14→16 : refus ; Ylang 16→18 : accepté ; Vanille 2→4 mars : refus | Bornes strictes `<` et `>` |
| 5 | 18/12 12h45 | 1 | Fusion de ma branche R2 (PR #2) | `4984dfe` |  | |
| 6 | 18/12 12h49 | 1 | Fusion de la branche de A (PR #1) | `9ce79a5` | Page en erreur | Routes en double |
| 7 | 18/12 13h04 | 1 | Correction de la fusion (V1) | `40011ce` | 15 jeux d'essai : OK | |
| 8 | 18/12 13h19 | 1 | Résolution des conflits V1 | `8ec5e02` | — | |
| 9 | 18/12 13h20 | 1 | Fusion de `develop` dans `main` (PR #3) + tag `niveau-1` | `5806d13` | 15 jeux d'essai : OK | |
| 10 | 18/12 13h49 | 2 | Remise de longue durée (R8) + nombre de séjours terminés (R9) | `fa5e829` | 7 nuits : 10 % ; 14 nuits : 15 % ; faly : 5 séjours ; rakoto : 2 | Email : minuscules, sans espaces |
| 11 | 18/12 13h54 | 2 | Remise de fidélité (R9) + choix de la remise (R10) | `96e009f` | C : longue durée 10 % gardée ; D : fidélité 8 % | Égalité : durée gardée |
| 12 | 18/12 14h04 | 2 | Montant de la remise, taxe (R11), acompte (R12), devis complet | `af85083` | A à H : net, taxe et acompte OK (9/9) | Arrondis avec `intdiv`, sans float |
| 13 | 18/12 14h12 | 2 | Route `POST /devis` : séjour minimal + devis | `f0e385c` | — (attend la classe `Tarif` de A) | |
| 14 | 18/12 14h13 | 2 | Affichage du devis et du détail nuit par nuit | `90b266e` | — (attend la classe `Tarif` de A) | |
| 15 | 18/12 14h45 | 2 | Intégration niveau 2 | `37bd375` | Devis A à H : OK | |
| 16 | 18/12 14h50 | 2 | Fusion dans `main` (PR #7) + tag `niveau-2` | `b36f24d` |  | |
| 17 | 18/12 15h17 | 3 | Classe `Reservation` : transaction + rollback | `760589f` |  | `BEGIN IMMEDIATE` |
| 18 | 18/12 15h24 | 3 | Contrôles + devis dans une fonction | `5585cda` |  | |
| 19 | 18/12 15h26 | 3 | Route `POST /reserver` | `d50eaea` |  | |
| 20 | 18/12 15h35 | 3 | Script `concurrence.php` | `f3b7776` |  | |
| 21 | 18/12 15h39 | 3 | Simulation client 1 et client 2 | `106614c` | Sans verrou : 2 réservations ; avec : 1 | |
| 22 | 18/12 15h41 | 3 | Correction du texte de sortie | `0668a21` |  | |
| 23 | 18/12 16h08 | 3 | Intégration du niveau 3 | `4d70f71` | Annulations et réservation : OK | Bloc en double, `use` et route `/annuler` |
| 24 | 18/12 16h16 | Bonus | Bonus A : prochaine arrivée libre | `9a9c43d` | | |
| 25 | 18/12 16h18 | Bonus | Route `POST /prochaine-date` | `fddf56a` | | |
| 26 | 18/12 16h22 | Bonus | Formulaire de recherche dans la page | `b4358c1` | Vanille 3 nuits dès 27/02 : 08/03 | |
| 27 | 18/12 16h26 | Bonus | Bonus B : déclencheur anti-chevauchement | `11d33e9` | | |
| 28 | 18/12 16h37 | Bonus | INSERT de démonstration du déclencheur | `f7c3d39` | 1er INSERT : accepté | 2e INSERT à ajouter |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `e39f6b1` | Date invalide : afficher seulement ce refus (règle 2.4) | `37bd375` |
| 2 | `54e0458` | R7 à contrôler avec R2, pas avec la validation | `37bd375` |
| 3 | `44a1db0` | Route `POST /annuler/@id` absente après la fusion | `4d70f71` |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` |  5806d13 |
| 2 | `niveau-2` | b36f24d |
| 3 | `niveau-3` | |
