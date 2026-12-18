<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Regles;

Flight::set('flight.views.path', __DIR__ . '/../views');

$afficher = static function (PDO $pdo, ?string $message, string $type, string $dateJour, array $saisie = []): void {
    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour,
    ]);
};

Flight::route('GET /', function () use ($afficher) {
    $afficher(Database::connexion(), null, 'succes', '2026-03-02');
});

Flight::route('POST /reserver', function () use ($afficher) {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();
    $client = trim((string) ($donnees['client'] ?? ''));
    $menu = trim((string) ($donnees['menu'] ?? ''));
    $couvertsTexte = trim((string) ($donnees['couverts'] ?? ''));
    $debut = trim((string) ($donnees['date_debut'] ?? ''));
    $fin = trim((string) ($donnees['date_fin'] ?? ''));
    $dateJour = trim((string) ($donnees['date_jour'] ?? ''));
    $saisie = compact('client', 'menu') + [
        'couverts' => $couvertsTexte,
        'date_debut' => $debut,
        'date_fin' => $fin,
    ];

    $menuStmt = $pdo->prepare('SELECT code FROM menus WHERE code = :menu');
    $menuStmt->execute([':menu' => $menu]);
    $menuExiste = $menuStmt->fetchColumn() !== false;
    if (!Regles::saisiesCorrectes($client, $couvertsTexte, $menuExiste)) {
        $afficher($pdo, 'R1 : saisies incorrectes.', 'erreur', $dateJour, $saisie);
        return;
    }

    if (
        !Regles::dateValide($debut)
        || !Regles::dateValide($fin)
        || !Regles::dateValide($dateJour)
    ) {
        $afficher($pdo, 'R2 : dates incorrectes.', 'erreur', $dateJour, $saisie);
        return;
    }
    if ($fin < $debut) {
        $afficher($pdo, 'R2 : la date de fin est avant la date de début.', 'erreur', $dateJour, $saisie);
        return;
    }
    $nombreJours = Regles::nombreJours($debut, $fin);
    if ($nombreJours > 5) {
        $afficher($pdo, 'R2 : la durée dépasse 5 jours.', 'erreur', $dateJour, $saisie);
        return;
    }

    $insert = $pdo->prepare(
        'INSERT INTO reservations
            (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
         VALUES
            (:client, :menu, :couverts, :debut, :fin, 0, :statut, :date_jour)'
    );
    $insert->execute([
        ':client' => $client,
        ':menu' => $menu,
        ':couverts' => (int) $couvertsTexte,
        ':debut' => $debut,
        ':fin' => $fin,
        ':statut' => 'confirmee',
        ':date_jour' => $dateJour,
    ]);
    $afficher($pdo, 'Réservation enregistrée.', 'succes', $dateJour);
});

Flight::start();
