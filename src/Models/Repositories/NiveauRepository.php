<?php

namespace App\Models\Repositories;

use App\Core\Database;
use App\Models\Entities\Niveau;

class NiveauRepository
{
    public static function selectAll(): array
    {
        $sql = "SELECT id AS id_niveau, nom AS nom_niveau, id, nom FROM niveaux ORDER BY id ASC";
        $results = Database::query($sql, false);
        $niveaux = [];
        foreach ($results as $obj) {
            $niveaux[] = Niveau::toEntity($obj);
        }
        return $niveaux;
    }

    public static function selectById(int $id): ?Niveau
    {
        $sql = "SELECT id AS id_niveau, nom AS nom_niveau, id, nom FROM niveaux WHERE id = :id";
        $obj = Database::executeQuery($sql, ['id' => $id], true);
        return $obj ? Niveau::toEntity($obj) : null;
    }
}
