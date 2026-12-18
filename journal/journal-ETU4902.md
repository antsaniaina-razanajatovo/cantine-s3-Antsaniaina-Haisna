# Journal de travail : ETU4902

- **Nom et prénom** : RAKOTONANAHARY Hasina Barijaona
- **Numéro d'étudiant** : ETU4902
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/antsaniaina-razanajatovo/cantine-s3-Antsaniaina-Haisna
- **Binôme** : RAZANAJATOVO Antsaniaina Ruddy (ETU4659)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | Clone et mise en route du dépôt | 74f1719 | Base initialisée et page affichée | Vérification avec Antsaniaina |
| 2026-12-18 | Relecture T1 | 159ecc2 | N1-09, N1-17 | Lecture de la route POST /reserver |
| 2026-12-18 | T3 : R3 et R4 dans Disponibilite | a50f890 | N1-15 à N1-24 | Relu par Antsaniaina |
| 2026-12-18 | T5 : R5, R6 et R7 dans Prix | a523ed8 | N2-01 à N2-09 | Relu par Antsaniaina |
| 2026-12-18 | T7 : jeux d'essai niveau 2 et bonus | 14100f2 | N2-01 à N2-19, B1-01 à B1-04 | Relu par Antsaniaina |
| 2026-12-18 | T8 : vérification finale du dépôt | 14100f2 | Tous les cas officiels | Tags niveau-1 et niveau-2 vérifiés avec Antsaniaina |

## Difficultés rencontrées

- Ma première analyse de R4 devait exclure les réservations annulées : j'ai vérifié que la somme SQL filtre `statut = 'confirmee'`.
- L'arrondi et les pourcentages utilisent uniquement des entiers avec `intdiv`.
- Le bonus B1 compare les noms avec `mb_strtolower` pour traiter les majuscules et les minuscules.

## Apprentissages

Je comprends maintenant l'ordre base, majoration, remise puis arrondi. J'ai aussi appris que chaque jour d'une période doit être vérifié séparément et qu'une seule journée en dépassement suffit pour rejeter toute la réservation.
