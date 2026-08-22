<?php

namespace App\Models\Repositories;

use App\Core\Database;
use App\Models\Entities\AnneeScolaire;

class AnneeScolaireRepository
{
    public static function getAll(): array
    {
        $sql = "SELECT id AS annee_id, id, annee AS annee_scolaire, annee, actif AS est_actif, actif FROM anneeScolaires ORDER BY id DESC";
        $results = Database::query($sql, false);
        $annees = [];
        foreach ($results as $obj) {
            $annees[] = AnneeScolaire::toEntity($obj);
        }
        return $annees;
    }

    public static function getActive(): ?AnneeScolaire
    {
        $sql = "SELECT id AS annee_id, id, annee AS annee_scolaire, annee, actif AS est_actif, actif FROM anneeScolaires WHERE actif = 1 LIMIT 1";
        $result = Database::query($sql, true);
        return $result ? AnneeScolaire::toEntity($result) : null;
    }
}
