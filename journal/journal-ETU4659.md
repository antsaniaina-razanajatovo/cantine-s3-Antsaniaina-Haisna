# Journal de travail : ETU4659

- **Nom et prénom** : RAZANAJATOVO Antsaniaina Ruddy
- **Numéro d'étudiant** : ETU4659
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/antsaniaina-razanajatovo/cantine-s3-Antsaniaina-Haisna
- **Binôme** : RAKOTONANAHARY Hasina Barijaona (ETU4902)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | Projet de départ | 74f1719 | Page d'accueil et base SQLite | Hasina a vérifié le démarrage du projet |
| 2026-12-18 | T1 : route POST /reserver, lecture du formulaire et enregistrement | 159ecc2 | N1-09, N1-17 | Relu par Hasina |
| 2026-12-18 | T2 : R1 et R2, validation des saisies et des dates | 3ba9a84 | N1-01 à N1-14 | Relu par Hasina |
| 2026-12-18 | T4 : jeux d'essai du niveau 1 | 9871552 | N1-01 à N1-24 : 24 cas réussis | Relu par Hasina |
| 2026-12-18 | T6 : route POST /annuler/@id et R8 | 4792088 | N2-10 à N2-19 | Relu par Hasina |
| 2026-12-18 | T8 : journaux, NOTES.md et étiquette niveau-2 | 14100f2 | Tous les jeux d'essai vérifiés | Relecture croisée finale avec Hasina |

## Difficultés rencontrées

- La date du jour ne doit pas venir de l'horloge du serveur : j'ai utilisé le champ `date_jour` du formulaire.
- Une date comme `2026-02-30` doit être rejetée : la comparaison entre le texte saisi et `format('Y-m-d')` détecte la date inexistante.
- L'arrondi doit être supérieur pour les montants non multiples de 100 : le reste modulo 100 permet d'ajouter ce qui manque.
- Les réservations annulées ne doivent pas consommer les places : R4 utilise uniquement le statut `confirmee`.

## Apprentissages

L'ordre R1, R2, R3, R4 évite les messages ambigus et le premier refus est toujours celui demandé. J'ai aussi compris l'importance de garder l'argent en entiers et de conserver les lignes annulées dans la base.
