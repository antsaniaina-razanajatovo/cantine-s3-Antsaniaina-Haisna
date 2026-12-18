<?php

declare(strict_types=1);

namespace App;

use DateTime;

final class Regles
{
    public static function saisiesCorrectes(string $client, string $couverts, bool $menuExiste): bool
    {
        $couvertsValides = preg_match('/^[0-9]+$/D', $couverts) === 1;
        $nombre = $couvertsValides ? (int) $couverts : 0;

        return mb_strlen(trim($client), 'UTF-8') >= 1
            && mb_strlen(trim($client), 'UTF-8') <= 40
            && $couvertsValides
            && $nombre >= 1
            && $nombre <= 50
            && $menuExiste;
    }

    public static function dateValide(string $texte): bool
    {
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/D', $texte) !== 1) {
            return false;
        }
        $date = DateTime::createFromFormat('!Y-m-d', $texte);
        return $date !== false && $date->format('Y-m-d') === $texte;
    }

    public static function nombreJours(string $debut, string $fin): int
    {
        $dateDebut = DateTime::createFromFormat('!Y-m-d', $debut);
        $dateFin = DateTime::createFromFormat('!Y-m-d', $fin);
        return (int) $dateDebut->diff($dateFin)->format('%a') + 1;
    }

    public static function ecart(string $dateJour, string $dateDebut): int
    {
        $jour = DateTime::createFromFormat('!Y-m-d', $dateJour);
        $debut = DateTime::createFromFormat('!Y-m-d', $dateDebut);
        return (int) $jour->diff($debut)->format('%r%a');
    }
}
