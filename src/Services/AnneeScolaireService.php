<?php

namespace App\Services;

use App\Models\Repositories\AnneeScolaireRepository;

class AnneeScolaireService
{
    public static function getAllYear()
    {
        return AnneeScolaireRepository::getAll();
    }

    public static function getActiveYear()
    {
        return AnneeScolaireRepository::getActive();
    }
}
