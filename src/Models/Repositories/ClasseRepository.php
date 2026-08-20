<?php
require_once PATHBASE . "/src/Models/Entities/Classe.php";

class ClasseRepository
{
    public static function selectAll(): array
    {
        $sql = "SELECT id AS id_classe, nom AS nom_classe, id, nom FROM classes ORDER BY id ASC";
        $results = Database::query($sql, false);
        $classes = [];
        foreach ($results as $obj) {
            $classes[] = Classe::toEntity($obj);
        }
        return $classes;
    }

    public static function selectById(int $id): ?Classe
    {
        $sql = "SELECT id AS id_classe, nom AS nom_classe, id, nom FROM classes WHERE id = :id";
        $obj = Database::executeQuery($sql, ['id' => $id], true);
        return $obj ? Classe::toEntity($obj) : null;
    }
}
