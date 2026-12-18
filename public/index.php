<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

function affichageAccueil(PDO $pdo, ?string $message = null, string $type = 'succes', array $saisie = [], string $dateJour = '2026-03-02'): void
{
    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour,
    ]);
}

function dateValide(string $texte): ?DateTime
{
    $date = DateTime::createFromFormat('!Y-m-d', $texte);
    if ($date === false || $date->format('Y-m-d') !== $texte) {
        return null;
    }

    return $date;
}

Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();

    $client = trim((string) ($donnees['client'] ?? ''));
    $menu = (string) ($donnees['menu'] ?? '');
    $couvertsTexte = (string) ($donnees['couverts'] ?? '');
    $dateDebutTexte = (string) ($donnees['date_debut'] ?? '');
    $dateFinTexte = (string) ($donnees['date_fin'] ?? '');
    $dateJourTexte = (string) ($donnees['date_jour'] ?? '2026-03-02');

    $saisie = [
        'client' => $client,
        'menu' => $menu,
        'couverts' => $couvertsTexte,
        'date_debut' => $dateDebutTexte,
        'date_fin' => $dateFinTexte,
    ];

    // R1 : saisies correctes
    $menuExiste = $pdo->prepare('SELECT 1 FROM menus WHERE code = :code');
    $menuExiste->execute([':code' => $menu]);

    $couvertsValides = preg_match('/^[0-9]+$/', $couvertsTexte) === 1;
    $couverts = $couvertsValides ? (int) $couvertsTexte : 0;

    if (mb_strlen($client) < 1 || mb_strlen($client) > 40
        || !$couvertsValides || $couverts < 1 || $couverts > 50
        || $menuExiste->fetchColumn() === false) {
        affichageAccueil($pdo, 'R1 : saisie incorrecte.', 'erreur', $saisie, $dateJourTexte);
        return;
    }

    // R2 : dates correctes
    $dateDebut = dateValide($dateDebutTexte);
    $dateFin = dateValide($dateFinTexte);
    if ($dateDebut === null || $dateFin === null || $dateFin < $dateDebut) {
        affichageAccueil($pdo, 'R2 : dates incorrectes.', 'erreur', $saisie, $dateJourTexte);
        return;
    }

    $nombreJours = (int) $dateDebut->diff($dateFin)->format('%a') + 1;
    if ($nombreJours > 5) {
        affichageAccueil($pdo, 'R2 : la période ne doit pas dépasser 5 jours.', 'erreur', $saisie, $dateJourTexte);
        return;
    }

    // R3 : délai de préparation
    $dateJour = dateValide($dateJourTexte);
    if ($dateJour === null) {
        affichageAccueil($pdo, 'R3 : date du jour incorrecte.', 'erreur', $saisie, $dateJourTexte);
        return;
    }

    $ecartPreparation = (int) $dateJour->diff($dateDebut)->format('%r%a');
    if ($ecartPreparation < 2) {
        affichageAccueil($pdo, 'R3 : le délai de préparation doit être d’au moins 2 jours.', 'erreur', $saisie, $dateJourTexte);
        return;
    }

    // R4 : disponibilité pour chaque jour
    $jour = clone $dateDebut;
    $placesQuery = $pdo->prepare(
        'SELECT COALESCE(SUM(couverts), 0) FROM reservations '
        . 'WHERE statut = :statut AND date_debut <= :jour AND date_fin >= :jour'
    );

    for ($i = 0; $i < $nombreJours; $i++, $jour->modify('+1 day')) {
        $jourTexte = $jour->format('Y-m-d');
        $placesQuery->execute([':statut' => 'confirmee', ':jour' => $jourTexte]);
        $placesReservees = (int) $placesQuery->fetchColumn();

        if ($placesReservees + $couverts > 120) {
            affichageAccueil($pdo, 'R4 : capacité maximale dépassée.', 'erreur', $saisie, $dateJourTexte);
            return;
        }
    }

    $insert = $pdo->prepare(
        'INSERT INTO reservations '
        . '(client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation, date_annulation, remboursement) '
        . 'VALUES (:client, :menu, :couverts, :date_debut, :date_fin, 0, :statut, :date_reservation, NULL, 0)'
    );
    $insert->execute([
        ':client' => $client,
        ':menu' => $menu,
        ':couverts' => $couverts,
        ':date_debut' => $dateDebutTexte,
        ':date_fin' => $dateFinTexte,
        ':statut' => 'confirmee',
        ':date_reservation' => $dateJourTexte,
    ]);

    affichageAccueil($pdo, 'Réservation enregistrée.', 'succes', [], $dateJourTexte);
});

Flight::start();
