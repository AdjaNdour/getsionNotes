<?php
require_once PATHBASE . "/src/Models/Repositories/NiveauRepository.php";

class NiveauService
{
    public static function getAll(): array
    {
        return NiveauRepository::selectAll();
    }

    public static function getById(int $id): ?Niveau
    {
        return NiveauRepository::selectById($id);
    }
}
