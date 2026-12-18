<?php

declare(strict_types=1);

namespace App;

final class Annulation
{
    public static function remboursement(int $montant, int $ecart): int
    {
        if ($ecart >= 7) {
            $pourcentage = 100;
        } elseif ($ecart >= 3) {
            $pourcentage = 50;
        } else {
            $pourcentage = 0;
        }

        return intdiv($montant * $pourcentage, 100);
    }
}
