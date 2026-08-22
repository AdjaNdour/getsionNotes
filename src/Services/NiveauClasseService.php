<?php

namespace App\Services;

use App\Models\Entities\NiveauClasse;
use App\Models\Repositories\NiveauClasseRepository;

class NiveauClasseService
{
    public static function getAll(): array
    {
        return NiveauClasseRepository::selectAll();
    }

    public static function getById(int $id): ?NiveauClasse
    {
        return NiveauClasseRepository::selectById($id);
    }

    public static function getByEtablissementAndNiveau(int $idEtablissement, int $idNiveau): array
    {
        return NiveauClasseRepository::selectByEtablissementAndNiveau($idEtablissement, $idNiveau);
    }
}
