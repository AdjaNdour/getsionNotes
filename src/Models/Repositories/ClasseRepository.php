<?php
require_once dirname(__DIR__) . "/Entities/Classe.php";

class ClasseRepository
{


    public static function SelectAllClasse()
    {
        $pdo = Database::connexionDB();

        $sql = "SELECT * FROM classes ORDER BY id";

        $tableauClasse = Database::query($pdo, $sql, false);
        $classesObject = [];

        if (empty($tableauClasse)) return $classesObject;

        foreach ($tableauClasse as $classe) {
            $classesObject[] = self::toObject($classe);
        }
        return $classesObject;
    }

    private static function toObject(array $data): Classe
    {
        return new Classe(
            $data["nom_classe"],
            $data["id"]
        );
    }
}
