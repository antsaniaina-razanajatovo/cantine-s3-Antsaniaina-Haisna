# Journal IA : ETU4659

- **Nom et prénom** : RAZANAJATOVO Antsaniaina Ruddy
- **Numéro d'étudiant** : ETU4659

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Claude code | Implémenter les routes Flight, R1 à R8 et les tests du projet | Modifiée. La structure a été découpée en classes `Regles`, `Disponibilite`, `Prix` et `Annulation`, puis vérifiée avec les cas officiels. | 24 cas du niveau 1, 19 cas du niveau 2 et 4 cas bonus testés |  |
| 2 | 2026-12-18 | Claude code | Vérifier la validation des dates inexistantes | Gardée après modification. La comparaison avec `format('Y-m-d')` est nécessaire pour rejeter `2026-02-30`. | Cas N1-11 refusé avec R2 |  |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : l'implémentation initiale pouvait être trop monolithique et rendait difficile la relecture. Je l'ai vérifiée avec les jeux d'essai puis séparée en fonctions.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : R4 additionne les couverts des réservations confirmées qui contiennent chaque jour demandé, puis refuse si la somme dépasse 120.
