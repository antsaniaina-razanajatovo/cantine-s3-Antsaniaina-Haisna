<?php

declare(strict_types=1);

namespace App;

final class Prix
{
    public static function calculer(int $couverts, int $nombreJours, int $prixCouvert, int $ecart): int
    {
        $repas = $couverts * $nombreJours;
        $montant = $repas * $prixCouvert;
        if ($ecart >= 2 && $ecart <= 4) {
            $montant += intdiv($montant * 10, 100);
        }
        if ($repas >= 100) {
            $montant -= intdiv($montant * 10, 100);
        }
        $reste = $montant % 100;
        return $reste === 0 ? $montant : $montant + 100 - $reste;
    }
}
