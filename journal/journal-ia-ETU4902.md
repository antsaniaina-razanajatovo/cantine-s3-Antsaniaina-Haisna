# Journal IA : ETU4902

- **Nom et prénom** : RAKOTONANAHARY Hasina Barijaona
- **Numéro d'étudiant** : ETU4902

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Claude code | Expliquer le calcul de disponibilité R4 et l'utilisation de SUM | Modifiée.J'ai vérifié chaque jour demandé et ajouté le filtre sur les réservations confirmées. | Cas N1-18 à N1-24 : tous réussis |  |
| 2 | 2026-12-18 | Claude code | Écrire le calcul R5, R6 et R7 avec des entiers | Gardée après vérification. Le calcul utilise `intdiv` et l'arrondi modulo 100. | Cas N2-05, N2-08 et N2-09 : montants attendus obtenus | a523ed8 |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : une proposition générale utilisant des flottants n'est pas adaptée, car l'énoncé demande des Ariary entiers. Les cas N2-05 et N2-09 ont permis de vérifier l'arrondi exact.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : pour R4, je boucle sur chaque jour de la période, j'additionne les couverts confirmés de ce jour et je refuse dès que la somme dépasse 120.
