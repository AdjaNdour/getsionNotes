<?php
require_once PATHBASE . "/src/Models/Repositories/ClasseRepository.php";
require_once PATHBASE . "/src/Models/Repositories/NiveauClasseRepository.php";

class ClasseService
{
    public static function getAllClasse(): array
    {
        return NiveauClasseRepository::selectAll();
    }

    public static function getOnlyClasses(): array
    {
        return ClasseRepository::selectAll();
    }

    public static function getById(int $id): ?Classe
    {
        return ClasseRepository::selectById($id);
    }
}
