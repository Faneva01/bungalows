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
| 1 | 12h01 | Claude (Anthropic), Claude Sonnet 5.5 | Comment vérifier les dates d'une demande (R1) | Modifiée | Méthode nommée `verificationDates` dans `Dates.php`, mise en forme reprise | Dates impossibles, arrivée dans le passé, départ avant l'arrivée, essayés dans le navigateur | `e863fa4` |
| 2 | 12h01 | Claude (Anthropic), Claude Sonnet 5.5 | Erreur 500 sur `POST /devis` | Gardée | `use Bungalows\Dates;` ajouté dans `index.php` | Nouveau test dans le navigateur : la page s'affiche | `e863fa4` |
| 3 | 12h01 | Claude (Anthropic), Claude Sonnet 5.5 | Page blanche après « Calculer le devis » | Gardée | Route `POST /devis` en double supprimée | Nouveau test dans le navigateur | `e863fa4` |
| 4 | 12h29 | Claude (Anthropic), Claude Sonnet 5.5 | Calcul de la capacité d'un bungalow (R3) | Gardée | Aucune (à confirmer) | Test navigateur : 2 adultes et 1 enfant refusés pour Ylang (2 places) | `16bc425` |
| 5 | 12h40 | Claude (Anthropic), Claude Sonnet 5.5 | Séjour de 30 nuits au plus et au moins un adulte (R4) | Gardée | Aucune (à confirmer) | Cas de 30 et 31 nuits, 0 adulte | `735861e` |
| 6 | 13h39 | Claude (Anthropic), Claude Sonnet 5.5 | Saison de chaque nuit (R5) | Gardée | Aucune (à confirmer) | Bornes de chaque saison, haute saison de fin d'année | `57421b1` |
| 7 | 14h01 | Claude (Anthropic), Claude Sonnet 5.5 | Majoration du week-end et prix d'une nuit (R6) | Gardée | Aucune (à confirmer) | Ylang du 17 au 21/12/2026 : total de 792 000 Ar | `d36d62b` |
| 8 | 14h25 | Claude (Anthropic), Claude Sonnet 5.5 | Séjour minimal de 5, 3 ou 1 nuit (R7) | Gardée | Aucune (à confirmer) | Séjours autour du 24 décembre, en haute et en basse saison | `54e0458` |
| 9 | 15h00 | Claude (Anthropic), Claude Sonnet 5.5 | Pénalité d'annulation, remboursement et reste dû (R13) | Gardée | Aucune (à confirmer) | Faneva (Ylang du 10 au 13/03/2027, net 384 000, versé 116 000) annulée le 24/02 : pénalité 0, le 03/03 : 115 200, le 05/03 : 268 800 | `801eecf` |
| 10 | 15h05 | Claude (Anthropic), Claude Sonnet 5.5 | Relecture de la classe `Paiement` du binôme (R8 à R12) | Gardée | Aucune : remarques notées dans la relecture croisée du niveau 2 | Acomptes et taxes des exemples A, B, D, D2, F et H recalculés à la main | `801eecf` |
| 11 | 15h08 | Claude (Anthropic), Claude Sonnet 5.5 | Erreur 500 sur `POST /devis` après la fusion des deux parties | Gardée | `use Bungalows\Paiement;` ajouté, appel de `Tarif::sejourMinimal()` avec `array_merge` supprimé, méthodes `prixNuits()` et `hauteSaison()` ajoutées dans `Tarif.php` | Devis de Faneva dans le navigateur : net 384 000, taxe 12 000, acompte 116 000 Ar |`801eecf` |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : à compléter avec un cas que vous avez vraiment rencontré.

2. Une chose comprise grâce à elle : à compléter avec vos mots (par exemple : comparer des dates au format AAAA-MM-JJ, ou arrondir sans nombre à virgule).
J'ai compris comment comparer des dates AAAA-MM-JJ, arrondir sans nombre à virgule avec intdiv, et que les bornes (nuit d'arrivée incluse, départ exclu) changent le résultat, par exemple pour la haute saison en R5 et R14.

3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : à compléter (par exemple R1 ou R3)
R1, R3, R4, R5, R7

## Déclaration

- [Oui] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [Pas entièrement, il y en a que ceux je ne métrise pas tout à fait] Je peux expliquer l'ensemble du code livré.