<?php
require_once PATHBASE . "/src/Models/Entities/Etablissement.php";

class EtablissementRepository
{
    public static function selectAll(): array
    {
        $sql = "SELECT id AS etablissement_id, nom AS nom_etablissement, id, nom FROM etablissements ORDER BY id ASC";
        $results = Database::query($sql, false);
        $etablissements = [];
        foreach ($results as $obj) {
            $etablissements[] = Etablissement::toEntity($obj);
        }
        return $etablissements;
    }
}
