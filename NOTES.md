# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | RAZANAJATOVO Antsaniaina Ruddy| ETU | 4659|
| Étudiant B | RAKOTONANAHARY Hasina Barijaona| ETU | 4902|

Adresse du dépôt public : 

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

La route `POST /reserver` lit les champs sous forme de texte, puis applique R1, R2, R3 et R4 dans cet ordre. Les fonctions de validation des dates se trouvent dans `public/index.php`. R4 vérifie la somme des couverts confirmés jour par jour avec une requête préparée. La difficulté principale a été de gérer strictement les textes numériques et les dates invalides sans les convertir implicitement.

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur ne sont pas fiables : ils peuvent être désactivés, contournés ou envoyés directement par un autre client. Les contrôles PHP restent nécessaires sur le serveur.
2. R4 filtre les réservations avec `statut = 'confirmee'` avant de sommer les couverts. Sans ce filtre, Mme Hanta pourrait manquer de places, car une réservation annulée continuerait à bloquer la cuisine.
3. L'ordre fixe évite des messages multiples et garantit toujours le même diagnostic. Par exemple, un nom vide avec des couverts 51 viole R1 sur deux champs ; R1 s'affiche seule avant R2 ou R3.

### Niveau 2

1. 
2. 
3. 
