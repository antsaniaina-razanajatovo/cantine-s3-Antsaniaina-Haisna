# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | RAZANAJATOVO Antsaniaina Ruddy | ETU4659 | antsaniaina-razanajatovo |
| Étudiant B | RAKOTONANAHARY Hasina Barijaona | ETU4902 | koanamahavany-dev |

Adresse du dépôt public : https://github.com/antsaniaina-razanajatovo/cantine-s3-Antsaniaina-Haisna

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

Les règles sont centralisées dans `public/index.php`, avant `Flight::start()`.

- R1 et R2 contrôlent les saisies, les dates et la durée dans `POST /reserver`.
- R3 calcule l'écart entre la date du jour et le premier jour.
- R4 parcourt chaque jour demandé et interroge les réservations confirmées dont la période contient ce jour.
- R5, R6 et R7 sont réunis dans la fonction `$calculerMontant`, appelée après les contrôles.
- R8 est appliquée dans `POST /annuler/@id` et utilise `statut = 'annulee'` au lieu de supprimer la ligne.
- B1 compare les noms sans tenir compte des majuscules/minuscules et vérifie les chevauchements après R4.

Les dates sont créées avec `DateTime::createFromFormat()` pour éviter toute lecture de l'horloge du serveur. Tous les montants sont manipulés comme des entiers avec `intdiv` et l'arrondi modulo 100.

## Vérifications niveau 1

- R1 : noms, couverts et menu testés avec les cas N1-01 à N1-09.
- R2 : dates réelles, format, fin avant début et durée testés avec les cas N1-10 à N1-14.
- R3 : délais de 0, 1 et 2 jours testés avec les cas N1-15 à N1-17.
- R4 : capacité 120, réservations annulées et chevauchements testés avec les cas N1-18 à N1-24.
- Résultat de la reprise complète : les 24 cas du niveau 1 ont été vérifiés.

## Vérifications niveau 2

- R5 : prix de base et majoration express testés avec les cas N2-01 à N2-05.
- R6 : remise à partir de 100 repas testée avec les cas N2-06 à N2-09.
- R7 : arrondi à la centaine supérieure inclus dans les résultats N2-05, N2-08 et N2-09.
- R8 : 100 %, 50 %, 0 %, déjà commencée, déjà annulée et numéro inconnu testés avec N2-10 à N2-19.
- Résultat de la reprise complète : les 9 cas de prix et les 10 cas d'annulation ont été vérifiés.
- Bonus B1 : les 4 cas ont été vérifiés.

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur peuvent être contournés ou désactivés et ne constituent pas une vérification fiable. Les champs sont volontairement en texte libre : le serveur doit donc valider eux-mêmes le nom, les couverts, le menu et les dates.
2. La règle est appliquée dans la requête R4 avec `statut = 'confirmee'`. Si cette condition était oubliée, les réservations annulées continueraient à consommer des places et Mme Hanta pourrait se voir refuser une demande alors que la cuisine dispose encore de places.
3. L'ordre fixe évite les messages ambigus et garantit que chaque refus commence par la première règle violée. Par exemple, un nom vide avec une date inexistante viole R1 et R2 : R1 s'affiche en premier.

### Niveau 2

1. Les nombres à virgule peuvent produire des erreurs d'arrondi : en PHP, `0.1 + 0.2` n'est pas strictement égal à `0.3`. L'argent est conservé en Ariary entiers afin d'effectuer des divisions exactes avec `intdiv` et d'arrondir sans flottants.
2. Marquer une réservation annulée conserve son historique : on conserve notamment son client, sa période, son montant d'origine, sa date d'annulation et son remboursement. Une suppression ferait perdre ces informations comptables.
3. Passer la date du jour permet de rejouer exactement les jeux d'essai sans attendre une date réelle. Cela rend les tests reproductibles et permet de tester les anniversaires de délai, les remboursements à plusieurs dates et les réservations déjà commencées.
