<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

final class Disponibilite
{
    public static function periodeDisponible(PDO $pdo, string $debut, int $nombreJours, int $couverts): bool
    {
        $jour = DateTime::createFromFormat('!Y-m-d', $debut);
        for ($i = 0; $i < $nombreJours; $i++, $jour->modify('+1 day')) {
            $stmt = $pdo->prepare(
                'SELECT COALESCE(SUM(couverts), 0)
                 FROM reservations
                 WHERE statut = :statut
                   AND date_debut <= :jour
                   AND date_fin >= :jour'
            );
            $stmt->execute([':statut' => 'confirmee', ':jour' => $jour->format('Y-m-d')]);
            if ((int) $stmt->fetchColumn() + $couverts > 120) {
                return false;
            }
        }
        return true;
    }
}
