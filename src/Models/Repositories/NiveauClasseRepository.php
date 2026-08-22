<?php

namespace App\Models\Repositories;

use App\Core\Database;
use App\Models\Entities\NiveauClasse;

class NiveauClasseRepository
{
    public static function selectAll(): array
    {
        $sql = "SELECT 
                    nc.id AS id_niveau_classe,
                    nc.nom AS niveau_classe,
                    n.id AS id_niveau,
                    n.nom AS nom_niveau,
                    c.id AS id_classe,
                    c.nom AS nom_classe,
                    et.id AS etablissement_id,
                    et.id AS id_etablissement,
                    et.nom AS nom_etablissement
                FROM niveauClasses nc
                INNER JOIN niveaux n ON n.id = nc.id_niveau
                INNER JOIN classes c ON c.id = nc.id_classe
                INNER JOIN etablissements et ON et.id = nc.id_etablissement
                ORDER BY nc.id ASC";
        $results = Database::query($sql, false);
        $niveauClasses = [];
        foreach ($results as $obj) {
            $niveauClasses[] = NiveauClasse::toEntity($obj);
        }
        return $niveauClasses;
    }

    public static function selectById(int $id): ?NiveauClasse
    {
        $sql = "SELECT 
                    nc.id AS id_niveau_classe,
                    nc.nom AS niveau_classe,
                    n.id AS id_niveau,
                    n.nom AS nom_niveau,
                    c.id AS id_classe,
                    c.nom AS nom_classe,
                    et.id AS etablissement_id,
                    et.id AS id_etablissement,
                    et.nom AS nom_etablissement
                FROM niveauClasses nc
                INNER JOIN niveaux n ON n.id = nc.id_niveau
                INNER JOIN classes c ON c.id = nc.id_classe
                INNER JOIN etablissements et ON et.id = nc.id_etablissement
                WHERE nc.id = :id";
        $obj = Database::executeQuery($sql, ['id' => $id], true);
        return $obj ? NiveauClasse::toEntity($obj) : null;
    }

    public static function selectByEtablissementAndNiveau(int $idEtablissement, int $idNiveau): array
    {
        $sql = "SELECT 
                    nc.id AS id_niveau_classe,
                    nc.nom AS niveau_classe,
                    n.id AS id_niveau,
                    n.nom AS nom_niveau,
                    c.id AS id_classe,
                    c.nom AS nom_classe,
                    et.id AS etablissement_id,
                    et.id AS id_etablissement,
                    et.nom AS nom_etablissement
                FROM niveauClasses nc
                INNER JOIN niveaux n ON n.id = nc.id_niveau
                INNER JOIN classes c ON c.id = nc.id_classe
                INNER JOIN etablissements et ON et.id = nc.id_etablissement
                WHERE nc.id_etablissement = :id_etablissement AND nc.id_niveau = :id_niveau
                ORDER BY nc.id ASC";
        $results = Database::executeQuery($sql, [
            'id_etablissement' => $idEtablissement,
            'id_niveau' => $idNiveau
        ], false);
        $niveauClasses = [];
        foreach ($results as $obj) {
            $niveauClasses[] = NiveauClasse::toEntity($obj);
        }
        return $niveauClasses;
    }

}
