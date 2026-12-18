# Journal d'usage de l'IA individuel

**Nom et prénom :** RATSARAHASIMBOLA Fanevasoa Fidèle
**Numéro étudiant :** ETU004283
**Binôme avec :** RAZAFIARIMANANA Jeannie Philberthe (ETU4279)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 18/12 matin | Claude , Google AI | Niveau 1 : Correction des fonctions sur `Disponibilite` et de `POST /devis`, aide pour corriger la fusion avec A | Gardée | logiques et syntaxes | 15 jeux d'essai du niveau 1 : OK | `9afc02d`, `40011ce` |
| 2 | 18/12 après-midi | Claude et Chatgpt| Niveau 2 : verification `Paiement`  et suite de `POST /devis` | Gardée | Arrangement du code et les requêtes | Devis A à H : net, taxe, acompte OK | `fa5e829`, `af85083`, `90b266e` |
| 3 | 18/12 après-midi | Claude | Niveau 3 : Amelioration sur `Reservation`, `POST /reserver`, syntaxe pour `concurrence.php` | Gardée | Requetes et otpimisations fonctions | `concurrence.php` : 2 puis 1 réservation | `760589f`, `d50eaea`, `106614c` |
| 4 | 18/12 16h | Claude | Niveau 3 : erreurs après la fusion | Gardée | | Tous les jeux d'essai du TP : OK | `4d70f71` |
| 5 | 18/12 16h | Claude | Bonus A et B : Script de test | Gardée | | Vanille dès 27/02 : 08/03 ; 2e INSERT refusé | `9a9c43d`, `11d33e9` |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : elle a appelé `Validation::verifier()`, qui n'existait pas chez A ; repéré par l'erreur 500 sur `POST /devis` après la fusion.
2. Une chose comprise grâce à elle : arrondir sans float avec `intdiv` (+50 pour l'ariary, +99 999 pour le millier supérieur).
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R2, deux séjours se chevauchent si `arrivée1 < départ2` et `départ1 > arrivée2`.

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
