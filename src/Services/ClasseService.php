<?php

namespace App\Services;

use App\Models\Entities\Classe;
use App\Models\Repositories\ClasseRepository;
use App\Models\Repositories\NiveauClasseRepository;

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
