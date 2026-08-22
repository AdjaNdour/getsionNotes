<?php

namespace App\Services;

use App\Models\Repositories\EtablissementRepository;

class EtablissementService
{
    public static function getAll(): array
    {
        return EtablissementRepository::selectAll();
    }
}
