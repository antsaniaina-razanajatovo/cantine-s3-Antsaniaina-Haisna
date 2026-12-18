<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Disponibilite;
use App\Prix;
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
    $saisie = [
        'client' => $client,
        'menu' => $menu,
        'couverts' => $couvertsTexte,
        'date_debut' => $debut,
        'date_fin' => $fin,
    ];

    $menuStmt = $pdo->prepare('SELECT code, prix FROM menus WHERE code = :menu');
    $menuStmt->execute([':menu' => $menu]);
    $menuRow = $menuStmt->fetch();
    $menuExiste = $menuRow !== false;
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
    $ecart = Regles::ecart($dateJour, $debut);
    if ($ecart < 2) {
        $afficher($pdo, 'R3 : le délai de préparation est insuffisant.', 'erreur', $dateJour, $saisie);
        return;
    }
    $couverts = (int) $couvertsTexte;
    if (!Disponibilite::periodeDisponible($pdo, $debut, $nombreJours, $couverts)) {
        $afficher($pdo, 'R4 : la cuisine dépasse la capacité de 120 couverts.', 'erreur', $dateJour, $saisie);
        return;
    }

    $montant = Prix::calculer($couverts, $nombreJours, (int) $menuRow['prix'], $ecart);
    $insert = $pdo->prepare(
        'INSERT INTO reservations
            (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
         VALUES
            (:client, :menu, :couverts, :debut, :fin, :montant, :statut, :date_jour)'
    );
    $insert->execute([
        ':client' => $client,
        ':menu' => $menu,
        ':couverts' => $couverts,
        ':debut' => $debut,
        ':fin' => $fin,
        ':montant' => $montant,
        ':statut' => 'confirmee',
        ':date_jour' => $dateJour,
    ]);
    $afficher($pdo, 'Réservation enregistrée — montant ' . number_format($montant, 0, '', ' ') . ' Ar.', 'succes', $dateJour);
});

Flight::start();
