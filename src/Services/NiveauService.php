<?php

namespace App\Services;

use App\Models\Entities\Niveau;
use App\Models\Repositories\NiveauRepository;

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
