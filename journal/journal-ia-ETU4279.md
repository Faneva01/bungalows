# Journal d'usage de l'IA individuel

**Nom et prénom :** RAZAFIARIMANANA Jeannie Philberthe
**Numéro étudiant :** ETU4279
**Binôme avec :** RATSARAHASIMBOLA Fanevasoa Fidèle(ETU4283)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 | à compléter | Claude (Anthropic), Claude Sonnet 5.5 | Comment vérifier les dates d'une demande (R1) | Modifiée | Méthode nommée `verificationDates` dans `Dates.php`, mise en forme reprise | Dates impossibles, arrivée dans le passé, départ avant l'arrivée, essayés dans le navigateur | à compléter |
| 2 | à compléter | Claude (Anthropic), Claude Sonnet 5.5 | Erreur 500 sur `POST /devis` | Gardée | `use Bungalows\Dates;` ajouté dans `index.php` | Nouveau test dans le navigateur : la page s'affiche | à compléter |
| 3 | à compléter | Claude (Anthropic), Claude Sonnet 5.5 | Page blanche après « Calculer le devis » | Gardée | Route `POST /devis` en double supprimée | Nouveau test dans le navigateur | à compléter |
| 4 | à compléter | Claude (Anthropic), Claude Sonnet 5.5 | Calcul de la capacité d'un bungalow (R3) | Gardée | Aucune (à confirmer) | Test navigateur : 2 adultes et 1 enfant refusés pour Ylang (2 places) | à compléter |
| 5 | à compléter | Claude (Anthropic), Claude Sonnet 5.5 | Séjour de 30 nuits au plus et au moins un adulte (R4) | Gardée | Aucune (à confirmer) | Cas de 30 et 31 nuits, 0 adulte | à compléter |
| 6 | à compléter | Claude (Anthropic), Claude Sonnet 5.5 | Relecture de la classe `Disponibilite` du binôme (R2) | Gardée | Aucune | Relecture des bornes `<` et `>` | à compléter |
| 7 | à compléter | Claude (Anthropic), Claude Sonnet 5.5 | Fusion de mes règles avec la route `POST /devis` du binôme | Gardée | Méthode `Validation::verifier()` ajoutée, une seule route | Test navigateur des refus et de l'acceptation | à compléter |
| 8 | à compléter | Claude (Anthropic), Claude Sonnet 5.5 | Saison de chaque nuit (R5) | Gardée | Aucune (à confirmer) | Bornes de chaque saison, haute saison de fin d'année | à compléter |
| 9 | à compléter | Claude (Anthropic), Claude Sonnet 5.5 | Majoration du week-end et prix d'une nuit (R6) | Gardée | Aucune (à confirmer) | Ylang du 17 au 21/12/2026 : total de 792 000 Ar | à compléter |
| 10 | à compléter | Claude (Anthropic), Claude Sonnet 5.5 | Séjour minimal de 5, 3 ou 1 nuit (R7) | Gardée | Aucune (à confirmer) | Séjours autour du 24 décembre, en haute et en basse saison | à compléter |
| 11 | à compléter | Claude (Anthropic), Claude Sonnet 5.5 | Rédaction de `NOTES.md` et de ce journal | Modifiée | À compléter : colonnes de vérification et table d'annulation | Relecture de chaque ligne | à compléter |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : à compléter avec un cas que vous avez vraiment rencontré.
2. Une chose comprise grâce à elle : à compléter avec vos mots (par exemple : comparer des dates au format AAAA-MM-JJ, ou arrondir sans nombre à virgule).
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : à compléter (par exemple R1 ou R3).

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.